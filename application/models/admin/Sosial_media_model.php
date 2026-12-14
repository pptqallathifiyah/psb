<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sosial_media_model extends CI_Model
{
    protected $table = 'sosial_media';

    public function get_all($keyword = '', $status = '')
    {
        if ($keyword !== '') {
            $this->db->group_start()
                ->like('nama_platform', $keyword)
                ->or_like('url', $keyword)
                ->or_like('icon', $keyword)
                ->group_end();
        }
        if ($status !== '') {
            $this->db->where('aktif', $status === 'aktif' ? 1 : 0);
        }
        return $this->db->order_by('urutan', 'ASC')
            ->order_by('nama_platform', 'ASC')
            ->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => (int) $id])->row();
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function count_by_status($aktif)
    {
        return $this->db->where('aktif', (int) $aktif)->count_all_results($this->table);
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->delete($this->table);
    }
}
