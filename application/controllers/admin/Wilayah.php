<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Endpoint berantai alamat yang seluruh datanya bersumber dari ref_wilayah. */
class Wilayah extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        if (!$this->session->userdata('is_logged_in') ||
            !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            show_error('Akses tidak diizinkan.', 403);
        }
    }

    public function index($level = '', $code = '')
    {
        $levels = ['provinces' => 1, 'regencies' => 2, 'districts' => 3, 'villages' => 4];
        if (!isset($levels[$level])) {
            return $this->json(['error' => 'Level wilayah tidak valid.'], 400);
        }
        if (!$this->db->table_exists('ref_wilayah')) {
            return $this->json(['error' => 'Tabel referensi wilayah tidak tersedia.'], 503);
        }

        $targetLevel = $levels[$level];
        $parent = null;
        if ($targetLevel === 1) {
            // Provinsi tidak memiliki wilayah induk.
        } else {
            if (!preg_match('/^[0-9.]+$/', (string) $code)) {
                return $this->json(['error' => 'Kode wilayah induk tidak valid.'], 400);
            }
            $parent = $this->db
                ->select('id')
                ->where('code', (string) $code)
                ->where('level', $targetLevel - 1)
                ->where('is_active', 1)
                ->limit(1)
                ->get('ref_wilayah')
                ->row_array();
            if (!$parent) {
                return $this->json(['data' => []]);
            }
        }

        // Query daftar dibuat sesudah lookup induk agar state Query Builder
        // tidak tercampur dengan query parent pada koneksi CI3 yang sama.
        $query = $this->db->select('child.code, child.name')->from('ref_wilayah child');
        if ($targetLevel === 1) {
            $query->where('child.level', 1)->where('child.is_active', 1);
        } else {
            $query->where('child.parent_id', $parent['id'])
                ->where('child.level', $targetLevel)
                ->where('child.is_active', 1);
        }

        $rows = $query->order_by('child.name', 'ASC')->get()->result_array();
        return $this->json(['data' => $rows]);
    }

    private function json(array $payload, $status = 200)
    {
        return $this->output
            ->set_status_header((int) $status)
            ->set_content_type('application/json', 'utf-8')
            ->set_header('Cache-Control: private, max-age=3600')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
