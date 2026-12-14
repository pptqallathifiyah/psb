<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Daftar pengumuman santri.
 * Kerangka halaman (hero, kartu, state kosong) diselaraskan dengan dashboard santri.
 *
 * Variabel dari controller:
 *   $daftarPengumuman
 */

$daftarPengumuman = $daftarPengumuman ?? [];
$jumlah           = count($daftarPengumuman);

$namaBulanPendek = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$namaHari        = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$tanggalHariIni  = $namaHari[(int) date('w')] . ', ' . date('d') . ' ' . $namaBulanPendek[(int) date('n') - 1] . ' ' . date('Y');

$formatTanggal = function ($tanggal) {
    if (empty($tanggal)) {
        return '-';
    }

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember',
    ];

    $time = strtotime($tanggal);
    if (!$time) {
        return '-';
    }

    return date('j', $time) . ' ' . $bulan[(int) date('n', $time)] . ' ' . date('Y', $time);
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

$kosong = function ($icon, $judul, $teks) {
    return '<div class="px-5 py-10 text-center sm:px-6"><span class="mx-auto flex size-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">'
        . '<span class="icon-[' . $icon . '] text-3xl"></span></span>'
        . '<p class="mt-3 text-sm font-semibold text-slate-800">' . $judul . '</p><p class="mt-1 text-sm text-slate-500">' . $teks . '</p></div>';
};
?>

<div class="w-full space-y-5 sm:space-y-6">

    <!-- ===================================================================
         KEPALA HALAMAN (hero hijau, serasi dengan dashboard)
         =================================================================== -->
    <section class="relative overflow-hidden rounded-3xl bg-emerald-700 px-5 py-6 text-white shadow-sm sm:px-8 sm:py-7">
        <span class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-white/5" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-24 right-24 hidden size-64 rounded-full bg-white/5 sm:block" aria-hidden="true"></span>
        <span class="icon-[ph--megaphone-simple] pointer-events-none absolute -bottom-8 -right-3 hidden text-[190px] text-white/10 sm:block" aria-hidden="true"></span>

        <div class="relative z-10 min-w-0">

            <h1 class="break-words text-2xl font-extrabold tracking-tight sm:text-3xl">Pengumuman</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-emerald-50/90">
                Informasi resmi dan pengumuman penerimaan santri baru dari panitia PSB.
            </p>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                    <span class="icon-[ph--megaphone-simple] shrink-0 text-base" aria-hidden="true"></span>
                    <?= $jumlah; ?> pengumuman
                </span>
            </div>
        </div>
    </section>


    <!-- ===================================================================
         DAFTAR PENGUMUMAN
         =================================================================== -->
    <section aria-label="Daftar pengumuman" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <?= $kepala(
            'Semua Pengumuman',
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

            <ul class="divide-y divide-slate-100">

                <?php foreach ($daftarPengumuman as $item): ?>
                    <?php
                        $nomor       = trim((string) ($item->nomor_pengumuman ?? ''));
                        $ringkasan   = trim((string) ($item->ringkasan ?? ''));
                        $prioritas   = (int) ($item->prioritas ?? 0);
                        $adaLampiran = !empty($item->file_path) && !empty($item->file_name);
                        $tautan      = site_url('santri/pengumuman/' . rawurlencode($item->slug));
                    ?>

                    <li>
                        <article class="flex items-start gap-3 px-4 py-4 transition hover:bg-slate-50/60 sm:px-6 sm:py-5">

                            <!-- Ikon -->
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-inset ring-indigo-100">
                                <span class="icon-[ph--megaphone-simple-bold] text-xl" aria-hidden="true"></span>
                            </span>

                            <!-- Informasi -->
                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm font-semibold leading-5 text-slate-800 sm:text-base">
                                        <?= html_escape($item->judul); ?>
                                    </h3>

                                    <?php if ($prioritas > 0): ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                            <span class="icon-[ph--star-fill] text-xs" aria-hidden="true"></span>
                                            Penting
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($nomor !== ''): ?>
                                    <p class="mt-1 text-xs font-medium text-slate-500">
                                        Nomor: <?= html_escape($nomor); ?>
                                    </p>
                                <?php endif; ?>

                                <p class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400">
                                    <span class="inline-flex items-center gap-1">
                                        <span class="icon-[ph--calendar-blank] text-sm" aria-hidden="true"></span>
                                        <?= html_escape($formatTanggal($item->tanggal_pengumuman ?? null)); ?>
                                    </span>

                                    <?php if ($adaLampiran): ?>
                                        <span class="inline-flex items-center gap-1">
                                            <span class="icon-[ph--paperclip] text-sm" aria-hidden="true"></span>
                                            Ada lampiran
                                        </span>
                                    <?php endif; ?>
                                </p>

                                <?php if ($ringkasan !== ''): ?>
                                    <p class="mt-2 text-sm leading-6 text-slate-500">
                                        <?= nl2br(html_escape($ringkasan)); ?>
                                    </p>
                                <?php endif; ?>

                                <a href="<?= $tautan; ?>" class="mt-3 inline-flex min-h-10 items-center gap-1.5 text-sm font-semibold text-indigo-700 transition hover:text-indigo-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-600/20">
                                    Baca selengkapnya
                                    <span class="icon-[ph--arrow-right] text-base" aria-hidden="true"></span>
                                </a>

                            </div>
                        </article>
                    </li>

                <?php endforeach; ?>

            </ul>

            <!-- Footer -->
            <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/50 px-4 py-3 sm:px-6">
                <p class="text-xs text-slate-500">
                    Menampilkan <?= $jumlah; ?> pengumuman
                </p>

                <a href="<?= site_url('santri/dashboard'); ?>" class="inline-flex min-h-10 items-center gap-1.5 text-sm font-semibold text-emerald-700 transition hover:text-emerald-900">
                    <span class="icon-[ph--arrow-left] text-base" aria-hidden="true"></span>
                    Dashboard
                </a>
            </div>

        <?php endif; ?>

    </section>

</div>
