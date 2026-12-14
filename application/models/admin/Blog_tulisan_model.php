<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_tulisan_model extends CI_Model
{
    public function get_all($filters = array())
    {
        $this->db->select('bt.*, bk.nama AS nama_kategori, u.username AS nama_penulis');
        $this->db->from('blog_tulisan bt');
        $this->db->join('blog_kategori bk', 'bk.id = bt.kategori_id', 'left');
        $this->db->join('users u', 'u.id = bt.penulis_id', 'left');
        if (!empty($filters['q'])) $this->db->group_start()->like('bt.judul', $filters['q'])->or_like('bt.slug', $filters['q'])->or_like('bt.ringkasan', $filters['q'])->group_end();
        if (!empty($filters['status']) && in_array($filters['status'], array('draft','terjadwal','terbit','arsip'), true)) $this->db->where('bt.status', $filters['status']);
        if (!empty($filters['kategori_id'])) $this->db->where('bt.kategori_id', (int) $filters['kategori_id']);
        return $this->db->order_by('bt.updated_at', 'DESC')->order_by('bt.created_at', 'DESC')->get()->result();
    }
    public function get_by_id($id) { return $this->db->get_where('blog_tulisan', array('id' => (int) $id))->row(); }
    public function get_categories() { return $this->db->order_by('nama', 'ASC')->get('blog_kategori')->result(); }
    public function get_tags() { return $this->db->order_by('nama', 'ASC')->get('blog_tag')->result(); }
    public function get_tag_ids($id)
    {
        $rows = $this->db->select('blog_tag_id')->get_where('blog_tulisan_tag', array('blog_tulisan_id' => (int) $id))->result_array();
        return array_map('intval', array_column($rows, 'blog_tag_id'));
    }
    public function get_stats()
    {
        $out = array();
        foreach (array('semua' => null, 'draft' => 'draft', 'terjadwal' => 'terjadwal', 'terbit' => 'terbit', 'arsip' => 'arsip') as $key => $status) {
            if ($status === null) $out[$key] = (int) $this->db->count_all('blog_tulisan');
            else $out[$key] = (int) $this->db->where('status', $status)->count_all_results('blog_tulisan');
        }
        return $out;
    }
    public function unique_slug($slug, $exclude_id = 0)
    {
        $base = $slug !== '' ? $slug : 'tulisan'; $candidate = $base; $n = 2;
        while (true) {
            $this->db->from('blog_tulisan')->where('slug', $candidate);
            if ($exclude_id) $this->db->where('id !=', (int) $exclude_id);
            if (!$this->db->count_all_results()) return $candidate;
            $suffix = '-'.$n++; $candidate = substr($base, 0, 240 - strlen($suffix)).$suffix;
        }
    }
    public function save($payload, $tag_ids, $id = 0)
    {
        $this->db->trans_begin();
        if ($id) {
            $this->db->where('id', (int) $id)->update('blog_tulisan', $payload); $saved_id = (int) $id;
            $this->db->delete('blog_tulisan_tag', array('blog_tulisan_id' => $saved_id));
        } else {
            $this->db->insert('blog_tulisan', $payload); $saved_id = (int) $this->db->insert_id();
        }
        if ($saved_id) {
            $tag_ids = array_values(array_unique(array_filter($tag_ids, function ($v) { return $v > 0; })));
            foreach ($tag_ids as $tag_id) {
                if ($this->db->where('id', $tag_id)->count_all_results('blog_tag')) $this->db->insert('blog_tulisan_tag', array('blog_tulisan_id' => $saved_id, 'blog_tag_id' => $tag_id));
            }
        }
        if ($this->db->trans_status() === false || !$saved_id) { $this->db->trans_rollback(); return false; }
        $this->db->trans_commit(); return $saved_id;
    }
    public function delete($id)
    {
        $row = $this->get_by_id($id); if (!$row) return false;
        $this->db->trans_begin();
        $this->db->delete('blog_tulisan_tag', array('blog_tulisan_id' => (int) $id));
        $this->db->delete('blog_tulisan', array('id' => (int) $id));
        if ($this->db->trans_status() === false) { $this->db->trans_rollback(); return false; }
        $this->db->trans_commit(); return true;
    }
}
