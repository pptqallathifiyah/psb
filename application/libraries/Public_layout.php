<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Layout untuk SEMUA halaman publik.
 *
 * Pemakaian di controller mana pun:
 *
 *   $this->load->library('public_layout');
 *   $this->public_layout->render('folder/view_anda', [
 *       'judul_halaman'  => 'Judul Halaman',      // opsional
 *       'meta_deskripsi' => 'Deskripsi SEO',      // opsional
 *       'menu_aktif'     => 'blog',               // opsional
 *   ]);
 *
 * Otomatis memuat: layouts/header -> view Anda -> layouts/footer.
 */
class Public_layout
{
    protected $CI;
    protected $site = null;
    protected $setelan = [];

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->helper(['url', 'text', 'number', 'cookie', 'public']);
        $this->CI->load->model('public_model');
    }

    /** Data identitas situs yang sudah dirapikan (dipakai header & footer). */
    public function site()
    {
        if ($this->site !== null) {
            return $this->site;
        }

        $st = $this->CI->public_model->get_setelan();
        $this->setelan = $st;

        $val = function ($kunci, $default = '') use ($st) {
            return (isset($st[$kunci]) && trim((string) $st[$kunci]) !== '') ? trim((string) $st[$kunci]) : $default;
        };
        $file = function ($kunci) use ($st) {
            return (!empty($st[$kunci]) && file_exists(FCPATH . $st[$kunci])) ? base_url($st[$kunci]) : '';
        };

        $namaWebsite   = $val('nama_website', 'Sistem Penerimaan Santri Baru');
        $namaPesantren = $val('nama_pesantren', $namaWebsite);
        $noWa          = $val('no_wa');
        // Bentuk alamat publik dan alamat terstruktur dari sumber setelan yang sama.
        $barisAlamat = [];
        foreach (['alamat_jalan', 'rt', 'rw', 'desa', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos'] as $k) {
            $v = $val($k);
            if ($v !== '') $barisAlamat[] = $v;
        }
        $alamatLengkap = implode(', ', $barisAlamat);

        $this->site = [
            'nama_website'    => $namaWebsite,
            'nama_pesantren'  => $namaPesantren,
            'tagline'         => $val('tagline'),
            'deskripsi'       => $val('deskripsi_singkat'),
            'meta_deskripsi'  => $val('meta_deskripsi', $val('deskripsi_singkat', 'Informasi dan pendaftaran santri baru ' . $namaPesantren . ' secara online.')),
            'logo_url'        => $file('logo'),
            'favicon_url'     => $file('favicon'),
            'og_gambar_url'   => $file('og_gambar'),
            'hero_judul'      => $val('hero_judul'),
            'hero_subjudul'   => $val('hero_subjudul'),
            'tentang_judul'   => $val('tentang_judul', 'Tentang ' . $namaPesantren),
            'tentang_isi'     => $val('tentang_isi'),
            'wa'              => $noWa,
            'wa_num'          => nomor_wa($noWa),
            'email'           => $val('email'),
            'alamat'          => $alamatLengkap,
            'alamat_jalan'    => $val('alamat_jalan', $val('alamat')),
            'desa'            => $val('desa'),
            'kecamatan'       => $val('kecamatan'),
            'kabupaten'       => $val('kabupaten'),
            'provinsi'        => $val('provinsi'),
            'kode_pos'        => $val('kode_pos'),
        ];

        return $this->site;
    }

    /** URL penting. Ubah di sini jika rute aplikasi Anda berbeda. */
    public function urls()
    {
        return [
            'beranda' => base_url(),
            'login'   => site_url('login'),
            'daftar'  => site_url('register'),
        ];
    }

    public function render($view, $data = [])
    {
        $site = $this->site();

        $default = [
            'judul_halaman'  => '',
            'meta_deskripsi' => $site['meta_deskripsi'],
            'meta_gambar'    => $site['og_gambar_url'] !== '' ? $site['og_gambar_url'] : $site['logo_url'],
            'og_type'        => 'website',
            'canonical_url'  => current_url(),
            'menu_aktif'     => '',
            'extra_head'     => '',
            'extra_js'       => '',
        ];

        $data = array_merge($default, $data);
        if ($data['menu_aktif'] === 'beranda') {
            $data['canonical_url'] = base_url();
        }

        if ($data['meta_gambar'] === '' || $data['meta_gambar'] === null) {
            $data['meta_gambar'] = $default['meta_gambar'];
        }

        // Data bersama untuk header & footer
        $data['site']           = $site;
        $data['info']           = ['setelan' => $this->setelan];
        $data['url']            = $this->urls();
        $data['sosial_media']   = $this->CI->public_model->get_sosial_media();
        $data['tautan_aplikasi'] = $this->CI->public_model->get_tautan_aplikasi();

        // Tautan dokumentasi agen juga dapat ditemukan dari respons HTML.
        $this->CI->output->set_header('Link: <' . base_url('llms.txt') . '>; rel="alternate"; type="text/plain"');

        $this->CI->load->view('layouts/header', $data);
        $this->CI->load->view($view, $data);
        $this->CI->load->view('layouts/footer', $data);
    }
}
