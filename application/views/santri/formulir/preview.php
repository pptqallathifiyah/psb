<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pratinjau formulir pendaftaran santri.
 * Tampilan mengikuti formulir PDF (KOP, nomor & periode, bagian A-G, pernyataan,
 * tanda tangan, catatan kaki), tetapi MENAMPILKAN SELURUH DATA.
 * Kerangka halaman (hero, kartu, notice, tombol) diselaraskan dengan dashboard santri.
 *
 * Variabel dari controller:
 *   $calon, $pendaftaran, $biodata, $alamat, $orang_tua, $sekolah_asal,
 *   $berkas, $boleh_cetak
 *   $identitas_pondok (opsional, object: nama_pesantren, alamat_jalan, rt, rw, desa,
 *                      kecamatan, kabupaten, provinsi, kode_pos, telepon, email)
 */

/* =====================================================================
 * HELPER
 * ===================================================================== */

// Ambil nilai dari array ATAU object.
$val = function ($source, $key, $fallback = '—') {
    if (is_array($source)) {
        $v = isset($source[$key]) ? $source[$key] : null;
    } elseif (is_object($source)) {
        $v = isset($source->$key) ? $source->$key : null;
    } else {
        $v = null;
    }
    if ($v === null || is_array($v) || is_object($v) || trim((string) $v) === '') {
        return $fallback;
    }
    return trim((string) $v);
};

$namaBulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
$namaBulanPendek = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$namaHari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

$tanggalHariIni = $namaHari[(int) date('w')] . ', ' . date('d') . ' ' . $namaBulanPendek[(int) date('n') - 1] . ' ' . date('Y');

