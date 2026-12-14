<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Variabel: $item (pengumuman), $lain (pengumuman lainnya), $url, $site */

$adaFile = !empty($item->file_path);
?>

<!-- Kepala halaman -->
<section class="pola bg-emerald-900 text-white">
    <div class="mx-auto max-w-6xl px-4 pb-16 pt-8 sm:px-6 sm:pb-20 sm:pt-10 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-sm text-emerald-100" aria-label="Breadcrumb">
            <a href="<?= html_escape($url['beranda']); ?>" class="transition hover:text-amber-300">Beranda</a>
            <span class="icon-[ph--caret-right] text-xs text-emerald-300"></span>
            <a href="<?= html_escape($url['beranda']); ?>" data-scroll="pengumuman" class="transition hover:text-amber-300">Pengumuman</a>
        </nav>

        <div class="mt-5 flex flex-wrap items-center gap-2">
            <span class="rounded-md bg-amber-500 px-2.5 py-1 text-xs font-bold text-emerald-950">Pengumuman</span>
            <?php if ((int) $item->prioritas > 0): ?>
                <span class="rounded-md bg-rose-500 px-2.5 py-1 text-xs font-bold text-white">Penting</span>
            <?php endif; ?>
        </div>

        <h1 class="mt-3 max-w-3xl font-serif text-2xl font-bold leading-tight sm:text-3xl lg:text-4xl">
            <?= html_escape($item->judul); ?>
        </h1>

        <p class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-1 text-sm text-emerald-100">
            <span class="inline-flex items-center gap-1.5">
                <span class="icon-[ph--calendar-blank] text-base text-amber-400"></span>
                <?= tgl_indo($item->tanggal_pengumuman, false, true); ?>
            </span>
            <?php if (!empty($item->nomor_pengumuman)): ?>
                <span class="inline-flex items-center gap-1.5">
                    <span class="icon-[ph--hash] text-base text-amber-400"></span>
                    <?= html_escape($item->nomor_pengumuman); ?>
                </span>
            <?php endif; ?>
        </p>
    </div>
</section>

<section class="relative z-10 -mt-8 pb-14 sm:pb-20">
    <div class="mx-auto grid max-w-6xl grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">

        <article class="rounded-lg border border-stone-200 bg-white p-5 shadow-lg sm:p-8 lg:col-span-2">
            <?php if (!empty($item->ringkasan)): ?>
                <p class="rounded-md border-l-4 border-amber-500 bg-amber-50 p-4 text-sm leading-7 text-stone-700">
                    <?= html_escape($item->ringkasan); ?>
                </p>
            <?php endif; ?>

            <!-- Isi berasal dari editor admin. Pastikan disanitasi saat disimpan. -->
            <div class="isi-konten <?= !empty($item->ringkasan) ? 'mt-6' : ''; ?>"><?= $item->isi; ?></div>

            <?php if ($adaFile): ?>
                <a
                    href="<?= html_escape(site_url('pengumuman/lampiran/' . (int) $item->id)); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-8 flex items-center gap-4 rounded-lg border border-stone-200 bg-stone-50 p-4 transition hover:border-emerald-300 hover:bg-emerald-50"
                >
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-emerald-800 text-amber-300">
                        <span class="icon-[ph--file-arrow-down] text-2xl"></span>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-bold text-emerald-950">
                            <?= html_escape($item->file_name ?: 'Lampiran pengumuman'); ?>
                        </span>
                        <span class="block text-xs text-stone-500">
                            <?= !empty($item->file_size) ? html_escape(byte_format($item->file_size)) : 'Unduh lampiran'; ?>
                        </span>
                    </span>
                    <span class="icon-[ph--download-simple] shrink-0 text-xl text-emerald-800"></span>
                </a>
            <?php endif; ?>

            <div class="mt-8 border-t border-stone-100 pt-5">
                <a href="<?= html_escape($url['beranda']); ?>" data-scroll="pengumuman" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-800 hover:text-emerald-950">
                    <span class="icon-[ph--arrow-left] text-base"></span>
                    Kembali ke daftar pengumuman
                </a>
            </div>
        </article>

        <aside class="lg:col-span-1">
            <div class="overflow-hidden rounded-lg border border-stone-200 bg-white shadow-lg">
                <div class="border-b border-stone-100 bg-stone-50 px-5 py-4">
                    <h2 class="font-serif text-lg font-bold text-emerald-950">Pengumuman Lainnya</h2>
                </div>

                <?php if (!empty($lain)): ?>
                    <div class="divide-y divide-stone-100">
                        <?php foreach ($lain as $l): ?>
                            <a href="<?= site_url('pengumuman/' . rawurlencode($l->slug)); ?>" class="flex items-start gap-3 px-5 py-4 transition hover:bg-emerald-50/60">
                                <span class="icon-[ph--megaphone-simple] mt-0.5 shrink-0 text-xl text-amber-600"></span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold leading-snug text-stone-800"><?= html_escape($l->judul); ?></span>
                                    <span class="mt-1 block text-xs text-stone-400"><?= tgl_indo($l->tanggal_pengumuman); ?></span>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="px-5 py-8 text-center text-sm text-stone-500">Tidak ada pengumuman lain.</p>
                <?php endif; ?>
            </div>
        </aside>

    </div>
</section>
