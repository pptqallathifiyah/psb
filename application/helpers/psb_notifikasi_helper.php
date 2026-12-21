<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('psb_format_tanggal')) {
    function psb_format_tanggal($tanggal, $dengan_jam = null)
    {
        if (!$tanggal) {
            return '-';
        }

        $ts = is_numeric($tanggal)
            ? (int) $tanggal
            : strtotime((string) $tanggal);

        if (!$ts) {
            return '-';
        }

        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $jam = date('H:i', $ts);

        if ($dengan_jam === null) {
            $dengan_jam = ($jam !== '00:00');
        }

        $hasil = (int) date('j', $ts) . ' ' .
            $bulan[(int) date('n', $ts)] . ' ' .
            date('Y', $ts);

        if ($dengan_jam) {
            $hasil .= ', ' . $jam . ' WIB';
        }

        return $hasil;
    }
}

if (!function_exists('psb_format_rentang')) {
    function psb_format_rentang($mulai, $selesai)
    {
        $awal  = $mulai ? psb_format_tanggal($mulai) : '';
        $akhir = $selesai ? psb_format_tanggal($selesai) : '';

        if ($awal === '-') {
            $awal = '';
        }

        if ($akhir === '-') {
            $akhir = '';
        }

        if ($awal !== '' && $akhir !== '') {
            return $awal === $akhir ? $awal : $awal . ' s.d. ' . $akhir;
        }

        if ($awal !== '' || $akhir !== '') {
            return $awal !== '' ? $awal : $akhir;
        }

        return 'Akan diinformasikan melalui akun PSB';
    }
}

if (!function_exists('psb_format_rupiah')) {
    function psb_format_rupiah($nominal)
    {
        $nominal = (float) $nominal;

        return $nominal > 0
            ? 'Rp ' . number_format($nominal, 0, ',', '.')
            : 'Tidak dipungut biaya';
    }
}

if (!function_exists('psb_ikon_notifikasi')) {
    function psb_ikon_notifikasi($tipe)
    {
        $ikon = [
            'registrasi'   => 'icon-[ph--user-circle]',
            'pendaftaran'  => 'icon-[ph--envelope-simple]',
            'verifikasi'   => 'icon-[ph--file-magnifying-glass]',
            'seleksi'      => 'icon-[ph--clipboard-text]',
            'daftar_ulang' => 'icon-[ph--student]',
            'info'         => 'icon-[ph--bell]',
        ];

        return $ikon[(string) $tipe] ?? 'icon-[ph--bell]';
    }
}

