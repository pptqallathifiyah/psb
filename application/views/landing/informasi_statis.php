<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="bg-stone-50 px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
    <div class="mx-auto max-w-4xl">
        <header class="mb-7">
            <p class="text-sm font-semibold uppercase tracking-[.14em] text-emerald-800">PPTQ Al Lathifiyah Marzuqi</p>
            <h1 class="mt-2 font-serif text-3xl font-bold text-stone-900 sm:text-4xl"><?= html_escape($judul_halaman); ?></h1>
            <p class="mt-3 max-w-3xl leading-7 text-stone-600"><?= html_escape($subjudul_halaman); ?></p>
        </header>
        <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="space-y-5 text-sm leading-7 text-stone-700 sm:text-base">
                <?php foreach (($paragraf_halaman ?? []) as $paragraf): ?>
                    <p><?= nl2br(html_escape(trim((string) $paragraf))); ?></p>
                <?php endforeach; ?>
            </div>
            <div class="mt-8 flex flex-wrap gap-3 border-t border-stone-100 pt-5">
                <a href="<?= html_escape(site_url('kontak')); ?>" class="inline-flex items-center gap-2 rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                    Hubungi panitia <span class="icon-[ph--arrow-right]"></span>
                </a>
                <a href="<?= html_escape(site_url('alur')); ?>" class="inline-flex items-center gap-2 rounded-full border border-stone-300 px-5 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">
                    Lihat alur pendaftaran
                </a>
            </div>
        </article>
    </div>
</section>
