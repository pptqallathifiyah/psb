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

        // Berikan representasi Markdown ringan untuk klien yang meminta format tersebut.
        $accept = strtolower((string) $this->input->get_request_header('Accept'));
        if (strpos($accept, 'text/markdown') !== false) {
            $site = $this->public_layout->site();
            $markdown = '# ' . $site['nama_website'] . "\n\n"
                . '> Portal resmi Penerimaan Santri Baru ' . $site['nama_pesantren'] . ".\n\n"
                . ($site['meta_deskripsi'] !== '' ? $site['meta_deskripsi'] . "\n\n" : '')
                . "## Informasi pendaftaran\n\n";
            if ($periode) {
                $markdown .= '- Tahun ajaran: ' . $periode->tahun_ajaran . "\n"
                    . '- Periode: ' . $periode->nama_periode . "\n"
                    . '- Status: ' . $status_periode . "\n"
                    . '- Tanggal pendaftaran: ' . $periode->tanggal_mulai . ' sampai ' . $periode->tanggal_selesai . "\n\n";
            } else {
                $markdown .= "Informasi periode pendaftaran belum tersedia.\n\n";
            }
            $markdown .= "## Halaman resmi\n\n"
                . '- [Alur pendaftaran](' . site_url('alur') . ")\n"
                . '- [Persyaratan](' . site_url('persyaratan') . ")\n"
                . '- [Jadwal](' . site_url('jadwal') . ")\n"
                . '- [Pengumuman](' . site_url('pengumuman') . ")\n"
                . '- [Berita dan artikel](' . site_url('blog') . ")\n"
                . '- [Kontak](' . site_url('kontak') . ")\n"
                . '- [Kebijakan privasi](' . site_url('kebijakan-privasi') . ")\n"
                . '- [Syarat dan ketentuan](' . site_url('syarat-ketentuan') . ")\n\n";
            if ($site['email'] !== '') $markdown .= 'Email: [' . $site['email'] . '](mailto:' . $site['email'] . ")\n\n";
            if ($site['wa'] !== '') $markdown .= 'WhatsApp: ' . $site['wa'] . "\n\n";
            $this->output->set_content_type('text/markdown', 'UTF-8')
                ->set_header('Link: <' . base_url('llms.txt') . '>; rel="alternate"; type="text/plain"')
                ->set_header('Vary: Accept')
                ->set_output($markdown);
            return;
        }
        $this->output->set_header('Vary: Accept');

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

    public function tentang()
    {
        $site = $this->public_layout->site();
        $isi = trim((string) $site['tentang_isi']);
        $paragraf = $isi !== ''
            ? preg_split('/\R\s*\R/', $isi)
            : [
                'Portal ini memuat informasi resmi Penerimaan Santri Baru ' . $site['nama_pesantren'] . '.',
                'Informasi tentang program, kegiatan, dan identitas lembaga mengikuti data yang disediakan oleh pengelola pesantren. Silakan hubungi kanal resmi pada halaman kontak untuk keterangan lebih lanjut.',
            ];

        $this->public_layout->render('landing/informasi_statis', [
            'judul_halaman' => 'Tentang ' . $site['nama_pesantren'],
            'meta_deskripsi' => 'Informasi tentang ' . $site['nama_pesantren'] . ' dan portal Penerimaan Santri Baru.',
            'menu_aktif' => 'tentang',
            'subjudul_halaman' => 'Informasi resmi pesantren dan portal penerimaan santri baru.',
            'paragraf_halaman' => $paragraf,
        ]);
    }

    public function kebijakan_privasi()
    {
        $site = $this->public_layout->site();
        $this->public_layout->render('landing/informasi_statis', [
            'judul_halaman' => 'Kebijakan Privasi',
            'meta_deskripsi' => 'Informasi mengenai penggunaan data pada portal PSB ' . $site['nama_pesantren'] . '.',
            'menu_aktif' => 'kebijakan-privasi',
            'subjudul_halaman' => 'Ringkasan pengelolaan informasi dalam proses penerimaan santri baru.',
            'paragraf_halaman' => [
                'Portal PSB dapat meminta data identitas dan kontak calon santri, biodata, informasi keluarga, alamat, sekolah asal, serta dokumen yang diperlukan dalam proses pendaftaran.',
                'Informasi tersebut digunakan untuk pengelolaan akun dan formulir, pemeriksaan administrasi, proses seleksi, komunikasi keputusan, dan daftar ulang sesuai tahapan PSB.',
                'Data pribadi dan dokumen pendaftar bukan konten publik untuk mesin pencari. Halaman pencarian status pendaftaran tidak dimasukkan ke sitemap atau indeks publik.',
                'Jaga kerahasiaan username dan kata sandi. Untuk pertanyaan mengenai data pendaftaran, hubungi panitia melalui kanal pada halaman kontak.',
            ],
        ]);
    }

    public function syarat_ketentuan()
    {
        $site = $this->public_layout->site();
        $this->public_layout->render('landing/informasi_statis', [
            'judul_halaman' => 'Syarat dan Ketentuan',
            'meta_deskripsi' => 'Ketentuan penggunaan portal PSB ' . $site['nama_pesantren'] . '.',
            'menu_aktif' => 'syarat-ketentuan',
            'subjudul_halaman' => 'Panduan penggunaan portal Penerimaan Santri Baru.',
            'paragraf_halaman' => [
                'Gunakan portal ini untuk memperoleh informasi PSB, membuat akun pendaftar, mengisi formulir, mengirim dokumen, dan memantau proses pendaftaran.',
                'Pendaftar bertanggung jawab memastikan data yang dimasukkan benar dan dokumen yang diunggah sesuai persyaratan. Periksa kembali formulir sebelum mengirimkannya.',
                'Jadwal, persyaratan, dan pengumuman resmi dapat diperbarui oleh panitia. Informasi yang berlaku adalah informasi terbaru yang ditampilkan pada portal ini.',
                'Akses akun bersifat pribadi. Jangan membagikan username, kata sandi, atau kode verifikasi kepada orang lain.',
                'Jika menemukan kendala atau memerlukan penjelasan, hubungi panitia melalui kanal resmi pada halaman kontak.',
            ],
        ]);
    }

    /** Halaman publik untuk mencari status berdasarkan nomor pendaftaran. */
    public function cek_status()
    {
        $this->output->set_header('X-Robots-Tag: noindex, nofollow, noarchive');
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
