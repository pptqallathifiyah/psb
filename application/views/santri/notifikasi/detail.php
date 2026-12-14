<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Detail notifikasi santri.
 *
 * Variabel dari controller:
 * $notif, $nama_lengkap
 *
 * Helper:
 * psb_format_tanggal(), psb_isi_html()
 */

// Format tanggal notifikasi
$tanggal = psb_format_tanggal($notif->created_at ?? null);

// Nama penerima
$nama = mb_strtoupper(
    trim((string) ($nama_lengkap ?? '')),
    'UTF-8'
);

$nama = $nama !== '' ? $nama : 'SANTRI';

// Judul notifikasi
$judul = trim((string) ($notif->judul ?? ''));

$judul = $judul !== ''
    ? $judul
    : 'PSB Al Lathifiyah Marzuqi - Pemberitahuan';

// Logo lembaga
$logo = base_url('assets/img/main-logo.png');

// Tombol kembali
$btnKembali = 'inline-flex min-h-11 w-fit items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-5 text-sm font-semibold text-slate-700 transition-colors hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-600/20';
?>

<div class="mx-auto max-w-3xl space-y-5 sm:space-y-6">

    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <!-- Judul notifikasi -->
        <header class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <h1 class="text-base font-bold leading-6 text-slate-900">
                <?= html_escape($judul); ?>
            </h1>
        </header>

        <!-- Informasi pengirim -->
        <div class="flex flex-col gap-3 border-b border-slate-200 bg-slate-50/80 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">

            <!-- Logo dan identitas pengirim -->
            <div class="flex min-w-0 items-center gap-3">

                <div class="flex size-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white">
                    <img
                        src="<?= html_escape($logo); ?>"
                        alt="Logo PPTQ Al Lathifiyah Marzuqi"
                        class="size-full object-contain p-1"
                        loading="lazy"
                    >
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold leading-5 text-slate-900">
                        Admin PSB Al Lathifiyah Marzuqi
                    </p>

                    <p class="mt-0.5 text-xs leading-4 text-slate-400">
                        Untuk saya
                    </p>
                </div>

            </div>

            <!-- Tanggal notifikasi -->
            <p class="shrink-0 text-xs font-medium text-slate-400 sm:text-right">
                <?= html_escape($tanggal); ?>
            </p>

        </div>

        <!-- Isi surat -->
        <div class="px-5 py-6 text-sm leading-7 text-slate-700 sm:px-6 sm:py-7">

            <!-- Penerima -->
            <div class="mb-5 space-y-1">
                <p>Kepada</p>

                <p>Yth. Saudara/i</p>

                <p class="pt-1 text-sm font-bold text-slate-900">
                    <?= html_escape($nama); ?>
                </p>
            </div>

            <!-- Isi pesan dinamis -->
            <div class="space-y-3 [&_p]:mb-3 [&_p:last-child]:mb-0 [&_ul]:my-3 [&_ul]:list-disc [&_ul]:space-y-1 [&_ul]:pl-6 [&_ol]:my-3 [&_ol]:list-decimal [&_ol]:space-y-1 [&_ol]:pl-6 [&_strong]:font-bold [&_strong]:text-slate-900">
                <?= psb_isi_html($notif->pesan ?? ''); ?>
            </div>

            <!-- Perhatian -->
            <p class="mt-12 mb-0">
                <strong class="font-bold text-slate-900">PERHATIAN!</strong>
                Simpan baik-baik email pemberitahuan ini.
            </p>

            <!-- Catatan otomatis -->
            <p class="mt-2 leading-5">
                (Catatan: pesan ini di-<i>generate</i> otomatis oleh sistem,
                mohon untuk tidak di-<i>reply</i>/tidak dibalas)
            </p>

            <!-- Identitas lembaga -->
            <p class="mt-3 font-bold text-slate-900">
                PPTQ Al Lathifiyah Marzuqi
            </p>

        </div>

    </article>

    <!-- Tombol kembali -->
    <a
        href="<?= site_url('santri/notifikasi'); ?>"
        class="<?= $btnKembali; ?>"
    >
        <span class="icon-[ph--arrow-left] text-lg"></span>
        Kembali ke Notifikasi
    </a>

</div>