<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chatbot_conversation_service
{
    protected $CI;
    protected $db;

    protected $sessionLifetime = 86400;
    protected $maxHistory = 100;
    protected $maxContextMessages = 8;
    protected $maxMessageLength = 12000;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->database();
        $this->db = $this->CI->db;
    }

    public function createSession()
    {
        try {
            $token = bin2hex(random_bytes(32));
            $now = date('Y-m-d H:i:s');
            $expiresAt = date(
                'Y-m-d H:i:s',
                time() + $this->sessionLifetime
            );

            $inserted = $this->db->insert('ai_chat_sessions', [
                'session_token' => hash('sha256', $token),
                'visitor_hash' => NULL,
                'started_at' => $now,
                'last_activity_at' => $now,
                'expires_at' => $expiresAt,
                'status' => 'active'
            ]);

            if (!$inserted) {
                log_message('error', 'Chatbot: gagal membuat sesi.');

                return [
                    'success' => false,
                    'code' => 'SESSION_CREATE_FAILED',
                    'message' => 'Sesi percakapan belum dapat dibuat.'
                ];
            }

            return [
                'success' => true,
                'code' => 'SESSION_CREATED',
                'session_id' => (int) $this->db->insert_id(),
                'session_token' => $token,
                'expires_at' => $expiresAt
            ];
        } catch (Throwable $e) {
            log_message(
                'error',
                'Chatbot createSession: ' . $e->getMessage()
            );

            return [
                'success' => false,
                'code' => 'SESSION_CREATE_FAILED',
                'message' => 'Sesi percakapan belum dapat dibuat.'
            ];
        }
    }

    public function validateSession($token)
    {
        if (
            !is_string($token) ||
            !preg_match('/^[a-f0-9]{64}$/D', $token)
        ) {
            return [
                'success' => false,
                'code' => 'INVALID_SESSION_TOKEN',
                'message' => 'Sesi percakapan tidak valid.'
            ];
        }

        $now = date('Y-m-d H:i:s');
        $tokenHash = hash('sha256', $token);

        $session = $this->db
            ->where('session_token', $tokenHash)
            ->where('status', 'active')
            ->where('expires_at >', $now)
            ->limit(1)
            ->get('ai_chat_sessions')
            ->row_array();

        if (!$session) {
            return [
                'success' => false,
                'code' => 'SESSION_NOT_FOUND',
                'message' => 'Sesi percakapan tidak valid atau telah berakhir.'
            ];
        }

        $expiresAt = date(
            'Y-m-d H:i:s',
            time() + $this->sessionLifetime
        );

        $updated = $this->db
            ->where('id', (int) $session['id'])
            ->where('status', 'active')
            ->where('expires_at >', $now)
            ->update('ai_chat_sessions', [
                'last_activity_at' => $now,
                'expires_at' => $expiresAt
            ]);

        if (!$updated || $this->db->affected_rows() < 0) {
            return [
                'success' => false,
                'code' => 'SESSION_UPDATE_FAILED',
                'message' => 'Sesi percakapan tidak dapat diperbarui.'
            ];
        }

        $session['expires_at'] = $expiresAt;
        $session['last_activity_at'] = $now;

        return [
            'success' => true,
            'session' => $session
        ];
    }

    protected function validateSessionId($sessionId)
    {
        if (
            !is_numeric($sessionId) ||
            (int) $sessionId < 1
        ) {
            return false;
        }

        $session = $this->db
            ->select('id')
            ->where('id', (int) $sessionId)
            ->where('status', 'active')
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->limit(1)
            ->get('ai_chat_sessions')
            ->row_array();

        return $session ? (int) $session['id'] : false;
    }

    public function saveMessage(
        $sessionId,
        $role,
        $message,
        $options = []
    ) {
        $allowedRoles = ['user', 'assistant'];
        $allowedStatuses = [
            'pending',
            'success',
            'rejected',
            'failed'
        ];

        if (!in_array($role, $allowedRoles, true)) {
            return [
                'success' => false,
                'code' => 'INVALID_MESSAGE_ROLE'
            ];
        }

        $sessionId = $this->validateSessionId($sessionId);

        if (!$sessionId) {
            return [
                'success' => false,
                'code' => 'INVALID_SESSION'
            ];
        }

        if (!is_string($message)) {
            return [
                'success' => false,
                'code' => 'INVALID_MESSAGE'
            ];
        }

        $message = trim($message);

        if ($message === '') {
            return [
                'success' => false,
                'code' => 'EMPTY_MESSAGE'
            ];
        }

        if (mb_strlen($message, 'UTF-8') > $this->maxMessageLength) {
            return [
                'success' => false,
                'code' => 'MESSAGE_TOO_LONG'
            ];
        }

        $status = $options['status'] ?? 'success';

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'success';
        }

        $data = [
            'session_id' => $sessionId,
            'role' => $role,
            'message' => $message,
            'status' => $status,
            'input_tokens' => max(
                0,
                (int) ($options['input_tokens'] ?? 0)
            ),
            'output_tokens' => max(
                0,
                (int) ($options['output_tokens'] ?? 0)
            ),
            'response_time_ms' => isset($options['response_time_ms'])
                ? max(0, (int) $options['response_time_ms'])
                : NULL
        ];

        $inserted = $this->db->insert(
            'ai_chat_messages',
            $data
        );

        if (!$inserted) {
            log_message('error', 'Chatbot: gagal menyimpan pesan.');

            return [
                'success' => false,
                'code' => 'MESSAGE_SAVE_FAILED'
            ];
        }

        return [
            'success' => true,
            'message_id' => (int) $this->db->insert_id()
        ];
    }

    public function saveSources($messageId, $sources = [])
    {
        $messageId = (int) $messageId;

        if ($messageId < 1) {
            return [
                'success' => false,
                'code' => 'INVALID_MESSAGE_ID'
            ];
        }

        if (!is_array($sources) || empty($sources)) {
            return [
                'success' => true,
                'count' => 0
            ];
        }

        $messageExists = $this->db
            ->select('id')
            ->where('id', $messageId)
            ->where('role', 'assistant')
            ->limit(1)
            ->get('ai_chat_messages')
            ->row_array();

        if (!$messageExists) {
            return [
                'success' => false,
                'code' => 'MESSAGE_NOT_FOUND'
            ];
        }

        $rows = [];
        $seen = [];

        foreach ($sources as $source) {
            if (!is_array($source)) {
                continue;
            }

            $sourceId = $source['knowledge_id']
                ?? $source['id']
                ?? $source['source_id']
                ?? NULL;

            $sourceId = is_numeric($sourceId)
                ? (int) $sourceId
                : NULL;

            $sourceType = $source['source_type'] ?? 'knowledge';

            if (!in_array($sourceType, ['knowledge', 'psb_data'], true)) {
                $sourceType = 'knowledge';
            }

            $sourceKey = isset($source['source_key'])
                ? trim((string) $source['source_key'])
                : NULL;

            $title = trim((string) (
                $source['title']
                ?? $source['source_title']
                ?? 'Sumber pengetahuan'
            ));

            $title = mb_substr($title, 0, 255, 'UTF-8');

            $uniqueKey = $sourceType . ':' .
                ($sourceId ?: $sourceKey ?: $title);

            if (isset($seen[$uniqueKey])) {
                continue;
            }

            $seen[$uniqueKey] = true;

            $rows[] = [
                'message_id' => $messageId,
                'source_type' => $sourceType,
                'source_id' => $sourceId ?: NULL,
                'source_key' => $sourceKey !== ''
                    ? $sourceKey
                    : NULL,
                'source_title' => $title
            ];
        }

        if (empty($rows)) {
            return [
                'success' => true,
                'count' => 0
            ];
        }

        $inserted = $this->db->insert_batch(
            'ai_chat_sources',
            $rows
        );

        if ($inserted === false) {
            log_message('error', 'Chatbot: gagal menyimpan sumber.');

            return [
                'success' => false,
                'code' => 'SOURCE_SAVE_FAILED'
            ];
        }

        return [
            'success' => true,
            'count' => count($rows)
        ];
    }

    public function logUsage(
        $sessionId,
        $messageId,
        $usage = [],
        $options = []
    ) {
        if (!is_array($usage)) {
            $usage = [];
        }

        $provider = $this->db
            ->where('provider_code', 'gemini')
            ->limit(1)
            ->get('ai_providers')
            ->row_array();

        $inputTokens = (int) (
            $usage['input_tokens']
            ?? $usage['prompt_tokens']
            ?? $usage['promptTokenCount']
            ?? 0
        );

        $outputTokens = (int) (
            $usage['output_tokens']
            ?? $usage['completion_tokens']
            ?? $usage['candidatesTokenCount']
            ?? 0
        );

        $errorMessage = isset($options['error_message'])
            ? trim((string) $options['error_message'])
            : NULL;

        $data = [
            'session_id' => $sessionId ? (int) $sessionId : NULL,
            'message_id' => $messageId ? (int) $messageId : NULL,
            'provider_id' => $provider
                ? (int) $provider['id']
                : NULL,
            'model_name' => $options['model']
                ?? ($provider['model_name'] ?? NULL),
            'input_tokens' => max(0, $inputTokens),
            'output_tokens' => max(0, $outputTokens),
            'estimated_cost' => 0,
            'status' => !empty($options['success'])
                ? 'success'
                : 'failed',
            'error_message' => $errorMessage !== ''
                ? mb_substr($errorMessage, 0, 2000, 'UTF-8')
                : NULL
        ];

        $inserted = $this->db->insert(
            'ai_usage_logs',
            $data
        );

        if (!$inserted) {
            log_message('error', 'Chatbot: gagal mencatat penggunaan AI.');

            return [
                'success' => false,
                'code' => 'USAGE_LOG_FAILED'
            ];
        }

        return [
            'success' => true,
            'usage_log_id' => (int) $this->db->insert_id()
        ];
    }

    public function getRecentMessages(
        $sessionId,
        $limit = 8,
        $excludeMessageId = NULL
    ) {
        $sessionId = $this->validateSessionId($sessionId);

        if (!$sessionId) {
            return [
                'success' => false,
                'code' => 'INVALID_SESSION',
                'messages' => []
            ];
        }

        $limit = max(
            1,
            min((int) $limit, $this->maxContextMessages)
        );

        $this->db
            ->select('id, role, message')
            ->where('session_id', $sessionId)
            ->where_in('role', ['user', 'assistant'])
            ->where_in('status', ['success', 'pending'])
            ->order_by('id', 'DESC')
            ->limit($limit);

        if (
            is_numeric($excludeMessageId) &&
            (int) $excludeMessageId > 0
        ) {
            $this->db->where(
                'id !=',
                (int) $excludeMessageId
            );
        }

        $rows = $this->db
            ->get('ai_chat_messages')
            ->result_array();

        $rows = array_reverse($rows);

        $messages = [];

        foreach ($rows as $row) {
            $messages[] = [
                'role' => $row['role'],
                'message' => $row['message']
            ];
        }

        return [
            'success' => true,
            'session_id' => $sessionId,
            'messages' => $messages
        ];
    }

    public function getHistory($token, $limit = 50)
    {
        $validation = $this->validateSession($token);

        if (empty($validation['success'])) {
            return $validation;
        }

        $sessionId = (int) $validation['session']['id'];

        $limit = max(
            1,
            min((int) $limit, $this->maxHistory)
        );

        $messages = $this->db
            ->where('session_id', $sessionId)
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get('ai_chat_messages')
            ->result_array();

        $messages = array_reverse($messages);
        $messageIds = [];

        foreach ($messages as &$message) {
            $message['id'] = (int) $message['id'];
            $message['session_id'] = (int) $message['session_id'];
            $message['sources'] = [];
            $messageIds[] = $message['id'];
        }
        unset($message);

        if (!empty($messageIds)) {
            $sources = $this->db
                ->where_in('message_id', $messageIds)
                ->order_by('id', 'ASC')
                ->get('ai_chat_sources')
                ->result_array();

            $sourceMap = [];

            foreach ($sources as $source) {
                $sourceMap[(int) $source['message_id']][] = $source;
            }

            foreach ($messages as &$message) {
                $message['sources'] =
                    $sourceMap[$message['id']] ?? [];
            }
            unset($message);
        }

        return [
            'success' => true,
            'session_id' => $sessionId,
            'messages' => $messages
        ];
    }

    public function saveFeedback(
        $token,
        $messageId,
        $rating,
        $comment = NULL
    ) {
        $validation = $this->validateSession($token);

        if (empty($validation['success'])) {
            return $validation;
        }

        $messageId = (int) $messageId;
        $rating = (int) $rating;

        if ($messageId < 1) {
            return [
                'success' => false,
                'code' => 'INVALID_MESSAGE_ID'
            ];
        }

        if ($rating < 1 || $rating > 5) {
            return [
                'success' => false,
                'code' => 'INVALID_RATING',
                'message' => 'Rating harus bernilai 1 sampai 5.'
            ];
        }

        $message = $this->db
            ->where('id', $messageId)
            ->where(
                'session_id',
                (int) $validation['session']['id']
            )
            ->where('role', 'assistant')
            ->where('status', 'success')
            ->limit(1)
            ->get('ai_chat_messages')
            ->row_array();

        if (!$message) {
            return [
                'success' => false,
                'code' => 'MESSAGE_NOT_FOUND',
                'message' => 'Pesan tidak ditemukan.'
            ];
        }

        $comment = is_string($comment)
            ? trim($comment)
            : NULL;

        if ($comment !== NULL) {
            $comment = mb_substr($comment, 0, 2000, 'UTF-8');

            if ($comment === '') {
                $comment = NULL;
            }
        }

        $existing = $this->db
            ->where('message_id', $messageId)
            ->limit(1)
            ->get('ai_feedback')
            ->row_array();

        if ($existing) {
            return [
                'success' => false,
                'code' => 'FEEDBACK_ALREADY_EXISTS',
                'message' => 'Feedback untuk pesan ini sudah diberikan.'
            ];
        }

        $inserted = $this->db->insert('ai_feedback', [
            'message_id' => $messageId,
            'rating' => $rating,
            'comment' => $comment
        ]);

        if (!$inserted) {
            log_message('error', 'Chatbot: gagal menyimpan feedback.');

            return [
                'success' => false,
                'code' => 'FEEDBACK_SAVE_FAILED'
            ];
        }

        return [
            'success' => true,
            'code' => 'FEEDBACK_SAVED'
        ];
    }

    public function closeSession($token)
    {
        $validation = $this->validateSession($token);

        if (empty($validation['success'])) {
            return $validation;
        }

        $updated = $this->db
            ->where('id', (int) $validation['session']['id'])
            ->where('status', 'active')
            ->update('ai_chat_sessions', [
                'status' => 'closed',
                'expires_at' => date('Y-m-d H:i:s')
            ]);

        return [
            'success' => (bool) $updated,
            'code' => $updated
                ? 'SESSION_CLOSED'
                : 'SESSION_CLOSE_FAILED'
        ];
    }
}
