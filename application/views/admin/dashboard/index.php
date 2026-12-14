<?php
/* =========================================================
   Helper format
   ========================================================= */
$formatNumber = function ($value) {
    return number_format((int) $value, 0, ',', '.');
};

$bulanId = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$formatDate = function ($date) use ($bulanId) {
    $t = $date ? strtotime($date) : false;
    return $t ? date('j', $t) . ' ' . $bulanId[(int) date('n', $t)] . ' ' . date('Y', $t) : '-';
};

$toTitle = function ($text) {
    $text = trim((string) preg_replace('/\s+/', ' ', (string) $text));
    return function_exists('mb_convert_case')
        ? mb_convert_case($text, MB_CASE_TITLE, 'UTF-8')
        : ucwords(strtolower($text));
};

$statusLabel = function ($status) {
    $labels = [
        'draft'          => 'Draft',
        'terkirim'       => 'Menunggu verifikasi',
        'dibatalkan'     => 'Dibatalkan',
        'diverifikasi'   => 'Diverifikasi',
        'selesai'        => 'Selesai',
        'proses'         => 'Dalam proses',
        'diterima'       => 'Diterima',
        'tidak_diterima' => 'Tidak diterima',
    ];
    return isset($labels[$status]) ? $labels[$status] : ucwords(str_replace('_', ' ', (string) $status));
};

// [class badge, class titik]
$statusTone = function ($status) {
    if (in_array($status, ['diterima', 'selesai', 'diverifikasi'], true)) {
        return [
            'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
            'bg-emerald-600 dark:bg-emerald-400',
        ];
    }
    if (in_array($status, ['tidak_diterima', 'dibatalkan'], true)) {
        return [
            'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
            'bg-rose-500 dark:bg-rose-400',
        ];
    }
    return [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400',
    ];
};

/* ---------- Sapaan ---------- */
$jam    = (int) date('G');
$sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

$namaAdmin = $toTitle($admin_name ?? '');
$namaDepan = $namaAdmin !== '' ? (explode(' ', $namaAdmin)[0]) : 'Admin';

/* ---------- Kelas statis (aman untuk Tailwind JIT) ---------- */
$barHeights = [1 => 'h-[10%]', 'h-[20%]', 'h-[30%]', 'h-[40%]', 'h-[50%]', 'h-[60%]', 'h-[70%]', 'h-[80%]', 'h-[90%]', 'h-full'];
$gridCols   = [1 => 'grid-cols-1', 'grid-cols-2', 'grid-cols-3', 'grid-cols-4', 'grid-cols-5', 'grid-cols-6', 'grid-cols-7', 'grid-cols-8', 'grid-cols-9', 'grid-cols-10', 'grid-cols-11', 'grid-cols-12'];

/* ---------- Tren bulanan ---------- */
$trend    = array_values($dashboard['tren_bulanan'] ?? []);
$maxTrend = 1;
$sumTrend = 0;
foreach ($trend as $month) {
    $maxTrend  = max($maxTrend, (int) $month['total']);
    $sumTrend += (int) $month['total'];
}
$trendCount = count($trend);
$colsClass  = $gridCols[max(1, min(12, $trendCount))];
$lastTotal  = $trendCount ? (int) $trend[$trendCount - 1]['total'] : 0;
$prevTotal  = $trendCount > 1 ? (int) $trend[$trendCount - 2]['total'] : 0;
$delta      = $lastTotal - $prevTotal;

if ($delta === 0) {
    $deltaText  = 'Sama dengan bulan lalu';
    $deltaClass = 'bg-slate-100 text-slate-600 dark:bg-white/5 dark:text-slate-300';
    $deltaIcon  = 'icon-[ph--equals-bold]';
} elseif ($delta > 0) {
    $deltaText  = '+' . $formatNumber($delta) . ' dari bulan lalu';
    $deltaClass = 'bg-emerald-50 text-emerald-800 dark:bg-emerald-400/10 dark:text-emerald-300';
    $deltaIcon  = 'icon-[ph--trend-up-bold]';
} else {
    $deltaText  = '−' . $formatNumber(abs($delta)) . ' dari bulan lalu';
    $deltaClass = 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300';
    $deltaIcon  = 'icon-[ph--trend-down-bold]';
}

