<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi_model extends CI_Model
{
    /**
     * Notifikasi terbaru untuk dropdown lonceng (array).
     */
    public function get_terbaru($uid, $limit = 10)
    {
        return $this->db
            ->select('id, judul, pesan, url_tujuan, tipe, dibaca_pada, created_at')
            ->where('user_id', (int) $uid)
            ->order_by('created_at', 'DESC')
            ->order_by('id', 'DESC')
            ->limit((int) $limit)
            ->get('notifikasi')
            ->result_array();
    }

    /**
     * Semua notifikasi untuk halaman daftar (object).
     */
    public function semua_milik($uid)
    {
        return $this->db
            ->where('user_id', (int) $uid)
            ->order_by('created_at', 'DESC')
            ->order_by('id', 'DESC')
            ->get('notifikasi')
            ->result();
    }

    public function hitung_belum_dibaca($uid)
    {
        return (int) $this->db
            ->where('user_id', (int) $uid)
            ->where('dibaca_pada IS NULL', null, false)
            ->count_all_results('notifikasi');
    }

    public function get_milik($id, $uid)
    {
        return $this->db
            ->get_where('notifikasi', [
                'id'      => (int) $id,
                'user_id' => (int) $uid,
            ])
            ->row();
    }

    public function tandai_dibaca($id, $uid)
    {
        return $this->db
            ->where(['id' => (int) $id, 'user_id' => (int) $uid])
            ->where('dibaca_pada IS NULL', null, false)
            ->set('dibaca_pada', 'NOW()', false)
            ->update('notifikasi');
    }

    public function tandai_semua($uid)
    {
        return $this->db
            ->where('user_id', (int) $uid)
            ->where('dibaca_pada IS NULL', null, false)
            ->set('dibaca_pada', 'NOW()', false)
            ->update('notifikasi');
    }
}