<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman_model extends CI_Model
{
    private $table = 'pengumuman_psb';

    public function get_all($filters = [])
    {
        $this->db->from($this->table);
        if (!empty($filters['status'])) $this->db->where('status', $filters['status']);
        if (!empty($filters['audiens'])) $this->db->where('audiens', $filters['audiens']);
        if (!empty($filters['q'])) $this->db->group_start()->like('judul', $filters['q'])->or_like('nomor_pengumuman', $filters['q'])->or_like('ringkasan', $filters['q'])->group_end();
        return $this->db->order_by('created_at', 'DESC')->get()->result();
    }

    public function get_by_id($id) { return $this->db->where('id', (int)$id)->get($this->table)->row(); }

    public function unique_slug($slug, $exclude_id = 0)
    {
        $base = trim($slug, '-'); if ($base === '') $base = 'pengumuman';
        $candidate = $base; $i = 2;
        while (true) {
            $this->db->from($this->table)->where('slug', $candidate);
            if ($exclude_id) $this->db->where('id !=', (int)$exclude_id);
            if (!$this->db->count_all_results()) return $candidate;
            $candidate = $base . '-' . $i++;
        }
    }

    public function save($data, $id = 0)
    {
        if ($id) {
            $this->db->where('id', (int)$id)->update($this->table, $data);
            return $this->db->affected_rows() >= 0 ? (int)$id : false;
        }
        return $this->db->insert($this->table, $data) ? (int)$this->db->insert_id() : false;
    }

    public function set_status($id, $status) { return $this->db->where('id', (int)$id)->update($this->table, ['status' => $status]); }
    public function delete($id) { return $this->db->where('id', (int)$id)->delete($this->table); }
}