if (!function_exists('psb_notif_escape')) {
    function psb_notif_escape($nilai)
    {
        return htmlspecialchars(
            (string) $nilai,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

if (!function_exists('psb_notif_teks')) {
    function psb_notif_teks($teks)
    {
        $html = psb_notif_escape($teks);
        $html = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $html);

        return nl2br($html, false);
    }
}

if (!function_exists('psb_notif_paragraf')) {
    function psb_notif_paragraf($teks)
    {
        return '<p>' . psb_notif_teks($teks) . '</p>';
    }
}

if (!function_exists('psb_notif_daftar')) {
    function psb_notif_daftar(array $data)
    {
        $html = '<ul>';

        foreach ($data as $label => $nilai) {
            $html .= '<li><strong>' .
                psb_notif_escape($label) .
                ':</strong> ' .
                psb_notif_teks($nilai) .
                '</li>';
        }

        return $html . '</ul>';
    }
}

if (!function_exists('psb_notif_buat_pesan')) {
    function psb_notif_buat_pesan(array $paragraf, array $informasi = [])
    {
        $html = '';

        foreach ($paragraf as $teks) {
            $teks = trim((string) $teks);

            if ($teks !== '') {
                $html .= psb_notif_paragraf($teks);
            }
        }

        if (!empty($informasi)) {
            $html .= psb_notif_daftar($informasi);
        }

        return $html;
    }
}

if (!function_exists('psb_notif_susun')) {
    function psb_notif_susun(
        $nama,
        array $intro,
        array $informasi = [],
        array $lanjutan = [],
        $catatan = ''
    ) {
        $catatan = trim((string) $catatan);
        // Identitas penerima dan sapaan ada di template email; isi hanya
        // memuat detail peristiwa agar tidak terulang di inbox.
        $html = psb_notif_buat_pesan($intro, $informasi);

        if ($catatan !== '') {
            $html .= '<p><strong>Catatan Panitia:</strong><br>' .
                psb_notif_teks($catatan) .
                '</p>';
        }

        $html .= psb_notif_buat_pesan($lanjutan);

        return $html;
    }
}

if (!function_exists('psb_kirim_notifikasi')) {
    function psb_kirim_notifikasi(
        $user_id,
        $judul,
        $pesan,
        $tipe = 'info',
        $url_tujuan = null
    ) {
        $CI =& get_instance();

        $user_id = (int) $user_id;
        $judul   = trim((string) $judul);

        $jenisJudul = trim(
            preg_replace(
                '/^PSB Al Lathifiyah(?: Marzuqi)?\s*-\s*/iu',
                '',
                $judul
            )
        );

        $pesan = trim((string) $pesan);
        $tipe  = trim((string) $tipe);

        if (
            $user_id <= 0 ||
            $jenisJudul === '' ||
            $pesan === '' ||
            $tipe === ''
        ) {
            return false;
        }

        $judul = 'PSB Al Lathifiyah Marzuqi - ' . $jenisJudul;

        if ($url_tujuan !== null) {
            $url_tujuan = trim((string) $url_tujuan);

            if ($url_tujuan === '') {
                $url_tujuan = null;
            }
        }

        $berhasilNotif = $CI->db->insert('notifikasi', [
            'user_id'     => $user_id,
            'judul'       => $judul,
            'pesan'       => $pesan,
            'url_tujuan'  => $url_tujuan,
            'tipe'        => $tipe,
            'dibaca_pada' => null,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        if (!$berhasilNotif) {
            log_message(
                'error',
                'PSB Notifikasi: gagal menyimpan notifikasi aplikasi untuk user_id ' . $user_id
            );

            return false;
        }

        $user = $CI->db
            ->select('email')
            ->where('id', $user_id)
            ->limit(1)
            ->get('users')
            ->row_array();

        if (
            !$user ||
            !filter_var($user['email'] ?? '', FILTER_VALIDATE_EMAIL)
        ) {
            log_message(
                'error',
                'PSB Email: alamat email pendaftar tidak ditemukan atau tidak valid. User ID: ' . $user_id
            );

            return false;
        }

        $berhasilAntrean = $CI->db->insert('notifikasi_email', [
            'user_id'      => $user_id,
            'email_tujuan' => trim($user['email']),
            'subjek'       => $judul,
            'pesan'        => $pesan,
            'status'       => 'pending',
            'percobaan'    => 0,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        if (!$berhasilAntrean) {
            log_message(
                'error',
                'PSB Email: gagal memasukkan email ke antrean. User ID: ' . $user_id
            );

            return false;
        }

        return true;
    }
}

if (!function_exists('psb_notif_keamanan_akun')) {
    /** Notifikasi keamanan untuk perubahan kontak atau kredensial akun. */
    function psb_notif_keamanan_akun(array $data)
    {
        $aksi = trim((string) ($data['aksi'] ?? 'perubahan keamanan akun'));
        $nama = trim((string) ($data['nama'] ?? ''));
        $pesan = psb_notif_susun(
            $nama,
            [
                'Kami mencatat **' . $aksi . '** pada akun PSB Anda.',
                'Jika Anda tidak melakukan perubahan ini, segera hubungi panitia PSB.',
            ],
            [
                'Waktu' => date('d-m-Y H:i'),
            ],
            [
                'Demi keamanan, jangan membagikan kata sandi atau kode akses kepada siapa pun.',
            ]
        );

        return psb_kirim_notifikasi(
            $data['user_id'] ?? 0,
            'PSB Al Lathifiyah - Pemberitahuan Keamanan Akun',
            $pesan,
            'keamanan',
            ($data['url_tujuan'] ?? null) ?: 'santri/profil#password'
        );
    }
}

if (!function_exists('psb_notif_registrasi')) {
    function psb_notif_registrasi(array $santri)
    {
        $pesan = psb_notif_susun(
            $santri['nama'] ?? $santri['nama_lengkap'] ?? '',
            [
                'Registrasi akun PSB PPTQ Al Lathifiyah Marzuqi telah **berhasil**.',
            ],
            [
                'NISN'            => trim((string) ($santri['nisn'] ?? '-')),
                'Jenjang Pilihan' => trim((string) ($santri['jenjang'] ?? '-')),
            ],
            [
                'Silakan **masuk ke akun PSB** untuk melengkapi data dan melanjutkan pendaftaran.',
            ]
        );

        return psb_kirim_notifikasi(
            $santri['user_id'] ?? 0,
            'PSB Al Lathifiyah - Registrasi Akun Berhasil',
            $pesan,
            'registrasi'
        );
    }
}

if (!function_exists('psb_notif_pendaftaran_terkirim')) {
    function psb_notif_pendaftaran_terkirim(array $santri)
    {
        $informasi = [
            'Nomor Pendaftaran' => trim((string) ($santri['no_pendaftaran'] ?? '-')),
            'Jenjang Pilihan'   => trim((string) ($santri['jenjang'] ?? '-')),
        ];

        if (!empty($santri['tahun_ajaran'])) {
            $informasi['Tahun Ajaran'] = trim((string) $santri['tahun_ajaran']);
        }

        if (!empty($santri['gelombang'])) {
            $informasi['Gelombang'] = trim((string) $santri['gelombang']);
        }

        $pesan = psb_notif_susun(
            $santri['nama'] ?? $santri['nama_lengkap'] ?? '',
            [
                'Alhamdulillah, formulir pendaftaran Anda **berhasil dikirim**.',
            ],
            $informasi,
            [
                'Pantau status dan tahapan pendaftaran secara berkala melalui akun PSB.',
            ]
        );

        return psb_kirim_notifikasi(
            $santri['user_id'] ?? 0,
            'PSB Al Lathifiyah - Pendaftaran Berhasil Dikirim',
            $pesan,
            'pendaftaran'
        );
    }
}

if (!function_exists('psb_notif_konfirmasi_penerimaan')) {
    function psb_notif_konfirmasi_penerimaan(array $data)
    {
        $pesan = psb_notif_susun(
            $data['nama'] ?? $data['nama_lengkap'] ?? '',
            [
                'Formulir pendaftaran Anda telah **diterima dan diverifikasi** oleh admin.',
            ],
            [
                'Nomor Pendaftaran' => trim((string) ($data['no_pendaftaran'] ?? '-')),
                'Jenjang Pilihan'   => trim((string) ($data['jenjang'] ?? '-')),
                'Status Verifikasi' => '**Terverifikasi**',
            ],
            [
                'Pendaftaran Anda selanjutnya akan memasuki tahap **seleksi administrasi**.',
                'Silakan memantau perkembangan proses seleksi melalui akun PSB.',
            ]
        );

        return psb_kirim_notifikasi(
            $data['user_id'] ?? 0,
            'PSB Al Lathifiyah - Formulir Telah Diterima',
            $pesan,
            'pendaftaran'
        );
    }
}

if (!function_exists('psb_notif_berkas_perlu_perbaikan')) {
    function psb_notif_berkas_perlu_perbaikan(array $data)
    {
        $pesan = psb_notif_susun(
            $data['nama'] ?? $data['nama_lengkap'] ?? '',
            ['Panitia meminta Anda memperbaiki berkas pendaftaran berikut.'],
            [
                'Nomor Pendaftaran' => trim((string) ($data['no_pendaftaran'] ?? '-')),
                'Nama Berkas' => trim((string) ($data['nama_berkas'] ?? 'Dokumen pendaftaran')),
                'Catatan Panitia' => trim((string) ($data['catatan'] ?? 'Silakan unggah ulang berkas yang sesuai.')),
            ],
            ['Buka akun PSB untuk memperbarui berkas tersebut.']
        );

        return psb_kirim_notifikasi(
            $data['user_id'] ?? 0,
            'PSB Al Lathifiyah Marzuqi - Perbaikan Berkas Diperlukan',
            $pesan,
            'verifikasi',
            'santri/pendaftaran'
        );
    }
}

if (!function_exists('psb_notif_hasil_administrasi')) {
    function psb_notif_hasil_administrasi(array $data)
    {
        $hasil  = trim((string) ($data['hasil'] ?? ''));
        $alasan = trim((string) ($data['alasan'] ?? ''));

        if (!in_array($hasil, ['lolos', 'tidak_lolos'], true)) {
            return false;
        }

        $informasi = [
            'Nomor Pendaftaran' => trim((string) ($data['no_pendaftaran'] ?? '-')),
            'Jenjang Pilihan'   => trim((string) ($data['jenjang'] ?? '-')),
        ];

        if ($hasil === 'lolos') {
            $judul = 'PSB Al Lathifiyah - Lolos Seleksi Administrasi';

            $informasi['Status'] = '**Lolos Seleksi Administrasi**';

            $intro = [
                'Selamat! Pendaftaran Anda dinyatakan **LOLOS seleksi administrasi**.',
            ];

            $lanjutan = [
                'Silakan mengikuti **tes seleksi** sesuai jadwal dan ketentuan yang telah ditetapkan. Informasi lebih lanjut dapat dipantau melalui akun PSB.',
                'Hasil seleksi administrasi belum merupakan keputusan akhir penerimaan. Pengumuman kelulusan akan disampaikan setelah seluruh tahapan seleksi selesai.',
            ];

            $catatan = '';
        } else {
            $judul = 'PSB Al Lathifiyah - Hasil Seleksi Administrasi';

            $informasi['Status'] = '**Belum Lolos Seleksi Administrasi**';

            $intro = [
                'Mohon maaf, berdasarkan pemeriksaan berkas, pendaftaran Anda dinyatakan **BELUM LOLOS seleksi administrasi**.',
            ];

            $lanjutan = [
                'Panitia mengucapkan terima kasih atas minat dan partisipasi Anda dalam proses penerimaan santri baru PPTQ Al Lathifiyah Marzuqi.',
            ];

            $catatan = $alasan;
        }

        $pesan = psb_notif_susun(
            $data['nama'] ?? $data['nama_lengkap'] ?? '',
            $intro,
            $informasi,
            $lanjutan,
            $catatan
        );

        return psb_kirim_notifikasi(
            $data['user_id'] ?? 0,
            $judul,
            $pesan,
            'seleksi'
        );
    }
}

if (!function_exists('psb_notif_hasil_tes')) {
    function psb_notif_hasil_tes(array $data)
    {
        $hasil     = trim((string) ($data['hasil'] ?? ''));
        $catatan   = trim((string) ($data['catatan'] ?? ''));
        $periodeId = (int) ($data['periode_id'] ?? 0);

        if (!in_array($hasil, ['lolos', 'tidak_lolos'], true)) {
            return false;
        }

        $informasi = [
            'Nomor Pendaftaran' => trim((string) ($data['no_pendaftaran'] ?? '-')),
            'Jenjang Pilihan'   => trim((string) ($data['jenjang'] ?? '-')),
        ];

        if ($hasil === 'lolos') {
            if ($periodeId <= 0) {
                return false;
            }

            $CI = &get_instance();
            $CI->load->database();

            $periode = $CI->db
                ->select('tanggal_mulai_daftar_ulang, tanggal_selesai_daftar_ulang, biaya_daftar_ulang')
                ->get_where('periode_pendaftaran', ['id' => $periodeId])
                ->row();

            if (!$periode) {
                return false;
            }

            $jadwal = psb_format_rentang(
                $periode->tanggal_mulai_daftar_ulang,
                $periode->tanggal_selesai_daftar_ulang
            );

            $informasi['Status'] = '**Lolos tes seleksi**';
            $informasi['Jadwal Daftar Ulang'] = $jadwal . ', pukul **08.00–16.00 WIB**';
            $informasi['Biaya Daftar Ulang'] = psb_format_rupiah(
                $periode->biaya_daftar_ulang
            );

            $judul = 'PSB Al Lathifiyah - Anda Lolos Tes Seleksi';

            $intro = [
                'Alhamdulillah, selamat! Anda dinyatakan **LOLOS tes seleksi**. Tahap berikutnya adalah menyelesaikan daftar ulang; status diterima sebagai santri baru ditetapkan setelah daftar ulang lengkap.',
            ];

            $lanjutan = [
                'Silakan melaksanakan **daftar ulang** dengan datang langsung ke pondok pesantren, membawa seluruh **berkas persyaratan fisik**, serta menyelesaikan administrasi pembayaran sesuai ketentuan.',
                'Daftar ulang wajib diselesaikan sesuai jadwal yang telah ditetapkan. Informasi lebih lanjut mengenai persyaratan dapat dilihat melalui akun PSB atau dikonfirmasi kepada panitia.',
            ];

            $catatan = '';
        } else {
            $judul = 'PSB Al Lathifiyah - Hasil Seleksi Tes';

            $informasi['Status'] = '**Belum Lolos Tes Seleksi**';

            $intro = [
                'Terima kasih telah mengikuti tes seleksi PSB PPTQ Al Lathifiyah Marzuqi.',
                'Mohon maaf, berdasarkan keputusan panitia, Anda dinyatakan **BELUM LOLOS tes seleksi**.',
            ];

            $lanjutan = [
                'Panitia mengucapkan terima kasih atas minat dan partisipasi Anda dalam proses penerimaan santri baru PPTQ Al Lathifiyah Marzuqi.',
            ];
        }

        $pesan = psb_notif_susun(
            $data['nama'] ?? $data['nama_lengkap'] ?? '',
            $intro,
            $informasi,
            $lanjutan,
            $hasil === 'tidak_lolos' ? $catatan : ''
        );

        return psb_kirim_notifikasi(
            $data['user_id'] ?? 0,
            $judul,
            $pesan,
            'seleksi'
        );
    }
}

if (!function_exists('psb_notif_daftar_ulang_lengkap')) {
    function psb_notif_daftar_ulang_lengkap(array $data)
    {
        $pesan = psb_notif_susun(
            $data['nama'] ?? $data['nama_lengkap'] ?? '',
            [
                'Seluruh dokumen daftar ulang Anda telah diperiksa dan dinyatakan **LENGKAP**.',
                'Dengan terpenuhinya seluruh persyaratan daftar ulang, Anda **RESMI DITERIMA** sebagai santri baru PPTQ Al Lathifiyah Marzuqi.',
            ],
            [
                'Nomor Pendaftaran' => trim((string) ($data['no_pendaftaran'] ?? '-')),
                'Jenjang Pilihan'   => trim((string) ($data['jenjang'] ?? '-')),
                'Status Penerimaan' => '**Diterima**',
                'Status Daftar Ulang' => '**Lengkap**',
            ],
            [
                'Selamat bergabung bersama keluarga besar PPTQ Al Lathifiyah Marzuqi.',
                'Informasi mengenai jadwal masuk dan kegiatan awal santri akan disampaikan melalui grup WhatsApp.',
                'Mohon untuk tetap bergabung dan memantau informasi resmi yang disampaikan melalui grup tersebut.',
            ]
        );

        return psb_kirim_notifikasi(
            $data['user_id'] ?? 0,
            'PSB Al Lathifiyah Marzuqi - Daftar Ulang Berhasil',
            $pesan,
            'daftar_ulang'
        );
    }
}
