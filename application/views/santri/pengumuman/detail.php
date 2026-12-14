<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Detail pengumuman santri.
 * Kerangka halaman (hero, kartu, lampiran) diselaraskan dengan dashboard santri.
 *
 * Variabel dari controller:
 *   $pengumuman
 */

$item = $pengumuman;

$bulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April',
    'Mei', 'Juni', 'Juli', 'Agustus',
    'September', 'Oktober', 'November', 'Desember',
];

$timestamp = !empty($item->tanggal_pengumuman) ? strtotime($item->tanggal_pengumuman) : false;
$tanggal   = $timestamp
    ? date('j', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp)
    : '-';

$nomor       = trim((string) ($item->nomor_pengumuman ?? ''));
$ringkasan   = trim((string) ($item->ringkasan ?? ''));
$prioritas   = (int) ($item->prioritas ?? 0);
$adaLampiran = !empty($item->file_path) && !empty($item->file_name);

$kepala = function ($judul, $desc, $icon = null, $iconCls = '') {
    $ikon = $icon
        ? '<span class="flex size-10 shrink-0 items-center justify-center rounded-xl ' . $iconCls . '"><span class="icon-[' . $icon . '] text-xl"></span></span>'
        : '';
    return '<div class="flex items-start gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">' . $ikon
        . '<div class="min-w-0"><h2 class="text-base font-bold text-slate-900">' . $judul
        . '</h2><p class="mt-0.5 text-sm text-slate-500">' . $desc . '</p></div></div>';
};
?>

<div class="space-y-5 sm:space-y-6">

    <!-- ===================================================================
         KEPALA HALAMAN (hero hijau, serasi dengan dashboard)
         =================================================================== -->
    <section class="relative overflow-hidden rounded-3xl bg-emerald-700 px-5 py-6 text-white shadow-sm sm:px-8 sm:py-8">
        <span class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-white/5" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-24 right-24 hidden size-64 rounded-full bg-white/5 sm:block" aria-hidden="true"></span>
        <span class="icon-[ph--megaphone-simple] pointer-events-none absolute -bottom-8 -right-3 hidden text-[190px] text-white/10 sm:block" aria-hidden="true"></span>

        <div class="relative z-10 min-w-0">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-emerald-100/90">
                <a href="<?= site_url('santri/dashboard'); ?>" class="transition hover:text-white">Dashboard</a>
                <span class="icon-[ph--caret-right] text-xs" aria-hidden="true"></span>
                <a href="<?= site_url('santri/pengumuman'); ?>" class="transition hover:text-white">Pengumuman</a>
                <span class="icon-[ph--caret-right] text-xs" aria-hidden="true"></span>
                <span class="font-semibold text-white" aria-current="page">Detail</span>
            </nav>

            <h1 class="mt-3 max-w-3xl break-words text-2xl font-extrabold leading-snug tracking-tight sm:text-3xl">
                <?= html_escape($item->judul); ?>
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                    <span class="icon-[ph--calendar-blank] shrink-0 text-base" aria-hidden="true"></span>
                    <?= html_escape($tanggal); ?>
                </span>

                <?php if ($nomor !== ''): ?>
                    <span class="inline-flex max-w-full items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                        <span class="icon-[ph--hash] shrink-0 text-base" aria-hidden="true"></span>
                        <span class="truncate"><?= html_escape($nomor); ?></span>
                    </span>
                <?php endif; ?>

                <?php if ($prioritas > 0): ?>
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/20 px-3 py-1.5 text-xs font-semibold text-amber-50 ring-1 ring-inset ring-amber-200/40">
                        <span class="icon-[ph--star-fill] shrink-0 text-base" aria-hidden="true"></span>
                        Penting
                    </span>
                <?php endif; ?>

                <?php if ($adaLampiran): ?>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                        <span class="icon-[ph--paperclip] shrink-0 text-base" aria-hidden="true"></span>
                        Ada lampiran
                    </span>
                <?php endif; ?>
            </div>

            <a href="<?= site_url('santri/pengumuman'); ?>" class="mt-5 flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-50 active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 sm:inline-flex sm:w-auto">
                <span class="icon-[ph--arrow-left] text-base" aria-hidden="true"></span>
                Kembali ke Pengumuman
            </a>
        </div>
    </section>


    <!-- ===================================================================
         RINGKASAN
         =================================================================== -->
    <?php if ($ringkasan !== ''): ?>
        <section aria-label="Ringkasan pengumuman" class="flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 p-4 shadow-sm sm:items-center sm:gap-4 sm:p-5">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                <span class="icon-[ph--text-align-left] text-2xl" aria-hidden="true"></span>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-bold uppercase tracking-wider text-sky-800 opacity-70">Ringkasan</p>
                <p class="mt-0.5 text-sm leading-6 text-sky-900"><?= nl2br(html_escape($ringkasan)); ?></p>
            </div>
        </section>
    <?php endif; ?>


    <!-- ===================================================================
         ISI PENGUMUMAN
         =================================================================== -->
    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <?= $kepala(
            'Isi Pengumuman',
            'Informasi resmi dari panitia PSB.',
            'ph--megaphone-simple',
            'bg-indigo-50 text-indigo-600'
        ); ?>

        <div class="px-4 py-5 sm:px-6 sm:py-6">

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

                <?= $item->isi; ?>

            </div>

            <!-- Lampiran -->
            <?php if ($adaLampiran): ?>
                <div class="mt-6 flex flex-col gap-3 rounded-xl border border-slate-200 p-3 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                            <span class="icon-[ph--file-pdf] text-xl" aria-hidden="true"></span>
                        </span>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-700"><?= html_escape($item->file_name); ?></p>
                            <?php if (!empty($item->file_size)): ?>
                                <p class="mt-0.5 text-xs text-slate-400"><?= number_format($item->file_size / 1024, 1, ',', '.'); ?> KB</p>
                            <?php else: ?>
                                <p class="mt-0.5 text-xs text-slate-400">Lampiran pengumuman</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <a
                        href="<?= site_url('santri/pengumuman/lampiran/' . (int) $item->id); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-10 shrink-0 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-600/20"
                    >
                        <span class="icon-[ph--eye] text-base" aria-hidden="true"></span>
                        Lihat Lampiran
                    </a>

                </div>
            <?php endif; ?>

        </div>

        <!-- Footer kartu -->
        <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="flex items-center gap-2 text-xs text-slate-500">
                <span class="icon-[ph--seal-check] text-base text-emerald-600" aria-hidden="true"></span>
                Informasi resmi panitia PSB
            </p>

            <a href="<?= site_url('santri/pengumuman'); ?>" class="inline-flex min-h-10 items-center gap-1.5 text-sm font-semibold text-emerald-700 transition hover:text-emerald-900">
                <span class="icon-[ph--arrow-left] text-base" aria-hidden="true"></span>
                Semua pengumuman
            </a>
        </div>

    </article>

</div>
