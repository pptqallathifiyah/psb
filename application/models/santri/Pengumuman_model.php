<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman_model extends CI_Model
{
    private $table = 'pengumuman_psb';

    /**
     * Mengambil seluruh pengumuman yang sudah dapat ditampilkan.
     */
    public function get_semua()
    {
        $now = date('Y-m-d H:i:s');

        return $this->db
            ->from($this->table)
            ->where('status', 'terbit')
            ->where_in('audiens', ['publik', 'pendaftar'])
            ->group_start()
                ->where('diterbitkan_pada IS NULL', null, false)
                ->or_where('diterbitkan_pada <=', $now)
            ->group_end()
            ->group_start()
                ->where('berakhir_pada IS NULL', null, false)
                ->or_where('berakhir_pada >=', $now)
            ->group_end()
            ->order_by('prioritas', 'DESC')
            ->order_by('tanggal_pengumuman', 'DESC')
            ->order_by('id', 'DESC')
            ->get()
            ->result();
    }

    public function get_by_slug($slug)
    {
        $now = date('Y-m-d H:i:s');

        return $this->db
            ->from($this->table)
            ->where('slug', $slug)
            ->where('status', 'terbit')
            ->where_in('audiens', ['publik', 'pendaftar'])
            ->group_start()
                ->where('diterbitkan_pada IS NULL', null, false)
                ->or_where('diterbitkan_pada <=', $now)
            ->group_end()
            ->group_start()
                ->where('berakhir_pada IS NULL', null, false)
                ->or_where('berakhir_pada >=', $now)
            ->group_end()
            ->get()
            ->row();
    }
}
