<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tautan_aplikasi_model extends CI_Model
{
    protected $table = 'tautan_aplikasi';

    public function get_all($keyword = '', $status = '')
    {
        if ($keyword !== '') {
            $this->db->group_start()
                ->like('nama', $keyword)
                ->or_like('url', $keyword)
                ->or_like('deskripsi', $keyword)
                ->group_end();
        }
        if ($status === 'aktif') {
            $this->db->where('aktif', 1);
        } elseif ($status === 'nonaktif') {
            $this->db->where('aktif', 0);
        }

        return $this->db->order_by('urutan', 'ASC')
            ->order_by('nama', 'ASC')
            ->get($this->table)
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db->where('id', (int) $id)->get($this->table)->row();
    }

    public function get_active()
    {
        return $this->db->where('aktif', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('nama', 'ASC')
            ->get($this->table)
            ->result();
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function count_by_status($aktif)
    {
        return $this->db->where('aktif', (int) $aktif)->count_all_results($this->table);
    }

    public function insert($payload)
    {
        return $this->db->insert($this->table, $payload) && $this->db->affected_rows() > 0;
    }

    public function update($id, $payload)
    {
        $this->db->where('id', (int) $id)->update($this->table, $payload);
        return $this->db->affected_rows() >= 0 && $this->get_by_id($id) !== null;
    }

    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->delete($this->table);
    }
}
