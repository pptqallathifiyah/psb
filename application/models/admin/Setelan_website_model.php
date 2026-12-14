<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setelan_website_model extends CI_Model
{
    private $table = 'pengaturan';

    private $defaults = [
        'nama_website' => ['Sistem Penerimaan Santri Baru', 'text', 'umum', 'Nama website', 'Nama yang ditampilkan pada judul dan identitas website.'],
        'nama_pesantren' => ['Pondok Pesantren', 'text', 'umum', 'Nama pesantren', 'Nama resmi pondok pesantren.'],
        'logo' => ['', 'image', 'identitas', 'Logo website', 'Logo untuk identitas website. Format JPG, PNG, atau WEBP, maksimal 2 MB.'],
        'favicon' => ['', 'image', 'identitas', 'Favicon', 'Ikon website. Format ICO, JPG, PNG, atau WEBP, maksimal 2 MB.'],
        'url_website' => ['', 'url', 'umum', 'URL website', 'Alamat utama website, sertakan https:// jika sudah menggunakan SSL.'],
        'email' => ['', 'email', 'kontak', 'Email resmi', 'Alamat email resmi pesantren.'],
        'no_hp' => ['', 'text', 'kontak', 'Nomor telepon', 'Nomor telepon yang dapat dihubungi.'],
        'no_wa' => ['', 'text', 'kontak', 'Nomor WhatsApp', 'Nomor WhatsApp aktif beserta kode negara bila diperlukan.'],
        'provinsi' => ['', 'text', 'kontak', 'Provinsi', 'Provinsi alamat pesantren.'],
        'kabupaten' => ['', 'text', 'kontak', 'Kabupaten/Kota', 'Kabupaten atau kota alamat pesantren.'],
        'kecamatan' => ['', 'text', 'kontak', 'Kecamatan', 'Kecamatan alamat pesantren.'],
        'desa' => ['', 'text', 'kontak', 'Desa/Kelurahan', 'Desa atau kelurahan alamat pesantren.'],
        'rt' => ['', 'text', 'kontak', 'RT', 'Nomor RT.'],
        'rw' => ['', 'text', 'kontak', 'RW', 'Nomor RW.'],
        'kode_pos' => ['', 'text', 'kontak', 'Kode pos', 'Kode pos alamat pesantren.'],
        'alamat_jalan' => ['', 'textarea', 'kontak', 'Jalan/Dusun', 'Nama jalan, dusun, atau detail alamat lainnya.'],
        'alamat' => ['', 'textarea', 'kontak', 'Alamat lengkap', 'Alamat lengkap lama untuk kompatibilitas dengan halaman publik yang masih menggunakannya.'],
        'maps' => ['', 'url', 'kontak', 'Tautan Google Maps', 'Tautan lokasi Google Maps, bukan kode embed HTML.'],
        'slogan' => ['', 'text', 'identitas', 'Slogan', 'Slogan atau kalimat singkat identitas pesantren.'],
        'sambutan' => ['', 'textarea', 'konten', 'Sambutan', 'Teks sambutan yang ditampilkan pada halaman website.'],
        'meta_description' => ['', 'textarea', 'seo', 'Meta description', 'Ringkasan website untuk mesin pencari.'],
        'meta_keywords' => ['', 'textarea', 'seo', 'Meta keywords', 'Kata kunci website, pisahkan dengan koma.'],
        'maintenance' => ['0', 'boolean', 'sistem', 'Mode maintenance', 'Jika aktif, website publik perlu memeriksa pengaturan ini dan menampilkan halaman maintenance.'],
        'maintenance_sampai' => ['', 'text', 'sistem', 'Maintenance sampai', 'Batas waktu maintenance (Y-m-d H:i:s). Kosong = tanpa batas.'],
    ];

    public function get_all_settings()
    {
        $this->_ensure_defaults();

        $rows = $this->db
            ->select('kunci, nilai, tipe, grup, label, keterangan')
            ->from($this->table)
            ->where_in('kunci', array_keys($this->defaults))
            ->get()
            ->result_array();

        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['kunci']] = $row['nilai'];
        }

        foreach ($this->defaults as $key => $definition) {
            if (!array_key_exists($key, $settings)) {
                $settings[$key] = $definition[0];
            }
        }

        return $settings;
    }

    public function save_settings(array $values, $userId = NULL)
    {
        $this->_ensure_defaults();
        $this->db->trans_begin();

        foreach ($values as $key => $value) {
            if (!isset($this->defaults[$key])) {
                continue;
            }

            $row = [
                'kunci'      => $key,
                'nilai'      => $value,
                'tipe'       => $this->defaults[$key][1],
                'grup'       => $this->defaults[$key][2],
                'label'      => $this->defaults[$key][3],
                'keterangan' => $this->defaults[$key][4],
                'updated_by' => $userId,
            ];

            $existing = $this->db->select('id')->from($this->table)->where('kunci', $key)->limit(1)->get()->row_array();
            if ($existing) {
                $this->db->where('kunci', $key)->update($this->table, $row);
            } else {
                $this->db->insert($this->table, $row);
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->trans_commit();
        return TRUE;
    }

    private function _ensure_defaults()
    {
        foreach ($this->defaults as $key => $definition) {
            $exists = $this->db->select('id')->from($this->table)->where('kunci', $key)->limit(1)->get()->row_array();
            if (!$exists) {
                $this->db->insert($this->table, [
                    'kunci'      => $key,
                    'nilai'      => $definition[0],
                    'tipe'       => $definition[1],
                    'grup'       => $definition[2],
                    'label'      => $definition[3],
                    'keterangan' => $definition[4],
                ]);
            }
        }
    }
}
