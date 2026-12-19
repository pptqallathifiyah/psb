<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Query konten publik. Hanya kolom yang aman ditampilkan yang di-select
 * (tanpa catatan_admin, google_form_url, dibuat_oleh, dll).
 */
class Landing_model extends CI_Model
{
    private $kolom_periode = 'id, nama_periode, tahun_ajaran, gelombang, tanggal_mulai, tanggal_selesai,
        tanggal_mulai_seleksi_administrasi, tanggal_selesai_seleksi_administrasi,
        tanggal_mulai_daftar_ulang, tanggal_selesai_daftar_ulang,
        biaya_pendaftaran, biaya_daftar_ulang, status, deskripsi';

    /** Ambil status ringkas pendaftaran berdasarkan nomor yang cocok persis. */
    public function cari_status_pendaftaran($no_pendaftaran)
    {
        return $this->db->select([
                'p.no_pendaftaran', 'p.status_pendaftaran', 'p.hasil_administrasi', 'p.hasil_tes', 'p.status_akhir',
                'cs.nama_lengkap', 'cs.nisn', 'cs.jenjang',
                'a.alamat_jalan', 'a.rt', 'a.rw', 'a.desa_kelurahan', 'a.kecamatan',
                'a.kabupaten_kota', 'a.provinsi', 'a.kode_pos',
            ])
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id', 'left')
            ->join('alamat_santri a', 'a.pendaftaran_id = p.id', 'left')
            ->where('p.no_pendaftaran', strtoupper(trim((string) $no_pendaftaran)))
            ->limit(1)
            ->get()
            ->row();
    }

    /** Ringkasan pendaftaran terkirim seluruh periode untuk beranda publik. */
    public function get_ringkasan_persebaran_pendaftar()
    {
        $statusTerkirim = ['terkirim', 'diverifikasi', 'selesai'];
        $total = $this->db
            ->select("COUNT(*) AS jumlah, SUM(CASE WHEN status_akhir = 'diterima' THEN 1 ELSE 0 END) AS diterima", false)
            ->where_in('status_pendaftaran', $statusTerkirim)
            ->get('pendaftaran')
            ->row();

        $provinsi = $this->db
            ->select('TRIM(a.provinsi) AS nama_wilayah, COUNT(p.id) AS jumlah', false)
            ->from('pendaftaran p')
            ->join('alamat_santri a', 'a.pendaftaran_id = p.id', 'inner')
            ->where_in('p.status_pendaftaran', $statusTerkirim)
            ->where('a.provinsi IS NOT NULL', null, false)
            ->where("TRIM(a.provinsi) <> ''", null, false)
            ->group_by('TRIM(a.provinsi)', false)
            ->order_by('jumlah', 'DESC')
            ->order_by('nama_wilayah', 'ASC')
            ->limit(8)
            ->get()
            ->result();

        $kabupatenKota = $this->db
            ->select('TRIM(a.kabupaten_kota) AS nama_wilayah, TRIM(a.provinsi) AS provinsi, COUNT(p.id) AS jumlah', false)
            ->from('pendaftaran p')
            ->join('alamat_santri a', 'a.pendaftaran_id = p.id', 'inner')
            ->where_in('p.status_pendaftaran', $statusTerkirim)
            ->where('a.kabupaten_kota IS NOT NULL', null, false)
            ->where("TRIM(a.kabupaten_kota) <> ''", null, false)
            ->group_by(['TRIM(a.kabupaten_kota)', 'TRIM(a.provinsi)'], false)
            ->order_by('jumlah', 'DESC')
            ->order_by('nama_wilayah', 'ASC')
            ->limit(8)
            ->get()
            ->result();

        return [
            'jumlah' => (int) ($total->jumlah ?? 0),
            'diterima' => (int) ($total->diterima ?? 0),
            'provinsi' => $provinsi,
            'kabupaten_kota' => $kabupatenKota,
        ];
    }

    /* ===================== PERIODE & JADWAL ===================== */

    /** Periode yang sedang dibuka hari ini. */
    public function get_periode_aktif() 
    {
        $hari = date('Y-m-d');

        return $this->db->select($this->kolom_periode)
            ->where('tampilkan', 1)
            ->where('status', 'dibuka')
            ->where('tanggal_mulai <=', $hari)
            ->where('tanggal_selesai >=', $hari)
            ->order_by('tanggal_mulai', 'DESC')
            ->limit(1)
            ->get('periode_pendaftaran')->row();
    }

    /** Periode terdekat yang akan datang (belum mulai). */
    public function get_periode_berikutnya()
    {
        return $this->db->select($this->kolom_periode)
            ->where_in('status', ['belum_dibuka', 'dibuka'])
            ->where('tanggal_mulai >', date('Y-m-d'))
            ->order_by('tanggal_mulai', 'ASC')
            ->limit(1)
            ->get('periode_pendaftaran')->row();
    }

