<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Integrasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('api/Psb_api_export_model', 'export_model');
    }

    public function accepted_students()
    {
        $authorization = trim((string) $this->input->get_request_header('Authorization', TRUE));
        if ($authorization === '') $authorization = trim((string) $this->input->server('REDIRECT_HTTP_AUTHORIZATION'));
        if (!preg_match('/^Bearer\s+(psb_[a-f0-9]{64})$/i', $authorization, $match)) {
            return $this->respond(['error' => 'unauthorized', 'message' => 'Bearer credential tidak valid.'], 401);
        }

        $hash = $this->setting('api_export_pidi_token_hash');
        $enabled = $this->setting('api_export_pidi_enabled') === '1';
        if (!$enabled || $hash === '' || !hash_equals($hash, hash('sha256', $match[1]))) {
            return $this->respond(['error' => 'unauthorized', 'message' => 'Credential ekspor PSB tidak aktif atau tidak valid.'], 401);
        }

        try {
            $students = $this->export_model->accepted_students();
            return $this->respond([
                'data' => $students,
                'meta' => ['count' => count($students), 'source' => 'psb', 'documents_included' => false],
            ], 200);
        } catch (Throwable $exception) {
            log_message('error', 'PSB accepted-student export failed: ' . $exception->getMessage());
            return $this->respond(['error' => 'export_failed', 'message' => 'Data pendaftar yang memenuhi syarat belum dapat disiapkan.'], 500);
        }
    }

    private function setting($key)
    {
        $row = $this->db->select('nilai')->from('pengaturan')->where('kunci', $key)->limit(1)->get()->row_array();
        return is_array($row) ? (string) ($row['nilai'] ?? '') : '';
    }

    private function respond(array $payload, $status)
    {
        return $this->output
            ->set_status_header((int) $status)
            ->set_content_type('application/json', 'utf-8')
            ->set_header('Cache-Control: no-store, private')
            ->set_header('Pragma: no-cache')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
