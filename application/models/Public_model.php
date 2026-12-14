<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Data yang dipakai bersama oleh semua halaman publik (header & footer).
 */
class Public_model extends CI_Model
{
    /** Seluruh pengaturan sebagai array kunci => nilai. */
    public function get_setelan()
    {
        $hasil = [];
        $rows  = $this->db->select('kunci, nilai')->get('pengaturan')->result();

        foreach ($rows as $r) {
            $hasil[$r->kunci] = $r->nilai;
        }
        return $hasil;
    }

    public function get_sosial_media()
    {
        return $this->db->where('aktif', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id', 'ASC')
            ->get('sosial_media')->result();
    }

    public function get_tautan_aplikasi()
    {
        return $this->db->where('aktif', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id', 'ASC')
            ->get('tautan_aplikasi')->result();
    }
}