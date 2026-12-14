<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model khusus landing page PSB.
 * Tabel tulisan, tautan, dan media_sosial mengikuti modul admin yang sudah dibuat.
 */
class Home_model extends CI_Model
{

    public function get_website_settings()
    {
        $candidates = [
            'pengaturan_website',
            'website_settings',
            'setelan_website',
            'settings_website',
            'pengaturan_website_psb',
        ];

        foreach ($candidates as $table) {
            if (!$this->db->table_exists($table)) {
                continue;
            }

            $row = $this->db->get($table)->row();
            if ($row) {
                return $row;
            }
        }

        // Fallback aman supaya halaman publik tetap dapat dirender.
        return (object) [];
    }

    /** Ambil periode yang statusnya sedang dibuka. */
    public function get_periode_aktif()
    {
        $table = 'periode_pendaftaran';

        if (!$this->db->table_exists($table)) {
            return null;
        }

        $periode = $this->db
            ->from($table)
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get()
            ->row();

        if (!$periode) {
            return null;
        }

        $periode->nama_periode = trim(
            ($periode->tahun_ajaran ?? '') .
            (!empty($periode->gelombang)
                ? ' — ' . $periode->gelombang
                : '')
        );

        $periode->tanggal_mulai =
            $periode->tanggal_pendaftaran_mulai ?? null;

        $periode->tanggal_selesai =
            $periode->tanggal_pendaftaran_selesai ?? null;

        return $periode;
    }

    /**
     * Ambil tulisan yang layak tampil di publik.
     * $kategori = null berarti semua kategori (berita dan pengumuman).
     */
    public function get_tulisan_publik($kategori = null, $limit = 3)
    {
        if (!$this->db->table_exists('tulisan')) {
            return [];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->from('tulisan')
            ->where('status', 'published')
            ->where('deleted_at IS NULL', null, false)
            ->group_start()
                ->where('publish_at IS NULL', null, false)
                ->or_where('publish_at <=', $now)
            ->group_end();

        if ($kategori !== null) {
            $this->db->where('kategori', $kategori);
        }

        // RSS juga ikut tampil jika telah tersimpan dan berstatus published.
        $date_field = $this->db->field_exists('publish_at', 'tulisan') ? 'publish_at' : 'tanggal_tulisan';
        $this->db->order_by($date_field, 'DESC');
        if ($this->db->field_exists('tanggal_tulisan', 'tulisan')) {
            $this->db->order_by('tanggal_tulisan', 'DESC');
        }

        return $this->db->limit((int) $limit)->get()->result();
    }

    public function get_tautan_aktif()
    {
        if (!$this->db->table_exists('tautan')) {
            return [];
        }

        $this->db->where('status', 'aktif');
        if ($this->db->field_exists('deleted_at', 'tautan')) {
            $this->db->where('deleted_at IS NULL', null, false);
        }
        if ($this->db->field_exists('urutan', 'tautan')) {
            $this->db->order_by('urutan', 'ASC');
        }
        if ($this->db->field_exists('nama', 'tautan')) {
            $this->db->order_by('nama', 'ASC');
        }

        return $this->db->get('tautan')->result();
    }

    public function get_media_sosial_aktif()
    {
        if (!$this->db->table_exists('media_sosial')) {
            return [];
        }

        $this->db->where('status', 'aktif');
        if ($this->db->field_exists('deleted_at', 'media_sosial')) {
            $this->db->where('deleted_at IS NULL', null, false);
        }
        if ($this->db->field_exists('urutan', 'media_sosial')) {
            $this->db->order_by('urutan', 'ASC');
        }
        if ($this->db->field_exists('nama', 'media_sosial')) {
            $this->db->order_by('nama', 'ASC');
        }

        return $this->db->get('media_sosial')->result();
    }

    public function get_tulisan_berdasarkan_sumber(
        $tipe = 'lokal',
        $kata_kunci = null,
        $limit = 3
    ) {
        if (!$this->db->table_exists('tulisan')) {
            return [];
        }
    
        $this->db->from('tulisan')
            ->where('sumber_tipe', $tipe)
            ->where('status', 'published')
            ->where('deleted_at IS NULL', null, false)
            ->group_start()
                ->where('publish_at IS NULL', null, false)
                ->or_where('publish_at <=', date('Y-m-d H:i:s'))
            ->group_end();
    
        if ($kata_kunci !== null) {
            $this->db->like('sumber_nama', $kata_kunci);
        }
    
        return $this->db
            ->order_by('tanggal_tulisan', 'DESC')
            ->limit((int) $limit)
            ->get()
            ->result();
    }

    public function get_nama_wilayah($level, $kode) {
        if (empty($kode)) {
            return '';
        }

        $levels = ['provinsi' => 1, 'kabupaten' => 2, 'kecamatan' => 3, 'desa' => 4];
        if (!isset($levels[$level]) || !$this->db->table_exists('ref_wilayah')) {
            return $kode;
        }

        $row = $this->db
            ->select('name')
            ->group_start()
                ->where('code', (string) $kode)
                ->or_where('name', (string) $kode)
            ->group_end()
            ->where('level', $levels[$level])
            ->where('is_active', 1)
            ->limit(1)
            ->get('ref_wilayah')
            ->row();

        return $row ? (string) $row->name : (string) $kode;
    }
}
