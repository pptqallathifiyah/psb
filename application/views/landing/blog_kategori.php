
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!-- HEADER KATEGORI -->
<section class="pola bg-emerald-900 text-white">
    <div class="mx-auto max-w-6xl px-4 pb-16 pt-8 sm:px-6 sm:pb-20 sm:pt-10 lg:px-8">

        <nav class="flex items-center gap-2 text-sm text-emerald-100">
            <a href="<?= html_escape($url['beranda']); ?>"
               class="transition hover:text-amber-300">
                Beranda
            </a>

            <span class="icon-[ph--caret-right] text-xs"></span>

            <a href="<?= html_escape($url['beranda']); ?>"
               data-scroll="blog"
               class="transition hover:text-amber-300">
                Blog
            </a>

            <span class="icon-[ph--caret-right] text-xs"></span>

            <span class="text-amber-300"><?= html_escape($kategori->nama); ?></span>
        </nav>

        <div class="mt-7">
            <span class="inline-flex items-center gap-2 rounded-md bg-amber-500 px-3 py-1.5 text-xs font-bold text-emerald-950">
                <span class="icon-[ph--folder-simple]"></span>
                KATEGORI BLOG
            </span>

            <h1 class="mt-4 font-serif text-3xl font-bold sm:text-4xl">
                <?= html_escape($kategori->nama); ?>
            </h1>

            <p class="mt-3 text-sm text-emerald-100">
                Temukan berbagai informasi dan artikel dalam kategori ini.
            </p>
        </div>

    </div>
</section>

<!-- DAFTAR ARTIKEL -->
<section class="relative z-10 -mt-8 pb-16 sm:pb-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-lg sm:p-8">

            <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-xl font-bold text-emerald-950">
                        Artikel <?= html_escape($kategori->nama); ?>
                    </h2>
                    <p class="mt-1 text-sm text-stone-500">
                        <?= count($artikel); ?> artikel ditemukan
                    </p>
                </div>

                <a href="<?= html_escape($url['beranda']); ?>"
                   data-scroll="blog"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-800 hover:text-emerald-950">
                    <span class="icon-[ph--arrow-left]"></span>
                    Kembali ke blog
                </a>
            </div>

            <?php if (!empty($artikel)): ?>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    <?php foreach ($artikel as $item): ?>

                        <a
                            href="<?= site_url(
                                'blog/' .
                                rawurlencode($item->kategori_slug) . '/' .
                                rawurlencode($item->slug)
                            ); ?>"
                            class="group overflow-hidden rounded-xl border border-stone-200 bg-white transition hover:-translate-y-1 hover:shadow-lg"
                        >

                            <div class="aspect-[16/10] overflow-hidden bg-stone-100">

                                <?php if (!empty($item->gambar_sampul)): ?>

                                    <img
                                        src="<?= html_escape(url_media($item->gambar_sampul)); ?>"
                                        alt="<?= html_escape($item->judul); ?>"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >

                                <?php else: ?>

                                    <div class="flex h-full items-center justify-center text-stone-300">
                                        <span class="icon-[ph--image] text-5xl"></span>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="p-5">

                                <span class="text-xs font-bold text-amber-700">
                                    <?= html_escape($item->kategori_nama); ?>
                                </span>

                                <h3 class="mt-2 line-clamp-2 font-serif text-lg font-bold leading-6 text-emerald-950 transition group-hover:text-emerald-700">
                                    <?= html_escape($item->judul); ?>
                                </h3>

                                <?php if (!empty($item->ringkasan)): ?>
                                    <p class="mt-2 line-clamp-3 text-sm leading-6 text-stone-500">
                                        <?= html_escape($item->ringkasan); ?>
                                    </p>
                                <?php endif; ?>

                                <div class="mt-5 flex items-center justify-between border-t border-stone-100 pt-4">

                                    <span class="text-xs text-stone-400">
                                        <span class="icon-[ph--calendar-blank] mr-1"></span>
                                        <?= tgl_indo($item->diterbitkan_pada ?: $item->created_at, true); ?>
                                    </span>

                                    <span class="icon-[ph--arrow-up-right] text-lg text-stone-400 transition group-hover:text-emerald-700"></span>

                                </div>

                            </div>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="py-16 text-center">
                    <span class="icon-[ph--article] text-5xl text-stone-300"></span>

                    <h3 class="mt-4 font-serif text-lg font-bold text-emerald-950">
                        Belum Ada Artikel
                    </h3>

                    <p class="mt-2 text-sm text-stone-500">
                        Belum ada artikel yang diterbitkan dalam kategori ini.
                    </p>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>
