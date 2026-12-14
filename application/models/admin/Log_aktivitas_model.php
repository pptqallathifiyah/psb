<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_aktivitas_model extends CI_Model
{
    private $table = 'audit_logs';

    /**
     * Mengambil daftar log aktivitas.
     */
    public function get_all($filters = [], $limit = 10, $offset = 0)
    {
        $this->db->select('
            audit_logs.*,
            users.nama_lengkap AS user_nama,
            users.email AS user_email
        ');

        $this->db->from($this->table);
        $this->db->join('users', 'users.id = audit_logs.user_id', 'left');

        $this->apply_filters($filters);

        // Urutkan aktivitas terbaru terlebih dahulu.
        $this->db->order_by('audit_logs.created_at', 'DESC');
        $this->db->order_by('audit_logs.id', 'DESC');

        // Limit null berarti tampilkan semua data.
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db->get()->result();
    }

    /**
     * Menghitung jumlah log berdasarkan filter.
     */
    public function count_filtered($filters = [])
    {
        $this->apply_filters($filters);

        return $this->db->count_all_results($this->table);
    }

    /**
     * Mengambil satu detail log.
     */
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get($this->table)
            ->row();
    }

    /** Hapus semua log pada kedua tanggal, termasuk seluruh waktu di tanggal akhir. */
    public function delete_between_dates($tanggalMulai, $tanggalSelesai)
    {
        $tanggalAkhirEksklusif = date('Y-m-d', strtotime($tanggalSelesai . ' +1 day'));

        $deleted = $this->db
            ->where('created_at >=', $tanggalMulai . ' 00:00:00')
            ->where('created_at <', $tanggalAkhirEksklusif . ' 00:00:00')
            ->delete($this->table);

        return $deleted ? $this->db->affected_rows() : false;
    }

    /**
     * Mengambil daftar jenis aksi yang tersedia.
     */
    public function get_actions()
    {
        return $this->db
            ->distinct()
            ->select('aksi')
            ->where('aksi IS NOT NULL', null, false)
            ->order_by('aksi', 'ASC')
            ->get($this->table)
            ->result();
    }

    /**
     * Menerapkan filter pencarian.
     */
    private function apply_filters($filters = [])
    {
        if (!empty($filters['aksi'])) {
            $this->db->where('aksi', $filters['aksi']);
        }

        if (!empty($filters['tanggal_mulai'])) {
            $this->db->where(
                'created_at >=',
                $filters['tanggal_mulai'].' 00:00:00'
            );
        }

        if (!empty($filters['tanggal_selesai'])) {
            $this->db->where(
                'created_at <=',
                $filters['tanggal_selesai'].' 23:59:59'
            );
        }

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];

            $this->db->group_start()
                ->like('deskripsi', $keyword)
                ->or_like('tabel_referensi', $keyword)
                ->or_like('referensi_id', $keyword)
                ->or_like('ip_address', $keyword)
                ->or_like('user_id', $keyword)
                ->group_end();
        }
    }

    public function get_label($row)
    {
        if (empty($row->tabel_referensi) || empty($row->referensi_id)) {
            return $row->deskripsi ?: '-';
        }

        $mapping = [
            'pengumuman_psb' => [
                'table' => 'pengumuman_psb',
                'column' => 'judul',
            ],
            'sosial_media' => [
                'table' => 'sosial_media',
                'column' => 'nama_platform',
            ],
            'tautan_aplikasi' => [
                'table' => 'tautan_aplikasi',
                'column' => 'nama',
            ],
            'blog_kategori' => [
                'table' => 'blog_kategori',
                'column' => 'nama',
            ],
            'blog_tag' => [
                'table' => 'blog_tag',
                'column' => 'nama',
            ],
            'blog_tulisan' => [
                'table' => 'blog_tulisan',
                'column' => 'judul',
            ],
            'periode_pendaftaran' => [
                'table' => 'periode_pendaftaran',
                'column' => 'tahun_ajaran',
            ],
        ];

        $entitas = $row->tabel_referensi;

        if (!isset($mapping[$entitas])) {
            return $row->deskripsi ?: '-';
        }

        $config = $mapping[$entitas];

        $result = $this->db
            ->select($config['column'])
            ->where('id', (int) $row->referensi_id)
            ->get($config['table'])
            ->row();

        return $result
            ? $result->{$config['column']}
            : ($row->deskripsi ?: '-');
    }
}
