<?php defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('psb_judul_kirim')) {
    function psb_judul_kirim()
    {
        return 'PSB Al Lathifiyah - Kirim Pendaftaran';
    }
}

if (!function_exists('psb_isi_kirim')) {
    /** Isi surat konfirmasi (teks biasa), dipakai email dan notifikasi akun. */
    function psb_isi_kirim($tahun_ajaran, $gelombang)
    {
        $tahun = mb_strtoupper(trim((string) $tahun_ajaran), 'UTF-8');
        $gel   = mb_strtoupper(trim((string) $gelombang), 'UTF-8');

        return 'Terima kasih telah mendaftarkan diri pada "PENERIMAAN SANTRI BARU PONDOK PESANTREN TAHFIDZUL QUR\'AN AL LATHIFIYAH MARZUQI '
            . 'TAHUN AJARAN ' . $tahun . ' - GELOMBANG ' . $gel . '". '
            . 'Berkas pendaftaran Anda telah kami terima. '
            . 'Pengumuman hasil seleksi akan disampaikan melalui notifikasi pada akun website dan email yang didaftarkan, '
            . 'mohon dicek secara berkala.';
    }
}


if (!function_exists('psb_isi_html')) {
    function psb_isi_html($teks)
    {
        $teks = trim((string) $teks);

        if ($teks === '') {
            return '';
        }

        $mengandung_html = preg_match(
            '/<(p|br|ul|ol|li|strong|b|em|i)\b[^>]*>/i',
            $teks
        );

        if (!$mengandung_html) {
            $aman = html_escape($teks);

            $aman = preg_replace(
                '/&quot;(.+?)&quot;/s',
                '&quot;<strong>$1</strong>&quot;',
                $aman,
                1
            );

            return '<p>' . nl2br($aman, false) . '</p>';
        }

        $aman = strip_tags(
            $teks,
            '<p><br><ul><ol><li><strong><b><em><i>'
        );

        $aman = preg_replace_callback(
            '/<(\/?)(p|br|ul|ol|li|strong|b|em|i)\b[^>]*>/i',
            function ($cocok) {
                $tag = strtolower($cocok[2]);

                if ($tag === 'br') {
                    return '<br>';
                }

                return $cocok[1] === '/'
                    ? '</' . $tag . '>'
                    : '<' . $tag . '>';
            },
            $aman
        );

        return $aman;
    }
}

if (!function_exists('psb_tanggal_indonesia')) {
    function psb_tanggal_indonesia($ts)
    {
        $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $hari[(int) date('w', $ts)] . ', ' . date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}