$tglIndo = function ($value) use ($namaBulan) {
    if (empty($value) || $value === '—') { return '—'; }
    $ts = strtotime($value);
    if (!$ts) { return (string) $value; }
    return date('d', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
};

$cleanKab = function ($value) {
    return trim(preg_replace('/\bKABUPATEN\s+/i', '', (string) $value));
};

$human = function ($value) {
    $map = [
        'hidup'           => 'Hidup',
        'wafat'           => 'Wafat',
        'tidak_diketahui' => 'Tidak diketahui',
        'L'               => 'Laki-laki',
        'P'               => 'Perempuan',
        'sama_ayah'       => 'Sama dengan ayah kandung',
        'sama_ibu'        => 'Sama dengan ibu kandung',
        'lainnya'         => 'Wali lainnya',
    ];
    if (isset($map[$value])) { return $map[$value]; }
    return ucfirst(str_replace('_', ' ', (string) $value));
};

$rupiah = function ($value) {
    if ($value === '' || $value === null || $value === '—') { return '—'; }
    return is_numeric($value) ? 'Rp' . number_format((float) $value, 0, ',', '.') : $value;
};

// Format nilai sesuai jenis kolom.
$fmt = function ($key, $value) use ($tglIndo, $rupiah, $human, $cleanKab) {
    if ($value === null || trim((string) $value) === '') { return '—'; }
    $value = trim((string) $value);

    if (strpos($key, 'tanggal_') === 0)    { return $tglIndo($value); }
    if (strpos($key, 'penghasilan') === 0) { return $rupiah($value); }
    if (strpos($key, 'kabupaten') === 0)   { return $cleanKab($value); }
    if ($key === 'nama_sekolah')           { return strtoupper($value); }
    if (in_array($key, ['jenis_kelamin', 'status_ayah', 'status_ibu', 'status_wali', 'hubungan_wali', 'kebutuhan_khusus'], true)) {
        return $human($value);
    }
    if (strpos($key, 'nama_') === 0 || $key === 'alamat_jalan' || $key === 'alamat_wali') {
        return ucwords(strtolower($value));
    }
    return $value;
};

// Kumpulkan daftar [label, nilai] dari sumber data.
$kumpul = function ($data, array $items) use ($val, $fmt) {
    $out = [];
    foreach ($items as $label => $key) {
        $out[] = [$label, $fmt($key, $val($data, $key, ''))];
    }
    return $out;
};

// Cetak daftar [label, nilai] sebagai baris tabel data.
$baris = function (array $list) {
    foreach ($list as [$label, $nilai]) {
        $kosong = ($nilai === '—' || $nilai === '' || $nilai === null);
        echo '<div class="grid grid-cols-5 gap-3 border-b border-slate-100 py-2 text-sm last:border-b-0">'
            . '<dt class="col-span-2 text-slate-500">' . html_escape($label) . '</dt>'
            . '<dd class="col-span-3 break-words ' . ($kosong ? 'text-slate-400' : 'font-semibold text-slate-800') . '">'
            . html_escape($kosong ? '—' : $nilai) . '</dd></div>';
    }
};

/* Kepala kartu (judul + deskripsi + ikon), sama dengan dashboard */
$kepala = function ($judul, $desc, $icon = null, $iconCls = '') {
    $ikon = $icon
        ? '<span class="flex size-10 shrink-0 items-center justify-center rounded-xl ' . $iconCls . '"><span class="icon-[' . $icon . '] text-xl"></span></span>'
        : '';
    return '<div class="flex items-start gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">' . $ikon
        . '<div class="min-w-0"><h2 class="text-base font-bold text-slate-900">' . $judul
        . '</h2><p class="mt-0.5 text-sm text-slate-500">' . $desc . '</p></div></div>';
};

/* Panel informasi (gaya "Langkah berikutnya" di dashboard) */
$panel = function ($tone, $icon, $judul, $teks, $role = 'note') {
    $nada = [
        'amber' => ['border-amber-200 bg-amber-50', 'bg-amber-100 text-amber-700', 'text-amber-900', 'text-amber-800'],
        'sky'   => ['border-sky-200 bg-sky-50',     'bg-sky-100 text-sky-700',     'text-sky-900',   'text-sky-800'],
    ][$tone];

    return '<section role="' . $role . '" class="flex items-start gap-3 rounded-2xl border p-4 shadow-sm sm:items-center sm:gap-4 sm:p-5 ' . $nada[0] . '">'
        . '<span class="flex size-11 shrink-0 items-center justify-center rounded-xl ' . $nada[1] . '">'
        . '<span class="icon-[' . $icon . '] text-2xl" aria-hidden="true"></span></span>'
        . '<div class="min-w-0 flex-1"><h2 class="text-base font-bold ' . $nada[2] . '">' . $judul . '</h2>'
        . '<p class="mt-0.5 text-sm leading-6 ' . $nada[3] . '">' . $teks . '</p></div></section>';
};

/* =====================================================================
 * LABEL STATUS
 * ===================================================================== */

$badge = [
    'hijau'  => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
    'merah'  => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
    'kuning' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
    'biru'   => 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200',
    'abu'    => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
    'ungu'   => 'bg-violet-50 text-violet-700 ring-1 ring-inset ring-violet-200',
];

$statusLabel = [
    'draft'        => ['Draft',        $badge['abu']],
    'terkirim'     => ['Terkirim',     $badge['kuning']],
    'diverifikasi' => ['Diverifikasi', $badge['biru']],
    'selesai'      => ['Selesai',      $badge['hijau']],
    'dibatalkan'   => ['Dibatalkan',   $badge['merah']],
];

$statusAkhirLabel = [
    'proses'         => ['Dalam Proses',   $badge['ungu']],
    'diterima'       => [((($pendaftaran->status_pendaftaran ?? '') === 'selesai') ? 'Diterima · daftar ulang selesai' : 'Lolos tes · lanjut daftar ulang'), $badge['hijau']],
    'tidak_diterima' => ['Tidak Diterima', $badge['merah']],
    'dibatalkan'     => ['Dibatalkan',     $badge['merah']],
];

$stPendaftaran = $pendaftaran->status_pendaftaran ?? '';
$stAkhir       = $pendaftaran->status_akhir ?? '';
[$labelPendaftaran, $kelasPendaftaran] = $statusLabel[$stPendaftaran] ?? [($stPendaftaran !== '' ? $human($stPendaftaran) : '—'), $badge['abu']];
[$labelAkhir, $kelasAkhir]             = $statusAkhirLabel[$stAkhir] ?? [($stAkhir !== '' ? $human($stAkhir) : '—'), $badge['abu']];

// Badge verifikasi berkas.
$badgeVerifikasi = function ($status) use ($badge) {
    $s = strtolower((string) $status);
    if ($s === '')                                                   { return $badge['abu']; }
    if (strpos($s, 'tidak') !== false || strpos($s, 'tolak') !== false) { return $badge['merah']; }
    if (strpos($s, 'valid') !== false || strpos($s, 'verifikasi') !== false && strpos($s, 'belum') === false) { return $badge['hijau']; }
    if (strpos($s, 'revisi') !== false)                              { return $badge['kuning']; }
    return $badge['abu'];
};

/* =====================================================================
 * SUMBER DATA
 * ===================================================================== */

$boleh_cetak  = !empty($boleh_cetak);
$berkas       = $berkas ?? [];
$biodata      = $biodata ?? [];
$alamat       = $alamat ?? [];
$orang_tua    = $orang_tua ?? [];
$sekolah_asal = $sekolah_asal ?? [];

$namaCalon = $val($calon, 'nama_lengkap');
$nomor     = $val($pendaftaran, 'no_pendaftaran', 'Belum tersedia');
$jenjang   = $val($calon, 'jenjang');

$periode = $val($pendaftaran, 'tahun_ajaran');
$gel     = $val($pendaftaran, 'gelombang', '');
if ($gel !== '') { $periode .= ' Gelombang ' . $gel; }

$tglDaftar = $val($pendaftaran, 'tanggal_kirim', '');
if ($tglDaftar === '') { $tglDaftar = $val($pendaftaran, 'created_at', ''); }

$tanggalCetak = date('d') . ' ' . $namaBulan[(int) date('n')] . ' ' . date('Y');

/* =====================================================================
 * KOP / IDENTITAS PONDOK
 * ===================================================================== */

$pondok = $identitas_pondok ?? ($pendaftaran->identitas_pondok ?? null);

$alamatParts = [];

$dusun = preg_replace('/^Dusun\s+/i', '', $val($pondok, 'alamat_jalan', ''));
if ($dusun !== '') { $alamatParts[] = 'Dusun ' . $dusun; }

$rtP = $val($pondok, 'rt', '');
$rwP = $val($pondok, 'rw', '');
if ($rtP !== '') { $alamatParts[] = 'RT.' . $rtP; }
if ($rwP !== '') { $alamatParts[] = 'RW.' . $rwP; }

$desaP = $val($pondok, 'desa', '');
if ($desaP !== '') { $alamatParts[] = 'Ds. ' . $cleanKab($desaP); }

$kecP = $val($pondok, 'kecamatan', '');
if ($kecP !== '') { $alamatParts[] = 'Kec. ' . $cleanKab($kecP); }

$kabP = $val($pondok, 'kabupaten', '');
if ($kabP !== '') { $alamatParts[] = 'Kab. ' . $cleanKab($kabP); }

$provP = $val($pondok, 'provinsi', '');
if ($provP !== '') { $alamatParts[] = $cleanKab($provP); }

$posP = $val($pondok, 'kode_pos', '');
if ($posP !== '') { $alamatParts[] = 'Kode Pos ' . $posP; }

$alamatYayasan  = implode(', ', $alamatParts);
$teleponYayasan = $val($pondok, 'telepon', '');
$emailYayasan   = $val($pondok, 'email', '');

// Tempat penandatanganan mengikuti formulir PDF (kabupaten pondok).
$tempatTtd = $kabP !== '' ? ucwords(strtolower(preg_replace('/^(Kabupaten|Kota)\s+/i', '', $cleanKab($kabP)))) : 'Tempat';

/* =====================================================================
 * DAFTAR BAGIAN (seluruh data)
 * ===================================================================== */

$identitasRows = [
    ['Nama lengkap',    $fmt('nama_lengkap', $val($calon, 'nama_lengkap', ''))],
    ['NISN',            $fmt('nisn', $val($calon, 'nisn', ''))],
    ['Jenjang',         $fmt('jenjang', $val($calon, 'jenjang', ''))],
    ['Nomor WhatsApp',  $fmt('no_wa', $val($calon, 'no_wa', ''))],
    ['Email',           $fmt('email', $val($calon, 'email', ''))],
];

$biodataItems = [
    'NIK' => 'nik', 'Nomor KK' => 'nomor_kk', 'Jenis kelamin' => 'jenis_kelamin',
    'Tempat lahir' => 'tempat_lahir', 'Tanggal lahir' => 'tanggal_lahir',
    'Agama' => 'agama', 'Kewarganegaraan' => 'kewarganegaraan', 'Anak ke' => 'anak_ke',
    'Jumlah saudara' => 'jumlah_saudara', 'Hobi' => 'hobi', 'Kebutuhan khusus' => 'kebutuhan_khusus',
];

$alamatItems = [
    'Alamat jalan' => 'alamat_jalan', 'RT' => 'rt', 'RW' => 'rw',
    'Desa/Kelurahan' => 'desa_kelurahan', 'Kecamatan' => 'kecamatan', 'Kabupaten/Kota' => 'kabupaten_kota',
    'Provinsi' => 'provinsi', 'Kode pos' => 'kode_pos',
];

$ortuItems = function ($k) {
    return [
        'Status'          => 'status_' . $k,
        'Nama'            => 'nama_' . $k,
        'NIK'             => 'nik_' . $k,
        'Tempat lahir'    => 'tempat_lahir_' . $k,
        'Tanggal lahir'   => 'tanggal_lahir_' . $k,
        'Pendidikan'      => 'pendidikan_' . $k,
        'Pekerjaan'       => 'pekerjaan_' . $k,
        'Penghasilan'     => 'penghasilan_' . $k,
        'WhatsApp'        => 'no_wa_' . $k,
    ];
};

$waliItems = $ortuItems('wali') + ['Hubungan wali' => 'hubungan_wali', 'Alamat wali' => 'alamat_wali'];

$sekolahItems = [
    'Nama sekolah' => 'nama_sekolah', 'NPSN' => 'npsn', 'NSM' => 'nsm',
    'Jenjang sekolah' => 'jenjang_sekolah', 'Status sekolah' => 'status_sekolah',
    'Provinsi' => 'provinsi_sekolah', 'Kabupaten/Kota' => 'kabupaten_sekolah',
    'Kecamatan' => 'kecamatan_sekolah', 'Tahun lulus' => 'tahun_lulus',
];

$bagian = [
    ['A', 'Biodata Calon Santri',  array_merge($identitasRows, $kumpul($biodata, $biodataItems))],
    ['B', 'Alamat Tempat Tinggal', $kumpul($alamat, $alamatItems)],
    ['C', 'Data Ayah Kandung',     $kumpul($orang_tua, $ortuItems('ayah'))],
    ['D', 'Data Ibu Kandung',      $kumpul($orang_tua, $ortuItems('ibu'))],
    ['E', 'Data Wali',             $kumpul($orang_tua, $waliItems)],
    ['F', 'Sekolah Asal',          $kumpul($sekolah_asal, $sekolahItems)],
];

/* Kelengkapan data (untuk ringkasan di hero) */
$totalIsian = 0;
$terisi     = 0;
foreach ($bagian as [, , $daftarIsian]) {
    foreach ($daftarIsian as [, $nilaiIsian]) {
        $totalIsian++;
        if ($nilaiIsian !== '—' && $nilaiIsian !== '' && $nilaiIsian !== null) { $terisi++; }
    }
}
$persenLengkap = $totalIsian > 0 ? (int) round($terisi / $totalIsian * 100) : 0;

/* =====================================================================
 * KELAS TOMBOL
 * ===================================================================== */

$fokus     = 'focus:outline-none focus-visible:ring-4';
$btnUtama  = 'inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 active:scale-[0.99] ' . $fokus . ' focus-visible:ring-emerald-600/25 sm:w-auto';
$btnHero   = 'inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-50 active:scale-[0.99] ' . $fokus . ' focus-visible:ring-white/40 sm:w-auto';
$btnHeroNonaktif = 'inline-flex min-h-12 w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-white/15 px-5 text-sm font-semibold text-white/60 ring-1 ring-inset ring-white/25 sm:w-auto';
$btnNetral = 'inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 ' . $fokus . ' focus-visible:ring-slate-200 sm:w-auto';
?>

<div class="space-y-5 sm:space-y-6">

    <!-- ===================================================================
         KEPALA HALAMAN (hero hijau, serasi dengan dashboard)
         =================================================================== -->
    <section class="relative overflow-hidden rounded-3xl bg-emerald-700 px-5 py-6 text-white shadow-sm sm:px-8 sm:py-8">
        <span class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-white/5" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-24 right-24 hidden size-64 rounded-full bg-white/5 sm:block" aria-hidden="true"></span>
        <span class="icon-[ph--file-text] pointer-events-none absolute -bottom-8 -right-3 hidden text-[190px] text-white/10 sm:block" aria-hidden="true"></span>

        <div class="relative z-10 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-end">
            <div class="min-w-0">

                <h1 class="break-words text-2xl font-extrabold tracking-tight sm:text-3xl">Formulir Pendaftaran</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-emerald-50/90">
                    Periksa seluruh data pendaftaran yang telah kamu masukkan, lalu cetak formulir resminya bila sudah tersedia.
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <?php if ($labelPendaftaran !== '—'): ?>
                        <span class="inline-flex max-w-full items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                            <span class="icon-[ph--seal-check] shrink-0 text-base" aria-hidden="true"></span>
                            <span class="truncate">Status: <?= html_escape($labelPendaftaran); ?></span>
                        </span>
                    <?php endif; ?>
                    <?php if ($jenjang !== '—'): ?>
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                            <span class="icon-[ph--graduation-cap] shrink-0 text-base" aria-hidden="true"></span>
                            <?= html_escape($jenjang); ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($periode !== '—'): ?>
                        <span class="inline-flex max-w-full items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                            <span class="icon-[ph--calendar-blank] shrink-0 text-base" aria-hidden="true"></span>
                            <span class="truncate"><?= html_escape($periode); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                    <?php if ($boleh_cetak): ?>
                        <a href="<?= site_url('santri/formulir/pdf/' . $pendaftaran->id) ?>" target="_blank" rel="noopener" class="<?= $btnHero; ?>">
                            <span class="icon-[ph--file-pdf-bold] text-lg" aria-hidden="true"></span>
                            Cetak PDF
                            <span class="icon-[ph--arrow-right] text-base" aria-hidden="true"></span>
                        </a>
                    <?php else: ?>
                        <button type="button" disabled title="Formulir belum dapat dicetak" class="<?= $btnHeroNonaktif; ?>">
                            <span class="icon-[ph--file-pdf-bold] text-lg" aria-hidden="true"></span>
                            Cetak PDF
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         CATATAN
         =================================================================== -->
    <?php if (!$boleh_cetak): ?>
        <?= $panel(
            'amber',
            'ph--warning-circle',
            'Formulir belum dapat dicetak',
            'Kamu masih dapat melihat seluruh data formulir, tetapi cetak PDF belum tersedia karena status pendaftaran belum memenuhi ketentuan.',
            'status'
        ); ?>
    <?php endif; ?>

    <?= $panel(
        'sky',
        'ph--info',
        'Ini adalah pratinjau',
        'Pratinjau menampilkan seluruh data pendaftaran. File PDF hanya memuat data utama dalam format resmi satu halaman.'
    ); ?>

    <!-- ===================================================================
         LEMBAR FORMULIR (menyerupai PDF)
         =================================================================== -->
    <article id="lembar-formulir" aria-label="Pratinjau formulir pendaftaran" class="scroll-mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <?= $kepala(
            'Pratinjau Formulir',
            'Tampilan menyerupai formulir resmi, dengan seluruh data pendaftaranmu.',
            'ph--file-text',
            'bg-emerald-50 text-emerald-700'
        ); ?>

        <div class="bg-slate-50 p-3 sm:p-6">
            <div class="mx-auto w-full max-w-4xl rounded-xl bg-white p-5 shadow-md ring-1 ring-slate-200 sm:p-8 lg:p-10">

                <!-- KOP -->
                <header>
                    <div class="flex flex-col items-center gap-3 text-center sm:flex-row sm:gap-5">
                        <img
                            src="<?= base_url('assets/img/main-logo.png'); ?>"
                            alt="Logo PPTQ Al Lathifiyah Marzuqi"
                            width="90"
                            height="90"
                            class="size-20 shrink-0 object-contain sm:size-[90px]"
                            onerror="this.classList.add('hidden')"
                        >
                        <div class="min-w-0 flex-1 sm:pr-[90px]">
                            <p class="text-sm font-bold leading-snug text-slate-800 sm:text-lg">YAYASAN PONDOK PESANTREN TAHFIDZUL QUR'AN</p>
                            <p class="mt-0.5 text-lg font-extrabold leading-tight tracking-tight text-green-900 sm:text-2xl">AL LATHIFIYAH MARZUQI SYAKUR</p>
                            <?php if ($alamatYayasan !== ''): ?>
                                <p class="mt-1 text-[11px] leading-relaxed text-slate-600 sm:text-xs"><?= html_escape($alamatYayasan); ?></p>
                            <?php endif; ?>
                            <?php if ($teleponYayasan !== '' || $emailYayasan !== ''): ?>
                                <p class="mt-0.5 flex flex-wrap justify-center gap-x-4 text-[11px] text-slate-600 sm:text-xs">
                                    <?php if ($teleponYayasan !== ''): ?><span>HP. <?= html_escape($teleponYayasan); ?></span><?php endif; ?>
                                    <?php if ($emailYayasan !== ''): ?><span>e-mail: <?= html_escape($emailYayasan); ?></span><?php endif; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mt-4 border-b-2 border-green-900"></div>

                    <h2 class="mt-4 text-center text-sm font-extrabold uppercase tracking-wide text-green-900 sm:text-base">
                        Formulir Pendaftaran Calon Santri Baru
                    </h2>

                    <dl class="mt-3 grid grid-cols-1 gap-px overflow-hidden rounded-xl border border-emerald-100 bg-emerald-100 text-sm sm:grid-cols-3">
                        <div class="bg-emerald-50 px-3.5 py-2.5">
                            <dt class="text-xs font-medium text-slate-500">No. Pendaftaran</dt>
                            <dd class="mt-0.5 break-all font-bold text-slate-900"><?= html_escape($nomor); ?></dd>
                        </div>
                        <div class="bg-emerald-50 px-3.5 py-2.5">
                            <dt class="text-xs font-medium text-slate-500">Jenjang</dt>
                            <dd class="mt-0.5 font-bold text-slate-900"><?= html_escape($jenjang); ?></dd>
                        </div>
                        <div class="bg-emerald-50 px-3.5 py-2.5">
                            <dt class="text-xs font-medium text-slate-500">Periode</dt>
                            <dd class="mt-0.5 font-bold text-slate-900"><?= html_escape($periode); ?></dd>
                        </div>
                    </dl>

                    <?php if ($tglDaftar !== ''): ?>
                        <p class="mt-2 text-xs text-slate-500">Tanggal pendaftaran: <span class="font-semibold text-slate-700"><?= html_escape($tglIndo($tglDaftar)); ?></span></p>
                    <?php endif; ?>
                </header>

                <!-- BAGIAN A - F -->
                <div class="mt-6 grid grid-cols-1 items-start gap-x-8 gap-y-6 lg:grid-cols-2">
                    <?php foreach ($bagian as [$kode, $judul, $daftar]): ?>
                        <section aria-labelledby="bagian-<?= strtolower($kode); ?>" class="min-w-0">
                            <h3 id="bagian-<?= strtolower($kode); ?>" class="border-l-4 border-green-700 bg-emerald-50 px-3 py-2 text-sm font-bold text-green-900">
                                <?= $kode; ?>. <?= html_escape($judul); ?>
                            </h3>
                            <dl class="mt-1.5">
                                <?php $baris($daftar); ?>
                            </dl>
                        </section>
                    <?php endforeach; ?>
                </div>

                <!-- G. DOKUMEN PERSYARATAN -->
                <section aria-labelledby="bagian-g" class="mt-6">
                    <h3 id="bagian-g" class="border-l-4 border-green-700 bg-emerald-50 px-3 py-2 text-sm font-bold text-green-900">
                        G. Dokumen Persyaratan
                    </h3>

                    <?php if (!empty($berkas)): ?>
                        <ul class="mt-1.5 divide-y divide-slate-100">
                            <?php foreach ($berkas as $file): ?>
                                <?php $stVerif = $file->status_verifikasi ?? ''; ?>
                                <li class="flex items-center justify-between gap-3 py-2.5">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                            <span class="icon-[ph--file-text] text-lg" aria-hidden="true"></span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-800"><?= html_escape($file->nama_berkas ?? 'Dokumen'); ?></p>
                                            <p class="text-xs text-slate-400"><?= !empty($file->wajib) ? 'Wajib' : 'Opsional'; ?></p>
                                        </div>
                                    </div>

                                    <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold <?= $badgeVerifikasi($stVerif); ?>">
                                        <?= html_escape($stVerif !== '' ? $human($stVerif) : 'Belum diverifikasi'); ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="px-1 py-4 text-sm text-slate-500">Belum ada dokumen yang diunggah.</p>
                    <?php endif; ?>
                </section>

                <!-- PERNYATAAN -->
                <p class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-5 text-slate-700 sm:text-sm">
                    Saya menyatakan bahwa data yang tercantum pada formulir ini benar sesuai keadaan sebenarnya dan dapat dipertanggungjawabkan.
                </p>

                <!-- TANDA TANGAN -->
                <div class="mt-5 grid grid-cols-2 gap-4 text-center text-xs text-slate-800 sm:text-sm">
                    <div>
                        <p>Mengetahui,</p>
                        <p>Orang Tua/Wali</p>
                        <div class="h-16 sm:h-20"></div>
                        <p class="font-bold underline underline-offset-2">_____________________</p>
                    </div>
                    <div>
                        <p><?= html_escape($tempatTtd); ?>, <?= html_escape($tanggalCetak); ?></p>
                        <p>Calon Santri,</p>
                        <div class="h-16 sm:h-20"></div>
                        <p class="break-words font-bold uppercase underline underline-offset-2"><?= html_escape($namaCalon); ?></p>
                    </div>
                </div>

                <!-- CATATAN KAKI -->
                <footer class="mt-6 border-t border-slate-200 pt-3 text-center text-[11px] leading-5 text-slate-500">
                    Dokumen ini diterbitkan melalui sistem pendaftaran santri baru PPTQ Al Lathifiyah Marzuqi.
                    No. Pendaftaran: <?= html_escape($nomor); ?>
                </footer>
            </div>
        </div>

        <!-- Footer kartu -->
        <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="flex items-center gap-2 text-xs text-slate-500">
                <span class="icon-[ph--shield-check] text-base text-emerald-600" aria-hidden="true"></span>
                Pastikan seluruh data yang ditampilkan sudah benar.
            </p>

            <div class="flex flex-col gap-2 sm:flex-row">
                <?php if ($boleh_cetak): ?>
                    <a href="<?= site_url('santri/formulir/pdf/' . $pendaftaran->id) ?>" target="_blank" rel="noopener" class="<?= $btnUtama; ?>">
                        <span class="icon-[ph--download-simple-bold] text-lg" aria-hidden="true"></span>
                        Unduh Formulir PDF
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </article>

</div>
