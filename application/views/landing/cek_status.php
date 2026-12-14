<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<section class="bg-stone-50 py-10 sm:py-14">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <a href="<?= html_escape(base_url()); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-800 transition hover:text-emerald-950">
            <span class="icon-[ph--arrow-left-bold]" aria-hidden="true"></span>
            Kembali ke beranda
        </a>

        <div class="mt-5 rounded-xl border border-stone-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="flex items-start gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-800">
                    <span class="icon-[ph--magnifying-glass-bold] text-2xl" aria-hidden="true"></span>
                </span>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-700">Layanan Pendaftar</p>
                    <h1 class="mt-1 font-serif text-2xl font-bold tracking-tight text-emerald-950 sm:text-3xl">Cek Status Pendaftaran</h1>
                    <p class="mt-2 text-sm leading-6 text-stone-600">Cari ringkasan perkembangan formulir dan seleksi dengan nomor pendaftaran.</p>
                </div>
            </div>

            <div class="mt-6">
                <?php $this->load->view('landing/partials/form_cek_status', ['no_pendaftaran_query' => $no_pendaftaran_query ?? '']); ?>
            </div>

            <?php if (!empty($pesan_pencarian_pendaftaran)): ?>
                <div role="alert" class="mt-5 flex items-start gap-2.5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <span class="icon-[ph--warning-circle-fill] mt-0.5 shrink-0 text-lg text-rose-600" aria-hidden="true"></span>
                    <p><?= html_escape($pesan_pencarian_pendaftaran); ?></p>
                </div>
            <?php elseif (!empty($hasil_pencarian_pendaftaran)): ?>
                <div class="mt-6">
                    <?php $this->load->view('landing/partials/hasil_cek_status', ['hasil_pencarian_pendaftaran' => $hasil_pencarian_pendaftaran]); ?>
                </div>
            <?php elseif (empty($sudah_mencari_pendaftaran)): ?>
                <p class="mt-5 rounded-lg bg-stone-50 px-4 py-3 text-sm leading-6 text-stone-600">Nomor pendaftaran dapat ditemukan pada akun atau pemberitahuan pendaftaran Anda.</p>
            <?php endif; ?>
        </div>

        <p class="mt-4 text-center text-xs leading-5 text-stone-500">Halaman ini menampilkan ringkasan status saja. Data pribadi dan informasi lengkap tersedia setelah masuk ke akun.</p>
    </div>
</section>