/* ---------- Periode aktif ---------- */
$periode  = !empty($dashboard['periode_aktif']) ? $dashboard['periode_aktif'] : null;
$sisaHari = 0;
$progress = 0;
if ($periode) {
    $mulai   = strtotime($periode->tanggal_mulai);
    $selesai = strtotime($periode->tanggal_selesai);
    if ($mulai && $selesai) {
        $now      = time();
        $sisaHari = max(0, (int) ceil(($selesai + 86399 - $now) / 86400));
        $progress = (int) min(100, max(0, round((($now - $mulai) / max(1, $selesai - $mulai)) * 100)));
    }
}
$filledSeg = (int) round($progress / 10);

/* ---------- Kartu statistik: [label, nilai, keterangan, ikon, tautan] ---------- */
$stats = [
    ['Akun calon santri', $dashboard['total_akun_santri'], 'Akun yang telah terdaftar', 'icon-[ph--users-three-bold]', null],
    ['Total pendaftaran', $dashboard['total_pendaftaran'], 'Semua pengajuan dalam sistem', 'icon-[ph--clipboard-text-bold]', null],
    ['Menunggu verifikasi', $dashboard['menunggu_verifikasi'], 'Pendaftaran yang sudah dikirim', 'icon-[ph--hourglass-medium-bold]', site_url('admin/seleksi/verifikasi')],
    ['Dinyatakan diterima', $dashboard['diterima'], 'Keputusan akhir penerimaan', 'icon-[ph--check-circle-bold]', null],
];

