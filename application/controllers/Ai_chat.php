<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ai_chat extends CI_Controller {
    public function __construct() {
        parent::__construct();

        $this->load->library('chatbot_conversation_service');
        $this->load->library('chatbot_orchestrator');
    }

    public function start() {
        if ($this->input->method(TRUE) !== 'POST') {
            return $this->json([
                'success' => false,
                'code'    => 'METHOD_NOT_ALLOWED',
                'message' => 'Metode request tidak diizinkan.'
            ], 405);
        }

        if (!$this->chatbot_orchestrator->isEnabled()) {
            return $this->json([
                'success' => false,
                'code' => 'TEMPORARY_UNAVAILABLE',
                'message' => $this->publicUnavailableMessage()
            ], 503);
        }

        $retryAfter = $this->throttle('session', 5, 600);
        if ($retryAfter === null) {
            return $this->json([
                'success' => false,
                'code' => 'TEMPORARY_UNAVAILABLE',
                'message' => $this->publicUnavailableMessage()
            ], 503);
        }
        if ($retryAfter > 0) {
            $this->output->set_header('Retry-After: ' . $retryAfter);
            return $this->json([
                'success' => false,
                'code' => 'TEMPORARY_UNAVAILABLE',
                'message' => $this->publicUnavailableMessage()
            ], 429);
        }

        $session = $this->chatbot_conversation_service->createSession();

        if (empty($session['success'])) {
            return $this->json([
                'success' => false,
                'code'    => 'TEMPORARY_UNAVAILABLE',
                'message' => $this->publicUnavailableMessage()
            ], 500);
        }

        return $this->json([
            'success'       => true,
            'code'          => 'SESSION_CREATED',
            'message'       => 'Sesi percakapan berhasil dibuat.',
            'session_id'    => $session['session_id'],
            'session_token' => $session['session_token'],
            'expires_at'    => $session['expires_at']
        ]);
    }

    public function send() {
        if ($this->input->method(TRUE) !== 'POST') {
            return $this->json([
                'success' => false,
                'code'    => 'METHOD_NOT_ALLOWED',
                'message' => 'Metode request tidak diizinkan.'
            ], 405);
        }

        $retryAfter = $this->throttle('message', 20, 600);
        if ($retryAfter === null) {
            return $this->json([
                'success' => false,
                'code' => 'TEMPORARY_UNAVAILABLE',
                'message' => $this->publicUnavailableMessage()
            ], 503);
        }
        if ($retryAfter > 0) {
            $this->output->set_header('Retry-After: ' . $retryAfter);
            return $this->json([
                'success' => false,
                'code' => 'TEMPORARY_UNAVAILABLE',
                'message' => $this->publicUnavailableMessage()
            ], 429);
        }

        $payload = json_decode($this->input->raw_input_stream, TRUE);

        if (!is_array($payload)) {
            $payload = $this->input->post(NULL, TRUE);
        }

        $token = isset($payload['session_token'])
            ? trim((string) $payload['session_token'])
            : '';

        $message = '';

        if (isset($payload['question'])) {
            $message = trim((string) $payload['question']);
        } elseif (isset($payload['message'])) {
            $message = trim((string) $payload['message']);
        }

        $result = $this->chatbot_orchestrator->process(
            $message,
            [
                'session_token' => $token
            ]
        );

        if (!is_array($result)) {
            return $this->json([
                'success' => false,
                'code'    => 'TEMPORARY_UNAVAILABLE',
                'answer' => $this->publicUnavailableMessage()
            ], 500);
        }

        if (empty($result['success'])) {
            $safeUserCodes = array(
                'TOPIC_UNCLEAR', 'UNSAFE_INSTRUCTION', 'EMPTY_QUESTION',
                'QUESTION_TOO_LONG', 'INVALID_QUESTION', 'INVALID_SESSION'
            );

            if (!in_array((string) ($result['code'] ?? ''), $safeUserCodes, true)) {
                log_message(
                    'error',
                    'Chatbot request returned unavailable status. Internal code: ' .
                    (string) ($result['code'] ?? 'UNKNOWN')
                );
                return $this->json([
                    'success' => false,
                    'code' => 'TEMPORARY_UNAVAILABLE',
                    'answer' => $this->publicUnavailableMessage(),
                    'sources' => array()
                ]);
            }

            if (($result['code'] ?? '') === 'INVALID_SESSION') {
                $result['answer'] = 'Sesi percakapan telah berakhir. Silakan muat ulang halaman untuk melanjutkan.';
            }
        }

        return $this->json($result);
    }

    private function publicUnavailableMessage()
    {
        return 'Mohon maaf, saat ini saya belum dapat memberikan informasi tersebut. Silakan coba kembali beberapa saat lagi. Jika membutuhkan kepastian segera, silakan hubungi admin pesantren.';
    }

    private function json($data, $status = 200) {
        $data['csrf_hash'] = $this->security->get_csrf_hash();

        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(
                $data,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            ));

        return;
    }

    /** Rate limit per IP untuk endpoint publik AI; identitas IP disimpan sebagai hash. */
    private function throttle($scope, $limit, $windowSeconds) {
        if (!$this->db->table_exists('ai_chat_rate_limits')) {
            return null;
        }

        if (mt_rand(1, 100) === 1) {
            $this->db->query(
                'DELETE FROM ai_chat_rate_limits WHERE window_started_at < DATE_SUB(NOW(), INTERVAL 1 DAY) LIMIT 500'
            );
        }

        $key = hash('sha256', $scope . '|' . $this->input->ip_address());
        $this->db->query(
            'INSERT IGNORE INTO ai_chat_rate_limits (rate_key, request_count, window_started_at) VALUES (?, 0, NOW())',
            [$key]
        );

        $this->db->trans_begin();
        $row = $this->db->query(
            'SELECT request_count, window_started_at FROM ai_chat_rate_limits WHERE rate_key = ? FOR UPDATE',
            [$key]
        )->row();

        if (!$row) {
            $this->db->trans_rollback();
            return null;
        }

        $startedAt = strtotime($row->window_started_at);
        $expired = $startedAt < (time() - $windowSeconds);
        $count = $expired ? 0 : (int) $row->request_count;

        if ($count >= $limit) {
            $this->db->trans_rollback();
            return max(1, $startedAt + $windowSeconds - time());
        }

        $this->db->where('rate_key', $key)->update('ai_chat_rate_limits', [
            'request_count' => $count + 1,
            'window_started_at' => $expired ? date('Y-m-d H:i:s') : $row->window_started_at,
        ]);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return null;
        }

        $this->db->trans_commit();
        return 0;
    }
}
