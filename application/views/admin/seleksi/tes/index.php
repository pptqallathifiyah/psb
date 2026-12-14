
<?php defined('BASEPATH') OR exit('No direct script access allowed');

$e = static function ($v) {
    return html_escape((string) ($v ?? ''));
};

$label = static function ($v) {
    $t = ucfirst(str_replace('_', ' ', (string) $v));
    return $t !== '' ? $t : '—';
};

// Pastikan seluruh filter tersedia.
$filters = array_merge([
    'jadwal_id'     => '',
    'jenjang'       => '',
    'status_peserta'=> '',
    'hasil'         => '',
    'q'             => '',
], (array) ($filters ?? []));

// Kelas ditulis utuh agar terbaca scanner Tailwind.
// Format: [kelas badge, kelas titik]
$slate = [
    'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
    'bg-slate-400 dark:bg-slate-500',
];

$sky = [
    'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'bg-sky-500 dark:bg-sky-400',
];

$amber = [
    'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
    'bg-amber-500 dark:bg-amber-400',
];

$emerald = [
    'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
    'bg-emerald-600 dark:bg-emerald-400',
];

$rose = [
    'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
    'bg-rose-500 dark:bg-rose-400',
];

$jadwalBadges = [
    'draft'     => $slate,
    'terjadwal' => $sky,
    'dibuka'    => $emerald,
    'ditutup'   => $rose,
];

$pesertaBadges = [
    'terdaftar'                => $slate,
    'dapat_mengakses'          => $sky,
    'dikonfirmasi_mengerjakan' => $amber,
    'tidak_hadir'              => $rose,
    'selesai'                  => $emerald,
];

$hasilBadges = [
    'menunggu'    => $amber,
    'lolos'       => $emerald,
    'tidak_lolos' => $rose,
];

$jenjangBadges = [
    'MTs' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'SMA' => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
];

$jenjangDefault = 'bg-slate-100 text-slate-700 ring-slate-600/10 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';

$tone = [
    'emerald' => 'bg-emerald-50 text-emerald-800 ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
    'slate'   => 'bg-slate-100 text-slate-600 ring-slate-200 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
    'amber'   => 'bg-amber-50 text-amber-700 ring-amber-100 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
    'sky'     => 'bg-sky-50 text-sky-700 ring-sky-100 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'rose'    => 'bg-rose-50 text-rose-600 ring-rose-100 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
];

$statCards = [
    ['Total peserta', 'total',        'icon-[ph--users-three-bold]',    $tone['emerald']],
    ['Terdaftar',     'terdaftar',    'icon-[ph--clipboard-text-bold]', $tone['slate']],
    ['Mengerjakan',   'mengerjakan',  'icon-[ph--timer-bold]',          $tone['amber']],
    ['Selesai',       'selesai',      'icon-[ph--check-circle-bold]',   $tone['sky']],
    ['Lolos',         'lolos',        'icon-[ph--seal-check-bold]',     $tone['emerald']],
    ['Tidak lolos',   'tidak_lolos',  'icon-[ph--x-circle-bold]',       $tone['rose']],
];

$statusPeserta = [
    'terdaftar',
    'dapat_mengakses',
    'dikonfirmasi_mengerjakan',
    'tidak_hadir',
    'selesai',
];

$hasilTes = [
    'menunggu',
    'lolos',
    'tidak_lolos',
];

$badgeCls = 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset';

$konfigUrl = site_url('admin/seleksi/konfigurasi');
$tesUrl    = site_url('admin/seleksi/tes');

$filtering = (
    $filters['q'] !== '' ||
    $filters['jenjang'] !== '' ||
    $filters['status_peserta'] !== '' ||
    $filters['hasil'] !== ''
);

