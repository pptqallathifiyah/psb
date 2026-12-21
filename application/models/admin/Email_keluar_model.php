<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Email_keluar_model extends CI_Model
{
    public function get_by_id($id)
    {
        return $this->db
            ->select('ne.*, u.nama_lengkap')
            ->from('notifikasi_email ne')
            ->join('users u', 'u.id = ne.user_id', 'left')
            ->where('ne.id', (int) $id)
            ->limit(1)
            ->get()
            ->row();
    }

    public function get_stats()
    {
        $rows = $this->db
            ->select('status, COUNT(*) AS jumlah', false)
            ->from('notifikasi_email')
            ->group_by('status')
            ->get()
            ->result();

        $stats = ['pending' => 0, 'processing' => 0, 'terkirim' => 0, 'gagal' => 0];
        foreach ($rows as $row) {
            if (isset($stats[$row->status])) $stats[$row->status] = (int) $row->jumlah;
        }
        return $stats;
    }

    public function count_filtered(array $filters)
    {
        $this->db->from('notifikasi_email ne');
        $this->apply_filters($filters);
        return $this->db->count_all_results();
    }

    public function get_all(array $filters, $limit, $offset)
    {
        $this->db->from('notifikasi_email ne')
            ->join('users u', 'u.id = ne.user_id', 'left');
        $this->apply_filters($filters);
        $this->db->select('ne.id, ne.user_id, ne.email_tujuan, ne.subjek, ne.status, ne.percobaan, ne.pesan_error, ne.dikirim_pada, ne.created_at, ne.updated_at, u.nama_lengkap')
            ->order_by("FIELD(ne.status, 'gagal', 'processing', 'pending', 'terkirim')", '', false)
            ->order_by('ne.created_at', 'DESC')
            ->order_by('ne.id', 'DESC');

        if ($limit !== null) $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get()->result();
    }

    private function apply_filters(array $filters)
    {
        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'processing', 'terkirim', 'gagal'], true)) {
            $this->db->where('ne.status', $filters['status']);
        }
        if (!empty($filters['q'])) {
            $this->db->group_start()
                ->like('ne.email_tujuan', $filters['q'])
                ->or_like('ne.subjek', $filters['q'])
                ->or_like('u.nama_lengkap', $filters['q'])
                ->group_end();
        }
    }
}
