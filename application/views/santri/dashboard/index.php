<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard santri: sapaan, ringkasan, langkah berikutnya, progres seleksi,
 * jadwal & hasil seleksi, pengumuman.
 *
 * Variabel dari controller:
 *   $user, $calon, $pendaftaran, $aksi ['url', 'judul'],
 *   $jadwalSeleksi, $hasilSeleksi, $daftarPengumuman
 */

$CI = &get_instance();

/* =========================================================================
   1. DATA
   ========================================================================= */

$jadwalSeleksi    = $jadwalSeleksi ?? [];
$hasilSeleksi     = $hasilSeleksi ?? [];
$daftarPengumuman = $daftarPengumuman ?? [];
$aksi             = $aksi ?? ['url' => site_url('santri/pendaftaran'), 'judul' => 'Buka pendaftaran'];
$notifBelumDibaca = (int) ($santri_jumlah_notif ?? 0);

$nama              = $calon->nama_lengkap ?? $user->nama_lengkap ?? 'Santri';
$jenjang           = $calon->jenjang ?? '-';
$status            = $pendaftaran->status_pendaftaran ?? null;
$hasilAdministrasi = $pendaftaran->hasil_administrasi ?? null;
$hasilTes          = $pendaftaran->hasil_tes ?? null;
$statusAkhir       = $pendaftaran->status_akhir ?? null;
$noPendaftaran     = $pendaftaran->no_pendaftaran ?? 'Belum tersedia';

$namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$namaHari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

