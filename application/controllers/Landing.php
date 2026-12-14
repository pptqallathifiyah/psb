<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('public_layout');
        $this->load->model('landing_model');
    }

    /** Halaman utama / landing page. */
    public function index()
    { 
        $periode = $this->landing_model->get_periode_tampil();
        $status_periode = $this->status_periode($periode);

        $this->public_layout->render('landing/index', [
            'menu_aktif'          => 'beranda',
            'periode'             => $periode,
            'status_periode'      => $status_periode,
            'berkas_pendaftaran'  => $this->landing_model->get_berkas_pendaftaran(),
            'daftar_pengumuman'   => $this->landing_model->get_pengumuman(4),
            'daftar_blog'         => $this->landing_model->get_blog_terbaru(3),
            'ringkasan_persebaran' => $this->landing_model->get_ringkasan_persebaran_pendaftar(),
        ]);
    }

    private function status_periode($periode)
    {
        if (!$periode || $periode->status === 'ditutup') return 'tutup';
        if ($periode->status === 'belum_dibuka') return 'segera';
        if ($periode->status !== 'dibuka') return 'tutup';
        if (date('Y-m-d') < $periode->tanggal_mulai) return 'segera';
        if (date('Y-m-d') > $periode->tanggal_selesai) return 'tutup';
        return 'dibuka';
    }

    public function alur()
    {
        $this->public_layout->render('landing/alur', [
            'judul_halaman' => 'Alur Pendaftaran',
            'meta_deskripsi' => 'Panduan lengkap tahapan pendaftaran santri baru dari pembuatan akun sampai daftar ulang.',
            'menu_aktif' => 'alur',
        ]);
    }

    public function persyaratan()
    {
        $this->public_layout->render('landing/persyaratan', [
            'judul_halaman' => 'Persyaratan Pendaftaran',
            'meta_deskripsi' => 'Daftar data dan dokumen yang perlu disiapkan untuk pendaftaran dan daftar ulang santri baru.',
            'menu_aktif' => 'persyaratan',
            'berkas_pendaftaran' => $this->landing_model->get_berkas_pendaftaran(),
            'berkas_daftar_ulang' => $this->landing_model->get_berkas_daftar_ulang(),
        ]);
    }

    public function jadwal()
    {
        $periode = $this->landing_model->get_periode_tampil();
        $this->public_layout->render('landing/jadwal', [
            'judul_halaman' => 'Jadwal Pendaftaran',
            'meta_deskripsi' => 'Jadwal resmi pendaftaran, seleksi administrasi, tes seleksi, dan daftar ulang.',
            'menu_aktif' => 'jadwal',
            'periode' => $periode,
            'status_periode' => $this->status_periode($periode),
            'jadwal' => $periode ? $this->landing_model->get_jadwal_seleksi($periode->id) : null,
        ]);
    }

    public function daftar_pengumuman()
    {
        $this->public_layout->render('landing/pengumuman', [
            'judul_halaman' => 'Pengumuman',
            'meta_deskripsi' => 'Pengumuman resmi penerimaan santri baru.',
            'menu_aktif' => 'pengumuman',
            'daftar_pengumuman' => $this->landing_model->get_pengumuman(100),
        ]);
    }

    public function daftar_blog()
    {
        $this->public_layout->render('landing/blog', [
            'judul_halaman' => 'Berita dan Artikel',
            'meta_deskripsi' => 'Berita, artikel, dan kabar terbaru dari pesantren.',
            'menu_aktif' => 'blog',
            'daftar_blog' => $this->landing_model->get_blog_terbaru(24),
        ]);
    }

    public function kontak()
    {
        $this->public_layout->render('landing/kontak', [
            'judul_halaman' => 'Kontak Panitia',
            'meta_deskripsi' => 'Informasi kontak panitia penerimaan santri baru.',
            'menu_aktif' => 'kontak',
        ]);
    }

    /** Halaman publik untuk mencari status berdasarkan nomor pendaftaran. */
    public function cek_status()
    {
        $nomorMasuk = $this->input->get('no_pendaftaran', TRUE);
        $sudahMencari = $nomorMasuk !== NULL;
        $noPendaftaran = strtoupper(trim((string) $nomorMasuk));
        $hasil = null;
        $pesan = null;

        if ($sudahMencari && $noPendaftaran === '') {
            $pesan = 'Masukkan nomor pendaftaran untuk melihat statusnya.';
        } elseif ($noPendaftaran !== '' && !preg_match('/^[A-Z0-9-]{3,50}$/', $noPendaftaran)) {
            $pesan = 'Periksa kembali nomor pendaftaran. Gunakan huruf, angka, dan tanda hubung.';
        } elseif ($noPendaftaran !== '') {
            $hasil = $this->landing_model->cari_status_pendaftaran($noPendaftaran);
            if (!$hasil) {
                $pesan = 'Nomor pendaftaran tidak ditemukan. Pastikan nomor yang dimasukkan sudah benar.';
            }
        }

        $this->public_layout->render('landing/cek_status', [
            'judul_halaman' => 'Cek Status Pendaftaran',
            'meta_deskripsi' => 'Cari ringkasan status pendaftaran santri baru menggunakan nomor pendaftaran.',
            'menu_aktif' => 'cek-status',
            'no_pendaftaran_query' => $noPendaftaran,
            'hasil_pencarian_pendaftaran' => $hasil,
            'pesan_pencarian_pendaftaran' => $pesan,
            'sudah_mencari_pendaftaran' => $sudahMencari,
        ]);
    }

    /** Detail pengumuman: /pengumuman/{slug} */
    public function pengumuman($slug = '')
    {
        $item = $this->landing_model->get_pengumuman_by_slug($slug);
        if (!$item) {
            show_404();
        }

        $ringkas = !empty($item->ringkasan)
            ? $item->ringkasan
            : character_limiter(strip_tags($item->isi), 155);

        $this->public_layout->render('landing/pengumuman_detail', [
            'judul_halaman'  => $item->judul,
            'meta_deskripsi' => $ringkas,
            'og_type'        => 'article',
            'menu_aktif'     => 'pengumuman',
            'item'           => $item,
            'lain'           => $this->landing_model->get_pengumuman_lain($item->id, 5),
        ]);
    }

    /**
     * Daftar artikel berdasarkan kategori:
     * /blog/kategori/{slug}
     */
    public function kategori($slug = '')
    {
        $kategori = $this->landing_model->get_kategori_blog_by_slug($slug);

        if (!$kategori) {
            show_404();
        }

        $artikel = $this->landing_model->get_blog_by_kategori(
            $kategori->id,
            12
        );

        $this->public_layout->render('landing/blog_kategori', [
            'judul_halaman'  => 'Kategori ' . $kategori->nama,
            'meta_deskripsi' => 'Kumpulan artikel kategori ' . $kategori->nama . ' dari PPTQ Al Lathifiyyah.',
            'menu_aktif'     => 'blog',
            'kategori'       => $kategori,
            'artikel'        => $artikel,
        ]);
    }

    /** Detail tulisan blog: /blog/{kategori}/{slug} */
    public function blog($kategori_slug = '', $slug = '')
    {
        $tulisan = $this->landing_model->get_blog_by_slug(
            $slug,
            $kategori_slug
        );

        if (!$tulisan) {
            show_404();
        }

        // Hitung views maksimal sekali per pengunjung per 6 jam.
        $kunci = 'bv_' . $tulisan->id;

        if (!$this->input->cookie($kunci)) {
            $this->landing_model->tambah_views($tulisan->id);

            $this->input->set_cookie([
                'name'   => $kunci,
                'value'  => '1',
                'expire' => 21600
            ]);
        }

        $ringkas = !empty($tulisan->ringkasan)
            ? $tulisan->ringkasan
            : character_limiter(strip_tags($tulisan->isi), 155);

        $this->public_layout->render('landing/blog_detail', [
            'judul_halaman'  => $tulisan->judul,
            'meta_deskripsi' => $ringkas,
            'meta_gambar'    => !empty($tulisan->gambar_sampul)
                ? url_media($tulisan->gambar_sampul)
                : null,
            'og_type'        => 'article',
            'menu_aktif'     => 'blog',
            'tulisan'        => $tulisan,
            'tags'           => $this->landing_model->get_blog_tags($tulisan->id),
            'lain'           => $this->landing_model->get_blog_lain(
                $tulisan->id,
                5,
                $tulisan->kategori_id
            ),
        ]);
    }

    /**
     * Redirect URL artikel lama ke URL baru.
     * /blog/{slug} -> /blog/{kategori}/{slug}
     */
    public function blog_lama($slug = '')
    {
        $tulisan = $this->landing_model->get_blog_by_slug($slug);

        if (!$tulisan || empty($tulisan->kategori_slug)) {
            show_404();
        }

        redirect(
            'blog/' . rawurlencode($tulisan->kategori_slug) . '/' .
            rawurlencode($tulisan->slug),
            'location',
            301
        );
    }
}
