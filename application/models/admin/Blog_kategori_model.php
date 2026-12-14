<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_kategori_model extends CI_Model
{
    private $table = 'blog_kategori';

    public function semua($q = '')
    {
        if ($q !== '') {
            $this->db->group_start()
                ->like('nama', $q)
                ->or_like('slug', $q)
                ->or_like('deskripsi', $q)
                ->group_end();
        }

        return $this->db->order_by('nama', 'ASC')
            ->get($this->table)
            ->result();
    }

    public function ambil($id)
    {
        return $this->db
            ->get_where($this->table, ['id' => (int) $id])
            ->row();
    }

    public function slug_dipakai($slug, $kecuali = 0)
    {
        $this->db->where('slug', $slug);

        if ($kecuali) {
            $this->db->where('id !=', (int) $kecuali);
        }

        return $this->db->count_all_results($this->table) > 0;
    }

    public function nama_dipakai($nama, $kecuali = 0)
    {
        $this->db->where('nama', $nama);

        if ($kecuali) {
            $this->db->where('id !=', (int) $kecuali);
        }

        return $this->db->count_all_results($this->table) > 0;
    }

    public function simpan($data, $id = 0)
    {
        if ($id > 0) {
            $this->db->where('id', (int) $id);
            return $this->db->update($this->table, $data);
        }

        return $this->db->insert($this->table, $data);
    }

    public function hapus($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->delete($this->table);
    }

    public function jumlah_tulisan($id)
    {
        return $this->db
            ->where('kategori_id', (int) $id)
            ->count_all_results('blog_tulisan');
    }
}