<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Blog_tag_model extends CI_Model {
    private $table = 'blog_tag';
    public function semua($q = '') {
        $this->db->select('t.*, (SELECT COUNT(*) FROM blog_tulisan_tag bt WHERE bt.blog_tag_id = t.id) AS jumlah_tulisan', false);
        if ($q !== '') $this->db->group_start()->like('t.nama', $q)->or_like('t.slug', $q)->group_end();
        return $this->db->order_by('t.nama', 'ASC')->get($this->table . ' t')->result();
    }
    public function ambil($id) { return $this->db->get_where($this->table, ['id' => (int)$id])->row(); }
    public function slug_dipakai($slug, $kecuali = 0) {
        $this->db->where('slug', $slug); if ($kecuali) $this->db->where('id !=', (int)$kecuali);
        return $this->db->count_all_results($this->table) > 0;
    }
    public function nama_dipakai($nama, $kecuali = 0) {
        $this->db->where('nama', $nama); if ($kecuali) $this->db->where('id !=', (int)$kecuali);
        return $this->db->count_all_results($this->table) > 0;
    }
    public function simpan($data, $id = 0) {
        if ($id) return $this->db->where('id', (int)$id)->update($this->table, $data);
        return $this->db->insert($this->table, $data);
    }
    public function hapus($id) { return $this->db->where('id', (int)$id)->delete($this->table); }
    public function jumlah_tulisan($id) { return $this->db->where('blog_tag_id', (int)$id)->count_all_results('blog_tulisan_tag'); }
}