/* =========================================================
   Token class (selaras dengan layout admin)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';
$focusDark = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60';

// Tombol (rounded-lg, sama seperti tombol topbar & modal)
$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;
$linkText     = 'inline-flex items-center gap-1.5 rounded-lg text-sm font-semibold text-emerald-800 transition-colors hover:text-emerald-950 dark:text-emerald-400 dark:hover:text-emerald-300 ' . $focusRing;

// Dropdown filter
$field = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-4 pr-10 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';

// Chip & badge
$chipEmerald = 'rounded-full bg-emerald-50 px-3 py-0.5 text-xs font-medium text-emerald-800 ring-1 ring-inset ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$iconChip    = 'flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
?>
<div class="space-y-6">

    <!-- ===== SAPAAN ===== -->
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div class="min-w-0">
            <p class="text-sm text-slate-500 dark:text-slate-400"><?= $sapaan; ?></p>
            <h2 class="mt-0.5 truncate text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                Halo, <?= html_escape($admin_name); ?>
            </h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pantau pendaftaran, verifikasi, dan hasil penerimaan santri.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="<?= site_url('admin/setelan/periode'); ?>" class="<?= $btnSecondary; ?>">
                <span class="icon-[ph--calendar-blank-bold] size-4"></span>
                Kelola periode
            </a>
            <a href="<?= site_url('admin/data-pendaftar'); ?>" class="<?= $btnPrimary; ?>">
                <span class="icon-[ph--users-three-bold] size-4"></span>
                Lihat pendaftar
            </a>
        </div>
    </section>

    <!-- ===== FILTER ===== -->
    <section class="<?= $card; ?> p-4">
        <form action="<?= site_url('admin/dashboard'); ?>" method="get">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                <p class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 dark:text-slate-200 lg:pl-2 lg:pr-2">
                    <span class="icon-[ph--funnel-bold] size-4 text-emerald-800 dark:text-emerald-400"></span>
                    Saring data
                </p>

                <div class="grid flex-1 gap-3 sm:grid-cols-2">
                    <div class="relative">
                        <select name="tahun_ajaran" id="tahun_ajaran" aria-label="Tahun ajaran" class="<?= $field; ?>">
                            <option value="">Semua tahun ajaran</option>
                            <?php foreach (($filter_options['tahun_ajaran'] ?? []) as $tahun): ?>
                                <option
                                    value="<?= html_escape($tahun); ?>"
                                    <?= (string) ($filter['tahun_ajaran'] ?? '') === (string) $tahun ? 'selected' : ''; ?>>
                                    <?= html_escape($tahun); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-4 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
                    </div>

                    <div class="relative">
                        <select name="gelombang" id="gelombang" aria-label="Gelombang" class="<?= $field; ?>">
                            <option value="">Semua gelombang</option>
                            <?php foreach (($filter_options['gelombang'] ?? []) as $gelombang): ?>
                                <option
                                    value="<?= html_escape($gelombang); ?>"
                                    <?= (string) ($filter['gelombang'] ?? '') === (string) $gelombang ? 'selected' : ''; ?>>
                                    Gelombang <?= html_escape($gelombang); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-4 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="<?= $btnPrimary; ?> flex-1 lg:flex-none">
                        Terapkan
                    </button>
                    <a href="<?= site_url('admin/dashboard?reset=1'); ?>" class="<?= $btnSecondary; ?>">
                        <span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span>
                        Reset
                    </a>
                </div>
            </div>

            <?php if (!empty($filter['tahun_ajaran']) || !empty($filter['gelombang'])): ?>
                <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <span class="text-xs text-slate-500 dark:text-slate-400">Menampilkan:</span>
                    <?php if (!empty($filter['tahun_ajaran'])): ?>
                        <span class="<?= $chipEmerald; ?>"><?= html_escape($filter['tahun_ajaran']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($filter['gelombang'])): ?>
                        <span class="<?= $chipEmerald; ?>">Gelombang <?= html_escape($filter['gelombang']); ?></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </form>
    </section>

    <!-- ===== STATISTIK ===== -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <?php foreach ($stats as $stat): ?>
            <article class="<?= $card; ?> p-5 transition-colors hover:border-emerald-800/40 dark:hover:border-emerald-400/30">
                <div class="flex items-center justify-between gap-3">
                    <span class="<?= $iconChip; ?>">
                        <span class="<?= $stat[3]; ?> size-5"></span>
                    </span>

                    <?php if ($stat[4] && (int) $stat[1] > 0): ?>
                        <a href="<?= $stat[4]; ?>" class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20 transition-colors hover:bg-amber-100 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20 dark:hover:bg-amber-500/20 <?= $focusRing; ?>">
                            <span class="size-1.5 rounded-full bg-amber-500 dark:bg-amber-400"></span>
                            Tinjau
                        </a>
                    <?php endif; ?>
                </div>

                <p class="mt-5 text-3xl font-semibold tabular-nums tracking-tight text-slate-900 dark:text-white"><?= $formatNumber($stat[1]); ?></p>
                <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-200"><?= $stat[0]; ?></p>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400"><?= $stat[2]; ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- ===== TREN + PERIODE ===== -->
    <div class="grid gap-6 lg:grid-cols-3">

        <!-- Tren pendaftaran -->
        <section class="<?= $card; ?> p-5 sm:p-6 lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">Tren pendaftaran</h3>
                    <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400"><?= $formatNumber($sumTrend); ?> pendaftaran dalam enam bulan terakhir.</p>
                </div>
                <?php if ($trendCount > 1): ?>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold <?= $deltaClass; ?>">
                        <span class="<?= $deltaIcon; ?> size-3.5"></span>
                        <?= $deltaText; ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if ($trendCount): ?>
                <div class="relative mt-6">
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 top-8" aria-hidden="true">
                        <div class="absolute inset-x-0 top-0 border-t border-dashed border-slate-100 dark:border-slate-800"></div>
                        <div class="absolute inset-x-0 top-1/3 border-t border-dashed border-slate-100 dark:border-slate-800"></div>
                        <div class="absolute inset-x-0 top-2/3 border-t border-dashed border-slate-100 dark:border-slate-800"></div>
                        <div class="absolute inset-x-0 bottom-0 border-t border-slate-200 dark:border-slate-700"></div>
                    </div>

                    <div class="relative grid h-60 gap-3 sm:gap-5 <?= $colsClass; ?>">
                        <?php foreach ($trend as $i => $month): ?>
                            <?php
                            $step   = max(1, min(10, (int) ceil(((int) $month['total'] / $maxTrend) * 10)));
                            $isLast = $i === $trendCount - 1;
                            ?>
                            <div class="group/bar flex h-full flex-col items-center justify-end pt-8">
                                <div
                                    title="<?= html_escape($month['label'] . ': ' . $month['total'] . ' pendaftaran'); ?>"
                                    class="relative w-full max-w-14 rounded-t-xl transition-colors <?= $barHeights[$step]; ?> <?= $isLast
                                        ? 'bg-emerald-800 hover:bg-emerald-900 dark:bg-emerald-400 dark:hover:bg-emerald-300'
                                        : 'bg-emerald-100 hover:bg-emerald-300 dark:bg-emerald-400/20 dark:hover:bg-emerald-400/40'; ?>">
                                    <span class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-semibold tabular-nums <?= $isLast
                                        ? 'text-emerald-800 dark:text-emerald-300'
                                        : 'text-slate-400 group-hover/bar:text-slate-700 dark:text-slate-500 dark:group-hover/bar:text-slate-200'; ?>"><?= $formatNumber($month['total']); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-2 grid gap-3 sm:gap-5 <?= $colsClass; ?>">
                        <?php foreach ($trend as $i => $month): ?>
                            <span class="text-center text-[11px] sm:text-xs <?= $i === $trendCount - 1
                                ? 'font-semibold text-slate-900 dark:text-white'
                                : 'text-slate-400 dark:text-slate-500'; ?>"><?= html_escape($month['label']); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="mt-6 flex h-60 flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 text-center dark:border-slate-700">
                    <span class="icon-[ph--chart-bar-bold] size-8 text-slate-300 dark:text-slate-600"></span>
                    <p class="mt-2 text-sm font-medium text-slate-700 dark:text-slate-200">Belum ada data tren</p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Grafik muncul setelah pendaftaran pertama masuk.</p>
                </div>
            <?php endif; ?>
        </section>

        <!-- Kolom kanan: periode aktif + tindak lanjut -->
        <div class="space-y-6">

            <!-- Periode aktif (kartu hijau pekat sebagai fokus halaman) -->
            <section class="rounded-2xl bg-emerald-900 p-5 text-white dark:bg-emerald-950 dark:ring-1 dark:ring-inset dark:ring-emerald-400/20 sm:p-6">
                <h3 class="text-base font-semibold">Periode pendaftaran</h3>

                <?php if ($periode): ?>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-0.5 text-xs font-semibold text-emerald-100 ring-1 ring-inset ring-white/15">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Sedang dibuka
                        </span>
                        <span class="rounded-full bg-white/10 px-3 py-0.5 text-xs font-medium text-emerald-100/80">Gelombang <?= (int) $periode->gelombang; ?></span>
                    </div>

                    <p class="mt-3 text-sm font-semibold"><?= html_escape($periode->nama_periode); ?></p>
                    <p class="text-xs text-emerald-100/60">Tahun ajaran <?= html_escape($periode->tahun_ajaran); ?></p>

                    <div class="mt-5 flex items-end justify-between gap-3">
                        <p class="text-3xl font-semibold tabular-nums leading-none tracking-tight"><?= $formatNumber($sisaHari); ?><span class="ml-1.5 text-sm font-medium tracking-normal text-emerald-100/70">hari lagi</span></p>
                        <p class="text-xs font-medium tabular-nums text-emerald-100/70"><?= $progress; ?>% berjalan</p>
                    </div>

                    <div class="mt-3 grid grid-cols-10 gap-1" role="progressbar" aria-valuenow="<?= $progress; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Progres periode">
                        <?php for ($s = 1; $s <= 10; $s++): ?>
                            <span class="h-1.5 rounded-full <?= $s <= $filledSeg ? 'bg-emerald-400' : 'bg-white/15'; ?>"></span>
                        <?php endfor; ?>
                    </div>
                    <div class="mt-2 flex items-center justify-between text-xs text-emerald-100/60">
                        <span><?= $formatDate($periode->tanggal_mulai); ?></span>
                        <span><?= $formatDate($periode->tanggal_selesai); ?></span>
                    </div>
                <?php else: ?>
                    <div class="mt-3 flex flex-col items-center rounded-2xl border border-dashed border-white/20 px-4 py-6 text-center">
                        <span class="icon-[ph--calendar-x-bold] size-7 text-emerald-200/60"></span>
                        <p class="mt-2 text-sm font-medium">Belum ada periode dibuka</p>
                        <p class="mt-0.5 text-xs text-emerald-100/60">Buat atau aktifkan periode agar pendaftaran dapat berjalan.</p>
                        <a href="<?= site_url('admin/setelan/periode'); ?>" class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-emerald-900 transition-colors hover:bg-emerald-100 <?= $focusDark; ?>">
                            Buka periode
                            <span class="icon-[ph--arrow-up-right-bold] size-4"></span>
                        </a>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Perlu tindak lanjut -->
            <section class="<?= $card; ?> p-5 sm:p-6">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">Perlu tindak lanjut</h3>
                <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Ringkasan yang masih butuh perhatian.</p>

                <dl class="mt-4 divide-y divide-slate-100 dark:divide-slate-800">
                    <div class="flex items-center justify-between gap-3 py-3 first:pt-0">
                        <dt class="flex items-center gap-2.5 text-sm text-slate-600 dark:text-slate-300">
                            <span class="icon-[ph--x-circle-bold] size-4 text-rose-500 dark:text-rose-400"></span>
                            Dinyatakan tidak diterima
                        </dt>
                        <dd class="text-sm font-semibold tabular-nums text-slate-900 dark:text-white"><?= $formatNumber($dashboard['tidak_diterima']); ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-3 last:pb-0">
                        <dt class="flex items-center gap-2.5 text-sm text-slate-600 dark:text-slate-300">
                            <span class="icon-[ph--clock-countdown-bold] size-4 text-amber-500 dark:text-amber-400"></span>
                            Daftar ulang belum lengkap
                        </dt>
                        <dd class="text-sm font-semibold tabular-nums text-slate-900 dark:text-white"><?= $formatNumber($dashboard['daftar_ulang_proses']); ?></dd>
                    </div>
                </dl>

                <a href="<?= site_url('admin/data-pendaftar'); ?>" class="<?= $linkText; ?> mt-4">
                    Buka data pendaftar
                    <span class="icon-[ph--arrow-right-bold] size-4"></span>
                </a>
            </section>
        </div>
    </div>

    <!-- ===== PENDAFTARAN TERBARU ===== -->
    <section class="overflow-hidden <?= $card; ?>">

        <!-- Header kartu -->
        <div class="flex flex-col justify-between gap-2 border-b border-slate-200 px-4 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:px-6">
            <div class="min-w-0">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">Pendaftaran terbaru</h3>
                <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Enam pengajuan terbaru yang tercatat di sistem.</p>
            </div>

            <a href="<?= site_url('admin/data-pendaftar'); ?>" class="<?= $linkText; ?> w-fit shrink-0">
                Lihat semua
                <span class="icon-[ph--arrow-right-bold] size-4"></span>
            </a>
        </div>

        <?php if (!empty($dashboard['pendaftaran_terbaru'])): ?>

            <!-- Judul kolom (hanya layar lebar) -->
            <div class="hidden grid-cols-[minmax(0,1fr)_10rem_4rem_10rem_6.5rem] gap-x-4 border-b border-slate-100 bg-slate-50 px-6 py-2 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400 lg:grid">
                <span>Calon santri</span>
                <span>No. pendaftaran</span>
                <span>Jenjang</span>
                <span>Status</span>
                <span class="text-right">Tanggal</span>
            </div>

            <ul class="divide-y divide-slate-100 dark:divide-slate-800">
                <?php foreach ($dashboard['pendaftaran_terbaru'] as $row): ?>
                    <?php
                    $shownStatus = $row->status_akhir === 'proses' && $row->status_pendaftaran === 'terkirim'
                        ? 'terkirim'
                        : $row->status_akhir;
                    $tone = $statusTone($shownStatus);
                    ?>

                    <!--
                        Mobile : kartu bertumpuk (nama + tanggal, lalu NISN/no. daftar, lalu badge).
                        Desktop (lg): satu baris grid 5 kolom.
                    -->
                    <li class="flex flex-col gap-2 px-4 py-3.5 transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5 sm:px-6 lg:grid lg:grid-cols-[minmax(0,1fr)_10rem_4rem_10rem_6.5rem] lg:items-center lg:gap-x-4 lg:gap-y-0 lg:py-3">

                        <!-- Calon santri -->
                        <div class="min-w-0">

                            <div class="flex items-baseline justify-between gap-3">
                                <p class="min-w-0 flex-1 truncate text-sm font-semibold text-slate-900 dark:text-white">
                                    <?= html_escape($toTitle($row->nama_lengkap)); ?>
                                </p>

                                <!-- Tanggal (mobile) -->
                                <time class="shrink-0 whitespace-nowrap text-xs tabular-nums text-slate-500 dark:text-slate-400 lg:hidden">
                                    <?= $formatDate($row->created_at); ?>
                                </time>
                            </div>

                            <p class="mt-0.5 flex flex-wrap items-center gap-x-1.5 text-xs text-slate-500 dark:text-slate-400">
                                <span class="tabular-nums">NISN <?= html_escape($row->nisn); ?></span>

                                <!-- No. pendaftaran (mobile; di desktop punya kolom sendiri) -->
                                <span class="lg:hidden" aria-hidden="true">&middot;</span>
                                <span class="font-medium tabular-nums text-slate-600 dark:text-slate-300 lg:hidden">
                                    <?= html_escape($row->no_pendaftaran); ?>
                                </span>
                            </p>

                        </div>

                        <!-- No. pendaftaran (desktop) -->
                        <p class="hidden text-sm tabular-nums text-slate-600 dark:text-slate-300 lg:block">
                            <?= html_escape($row->no_pendaftaran); ?>
                        </p>

                        <!-- Jenjang + status: baris badge di mobile, kolom terpisah di desktop -->
                        <div class="flex flex-wrap items-center gap-2 lg:contents">

                            <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700 dark:bg-white/5 dark:text-slate-300">
                                <?= html_escape($row->jenjang); ?>
                            </span>

                            <span class="inline-flex w-fit max-w-full items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $tone[0]; ?>">
                                <span class="size-1.5 shrink-0 rounded-full <?= $tone[1]; ?>"></span>
                                <span class="truncate"><?= html_escape($statusLabel($shownStatus)); ?></span>
                            </span>

                        </div>

                        <!-- Tanggal (desktop) -->
                        <p class="hidden whitespace-nowrap text-right text-sm text-slate-500 dark:text-slate-400 lg:block">
                            <?= $formatDate($row->created_at); ?>
                        </p>

                    </li>
                <?php endforeach; ?>
            </ul>

        <?php else: ?>

            <div class="flex flex-col items-center px-6 py-12 text-center">
                <span class="icon-[ph--users-three-bold] size-8 text-slate-300 dark:text-slate-600"></span>
                <p class="mt-3 text-sm font-medium text-slate-800 dark:text-slate-100">Belum ada pendaftaran</p>
                <p class="mt-1 max-w-sm text-xs text-slate-500 dark:text-slate-400">Data pengajuan akan muncul di sini setelah calon santri mengirim pendaftaran.</p>
            </div>

        <?php endif; ?>

    </section>
</div>