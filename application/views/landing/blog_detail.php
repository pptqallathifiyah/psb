
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Variabel:
 * $tulisan, $tags, $lain, $url, $site
 */

$tanggal = $tulisan->diterbitkan_pada ?: $tulisan->created_at;
$linkWa = 'https://wa.me/?text=' . rawurlencode(
    $tulisan->judul . ' ' . current_url()
);

$jumlahArtikelLain = !empty($lain) ? count($lain) : 0;
?>

<!-- ============ HEADER ARTIKEL ============ -->
<section class="pola bg-emerald-900 text-white">
    <div class="mx-auto max-w-6xl px-4 pb-16 pt-8 sm:px-6 sm:pb-20 sm:pt-10 lg:px-8">

        <nav class="flex flex-wrap items-center gap-2 text-sm text-emerald-100"
             aria-label="Breadcrumb">

            <a href="<?= html_escape($url['beranda']); ?>"
               class="transition hover:text-amber-300">
                Beranda
            </a>

            <span class="icon-[ph--caret-right] text-xs text-emerald-300"></span>

            <a href="<?= html_escape($url['beranda']); ?>"
               data-scroll="blog"
               class="transition hover:text-amber-300">
                Blog
            </a>

            <span class="icon-[ph--caret-right] text-xs text-emerald-300"></span>

            <span class="max-w-48 truncate text-amber-300">
                Artikel
            </span>

        </nav>

        <?php if (!empty($tulisan->kategori_nama) && !empty($tulisan->kategori_slug)): ?>
            <a
                href="<?= site_url('blog/kategori/' . rawurlencode($tulisan->kategori_slug)); ?>"
                class="mt-6 inline-flex items-center gap-1.5 rounded-md bg-amber-500 px-3 py-1.5 text-xs font-bold text-emerald-950 transition hover:bg-amber-400"
            >
                <span class="icon-[ph--folder-simple] text-sm"></span>
                <?= html_escape($tulisan->kategori_nama); ?>
            </a>
        <?php endif; ?>

        <h1 class="mt-4 max-w-4xl font-serif text-2xl font-bold leading-tight sm:text-3xl lg:text-4xl">
            <?= html_escape($tulisan->judul); ?>
        </h1>

        <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-emerald-100">

            <span class="inline-flex items-center gap-1.5">
                <span class="icon-[ph--calendar-blank] text-base text-amber-400"></span>
                <?= tgl_indo($tanggal, false, true); ?>
            </span>

            <?php if (!empty($tulisan->penulis_nama)): ?>
                <span class="inline-flex items-center gap-1.5">
                    <span class="icon-[ph--user] text-base text-amber-400"></span>
                    <?= html_escape($tulisan->penulis_nama); ?>
                </span>
            <?php endif; ?>

            <span class="inline-flex items-center gap-1.5">
                <span class="icon-[ph--eye] text-base text-amber-400"></span>
                <?= number_format((int) $tulisan->views, 0, ',', '.'); ?> kali dibaca
            </span>

        </div>

    </div>
</section>


