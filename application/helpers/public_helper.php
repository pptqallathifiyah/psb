<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper untuk halaman publik (landing, pengumuman, blog, dst).
 */

if (!function_exists('tgl_indo')) {
    /**
     * Format tanggal Indonesia.
     * Contoh: 5 Januari 2026 | 5 Jan 2026 (pendek) | Senin, 5 Januari 2026 (dengan hari)
     */
    function tgl_indo($tanggal, $pendek = false, $dengan_hari = false)
    {
        $ts = !empty($tanggal) ? strtotime($tanggal) : false;
        if (!$ts) {
            return '-';
        }

        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
                  'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        $nama = $bulan[(int) date('n', $ts)];
        if ($pendek) {
            $nama = mb_substr($nama, 0, 3);
        }

        $out = date('j', $ts) . ' ' . $nama . ' ' . date('Y', $ts);
        if ($dengan_hari) {
            $out = $hari[(int) date('w', $ts)] . ', ' . $out;
        }
        return $out;
    }
}

if (!function_exists('jam_indo')) {
    function jam_indo($waktu)
    {
        $ts = !empty($waktu) ? strtotime($waktu) : false;
        return $ts ? date('H:i', $ts) . ' WIB' : '';
    }
}

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (!function_exists('sisa_hari')) {
    /** Selisih hari kalender dari hari ini sampai $tanggal (minimal 0). */
    function sisa_hari($tanggal)
    {
        $tz = new DateTimeZone('Asia/Jakarta');

        $tanggal = substr((string) $tanggal, 0, 10);
        if ($tanggal === '') {
            return 0;
        }

        try {
            $hariIni = new DateTime('today', $tz);
            $target  = new DateTime($tanggal, $tz);
        } catch (Exception $e) {
            return 0;
        }

        $selisih = $hariIni->diff($target);

        return $selisih->invert ? 0 : (int) $selisih->days;
    }
}

if (!function_exists('url_media')) {
    /** Path relatif -> base_url(); URL penuh dibiarkan; kosong -> ''. */
    function url_media($path)
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        return base_url(ltrim($path, '/'));
    }
}

if (!function_exists('url_aman')) {
    /** Hanya meloloskan http/https/mailto/tel (mencegah javascript: dari data DB). */
    function url_aman($url)
    {
        $url = trim((string) $url);
        return preg_match('#^(https?://|mailto:|tel:)#i', $url) ? $url : '';
    }
}

if (!function_exists('nomor_wa')) {
    /** 0812xxx / +62812xxx / 62812xxx -> 62812xxx */
    function nomor_wa($nomor)
    {
        $d = preg_replace('/\D+/', '', (string) $nomor);
        if ($d === '') {
            return '';
        }
        if (strpos($d, '0') === 0) {
            $d = '62' . substr($d, 1);
        }
        return $d;
    }
}

if (!function_exists('bulan_indo')) {
    function bulan_indo() {

    }
}