/* =========================================================
   Token class
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$btnSm = 'inline-flex items-center justify-center gap-1.5 rounded-full bg-emerald-800 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$sel = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';

$mini = 'w-full min-w-0 rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark]';

$caret = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';

$lbl = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';

$iconTile = 'flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';

$avatar = 'flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-xs font-semibold tracking-wide text-white ring-2 ring-emerald-100 dark:bg-emerald-500 dark:text-emerald-950 dark:ring-emerald-400/20';
?>

<div class="space-y-6">

    <!-- ===== HEADER HALAMAN ===== -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div class="min-w-0">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
                <span>Menu Utama</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span>Seleksi</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Tes Seleksi</span>
            </nav>

            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                Seleksi tes
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Kelola peserta yang lolos seleksi administrasi, pantau pengerjaan tes, dan tetapkan hasil seleksi.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="<?= site_url('admin/seleksi/tes/pengajuan-reset') ?>"
                class="<?= $btnSecondary ?>"
            >
                <span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span>
                Pengajuan reset akses
            </a>
        </div>
    </section>


    <?php if (empty($schedules)): ?>

        <!-- Jadwal belum tersedia -->
        <div class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900 sm:flex-row sm:items-center dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200" role="status">
            <span class="icon-[ph--warning-fill] size-8 shrink-0 text-amber-600 dark:text-amber-400"></span>

            <div class="min-w-0 flex-1">
                <p class="font-semibold">Jadwal tes belum tersedia.</p>
                <p class="mt-1 leading-5">
                    Buat konfigurasi tes terlebih dahulu pada menu Konfigurasi Tes Seleksi.
                    Modul ini menggunakan tabel <code class="rounded bg-amber-100 px-1 py-0.5 text-xs dark:bg-amber-500/20">jadwal_seleksi</code>.
                </p>
            </div>

            <a href="<?= $konfigUrl ?>" class="<?= $btnSm ?> shrink-0">
                Atur jadwal
                <span class="icon-[ph--arrow-right-bold] size-3.5"></span>
            </a>
        </div>

    <?php else: ?>

        <?php
        $hasSchedule = !empty($selected_schedule);

        if ($hasSchedule) {
            $js   = $selected_schedule['status_jadwal'];
            $jb   = $jadwalBadges[$js] ?? $jadwalBadges['draft'];
            $stat = $stats ?: [];

            // Rentang waktu: jika di hari yang sama, tanggal tidak diulang.
            $tsMulai   = strtotime($selected_schedule['tanggal_mulai']);
            $tsSelesai = strtotime($selected_schedule['tanggal_selesai']);

            $rentangWaktu = date('Y-m-d', $tsMulai) === date('Y-m-d', $tsSelesai)
                ? date('d M Y, H:i', $tsMulai) . ' – ' . date('H:i', $tsSelesai)
                : date('d M Y, H:i', $tsMulai) . ' – ' . date('d M Y, H:i', $tsSelesai);
        }
        ?>

        <!-- ===== JADWAL TES & SINKRONISASI PESERTA ===== -->
        <section class="<?= $card ?> overflow-hidden">

            <!-- Header kartu: judul + pemilih jadwal -->
            <div class="flex flex-col gap-4 p-5 sm:p-6 lg:flex-row lg:items-end lg:justify-between">

                <div class="flex min-w-0 items-center gap-3">
                    <span class="<?= $iconTile ?>">
                        <span class="icon-[ph--calendar-check-bold] size-5"></span>
                    </span>

                    <div class="min-w-0">
                        <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                            Jadwal tes
                        </h3>
                        <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                            Pilih jadwal untuk mengelola peserta.
                        </p>
                    </div>
                </div>

                <div class="flex w-full flex-col gap-2 sm:flex-row sm:items-end lg:w-auto lg:max-w-2xl lg:flex-1 lg:justify-end">

                    <form method="get" action="<?= $tesUrl ?>" class="min-w-0 flex-1">
                        <label for="jadwal_id" class="<?= $lbl ?>">
                            Pilih jadwal tes
                        </label>

                        <div class="relative">
                            <select
                                id="jadwal_id"
                                name="jadwal_id"
                                class="<?= $sel ?>"
                                onchange="this.form.submit()"
                            >
                                <?php foreach ($schedules as $schedule): ?>
                                    <option
                                        value="<?= (int) $schedule['id'] ?>"
                                        <?= (string) $filters['jadwal_id'] === (string) $schedule['id'] ? 'selected' : '' ?>
                                    >
                                        <?= $e($schedule['nama_periode']) ?>
                                        · TA <?= $e($schedule['tahun_ajaran']) ?>
                                        · Gel. <?= (int) $schedule['gelombang'] ?>
                                        — <?= $e($schedule['nama_seleksi']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <?= $caret ?>
                        </div>
                    </form>

                    <a href="<?= $konfigUrl ?>" class="<?= $btnSecondary ?> shrink-0 justify-center">
                        <span class="icon-[ph--gear-six-bold] size-4"></span>
                        Atur jadwal
                    </a>

                </div>
            </div>

            <?php if ($hasSchedule): ?>

                <!-- Ringkasan jadwal terpilih -->
                <div class="border-t border-slate-100 p-5 sm:p-6 dark:border-slate-800">

                    <div class="flex flex-wrap items-center gap-2.5">
                        <h4 class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">
                            <?= $e($selected_schedule['nama_seleksi']) ?>
                        </h4>

                        <span class="<?= $badgeCls ?> <?= $jb[0] ?>">
                            <span class="size-1.5 rounded-full <?= $jb[1] ?>"></span>
                            <?= $e($label($js)) ?>
                        </span>
                    </div>

                    <dl class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

                        <div>
                            <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Periode</dt>
                            <dd class="mt-1 text-sm font-medium text-slate-900 dark:text-white">
                                <?= $e($selected_schedule['nama_periode']) ?>
                                <span class="font-normal text-slate-500 dark:text-slate-400">
                                    &middot; TA <?= $e($selected_schedule['tahun_ajaran']) ?>
                                    &middot; Gelombang <?= (int) $selected_schedule['gelombang'] ?>
                                </span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Waktu pelaksanaan</dt>
                            <dd class="mt-1 inline-flex items-center gap-1.5 text-sm font-medium tabular-nums text-slate-900 dark:text-white">
                                <span class="icon-[ph--clock-bold] size-4 shrink-0 text-emerald-800 dark:text-emerald-400"></span>
                                <?= $e($rentangWaktu) ?>
                            </dd>
                        </div>

                        <?php if (!empty($selected_schedule['google_form_url'])): ?>
                            <div>
                                <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Tautan tes</dt>
                                <dd class="mt-1">
                                    <a
                                        href="<?= $e($selected_schedule['google_form_url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition-colors hover:bg-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:hover:bg-emerald-400/20 <?= $focusRing ?>"
                                    >
                                        <span class="icon-[ph--arrow-square-out-bold] size-4 shrink-0"></span>
                                        Buka Google Form
                                    </a>
                                </dd>
                            </div>
                        <?php endif; ?>

                    </dl>

                    <?php if (!empty($selected_schedule['petunjuk'])): ?>
                        <details class="group mt-4 rounded-lg border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-white/[0.03]">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-2 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 <?= $focusRing ?>">
                                <span class="inline-flex items-center gap-2">
                                    <span class="icon-[ph--list-checks-bold] size-4 text-slate-400"></span>
                                    Petunjuk pengerjaan
                                </span>
                                <span class="icon-[ph--caret-down-bold] size-3.5 text-slate-400 transition-transform group-open:rotate-180"></span>
                            </summary>

                            <p class="whitespace-pre-line border-t border-slate-200 px-4 py-3 text-sm leading-6 text-slate-600 dark:border-slate-700 dark:text-slate-300">
                                <?= $e($selected_schedule['petunjuk']) ?>
                            </p>
                        </details>
                    <?php endif; ?>

                </div>

                <!-- Sinkronisasi peserta -->
                <form
                    method="post"
                    action="<?= site_url('admin/seleksi/tes/sinkronkan') ?>"
                    class="flex flex-col gap-4 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-slate-800 dark:bg-white/[0.03]"
                    data-confirm
                    data-confirm-title="Sinkronkan peserta tes?"
                    data-confirm-message="Semua pendaftar yang lolos administrasi pada periode ini akan didaftarkan sebagai peserta. Peserta yang sudah terdaftar tidak akan diduplikasi."
                    data-confirm-label="Ya, sinkronkan"
                    data-confirm-tone="emerald"
                    data-confirm-icon="sync"
                >
                    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>

                    <input type="hidden" name="jadwal_id" value="<?= (int) $selected_schedule['id'] ?>">

                    <div class="flex min-w-0 items-start gap-3">
                        <span class="icon-[ph--users-three-bold] mt-0.5 size-5 shrink-0 text-emerald-800 dark:text-emerald-400"></span>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">
                                Sinkronisasi peserta
                            </p>
                            <p class="mt-0.5 text-sm leading-5 text-slate-500 dark:text-slate-400">
                                Daftarkan pendaftar yang lolos administrasi pada periode ini sebagai peserta tes.
                                Peserta yang sudah terdaftar tidak akan diduplikasi.
                            </p>
                        </div>
                    </div>

                    <button type="submit" class="<?= $btnPrimary ?> shrink-0 justify-center">
                        <span class="icon-[ph--arrows-clockwise-bold] size-4"></span>
                        Sinkronkan peserta
                    </button>
                </form>

            <?php else: ?>

                <div class="flex items-center gap-3 border-t border-slate-100 px-5 py-5 text-sm text-slate-500 sm:px-6 dark:border-slate-800 dark:text-slate-400">
                    <span class="icon-[ph--info-bold] size-6 shrink-0 text-slate-400"></span>
                    <p>Pilih jadwal tes untuk melihat informasi, peserta, dan melakukan sinkronisasi.</p>
                </div>

            <?php endif; ?>

        </section>

        <?php if ($hasSchedule): ?>

            <!-- ===== STATISTIK ===== -->
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-6">

                <?php foreach ($statCards as $sc): ?>
                    <div class="<?= $card ?> p-4">

                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                                <?= $e($sc[0]) ?>
                            </span>

                            <span class="flex size-9 shrink-0 items-center justify-center rounded-lg ring-1 ring-inset <?= $sc[3] ?>">
                                <span class="<?= $sc[2] ?> size-4"></span>
                            </span>
                        </div>

                        <p class="mt-3 text-2xl font-semibold tabular-nums tracking-tight text-slate-900 dark:text-white">
                            <?= number_format((int) ($stat[$sc[1]] ?? 0), 0, ',', '.') ?>
                        </p>

                    </div>
                <?php endforeach; ?>

            </div>

            <!-- ===== DAFTAR PESERTA ===== -->
            <section class="<?= $card ?> overflow-hidden">

                <!-- Judul + filter -->
                <div class="px-5 py-5 sm:px-6">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                        <div class="shrink-0">
                            <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                                Daftar peserta tes
                            </h3>

                            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                                Hanya pendaftar yang lolos seleksi administrasi yang dapat dimasukkan melalui sinkronisasi.
                            </p>
                        </div>

                        <!-- Filter peserta -->
                        <form
                            id="filter-tes"
                            method="get"
                            action="<?= $tesUrl ?>"
                            class="flex flex-wrap items-center gap-2"
                        >

                            <input type="hidden" name="jadwal_id" value="<?= (int) $filters['jadwal_id'] ?>">
                            <input type="hidden" name="q" value="<?= $e($filters['q']) ?>">
                            <input type="hidden" name="per_page" value="<?= $e($pagination['per_page']) ?>">

                            <!-- Filter jenjang -->
                            <div class="relative min-w-[120px]">
                                <label for="f-jenjang" class="sr-only">Jenjang</label>

                                <select id="f-jenjang" name="jenjang" class="<?= $sel ?>">
                                    <option value="">Semua jenjang</option>
                                    <option value="MTs" <?= $filters['jenjang'] === 'MTs' ? 'selected' : '' ?>>MTs</option>
                                    <option value="SMA" <?= $filters['jenjang'] === 'SMA' ? 'selected' : '' ?>>SMA</option>
                                </select>

                                <?= $caret ?>
                            </div>

                            <!-- Filter status pengerjaan -->
                            <div class="relative min-w-[170px]">
                                <label for="f-status" class="sr-only">Status pengerjaan</label>

                                <select id="f-status" name="status_peserta" class="<?= $sel ?>">
                                    <option value="">Semua status</option>

                                    <?php foreach ($statusPeserta as $v): ?>
                                        <option
                                            value="<?= $e($v) ?>"
                                            <?= $filters['status_peserta'] === $v ? 'selected' : '' ?>
                                        >
                                            <?= $e($label($v)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <?= $caret ?>
                            </div>

                            <!-- Filter hasil tes -->
                            <div class="relative min-w-[135px]">
                                <label for="f-hasil" class="sr-only">Hasil tes</label>

                                <select id="f-hasil" name="hasil" class="<?= $sel ?>">
                                    <option value="">Semua hasil</option>

                                    <?php foreach ($hasilTes as $v): ?>
                                        <option
                                            value="<?= $e($v) ?>"
                                            <?= $filters['hasil'] === $v ? 'selected' : '' ?>
                                        >
                                            <?= $e($label($v)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <?= $caret ?>
                            </div>

                            <!-- Reset filter -->
                            <?php if ($filtering): ?>
                                <a
                                    href="<?= html_escape($tesUrl . '?_reset_filter=1') ?>"
                                    class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40"
                                    title="Reset filter"
                                    aria-label="Reset filter"
                                >
                                    <span class="icon-[ph--x-bold] size-4"></span>
                                </a>
                            <?php endif; ?>

                            <button type="submit" class="sr-only">Terapkan filter</button>

                        </form>

                    </div>
                </div>

                <!-- Kontrol tabel: jumlah data + pencarian -->
                <?= $pagination_top; ?>

                <!-- Tabel peserta -->
                
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">Peserta</th>
                                <th scope="col" class="px-6 py-3">Status pengerjaan</th>
                                <th scope="col" class="px-6 py-3">Hasil</th>
                                <th scope="col" class="px-6 py-3">Catatan / tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <?php if (empty($rows)): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
                                            <span class="icon-[ph--users-three-bold] size-7"></span>
                                        </span>
                                        <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">
                                            Belum ada peserta pada filter ini
                                        </p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            Klik &ldquo;Sinkronkan peserta&rdquo; pada kartu jadwal untuk memasukkan pendaftar yang lolos administrasi.
                                        </p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rows as $row): ?>
                                    <?php
                                    $pb = $pesertaBadges[$row['status_peserta']] ?? $pesertaBadges['terdaftar'];
                                    $hb = $hasilBadges[$row['hasil']] ?? $hasilBadges['menunggu'];
                                    $parts = preg_split(
                                        '/\s+/',
                                        trim((string) $row['nama_lengkap']),
                                        -1,
                                        PREG_SPLIT_NO_EMPTY
                                    );

                                    $ini = '';
                                    foreach (array_slice($parts, 0, 2) as $part) {
                                        $ini .= function_exists('mb_substr')
                                            ? mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8')
                                            : strtoupper(substr($part, 0, 1));
                                    }

                                    $ini = $ini !== '' ? $ini : '?';
                                    $bolehSelesaikan = (
                                        $row['status_peserta'] === 'dikonfirmasi_mengerjakan'
                                    );

                                    $bolehReset = in_array(
                                        $row['status_peserta'],
                                        ['dikonfirmasi_mengerjakan', 'tidak_hadir'],
                                        true
                                    );
                                    ?>

                                    <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
                                        <td class="min-w-56 px-6 py-4">
                                            <div class="flex items-start gap-3">
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-slate-900 dark:text-white">
                                                        <?= $e(ucwords(strtolower((string) $row['nama_lengkap']))) ?>
                                                    </p>

                                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                        NISN
                                                        <span class="tabular-nums"><?= $e($row['nisn']) ?></span>
                                                        &middot;
                                                        <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200">
                                                            <?= $e($row['no_pendaftaran']) ?>
                                                        </span>
                                                    </p>

                                                    <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs">

                                                        <span class="inline-flex rounded-full px-2.5 py-0.5 font-semibold ring-1 ring-inset <?= $jenjangBadges[$row['jenjang']] ?? $jenjangDefault ?>">
                                                            <?= $e($row['jenjang']) ?>
                                                        </span>

                                                        <span class="inline-flex items-center gap-1 font-medium text-emerald-700 dark:text-emerald-400">
                                                            <span class="icon-[ph--check-circle-fill] size-3.5"></span>
                                                            Lolos administrasi
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Status pengerjaan -->
                                        <td class="min-w-48 px-6 py-4">
                                            <span class="<?= $badgeCls ?> <?= $pb[0] ?>">
                                                <span class="size-1.5 rounded-full <?= $pb[1] ?>"></span>
                                                <?= $e($label($row['status_peserta'])) ?>
                                            </span>

                                            <?php if (!empty($row['waktu_mulai'])): ?>
                                                <p class="mt-2 text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                                    Mulai:
                                                    <?= date('d/m/Y H:i', strtotime($row['waktu_mulai'])) ?>
                                                </p>
                                            <?php endif; ?>

                                            <?php if (!empty($row['waktu_selesai'])): ?>
                                                <p class="mt-1 text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                                    Selesai:
                                                    <?= date('d/m/Y H:i', strtotime($row['waktu_selesai'])) ?>
                                                </p>
                                            <?php endif; ?>

                                        </td>

                                        <!-- Hasil -->
                                        <td class="px-6 py-4">
                                            <span class="<?= $badgeCls ?> <?= $hb[0] ?>">
                                                <span class="size-1.5 rounded-full <?= $hb[1] ?>"></span>
                                                <?= $e($label($row['hasil'])) ?>
                                            </span>
                                        </td>
                                        <!-- Catatan / tindakan -->
                                        <td class="min-w-[360px] px-6 py-4">
                                            <div class="space-y-2.5">
                                                <!-- Form simpan hasil -->
                                                <form
                                                    method="post"
                                                    action="<?= site_url('admin/seleksi/tes/simpan/' . (int) $row['peserta_tes_id']) ?>"
                                                    class="space-y-2.5 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-white/[0.03]"
                                                >
                                                    <?= form_hidden(
                                                        $this->security->get_csrf_token_name(),
                                                        $this->security->get_csrf_hash()
                                                    ) ?>
                                                    <input
                                                        type="hidden"
                                                        name="jadwal_id"
                                                        value="<?= (int) $filters['jadwal_id'] ?>"
                                                    >
                                                    <!-- Keputusan hasil tes -->
                                                    <div>
                                                        <select
                                                            name="hasil"
                                                            class="<?= $mini ?> w-full"
                                                            aria-label="Hasil tes"
                                                        >
                                                            <?php foreach ($hasilTes as $v): ?>
                                                                <option
                                                                    value="<?= $e($v) ?>"
                                                                    <?= $row['hasil'] === $v ? 'selected' : '' ?>
                                                                >
                                                                    <?= $e($label($v)) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <!-- Catatan -->
                                                    <textarea
                                                        name="catatan"
                                                        rows="2"
                                                        placeholder="Catatan / alasan jika tidak lolos"
                                                        aria-label="Catatan"
                                                        class="<?= $mini ?> resize-y"
                                                    ><?= $e($row['catatan']) ?></textarea>
                                                    <!-- Simpan -->
                                                    <button
                                                        type="submit"
                                                        class="<?= $btnSm ?>"
                                                    >
                                                        <span class="icon-[ph--floppy-disk-bold] size-3.5"></span>
                                                        Simpan hasil
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Footer pagination -->
                <?= $pagination_bottom; ?>

            </section>

            <!-- ===== CATATAN ===== -->
            <div class="flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm leading-6 text-sky-900 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-200" role="note">

                <span class="icon-[ph--info-fill] mt-0.5 size-5 shrink-0 text-sky-600 dark:text-sky-400"></span>

                <p>
                    <strong class="font-semibold">Perhatian:</strong>
                    hasil <em>Lolos</em> atau <em>Tidak lolos</em> hanya dapat disimpan ketika status pengerjaan peserta adalah <em>Selesai</em>.
                    Penetapan hasil akan memperbarui hasil tes dan status akhir pendaftaran, serta menambahkan riwayat status.
                </p>

            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

<script>
(function () {
    'use strict';

    var form = document.getElementById('filter-tes');

    if (!form) {
        return;
    }

    // Terapkan filter otomatis ketika pilihan berubah.
    form.querySelectorAll('select').forEach(function (select) {
        select.addEventListener('change', function () {
            form.submit();
        });
    });
})();
</script>