$formatTanggal = function ($tanggal) use ($namaBulan) {
    $ts = empty($tanggal) ? false : strtotime($tanggal);
    if (!$ts) { return '-'; }
    return date('d', $ts) . ' ' . $namaBulan[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
};

$tanggalHariIni = $namaHari[(int) date('w')] . ', ' . date('d') . ' ' . $namaBulan[(int) date('n') - 1] . ' ' . date('Y');

/* =========================================================================
   2. PALET BADGE
   ========================================================================= */

$badge = [
    'hijau'  => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
    'merah'  => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
    'kuning' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
    'biru'   => 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200',
    'abu'    => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
    'ungu'   => 'bg-violet-50 text-violet-700 ring-1 ring-inset ring-violet-200',
];

/* =========================================================================
   3. STATUS PENDAFTARAN: [label, kelas]
   ========================================================================= */

$statusMap = [
    'draft'        => ['Belum dikirim',                  $badge['abu']],
    'terkirim'     => ['Terkirim, menunggu pemeriksaan', $badge['kuning']],
    'dibatalkan'   => ['Dibatalkan',                     $badge['merah']],
    'diverifikasi' => ['Sedang diverifikasi',            $badge['biru']],
    'selesai'      => ['Proses selesai',                 $badge['hijau']],
];
$labelStatus = $statusMap[$status][0] ?? 'Belum mendaftar';
$kelasStatus = $statusMap[$status][1] ?? $badge['abu'];

/* =========================================================================
   4. PROGRES SELEKSI (4 tahap)
   Status tahap: selesai | proses | gagal | menunggu
   ========================================================================= */

$labelAdministrasi = ['menunggu' => 'Menunggu', 'lolos' => 'Lolos', 'tidak_lolos' => 'Tidak lolos'];
$labelTes          = ['belum_dijadwalkan' => 'Belum dijadwalkan', 'terjadwal' => 'Terjadwal', 'lolos' => 'Lolos', 'tidak_lolos' => 'Tidak lolos'];
$labelAkhir        = ['proses' => 'Dalam proses', 'diterima' => 'Lolos tes', 'tidak_diterima' => 'Tidak diterima', 'dibatalkan' => 'Dibatalkan'];

$sudahKirim = in_array($status, ['terkirim', 'diverifikasi', 'selesai'], true);

/* Tahap 1: pendaftaran */
if ($status === 'dibatalkan') {
    $st1 = 'gagal';   $lb1 = 'Dibatalkan';
} elseif ($sudahKirim) {
    $st1 = 'selesai'; $lb1 = 'Terkirim';
} elseif ($status === 'draft') {
    $st1 = 'proses';  $lb1 = 'Belum dikirim';
} else {
    $st1 = 'menunggu'; $lb1 = 'Belum mendaftar';
}

/* Tahap 2: administrasi */
if ($hasilAdministrasi === 'lolos')            { $st2 = 'selesai'; }
elseif ($hasilAdministrasi === 'tidak_lolos')  { $st2 = 'gagal'; }
elseif ($sudahKirim)                           { $st2 = 'proses'; }
else                                           { $st2 = 'menunggu'; }
$lb2 = $labelAdministrasi[$hasilAdministrasi] ?? ($sudahKirim ? 'Menunggu' : 'Belum ada data');

/* Tahap 3: tes */
if ($hasilTes === 'lolos')                { $st3 = 'selesai'; }
elseif ($hasilTes === 'tidak_lolos')      { $st3 = 'gagal'; }
elseif ($hasilTes === 'terjadwal')        { $st3 = 'proses'; }
else                                      { $st3 = 'menunggu'; }
$lb3 = $labelTes[$hasilTes] ?? 'Belum ada data';

/* Tahap 4: hasil akhir */
if ($statusAkhir === 'diterima' && $status === 'selesai')          { $st4 = 'selesai'; $lb4 = 'Diterima · daftar ulang selesai'; }
elseif ($statusAkhir === 'diterima')                               { $st4 = 'proses'; $lb4 = 'Lolos tes · daftar ulang'; }
elseif (in_array($statusAkhir, ['tidak_diterima', 'dibatalkan'], true)) { $st4 = 'gagal'; }
elseif ($statusAkhir === 'proses')                                 { $st4 = 'proses'; }
else                                                               { $st4 = 'menunggu'; }
$lb4 = $lb4 ?? ($labelAkhir[$statusAkhir] ?? 'Belum ada data');

$progres = [
    ['ph--paper-plane-tilt', 'Pendaftaran',          'Pengiriman formulir pendaftaran', $lb1, $st1],
    ['ph--file-text',        'Seleksi Administrasi', 'Pemeriksaan berkas pendaftaran',  $lb2, $st2],
    ['ph--exam',             'Tes Seleksi',          'Jadwal dan hasil tes',            $lb3, $st3],
    ['ph--flag-checkered',   'Hasil Akhir',          'Keputusan penerimaan',            $lb4, $st4],
];

$tampilTahap = [
    'selesai'  => ['bg-emerald-600 text-white',                                       $badge['hijau'], 'ph--check-bold'],
    'gagal'    => ['bg-rose-500 text-white',                                          $badge['merah'], 'ph--x-bold'],
    'proses'   => ['bg-sky-100 text-sky-700 ring-1 ring-inset ring-sky-200',          $badge['biru'],  null],
    'menunggu' => ['bg-slate-100 text-slate-500 ring-1 ring-inset ring-slate-200',    $badge['abu'],   null],
];

$jumlahSelesai = 0;
foreach ($progres as $p) { if ($p[4] === 'selesai') { $jumlahSelesai++; } }
$persen      = (int) round($jumlahSelesai / count($progres) * 100);
$kelasBar    = [0 => 'w-0', 1 => 'w-1/4', 2 => 'w-1/2', 3 => 'w-3/4', 4 => 'w-full'][$jumlahSelesai];

/* Hasil tes: status => [label, kelas badge, ikon] */
$tampilanHasil = [
    'lolos'       => ['Lolos',               'bg-emerald-50 text-emerald-700 ring-emerald-600/20', 'icon-[ph--check-circle-bold]'],
    'tidak_lolos' => ['Tidak Lolos',         'bg-rose-50 text-rose-700 ring-rose-600/20',          'icon-[ph--x-circle-bold]'],
    'default'     => ['Menunggu Pengumuman', 'bg-amber-50 text-amber-700 ring-amber-600/20',       'icon-[ph--clock-bold]'],
];

/* =========================================================================
   5. PANDUAN LANGKAH BERIKUTNYA: [warna, ikon, judul, teks]
   ========================================================================= */

$nada = [
    'amber'   => ['border-amber-200 bg-amber-50',     'bg-amber-100 text-amber-700',     'text-amber-900',   'text-amber-800'],
    'sky'     => ['border-sky-200 bg-sky-50',         'bg-sky-100 text-sky-700',         'text-sky-900',     'text-sky-800'],
    'rose'    => ['border-rose-200 bg-rose-50',       'bg-rose-100 text-rose-700',       'text-rose-900',    'text-rose-800'],
    'emerald' => ['border-emerald-200 bg-emerald-50', 'bg-emerald-100 text-emerald-700', 'text-emerald-900', 'text-emerald-800'],
    'slate'   => ['border-slate-200 bg-white',        'bg-slate-100 text-slate-600',     'text-slate-900',   'text-slate-600'],
];

if ($status === 'dibatalkan') {
    $panduan = ['rose', 'ph--prohibit', 'Pendaftaran dibatalkan', 'Pendaftaran ini sudah dibatalkan. Hubungi panitia PSB apabila kamu merasa ini sebuah kekeliruan.'];
} elseif (!$status || $status === 'draft') {
    $panduan = ['amber', 'ph--note-pencil', 'Lengkapi dan kirim pendaftaranmu', 'Formulir pendaftaran belum dikirim. Isi data dengan benar, lalu kirim agar panitia dapat memeriksanya.'];
} elseif ($statusAkhir === 'diterima' && $status === 'selesai') {
    $panduan = ['emerald', 'ph--confetti', 'Alhamdulillah, kamu resmi diterima', 'Daftar ulang telah lengkap. Pantau notifikasi untuk informasi jadwal masuk dan kegiatan awal santri.'];
} elseif ($statusAkhir === 'diterima') {
    $panduan = ['emerald', 'ph--confetti', 'Alhamdulillah, kamu lolos tes seleksi', 'Selesaikan daftar ulang dengan membawa berkas fisik dan memenuhi pembayaran sesuai ketentuan. Status diterima ditetapkan setelah daftar ulang lengkap.'];
} elseif ($statusAkhir === 'tidak_diterima') {
    $panduan = ['rose', 'ph--heart', 'Hasil akhir: belum diterima', 'Terima kasih telah mendaftar. Tetap semangat, dan pantau pengumuman untuk informasi lanjutan.'];
} elseif ($hasilAdministrasi === 'tidak_lolos') {
    $panduan = ['rose', 'ph--file-x', 'Seleksi administrasi belum lolos', 'Berkas pendaftaranmu belum memenuhi syarat. Periksa notifikasi untuk catatan dari panitia.'];
} elseif (!empty($jadwalSeleksi)) {
    $panduan = ['sky', 'ph--calendar-check', 'Ada jadwal seleksi untukmu', 'Periksa jadwal di bawah, siapkan perangkat dan koneksi internet, lalu ikuti tes tepat waktu.'];
} elseif ($sudahKirim) {
    $panduan = ['sky', 'ph--hourglass-medium', 'Pendaftaran sedang diproses', 'Panitia sedang memeriksa berkasmu. Kamu akan menerima notifikasi saat ada pembaruan.'];
} else {
    $panduan = ['slate', 'ph--info', 'Pantau perkembangan di sini', 'Informasi seleksi akan tampil otomatis setelah diterbitkan panitia.'];
}
[$pTone, $pIkon, $pJudul, $pTeks] = $panduan;

/* =========================================================================
   6. KELAS TOMBOL, INPUT, & AKSES CEPAT
   ========================================================================= */

$fokus     = 'focus:outline-none focus-visible:ring-4';
$btnUtama  = 'inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 active:scale-[0.99] ' . $fokus . ' focus-visible:ring-emerald-600/25';
$inputArea = 'w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-base text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 sm:text-sm';

$btnReset      = 'border border-amber-300 bg-white text-amber-700 hover:bg-amber-50 focus-visible:ring-4 focus-visible:ring-amber-500/20';
$btnResetUlang = 'bg-rose-600 text-white hover:bg-rose-700 focus-visible:ring-4 focus-visible:ring-rose-500/25';

$aksesCepat = [
    ['santri/pendaftaran', 'ph--clipboard-text', 'Pendaftaran', 'Data & berkas',     'bg-emerald-50 text-emerald-700', 0],
    ['santri/formulir',    'ph--file-pdf',       'Formulir',    'Unduh dokumen',     'bg-rose-50 text-rose-600',       0],
    ['santri/notifikasi',  'ph--bell',           'Notifikasi',  'Kabar dari panitia', 'bg-sky-50 text-sky-600',         $notifBelumDibaca],
    ['santri/profil',      'ph--user-circle',    'Profil',      'Akun saya',         'bg-violet-50 text-violet-600',   0],
];

/* =========================================================================
   7. POTONGAN TAMPILAN
   ========================================================================= */

/* Kepala kartu (judul + deskripsi + ikon opsional) */
$kepala = function ($judul, $desc, $icon = null, $iconCls = '') {
    $ikon = $icon
        ? '<span class="flex size-10 shrink-0 items-center justify-center rounded-xl ' . $iconCls . '"><span class="icon-[' . $icon . '] text-xl"></span></span>'
        : '';
    return '<div class="flex items-start gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">' . $ikon
        . '<div class="min-w-0"><h2 class="text-base font-bold text-slate-900">' . $judul
        . '</h2><p class="mt-0.5 text-sm text-slate-500">' . $desc . '</p></div></div>';
};

$kosong = function ($icon, $judul, $teks) {
    return '<div class="px-5 py-10 text-center sm:px-6"><span class="mx-auto flex size-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">'
        . '<span class="icon-[' . $icon . '] text-3xl"></span></span>'
        . '<p class="mt-3 text-sm font-semibold text-slate-800">' . $judul . '</p><p class="mt-1 text-sm text-slate-500">' . $teks . '</p></div>';
};

$notice = function ($tone, $icon, $judul, $teks = '') {
    $kelas = [
        'amber' => 'border-amber-200 bg-amber-50 text-amber-800',
        'sky'   => 'border-sky-200 bg-sky-50 text-sky-800',
        'rose'  => 'border-rose-200 bg-rose-50 text-rose-800',
    ][$tone] ?? 'border-slate-200 bg-slate-50 text-slate-700';

    return '<div class="rounded-xl border p-3 ' . $kelas . '"><p class="flex items-center gap-2 text-sm font-semibold">'
        . '<span class="icon-[' . $icon . '] shrink-0 text-base"></span>' . $judul . '</p>'
        . ($teks !== '' ? '<p class="mt-1 text-xs leading-5">' . $teks . '</p>' : '') . '</div>';
};

$csrf = function () use ($CI) {
    if (!$CI->config->item('csrf_protection')) { return ''; }
    return '<input type="hidden" name="' . html_escape($CI->security->get_csrf_token_name())
        . '" value="' . html_escape($CI->security->get_csrf_hash()) . '">';
};

/* Form pengajuan reset akses (pengajuan pertama dan pengajuan ulang) */
$formReset = function ($pid, $prefixId, $label, $placeholder, $kelasTombol, $teksTombol) use ($csrf, $inputArea) {
    ob_start(); ?>
    <form
        method="post"
        action="<?= site_url('santri/tes/ajukan-reset/' . $pid); ?>"
        class="space-y-2.5 rounded-xl border border-slate-200 bg-white p-3"
    >
        <?= $csrf(); ?>
        <label for="<?= $prefixId . $pid; ?>" class="block text-sm font-semibold text-slate-700"><?= $label; ?></label>
        <textarea
            id="<?= $prefixId . $pid; ?>"
            name="alasan"
            rows="3"
            required
            maxlength="1000"
            placeholder="<?= $placeholder; ?>"
            class="<?= $inputArea; ?>"
        ></textarea>
        <button
            type="submit"
            class="inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-4 text-sm font-semibold transition focus:outline-none <?= $kelasTombol; ?>"
        >
            <span class="icon-[ph--arrow-counter-clockwise-bold]"></span>
            <?= $teksTombol; ?>
        </button>
    </form>
    <?php
    return ob_get_clean();
};
?>

<div class="w-full max-w-auto space-y-5 sm:space-y-6">

    <!-- ===================================================================
         SAPAAN
         =================================================================== -->
    <section class="relative overflow-hidden rounded-3xl bg-emerald-700 px-5 py-6 text-white shadow-sm sm:px-8 sm:py-8">
        <span class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-white/5" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-24 right-24 hidden size-64 rounded-full bg-white/5 sm:block" aria-hidden="true"></span>
        <span class="icon-[ph--graduation-cap] pointer-events-none absolute -bottom-8 -right-3 hidden text-[190px] text-white/10 sm:block" aria-hidden="true"></span>

        <div class="relative z-10 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-end">
            <div class="min-w-0">
                <p class="text-xs font-medium text-emerald-100/90"><?= html_escape($tanggalHariIni); ?></p>
                <p class="mt-2 text-sm font-medium text-emerald-100">Assalamu'alaikum,</p>
                <h1 class="mt-1 break-words text-2xl font-extrabold tracking-tight sm:text-3xl"><?= html_escape(ucwords(strtolower($nama))); ?></h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-emerald-50/90">
                    Pantau pendaftaran, jadwal tes, hasil seleksi, dan pengumuman penerimaan santri baru di sini.
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <?php if ($status): ?>
                        <span class="inline-flex max-w-full items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                            <span class="icon-[ph--seal-check] shrink-0 text-base"></span>
                            <span class="truncate">Status: <?= html_escape($labelStatus); ?></span>
                        </span>
                    <?php endif; ?>
                    <?php if ($jenjang !== '-'): ?>
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                            <span class="icon-[ph--graduation-cap] shrink-0 text-base"></span>
                            <?= html_escape($jenjang); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <a href="<?= html_escape($aksi['url']); ?>" class="mt-5 flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-50 active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 sm:inline-flex sm:w-auto">
                    <span class="icon-[ph--clipboard-text] text-lg"></span>
                    <?= html_escape($aksi['judul']); ?>
                    <span class="icon-[ph--arrow-right] text-base"></span>
                </a>
            </div>

            <!-- Ringkasan kemajuan -->
            <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-inset ring-white/20">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-emerald-100">Kemajuan seleksi</p>
                        <p class="mt-0.5 text-2xl font-extrabold leading-none"><?= $persen; ?>%</p>
                    </div>
                    <p class="text-xs font-semibold text-emerald-50"><?= $jumlahSelesai; ?> dari <?= count($progres); ?> tahap</p>
                </div>
                <div
                    class="mt-3 h-2 overflow-hidden rounded-full bg-white/20"
                    role="progressbar"
                    aria-label="Kemajuan seleksi"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-valuenow="<?= $persen; ?>"
                >
                    <div class="h-full rounded-full bg-white transition-all duration-500 motion-reduce:transition-none <?= $kelasBar; ?>"></div>
                </div>
                <a href="#status-pendaftaran" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-white/90 transition hover:text-white">
                    Lihat tahapan <span class="icon-[ph--arrow-down] text-sm"></span>
                </a>
            </div>
        </div>
    </section>


    <?php
    $passwordWarning = $this->session->flashdata('password_warning');
    $dashboardWarning = $this->session->flashdata('warning');
    $hasDashboardAlerts = $passwordWarning || $dashboardWarning;
    if ($hasDashboardAlerts) {
        echo '<div data-flash-stack class="sticky top-0 z-30 -mx-4 mb-5 space-y-2 bg-slate-50/95 px-4 py-2 backdrop-blur sm:-mx-6 sm:px-6 lg:static lg:z-auto lg:mx-0 lg:bg-transparent lg:px-0 lg:py-0 lg:backdrop-blur-none">';
    }
    if ($passwordWarning) {
        $this->load->view('santri/shared/flash_alert', [
            'flash_type' => 'warning',
            'flash_message' => $passwordWarning,
            'flash_action_url' => site_url('santri/profil#password'),
            'flash_action_label' => 'Ganti password',
            'flash_placement' => 'inline',
        ]);
    }
    if ($dashboardWarning) {
        $this->load->view('santri/shared/flash_alert', [
            'flash_type' => 'warning',
            'flash_message' => $dashboardWarning,
            'flash_action_url' => site_url('santri/pendaftaran'),
            'flash_action_label' => 'Lengkapi pendaftaran',
            'flash_placement' => 'inline',
        ]);
    }
    if ($hasDashboardAlerts) {
        echo '</div>';
    }
    ?>


    <!-- ===================================================================
         LANGKAH BERIKUTNYA
         =================================================================== -->
    <section aria-label="Langkah berikutnya" class="flex items-start gap-3 rounded-2xl border p-4 shadow-sm sm:items-center sm:gap-4 sm:p-5 <?= $nada[$pTone][0]; ?>">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl <?= $nada[$pTone][1]; ?>">
            <span class="icon-[<?= $pIkon; ?>] text-2xl"></span>
        </span>
        <div class="min-w-0 flex-1">
            <p class="text-[11px] font-bold uppercase tracking-wider opacity-70 <?= $nada[$pTone][3]; ?>">Langkah berikutnya</p>
            <h2 class="mt-0.5 text-base font-bold <?= $nada[$pTone][2]; ?>"><?= html_escape($pJudul); ?></h2>
            <p class="mt-0.5 text-sm leading-6 <?= $nada[$pTone][3]; ?>"><?= html_escape($pTeks); ?></p>
        </div>
    </section>


    <!-- ===================================================================
         RINGKASAN (satu kartu, tiga bagian)
         =================================================================== -->
    <section aria-label="Ringkasan pendaftaran" class="grid grid-cols-1 divide-y divide-slate-100 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:grid-cols-3 sm:divide-x sm:divide-y-0">

        <div class="flex items-center gap-3 px-4 py-4 sm:px-5">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                <span class="icon-[ph--graduation-cap] text-2xl"></span>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500">Jenjang pendidikan</p>
                <p class="mt-0.5 truncate text-lg font-bold text-slate-900"><?= html_escape($jenjang); ?></p>
            </div>
        </div>

        <div class="flex items-center gap-3 px-4 py-4 sm:px-5">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <span class="icon-[ph--clipboard-text] text-2xl"></span>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500">Status pendaftaran</p>
                <span class="mt-1 inline-flex max-w-full rounded-full px-2.5 py-1 text-xs font-semibold <?= $kelasStatus; ?>">
                    <span class="truncate"><?= html_escape($labelStatus); ?></span>
                </span>
            </div>
        </div>

        <div class="flex items-center gap-3 px-4 py-4 sm:px-5">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                <span class="icon-[ph--identification-card] text-2xl"></span>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500">Nomor pendaftaran</p>
                <p class="mt-0.5 break-all text-base font-bold text-slate-900"><?= html_escape($noPendaftaran); ?></p>
            </div>
        </div>

    </section>


    <!-- ===================================================================
         AKSES CEPAT
         =================================================================== -->
    <section aria-label="Akses cepat" class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <?php foreach ($aksesCepat as [$url, $ikon, $label, $ket, $warna, $badgeJumlah]): ?>
            <a
                href="<?= site_url($url); ?>"
                class="group relative flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-sm transition hover:border-emerald-200 hover:shadow-md active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/20 sm:p-4"
            >
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl <?= $warna; ?>">
                    <span class="icon-[<?= $ikon; ?>] text-2xl"></span>
                </span>
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-sm font-bold text-slate-900"><?= html_escape($label); ?></span>
                    <span class="mt-0.5 block truncate text-xs text-slate-500"><?= html_escape($ket); ?></span>
                </span>
                <?php if ($badgeJumlah > 0): ?>
                    <span class="absolute right-3 top-3 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1.5 text-[11px] font-bold leading-none text-white">
                        <?= $badgeJumlah > 9 ? '9+' : $badgeJumlah; ?>
                    </span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </section>

    

    <!-- ===================================================================
         JADWAL SELEKSI (kiri)  +  PENGUMUMAN (kanan)
         =================================================================== -->
    <section class="grid grid-cols-1 items-start gap-5 xl:grid-cols-5">

        <!-- ============ KIRI: Tes / Jadwal Seleksi ============ -->
        <article id="jadwal-seleksi" class="scroll-mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-3">
            <?= $kepala('Jadwal Seleksi', 'Jadwal, akses tes, dan hasil seleksi kamu.', 'ph--calendar-dots', 'bg-violet-50 text-violet-600'); ?>

            <?php if (empty($jadwalSeleksi) && empty($hasilSeleksi)): ?>

                <?= $kosong(
                    'ph--calendar-blank',
                    'Belum ada jadwal seleksi',
                    'Jadwal seleksi akan tampil setelah diterbitkan oleh panitia.'
                ); ?>

            <?php else: ?>

                <ul class="divide-y divide-slate-100">

                    <!-- Jadwal yang masih berlangsung -->
                    <?php foreach ($jadwalSeleksi as $jadwal): ?>
                        <?php
                            $tsJadwal    = strtotime($jadwal->tanggal_mulai);
                            $pid         = (int) $jadwal->peserta_tes_id;
                            $statusTes   = $jadwal->status_peserta;
                            $statusReset = $jadwal->status_pengajuan_reset ?? null;

                            $bisaMulai = $statusTes === 'dapat_mengakses'
                                && (int) $jadwal->akses_tes === 1
                                && !empty($jadwal->peserta_tes_id)
                                && !empty($jadwal->google_form_url);
                        ?>

                        <!-- Kolom lebih sempit: info di atas, aksi di bawah -->
                        <li class="px-4 py-4 sm:px-6 sm:py-5">

                            <!-- Info jadwal -->
                            <div class="flex items-start gap-3">
                                <div class="flex w-12 shrink-0 flex-col items-center rounded-xl bg-emerald-50 py-1.5 text-emerald-800 ring-1 ring-inset ring-emerald-100">
                                    <span class="text-lg font-extrabold leading-none"><?= $tsJadwal ? date('d', $tsJadwal) : '-'; ?></span>
                                    <span class="mt-0.5 text-[11px] font-semibold"><?= $tsJadwal ? $namaBulan[(int) date('n', $tsJadwal) - 1] : ''; ?></span>
                                </div>

                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800"><?= html_escape($jadwal->nama_seleksi); ?></p>

                                    <p class="mt-1 inline-flex items-center gap-1.5 text-sm text-slate-500">
                                        <span class="icon-[ph--clock] text-base"></span>
                                        <?= $tsJadwal ? html_escape(date('H:i', $tsJadwal)) . ' WIB' : '-'; ?>
                                    </p>

                                    <?php if (!empty($jadwal->petunjuk)): ?>
                                        <p class="mt-1.5 text-sm leading-6 text-slate-500"><?= html_escape($jadwal->petunjuk); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Aksi sesuai status peserta -->
                            <div class="mt-4 space-y-3 sm:ml-[3.75rem]">

                                <?php if ($bisaMulai): ?>

                                    <?= $notice(
                                        'amber',
                                        'ph--warning-circle-fill',
                                        'Perhatian sebelum memulai',
                                        'Tombol Mulai Tes hanya dapat digunakan satu kali. Pastikan koneksi internet stabil dan kamu siap mengerjakan tes.'
                                    ); ?>

                                    <form
                                        method="post"
                                        target="_blank"
                                        action="<?= site_url('santri/tes/buka/' . $pid); ?>"
                                        data-confirm
                                        data-confirm-title="Mulai tes sekarang?"
                                        data-confirm-message="Akses tes hanya dapat digunakan satu kali. Setelah dilanjutkan, kamu tidak dapat membuka kembali tes melalui tombol ini."
                                        data-confirm-label="Ya, mulai tes"
                                        data-confirm-tone="amber"
                                        data-confirm-icon="question"
                                    >
                                        <?= $csrf(); ?>
                                        <button type="submit" class="<?= $btnUtama; ?>">
                                            <span class="icon-[ph--play-circle-bold] text-lg"></span>
                                            Mulai Tes
                                        </button>
                                    </form>

                                <?php elseif ($statusTes === 'dikonfirmasi_mengerjakan'): ?>

                                    <?= $notice(
                                        'amber',
                                        'ph--info-fill',
                                        'Tes sedang dikerjakan',
                                        'Akses tes sudah digunakan. Jika kamu sudah mengirim jawaban Google Form, konfirmasi penyelesaian di bawah.'
                                    ); ?>

                                    <form
                                        method="post"
                                        action="<?= site_url('santri/tes/selesai/' . $pid); ?>"
                                        data-confirm
                                        data-confirm-title="Konfirmasi penyelesaian tes?"
                                        data-confirm-message="Pastikan kamu sudah menyelesaikan dan mengirim jawaban pada Google Form. Konfirmasi ini akan mengubah status tes menjadi selesai."
                                        data-confirm-label="Ya, saya sudah selesai"
                                        data-confirm-tone="emerald"
                                        data-confirm-icon="check"
                                    >
                                        <?= $csrf(); ?>
                                        <button type="submit" class="<?= $btnUtama; ?>">
                                            <span class="icon-[ph--check-circle-bold] text-lg"></span>
                                            Saya Sudah Menyelesaikan Tes
                                        </button>
                                    </form>

                                    <?php if ($statusReset === 'menunggu'): ?>

                                        <?= $notice(
                                            'sky',
                                            'ph--clock-countdown-bold',
                                            'Pengajuan reset sedang diperiksa',
                                            'Tunggu keputusan panitia seleksi. Kamu belum dapat mengajukan reset kembali.'
                                        ); ?>

                                    <?php elseif ($statusReset === 'ditolak'): ?>

                                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-rose-800">
                                            <p class="flex items-center gap-2 text-sm font-semibold">
                                                <span class="icon-[ph--warning-circle-fill] shrink-0 text-base"></span>
                                                Pengajuan reset ditolak
                                            </p>
                                            <p class="mt-1 text-xs leading-5">
                                                Pengajuan reset akses tes sebelumnya belum disetujui panitia. Kamu masih dapat mengajukan lagi dengan alasan yang sesuai.
                                            </p>

                                            <?php if (!empty($jadwal->catatan_penolakan_reset)): ?>
                                                <div class="mt-3 rounded-lg border border-rose-200 bg-white/70 p-3">
                                                    <p class="text-xs font-semibold">Catatan panitia</p>
                                                    <p class="mt-1 whitespace-pre-line text-xs leading-5"><?= html_escape($jadwal->catatan_penolakan_reset); ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <?= $formReset(
                                            $pid,
                                            'alasan-ulang-',
                                            'Alasan pengajuan ulang',
                                            'Jelaskan kembali kendala yang kamu alami...',
                                            $btnResetUlang,
                                            'Ajukan Reset Ulang'
                                        ); ?>

                                    <?php else: ?>

                                        <?= $formReset(
                                            $pid,
                                            'alasan-',
                                            'Mengalami kendala saat mengerjakan?',
                                            'Jelaskan kendala yang kamu alami...',
                                            $btnReset,
                                            'Ajukan Reset Akses'
                                        ); ?>

                                    <?php endif; ?>

                                <?php elseif ($statusTes === 'selesai'): ?>

                                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                        <span class="icon-[ph--check-circle-fill]"></span>
                                        Tes selesai
                                    </span>

                                <?php elseif ($statusTes === 'tidak_hadir'): ?>

                                    <span class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 ring-1 ring-inset ring-rose-200">
                                        <span class="icon-[ph--x-circle-fill]"></span>
                                        Tidak hadir
                                    </span>

                                <?php else: ?>

                                    <?= $notice(
                                        'sky',
                                        'ph--lock-simple',
                                        'Akses tes belum dibuka',
                                        'Tombol mulai tes akan muncul di sini ketika panitia membuka akses untukmu.'
                                    ); ?>

                                <?php endif; ?>

                            </div>
                        </li>
                    <?php endforeach; ?>


                    <!-- Hasil tes yang sudah selesai -->
                    <?php foreach ($hasilSeleksi as $hasil): ?>
                        <?php [$labelHasil, $warnaHasil, $ikonHasil] = $tampilanHasil[$hasil->hasil_peserta] ?? $tampilanHasil['default']; ?>

                        <li class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                    <span class="icon-[ph--clipboard-text-bold] text-xl"></span>
                                </span>

                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800"><?= html_escape($hasil->nama_seleksi); ?></p>
                                    <p class="mt-1 text-sm text-slate-500"><?= $formatTanggal($hasil->tanggal_mulai); ?></p>

                                </div>
                            </div>

                            <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset sm:ml-3 <?= $warnaHasil; ?>">
                                <span class="<?= $ikonHasil; ?> text-sm"></span>
                                <?= $labelHasil; ?>
                            </span>

                        </li>
                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>
        </article>
        
        <!-- ===================================================================
            PENGUMUMAN TERBARU
            =================================================================== -->
        <article
            id="pengumuman"
            class="scroll-mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2"
        >
            <?= $kepala(
                'Pengumuman Terbaru',
                'Informasi resmi dan pemberitahuan dari panitia PSB.',
                'ph--megaphone-simple',
                'bg-indigo-50 text-indigo-600'
            ); ?>

            <?php if (empty($daftarPengumuman)): ?>

                <?= $kosong(
                    'ph--megaphone',
                    'Belum ada pengumuman',
                    'Informasi resmi dari panitia akan ditampilkan di sini.'
                ); ?>

            <?php else: ?>

                <div class="divide-y divide-slate-100">

                    <?php foreach ($daftarPengumuman as $item): ?>
                        <?php
                            $tanggal = !empty($item->tanggal_pengumuman)
                                ? strtotime($item->tanggal_pengumuman)
                                : false;

                            $nomor = trim((string) ($item->nomor_pengumuman ?? ''));

                            $isi = trim((string) ($item->isi ?? ''));

                            $ringkasan = trim((string) ($item->ringkasan ?? ''));

                            $adaLampiran = !empty($item->file_path)
                                && !empty($item->file_name);

                            $prioritas = (int) ($item->prioritas ?? 0);
                        ?>

                        <details class="group px-4 py-4 transition hover:bg-slate-50/60 sm:px-5">

                            <!-- Ringkasan pengumuman -->
                            <summary class="flex cursor-pointer list-none items-start gap-3 [&::-webkit-details-marker]:hidden">

                                <!-- Ikon -->
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-inset ring-indigo-100">
                                    <span class="icon-[ph--megaphone-simple-bold] text-xl"></span>
                                </span>

                                <!-- Informasi -->
                                <span class="min-w-0 flex-1">

                                    <span class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold leading-5 text-slate-800">
                                            <?= html_escape($item->judul); ?>
                                        </span>

                                        <?php if ($prioritas > 0): ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                                <span class="icon-[ph--star-fill] text-xs"></span>
                                                Penting
                                            </span>
                                        <?php endif; ?>
                                    </span>

                                    <?php if ($nomor !== ''): ?>
                                        <span class="mt-1 block text-xs font-medium text-slate-500">
                                            <?= html_escape($nomor); ?>
                                        </span>
                                    <?php endif; ?>

                                    <span class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400">
                                        <span class="inline-flex items-center gap-1">
                                            <span class="icon-[ph--calendar-blank] text-sm"></span>
                                            <?= $tanggal ? date('d/m/Y', $tanggal) : '-'; ?>
                                        </span>

                                        <?php if ($adaLampiran): ?>
                                            <span class="inline-flex items-center gap-1">
                                                <span class="icon-[ph--paperclip] text-sm"></span>
                                                Ada lampiran
                                            </span>
                                        <?php endif; ?>
                                    </span>

                                    <?php if ($ringkasan !== ''): ?>
                                        <span class="mt-2 block text-sm leading-6 text-slate-500">
                                            <?= html_escape($ringkasan); ?>
                                        </span>
                                    <?php endif; ?>

                                </span>

                                <!-- Indikator buka/tutup -->
                                <span class="mt-1 flex size-8 shrink-0 items-center justify-center rounded-full text-slate-400 transition group-open:rotate-180 group-open:bg-slate-100 group-open:text-slate-700">
                                    <span class="icon-[ph--caret-down-bold] text-base"></span>
                                </span>

                            </summary>

                            <!-- Detail pengumuman -->
                            <div class="ml-0 mt-4 border-t border-slate-100 pt-4 sm:ml-14">

                                <div class="rounded-xl bg-slate-50 p-4">

                                    <p class="mb-2 text-xs font-bold uppercase tracking-wide text-slate-500">
                                        Isi Pengumuman
                                    </p>

                                    <div class="break-words text-sm leading-7 text-slate-700
                                                [&_p]:mb-3
                                                [&_h1]:mb-3 [&_h1]:text-xl [&_h1]:font-bold
                                                [&_h2]:mb-3 [&_h2]:text-lg [&_h2]:font-bold
                                                [&_h3]:mb-2 [&_h3]:text-base [&_h3]:font-semibold
                                                [&_ul]:mb-3 [&_ul]:list-disc [&_ul]:pl-6
                                                [&_ol]:mb-3 [&_ol]:list-decimal [&_ol]:pl-6
                                                [&_li]:mb-1
                                                [&_a]:text-emerald-700 [&_a]:underline
                                                [&_strong]:font-bold
                                                [&_blockquote]:my-3 [&_blockquote]:border-l-4
                                                [&_blockquote]:border-emerald-300
                                                [&_blockquote]:pl-4
                                                [&_table]:my-3 [&_table]:w-full
                                                [&_th]:border [&_th]:border-slate-200
                                                [&_th]:bg-slate-50 [&_th]:p-2
                                                [&_td]:border [&_td]:border-slate-200
                                                [&_td]:p-2">
                                        <?= $isi; ?>
                                    </div>

                                </div>

                                <!-- Lampiran -->
                                <?php if ($adaLampiran): ?>

                                    <div class="mt-3 flex flex-col gap-3 rounded-xl border border-slate-200 p-3 sm:flex-row sm:items-center sm:justify-between">

                                        <div class="flex min-w-0 items-center gap-3">
                                            <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                                                <span class="icon-[ph--file-pdf] text-xl"></span>
                                            </span>

                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-slate-700">
                                                    <?= html_escape($item->file_name); ?>
                                                </p>

                                                <?php if (!empty($item->file_size)): ?>
                                                    <p class="mt-0.5 text-xs text-slate-400">
                                                        <?= number_format($item->file_size / 1024, 1, ',', '.'); ?> KB
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <!-- Lihat Lampiran -->
                                        <a
                                            href="<?= site_url('santri/pengumuman/lampiran/' . (int) $item->id); ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex min-h-10 shrink-0 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
                                        >
                                            <span class="icon-[ph--eye] text-base"></span>
                                            Lihat Lampiran
                                        </a>

                                    </div>

                                <?php endif; ?>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-xs text-slate-400">
                                        Informasi resmi panitia PSB
                                    </span>

                                    <button
                                        type="button"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg px-3 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                                        onclick="this.closest('details').open = false"
                                    >
                                        Tutup detail
                                        <span class="icon-[ph--caret-up] text-sm"></span>
                                    </button>

                                </div>

                            </div>

                        </details>

                    <?php endforeach; ?>

                </div>

                <!-- Footer -->
                <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/50 px-4 py-3 sm:px-5">
                    <p class="text-xs text-slate-500">
                        Menampilkan <?= count($daftarPengumuman); ?> pengumuman terbaru
                    </p>

                    <a
                        href="<?= site_url('santri/pengumuman'); ?>"
                        class="inline-flex min-h-10 items-center gap-1.5 text-sm font-semibold text-indigo-700 transition hover:text-indigo-900"
                    >
                        Semua pengumuman
                        <span class="icon-[ph--arrow-right] text-base"></span>
                    </a>
                </div>

            <?php endif; ?>

        </article>

    </section>


    <!-- ===================================================================
         PROGRES SELEKSI  +  LINIMASA PENDAFTARAN (berdampingan)
         =================================================================== -->
    <section class="grid grid-cols-1 gap-5 xl:grid-cols-5">

        <!-- Progres seleksi -->
        <article id="status-pendaftaran" class="scroll-mt-4 flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
            <?= $kepala('Progres Seleksi', 'Tahapan yang harus kamu lewati.', 'ph--list-checks', 'bg-emerald-50 text-emerald-700'); ?>

            <ol class="flex-1 px-4 pb-2 pt-5 sm:px-6">
                <?php foreach ($progres as $i => [$icon, $judul, $ket, $label, $state]): ?>
                    <?php
                        [$kelasLingkaran, $kelasBadgeTahap, $ikonPengganti] = $tampilTahap[$state];
                        $terakhir = ($i === count($progres) - 1);
                    ?>
                    <li class="relative flex gap-3 <?= $terakhir ? '' : 'pb-6'; ?>">
                        <?php if (!$terakhir): ?>
                            <span class="absolute bottom-0 left-[17px] top-9 w-px <?= $state === 'selesai' ? 'bg-emerald-300' : 'bg-slate-200'; ?>" aria-hidden="true"></span>
                        <?php endif; ?>

                        <span class="relative flex size-9 shrink-0 items-center justify-center rounded-full <?= $kelasLingkaran; ?>">
                            <span class="icon-[<?= $ikonPengganti ?: $icon; ?>] text-lg"></span>
                        </span>

                        <div class="min-w-0 flex-1 pt-0.5">
                            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                <p class="text-sm font-semibold text-slate-800"><?= html_escape($judul); ?></p>
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold <?= $kelasBadgeTahap; ?>">
                                    <?= html_escape($label); ?>
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500"><?= html_escape($ket); ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>

            <div class="border-t border-slate-100 px-4 py-3 sm:px-6">
                <a href="<?= site_url('santri/pendaftaran'); ?>" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-emerald-700 transition hover:text-emerald-900">
                    Lihat detail pendaftaran <span class="icon-[ph--arrow-right] text-base"></span>
                </a>
            </div>
        </article>


        <!-- Linimasa pendaftaran (versi bersih) -->
        <article id="linimasa-pendaftaran" class="scroll-mt-4 flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-3">

            <?= $kepala(
                'Linimasa Pendaftaran',
                'Pantau seluruh aktivitas dan perkembangan pendaftaranmu.',
                'ph--clock-counter-clockwise',
                'bg-sky-50 text-sky-700'
            ); ?>

            <?php if (empty($linimasaPendaftaran)): ?>

                <?= $kosong(
                    'ph--clock-counter-clockwise',
                    'Belum ada aktivitas pendaftaran',
                    'Riwayat aktivitas pendaftaran akan tampil di bagian ini.'
                ); ?>

            <?php else: ?>

                <?php
                    // [judul, ikon, warna lingkaran ikon, warna badge status]
                    $tampilanTahap = [
                        'akun_dibuat'           => ['Akun dibuat',            'ph--user-plus',      'bg-sky-100 text-sky-700',         'bg-sky-50 text-sky-700'],
                        'pendaftaran'           => ['Pendaftaran',            'ph--file-text',      'bg-blue-100 text-blue-700',       'bg-blue-50 text-blue-700'],
                        'verifikasi_penerimaan' => ['Verifikasi pendaftaran', 'ph--clipboard-text', 'bg-violet-100 text-violet-700',   'bg-violet-50 text-violet-700'],
                        'daftar_ulang'          => ['Daftar ulang',           'ph--notebook',       'bg-emerald-100 text-emerald-700', 'bg-emerald-50 text-emerald-700'],
                    ];
                    $jumlahLinimasa = count($linimasaPendaftaran);
                ?>

                <ol class="max-h-[30rem] flex-1 overflow-y-auto px-4 py-4 sm:px-5">

                    <?php foreach ($linimasaPendaftaran as $i => $item): ?>
                        <?php
                            $ts    = !empty($item->created_at) ? strtotime($item->created_at) : false;
                            $tahap = $item->tahap ?? '';

                            [$judulTahap, $ikonTahap, $warnaIkon, $warnaBadge] = $tampilanTahap[$tahap] ?? [
                                ucwords(str_replace('_', ' ', $tahap ?: 'Aktivitas')),
                                'ph--activity',
                                'bg-slate-100 text-slate-600',
                                'bg-slate-100 text-slate-600',
                            ];

                            $statusLama = !empty($item->status_lama) ? ucwords(str_replace('_', ' ', $item->status_lama)) : null;
                            $statusBaru = !empty($item->status_baru) ? ucwords(str_replace('_', ' ', $item->status_baru)) : null;

                            // Satu badge saja: "Lama → Baru" bila ada perubahan, atau "Baru" saja.
                            $teksStatus = $statusBaru
                                ? ($statusLama ? $statusLama . ' → ' . $statusBaru : $statusBaru)
                                : null;

                            $namaPengubah = !empty($item->nama_pengubah)
                                ? $item->nama_pengubah
                                : ($tahap === 'akun_dibuat' ? 'Calon santri' : 'Sistem');

                            $rolePengubah = !empty($item->role_pengubah)
                                ? ucwords(str_replace('_', ' ', $item->role_pengubah))
                                : null;

                            $terakhir = ($i === $jumlahLinimasa - 1);
                        ?>

                        <li class="relative flex gap-3 <?= $terakhir ? '' : 'pb-4'; ?>">

                            <?php if (!$terakhir): ?>
                                <span class="absolute bottom-0 left-3 top-7 w-px -translate-x-1/2 bg-slate-200" aria-hidden="true"></span>
                            <?php endif; ?>

                            <!-- Ikon -->
                            <span class="relative z-10 flex size-6 shrink-0 items-center justify-center rounded-full <?= $warnaIkon; ?>">
                                <span class="icon-[<?= $ikonTahap; ?>] text-sm"></span>
                            </span>

                            <!-- Isi -->
                            <div class="min-w-0 flex-1">

                                <!-- Judul + tanggal -->
                                <div class="flex flex-wrap items-baseline justify-between gap-x-3">
                                    <p class="text-sm font-semibold text-slate-800">
                                        <?= html_escape($judulTahap); ?>
                                    </p>

                                    <?php if ($ts): ?>
                                        <time class="shrink-0 text-xs text-slate-400" datetime="<?= html_escape(date('c', $ts)); ?>">
                                            <?= date('d', $ts) . ' ' . $namaBulan[(int) date('n', $ts) - 1] . ' ' . date('Y, H:i', $ts); ?>
                                        </time>
                                    <?php endif; ?>
                                </div>

                                <!-- Status -->
                                <?php if ($teksStatus): ?>
                                    <span class="mt-1 block w-fit rounded-md px-2 py-0.5 text-xs font-medium leading-4 <?= $warnaBadge; ?>">
                                        <?= html_escape($teksStatus); ?>
                                    </span>
                                <?php endif; ?>

                                <!-- Catatan -->
                                <?php if (!empty($item->catatan)): ?>
                                    <?php /* Jangan beri baris baru di dalam <p>: whitespace-pre-line akan menampilkannya sebagai baris kosong. */ ?>
                                    <p class="mt-1 whitespace-pre-line text-sm leading-5 text-slate-600"><?= html_escape($item->catatan); ?></p>
                                <?php endif; ?>

                                <!-- Pelaku -->
                                <p class="mt-1 text-xs text-slate-400">
                                    oleh <?= html_escape($namaPengubah); ?><?= $rolePengubah ? ' (' . html_escape($rolePengubah) . ')' : ''; ?>
                                </p>

                            </div>
                        </li>
                    <?php endforeach; ?>

                </ol>

            <?php endif; ?>
        </article>

    </section>
</div>