    /**
     * Mengambil satu periode yang dipilih admin untuk ditampilkan di halaman publik.
     */
    public function get_periode_tampil()
    {
        return $this->db
            ->where('tampilkan', 1)
            ->limit(1)
            ->get('periode_pendaftaran')
            ->row();
    }

    /** Jadwal tes (satu per periode). Link Google Form sengaja TIDAK diambil. */
    public function get_jadwal_seleksi($periode_id)
    {
        return $this->db->select('id, nama_seleksi, tanggal_mulai, tanggal_selesai, petunjuk, status')
            ->where('periode_id', (int) $periode_id)
            ->where('ditampilkan', 1)
            ->where_in('status', ['terjadwal', 'dibuka'])
            ->get('jadwal_seleksi')->row();
    }

    /* ===================== BERKAS ===================== */

    public function get_berkas_pendaftaran()
    {
        return $this->db->select('nama_berkas, deskripsi, wajib, format_diizinkan, ukuran_maks_mb')
            ->where('aktif', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id', 'ASC')
            ->get('jenis_berkas_pendaftaran')->result();
    }

    public function get_berkas_daftar_ulang()
    {
        return $this->db->select('nama_berkas, deskripsi, wajib')
            ->where('aktif', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id', 'ASC')
            ->get('jenis_berkas_daftar_ulang')->result();
    }

    /* ===================== PENGUMUMAN ===================== */

    /** Terbit, sudah waktunya tayang, dan belum kedaluwarsa. */
    private function scope_pengumuman()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('status', 'terbit');
        $this->db->where('audiens', 'publik');

        $this->db->group_start()
            ->where('diterbitkan_pada IS NULL', null, false)
            ->or_where('diterbitkan_pada <=', $now)
            ->group_end();

        $this->db->group_start()
            ->where('berakhir_pada IS NULL', null, false)
            ->or_where('berakhir_pada >=', $now)
            ->group_end();
    }

    public function get_pengumuman($limit = 4)
    {
        $this->scope_pengumuman();

        return $this->db->select('id, nomor_pengumuman, judul, slug, ringkasan, tanggal_pengumuman, prioritas, file_path')
            ->order_by('prioritas', 'DESC')
            ->order_by('tanggal_pengumuman', 'DESC')
            ->order_by('id', 'DESC')
            ->limit((int) $limit)
            ->get('pengumuman_psb')->result();
    }

    /** Semua pengumuman publik yang layak masuk sitemap dan indeks AI. */
    public function get_pengumuman_publik_untuk_indeks()
    {
        $this->scope_pengumuman();

        return $this->db->select('slug, tanggal_pengumuman')
            ->where('slug IS NOT NULL', null, false)
            ->where("TRIM(slug) <> ''", null, false)
            ->order_by('tanggal_pengumuman', 'DESC')
            ->get('pengumuman_psb')->result();
    }

    public function get_pengumuman_by_slug($slug)
    {
        $this->scope_pengumuman();

        return $this->db->select('id, nomor_pengumuman, judul, slug, ringkasan, isi, tanggal_pengumuman,
                prioritas, file_path, file_name, file_mime, file_size')
            ->where('slug', (string) $slug)
            ->limit(1)
            ->get('pengumuman_psb')->row();
    }

    public function get_pengumuman_lain($exclude_id, $limit = 5)
    {
        $this->scope_pengumuman();

        return $this->db->select('id, judul, slug, tanggal_pengumuman')
            ->where('id !=', (int) $exclude_id)
            ->order_by('prioritas', 'DESC')
            ->order_by('tanggal_pengumuman', 'DESC')
            ->limit((int) $limit)
            ->get('pengumuman_psb')->result();
    }

    /* ===================== BLOG ===================== */

    /**
     * Tulisan tampil jika status 'terbit' (waktu terbit kosong / sudah lewat),
     * atau status 'terjadwal' yang waktu terbitnya sudah lewat.
     */
    private function scope_blog()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->group_start()
            ->group_start()
                ->where('b.status', 'terbit')
                ->group_start()
                    ->where('b.diterbitkan_pada IS NULL', null, false)
                    ->or_where('b.diterbitkan_pada <=', $now)
                ->group_end()
            ->group_end()
            ->or_group_start()
                ->where('b.status', 'terjadwal')
                ->where('b.diterbitkan_pada <=', $now)
            ->group_end()
        ->group_end();
    }

    private function join_blog()
    {
        $this->db->from('blog_tulisan b')
            ->join('blog_kategori k', 'k.id = b.kategori_id', 'left')
            ->join('users u', 'u.id = b.penulis_id', 'left');
    }

    public function get_blog_terbaru($limit = 3)
    {
        $this->join_blog();
        $this->scope_blog();

        return $this->db->select('b.id, b.judul, b.slug, b.ringkasan, b.gambar_sampul, b.unggulan, b.views,
                b.diterbitkan_pada, b.created_at, k.nama AS kategori_nama, k.slug AS kategori_slug,
                u.nama_lengkap AS penulis_nama, SUBSTRING(b.isi, 1, 600) AS cuplikan', false)
            ->order_by('COALESCE(b.diterbitkan_pada, b.created_at)', 'DESC', false)
            ->limit((int) $limit)
            ->get()->result();
    }

    /** Semua artikel terbit beserta kategorinya untuk sitemap dan indeks AI. */
    public function get_blog_publik_untuk_indeks()
    {
        $this->join_blog();
        $this->scope_blog();

        return $this->db->select('b.slug, k.slug AS kategori_slug, COALESCE(b.diterbitkan_pada, b.created_at) AS tanggal_publikasi', false)
            ->where('b.slug IS NOT NULL', null, false)
            ->where("TRIM(b.slug) <> ''", null, false)
            ->where('k.slug IS NOT NULL', null, false)
            ->where("TRIM(k.slug) <> ''", null, false)
            ->order_by('COALESCE(b.diterbitkan_pada, b.created_at)', 'DESC', false)
            ->get()->result();
    }

    /** Kategori yang memiliki setidaknya satu artikel publik. */
    public function get_kategori_blog_publik_untuk_indeks()
    {
        $this->join_blog();
        $this->scope_blog();

        return $this->db->select('k.slug, MAX(COALESCE(b.diterbitkan_pada, b.created_at)) AS tanggal_publikasi', false)
            ->where('k.slug IS NOT NULL', null, false)
            ->where("TRIM(k.slug) <> ''", null, false)
            ->group_by('k.id, k.slug')
            ->order_by('tanggal_publikasi', 'DESC')
            ->get()->result();
    }

    public function get_blog_by_slug($slug, $kategori_slug = null)
    {
        $this->join_blog();
        $this->scope_blog();

        $this->db->select('
            b.id,
            b.kategori_id,
            b.judul,
            b.slug,
            b.ringkasan,
            b.isi,
            b.gambar_sampul,
            b.views,
            b.diterbitkan_pada,
            b.created_at,
            k.nama AS kategori_nama,
            k.slug AS kategori_slug,
            u.nama_lengkap AS penulis_nama
        ');

        $this->db->where('b.slug', (string) $slug);

        if ($kategori_slug !== null) {
            $this->db->where('k.slug', (string) $kategori_slug);
        }

        return $this->db
            ->limit(1)
            ->get()
            ->row();
    }

    public function get_kategori_blog_by_slug($slug)
    {
        return $this->db
            ->select('id, nama, slug')
            ->where('slug', (string) $slug)
            ->limit(1)
            ->get('blog_kategori')
            ->row();
    }

    public function get_blog_by_kategori($kategori_id, $limit = 12, $offset = 0)
    {
        $this->join_blog();
        $this->scope_blog();

        return $this->db->select('
                b.id,
                b.judul,
                b.slug,
                b.ringkasan,
                b.gambar_sampul,
                b.views,
                b.diterbitkan_pada,
                b.created_at,
                k.nama AS kategori_nama,
                k.slug AS kategori_slug,
                u.nama_lengkap AS penulis_nama
            ')
            ->where('b.kategori_id', (int) $kategori_id)
            ->order_by('COALESCE(b.diterbitkan_pada, b.created_at)', 'DESC', false)
            ->limit((int) $limit, (int) $offset)
            ->get()
            ->result();
    }

    public function get_blog_tags($tulisan_id)
    {
        return $this->db->select('t.nama, t.slug')
            ->from('blog_tulisan_tag tt')
            ->join('blog_tag t', 't.id = tt.blog_tag_id')
            ->where('tt.blog_tulisan_id', (int) $tulisan_id)
            ->order_by('t.nama', 'ASC')
            ->get()->result();
    }

    public function get_blog_lain($exclude_id, $limit = 5, $kategori_id = null)
    {
        $this->join_blog();
        $this->scope_blog();

        $this->db->select('
            b.id,
            b.judul,
            b.slug,
            b.gambar_sampul,
            b.diterbitkan_pada,
            b.created_at,
            k.nama AS kategori_nama,
            k.slug AS kategori_slug
        ');

        $this->db->where('b.id !=', (int) $exclude_id);

        // Prioritaskan artikel dari kategori yang sama.
        if (!empty($kategori_id)) {
            $this->db->order_by(
                'CASE WHEN b.kategori_id = ' . (int) $kategori_id . ' THEN 0 ELSE 1 END',
                'ASC',
                false
            );
        }

        // Urutkan berdasarkan tanggal publikasi terbaru.
        $this->db->order_by(
            'COALESCE(b.diterbitkan_pada, b.created_at)',
            'DESC',
            false
        );

        $this->db->limit((int) $limit);

        return $this->db->get()->result();
    }

    public function tambah_views($tulisan_id)
    {
        $this->db->set('views', 'views + 1', false)
            ->where('id', (int) $tulisan_id)
            ->update('blog_tulisan');
    }
}
