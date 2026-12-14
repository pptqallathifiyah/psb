<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Endpoint referensi lokal untuk pencarian kabupaten/kota di formulir publik. */
class Wilayah extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function kabupaten_kota()
    {
        $query = trim((string) $this->input->get('q', true));
        if (mb_strlen($query, 'UTF-8') > 80) $query = mb_substr($query, 0, 80, 'UTF-8');

        if (!$this->db->table_exists('ref_wilayah')) {
            return $this->output
                ->set_status_header(503)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['error' => 'Referensi wilayah lokal belum tersedia.']));
        }

        $rows = $this->db
            ->select('child.name, parent.name AS province')
            ->from('ref_wilayah child')
            // Data kota tetap ditampilkan meski referensi provinsi induknya
            // sedang nonaktif atau belum lengkap; parent hanya label tambahan.
            ->join('ref_wilayah parent', 'parent.id = child.parent_id AND parent.level = 1', 'left', false)
            ->where('child.level', 2)
            ->where('child.is_active', 1)
            ->order_by('child.name', 'ASC')
            ->limit($query === '' ? 600 : 40);
        if ($query !== '') $this->db->like('child.name', $query);
        $rows = $this->db->get()->result_array();

        return $this->json(['data' => $rows]);
    }

    private function json(array $payload)
    {
        return $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_header('Cache-Control: private, max-age=3600')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