<!-- ============ KONTEN ARTIKEL ============ -->
<section class="relative z-10 -mt-8 pb-16 sm:pb-20">

    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">

            <!-- KOLOM KIRI: ARTIKEL UTAMA -->
            <main class="min-w-0 lg:col-span-8">

                <article class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-lg">

                    <div class="p-5 sm:p-8 lg:p-10">

                        <!-- Isi artikel -->
                        <div class="isi-konten">
                            <?= $tulisan->isi; ?>
                        </div>

                        <!-- TAG ARTIKEL -->
                        <?php if (!empty($tags)): ?>

                            <div class="mt-10 border-t border-stone-100 pt-6">

                                <p class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-stone-500">
                                    <span class="icon-[ph--tag] text-base text-amber-600"></span>
                                    Topik Artikel
                                </p>

                                <div class="flex flex-wrap gap-2">

                                    <?php foreach ($tags as $t): ?>
                                        <span class="rounded-md border border-stone-200 bg-stone-50 px-3 py-1.5 text-xs font-semibold text-stone-600">
                                            <?= html_escape($t->nama); ?>
                                        </span>
                                    <?php endforeach; ?>

                                </div>

                            </div>

                        <?php endif; ?>


                        <!-- BAGIKAN DAN KEMBALI -->
                        <div class="mt-8 flex flex-col gap-3 border-t border-stone-100 pt-6 sm:flex-row sm:items-center sm:justify-between">

                            <a href="<?= html_escape($url['beranda']); ?>"
                               data-scroll="blog"
                               class="inline-flex items-center gap-2 text-sm font-bold text-emerald-800 transition hover:text-emerald-950">

                                <span class="icon-[ph--arrow-left] text-base"></span>
                                Kembali ke blog

                            </a>

                            <a href="<?= html_escape($linkWa); ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex w-fit items-center justify-center gap-2 rounded-lg border border-emerald-800 px-4 py-2.5 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-50">

                                <span class="icon-[ph--whatsapp-logo] text-lg"></span>
                                Bagikan Artikel

                            </a>

                        </div>

                    </div>

                </article>


                <!-- INFORMASI PENULIS -->
                <?php if (!empty($tulisan->penulis_nama)): ?>

                    <div class="mt-6 flex items-center gap-4 rounded-xl border border-stone-200 bg-white p-5">

                        <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-800">
                            <span class="icon-[ph--user-circle] text-3xl"></span>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs font-medium text-stone-500">
                                Artikel ditulis oleh
                            </p>

                            <p class="mt-0.5 font-bold text-emerald-950">
                                <?= html_escape($tulisan->penulis_nama); ?>
                            </p>

                            <p class="mt-1 text-xs text-stone-500">
                                Kontributor informasi PPTQ Al Lathifiyyah
                            </p>
                        </div>

                    </div>

                <?php endif; ?>

            </main>


            <!-- KOLOM KANAN: SIDEBAR -->
            <aside class="min-w-0 space-y-6 lg:col-span-4 lg:sticky lg:top-6">

                <!-- ARTIKEL LAINNYA -->
                <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

                    <div class="border-b border-stone-100 p-5">

                        <p class="text-xs font-bold uppercase tracking-widest text-amber-700">
                            Jelajahi Blog
                        </p>

                        <h2 class="mt-1 font-serif text-xl font-bold text-emerald-950">
                            Artikel Terkait
                        </h2>

                        <p class="mt-1 text-xs leading-5 text-stone-500">
                            Bacaan lainnya yang mungkin menarik untuk Anda.
                        </p>

                    </div>

                    <?php if (!empty($lain)): ?>

                        <div class="divide-y divide-stone-100">

                            <?php foreach ($lain as $index => $l): ?>

                                <a href="<?= site_url(
                                    'blog/' .
                                    rawurlencode($l->kategori_slug) . '/' .
                                    rawurlencode($l->slug)
                                ); ?>"
                                class="group flex gap-3 p-4 transition hover:bg-emerald-50/70">

                                    <!-- COVER ARTIKEL -->
                                    <div class="relative h-20 w-24 shrink-0 overflow-hidden rounded-lg bg-stone-100">

                                        <?php if (!empty($l->gambar_sampul)): ?>

                                            <img
                                                src="<?= html_escape(url_media($l->gambar_sampul)); ?>"
                                                alt="<?= html_escape($l->judul); ?>"
                                                loading="lazy"
                                                class="h-full w-full object-cover transition duration-300 group-hover:scale-110"
                                            >

                                        <?php else: ?>

                                            <div class="flex h-full w-full items-center justify-center text-stone-300">
                                                <span class="icon-[ph--image] text-3xl"></span>
                                            </div>

                                        <?php endif; ?>

                                    </div>

                                    <!-- INFORMASI ARTIKEL -->
                                    <div class="min-w-0 flex-1">

                                        <h3 class="line-clamp-3 text-sm font-semibold leading-5 text-stone-800 transition group-hover:text-emerald-800">
                                            <?= html_escape($l->judul); ?>
                                        </h3>

                                        <p class="mt-2 flex items-center gap-1.5 text-xs text-stone-400">
                                            <span class="icon-[ph--calendar-blank]"></span>
                                            <?= tgl_indo($l->diterbitkan_pada ?: $l->created_at, true); ?>
                                        </p>

                                    </div>

                                    <!-- IKON LINK -->
                                    <span class="icon-[ph--arrow-up-right] mt-1 shrink-0 text-base text-stone-300 transition group-hover:text-emerald-700"></span>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="px-5 py-8 text-center">
                            <span class="icon-[ph--article] text-3xl text-stone-300"></span>

                            <p class="mt-2 text-sm text-stone-500">
                                Belum ada artikel lainnya.
                            </p>
                        </div>

                    <?php endif; ?>

                    <div class="border-t border-stone-100 p-4">

                        <a href="<?= html_escape($url['beranda']); ?>"
                           data-scroll="blog"
                           class="flex items-center justify-center gap-2 rounded-lg bg-emerald-50 px-4 py-2.5 text-sm font-bold text-emerald-800 transition hover:bg-emerald-100">

                            Lihat Semua Artikel
                            <span class="icon-[ph--arrow-right]"></span>

                        </a>

                    </div>

                </div>


                <!-- PANEL INFORMASI PSB -->
                <div class="overflow-hidden rounded-xl bg-emerald-900 text-white shadow-sm">

                    <div class="relative p-5">

                        <div class="absolute -right-8 -top-8 size-32 rounded-full bg-white/5"></div>

                        <div class="relative">

                            <span class="inline-flex size-10 items-center justify-center rounded-lg bg-amber-500 text-emerald-950">
                                <span class="icon-[ph--graduation-cap] text-xl"></span>
                            </span>

                            <h2 class="mt-4 font-serif text-xl font-bold">
                                Penerimaan Santri Baru
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-emerald-100">
                                Bergabunglah bersama keluarga besar PPTQ Al Lathifiyyah. Dapatkan informasi dan layanan pendaftaran melalui portal resmi kami.
                            </p>

                            <a href="<?= html_escape($url['daftar']); ?>"
                               class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-amber-500 px-4 py-3 text-sm font-bold text-emerald-950 transition hover:bg-amber-400">

                                Informasi Pendaftaran
                                <span class="icon-[ph--arrow-right-bold]"></span>

                            </a>

                        </div>

                    </div>

                </div>


                <!-- PANEL NAVIGASI -->
                <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">

                    <h2 class="font-serif text-lg font-bold text-emerald-950">
                        Jelajahi Website
                    </h2>

                    <p class="mt-1 text-xs text-stone-500">
                        Temukan informasi lainnya melalui portal resmi kami.
                    </p>

                    <div class="mt-4 space-y-1">

                        <a href="<?= html_escape($url['beranda']); ?>"
                           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-stone-600 transition hover:bg-emerald-50 hover:text-emerald-800">

                            <span class="icon-[ph--house] text-lg"></span>
                            Beranda

                        </a>

                        <a href="<?= html_escape($url['beranda']); ?>"
                           data-scroll="jadwal"
                           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-stone-600 transition hover:bg-emerald-50 hover:text-emerald-800">

                            <span class="icon-[ph--calendar-check] text-lg"></span>
                            Jadwal Pendaftaran

                        </a>

                        <a href="<?= html_escape($url['login']); ?>"
                           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-stone-600 transition hover:bg-emerald-50 hover:text-emerald-800">

                            <span class="icon-[ph--sign-in] text-lg"></span>
                            Masuk Portal Santri

                        </a>

                    </div>

                </div>

            </aside>

        </div>

    </div>

</section>
