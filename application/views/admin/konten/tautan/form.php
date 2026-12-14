<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$e = static function ($value) { return html_escape((string) $value); };
$backUrl = site_url('admin/konten/tautan');

/* =========================================================
   Token class (selaras dengan halaman Periode pendaftaran)
   Ditulis utuh agar terbaca scanner Tailwind.
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-white/5 ' . $focusRing;

$inp  = 'w-full rounded-full border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:[color-scheme:dark]';
$lbl  = 'mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200';
$hint = 'mt-1.5 block text-xs leading-5 text-slate-500 dark:text-slate-400';
$chip = 'flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$h3   = 'mt-4 text-base font-semibold text-slate-900 dark:text-white';
$desc = 'mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400';
$sec  = 'grid gap-6 p-5 sm:p-6 md:grid-cols-[13rem_minmax(0,1fr)]';

$nama = (string) $item->nama;
$inisial = $nama !== '' ? (function_exists('mb_strtoupper') ? mb_strtoupper(mb_substr($nama, 0, 1)) : strtoupper(substr($nama, 0, 1))) : '?';
?>
<div class="space-y-6">

    <!-- ===== HEADER HALAMAN ===== -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div class="min-w-0">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
                <span>Manajemen Sistem</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span>Konten</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <a href="<?= $backUrl; ?>" class="transition-colors hover:text-emerald-800 hover:underline dark:hover:text-emerald-400">Tautan Aplikasi</a>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span class="text-emerald-800 dark:text-emerald-400" aria-current="page"><?= $is_edit ? 'Edit' : 'Tambah'; ?></span>
            </nav>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white"><?= $is_edit ? 'Ubah tautan aplikasi' : 'Tambah tautan aplikasi'; ?></h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Isi nama, URL, deskripsi, ikon, dan urutan tampil. Kolom bertanda <span class="text-rose-500">*</span> wajib diisi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
            <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">
                <span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke daftar
            </a>
        </div>
    </section>

    <!-- Error validasi -->
    <?php if (!empty($errors)): ?>
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-sm leading-6 text-rose-900 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-200" role="alert">
            <div class="flex items-center gap-2 font-semibold"><span class="icon-[ph--warning-circle-bold] size-5 text-rose-600 dark:text-rose-300"></span> Data belum tersimpan</div>
            <p class="mt-1 text-rose-800/80 dark:text-rose-200/80">Periksa kembali isian berikut:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                <?php foreach ($errors as $err): ?>
                    <li><?= $e($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= form_open('admin/konten/tautan/simpan', ['class' => 'min-w-0', 'autocomplete' => 'off']); ?>
        <input type="hidden" name="id" value="<?= (int) $item->id; ?>">

        <div class="<?= $card; ?> divide-y divide-slate-100 overflow-hidden dark:divide-slate-800">

            <!-- Aplikasi -->
            <section class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--link-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Aplikasi</h3>
                    <p class="<?= $desc; ?>">Nama, tautan, dan keterangan singkat aplikasi.</p>
                </div>
                <div class="space-y-5">
                    <div>
                        <label for="nama" class="<?= $lbl; ?>">Nama aplikasi/tautan <span class="text-rose-500">*</span></label>
                        <input id="nama" name="nama" required maxlength="150" value="<?= $e($item->nama); ?>" placeholder="Contoh: SIAKAD Santri" class="<?= $inp; ?>">
                    </div>
                    <div>
                        <label for="url" class="<?= $lbl; ?>">URL aplikasi <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="icon-[ph--link-bold] pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
                            <input id="url" type="url" name="url" required maxlength="500" value="<?= $e($item->url); ?>" placeholder="https://siakad.contoh.sch.id" class="<?= $inp; ?> pl-10">
                        </div>
                        <span class="<?= $hint; ?>">Gunakan URL lengkap yang diawali http:// atau https://.</span>
                    </div>
                    <div>
                        <label for="deskripsi" class="<?= $lbl; ?>">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:[color-scheme:dark] resize-y leading-6" placeholder="Keterangan singkat fungsi aplikasi (opsional)"><?= $e($item->deskripsi); ?></textarea>
                    </div>
                    <div>
                        <label for="icon" class="<?= $lbl; ?>">Nama ikon</label>
                        <input id="icon" name="icon" maxlength="100" value="<?= $e($item->icon); ?>" placeholder="ph--graduation-cap-bold" class="<?= $inp; ?>">
                        <span class="<?= $hint; ?>">Isi nama ikon yang dikenali frontend. Boleh dikosongkan.</span>
                    </div>
                </div>
            </section>

            <!-- Tampilan -->
            <section class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--eye-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Tampilan</h3>
                    <p class="<?= $desc; ?>">Atur posisi dan visibilitas di website.</p>
                </div>
                <div class="space-y-5">
                    <div class="sm:max-w-[calc(50%-0.625rem)]">
                        <label for="urutan" class="<?= $lbl; ?>">Urutan tampil <span class="text-rose-500">*</span></label>
                        <input id="urutan" type="number" name="urutan" required min="0" step="1" value="<?= (int) $item->urutan; ?>" class="<?= $inp; ?> tabular-nums">
                        <span class="<?= $hint; ?>">Angka kecil tampil lebih dulu.</span>
                    </div>

                    <label class="flex cursor-pointer items-start justify-between gap-6 rounded-xl border border-slate-200 bg-slate-50 p-4 transition-colors hover:border-emerald-800/40 has-[:checked]:border-emerald-700/30 has-[:checked]:bg-emerald-50 dark:border-slate-700 dark:bg-white/[0.03] dark:hover:border-emerald-400/40 dark:has-[:checked]:border-emerald-400/30 dark:has-[:checked]:bg-emerald-400/10">
                        <span>
                            <span class="block text-sm font-semibold text-slate-900 dark:text-white">Tampilkan di website</span>
                            <span class="mt-1 block text-xs leading-5 text-slate-500 dark:text-slate-400">Matikan untuk menyembunyikan tautan ini tanpa menghapusnya.</span>
                        </span>
                        <span class="relative mt-0.5 inline-flex shrink-0">
                            <input type="checkbox" name="aktif" value="1" <?= (int) $item->aktif === 1 ? 'checked' : ''; ?> class="peer sr-only">
                            <span class="h-6 w-11 rounded-full bg-slate-300 transition-colors peer-checked:bg-emerald-700 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-700/40 dark:bg-slate-600 dark:peer-checked:bg-emerald-500 dark:peer-focus-visible:ring-emerald-400/40"></span>
                            <span class="absolute left-0.5 top-0.5 size-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></span>
                        </span>
                    </label>

                    <!-- Pratinjau -->
                    <div>
                        <span class="<?= $lbl; ?>">Pratinjau</span>
                        <div class="flex items-start gap-3 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 dark:border-slate-700 dark:bg-white/[0.03]">
                            <span id="pv-inisial" class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-base font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20" aria-hidden="true"><?= $e($inisial); ?></span>
                            <div class="min-w-0">
                                <p id="pv-nama" class="truncate text-sm font-semibold text-slate-900 dark:text-white"><?= $nama !== '' ? $e($nama) : 'Nama aplikasi'; ?></p>
                                <p id="pv-url" class="mt-0.5 truncate text-xs font-medium text-emerald-700 dark:text-emerald-400"><?= $item->url !== '' ? $e($item->url) : 'https://...'; ?></p>
                                <p id="pv-deskripsi" class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400"><?= $e($item->deskripsi); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Bilah simpan -->
        <div class="sticky bottom-4 z-20 mt-6 flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white/90 px-5 py-4 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 sm:flex-row sm:items-center sm:justify-end">
            <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">Batal</a>
            <button type="submit" class="<?= $btnPrimary; ?> whitespace-nowrap">
                <span class="icon-[ph--floppy-disk-bold] size-4"></span> <?= $is_edit ? 'Simpan perubahan' : 'Simpan tautan'; ?>
            </button>
        </div>
    <?= form_close(); ?>
</div>

<script>
(function () {
    'use strict';
    var $ = function (id) { return document.getElementById(id); };
    var nama = $('nama'), url = $('url'), desc = $('deskripsi');
    if (!nama || !url || !desc) return;

    function update() {
        var n = nama.value.trim(), u = url.value.trim();
        $('pv-nama').textContent = n || 'Nama aplikasi';
        $('pv-url').textContent = u || 'https://...';
        $('pv-deskripsi').textContent = desc.value.trim();
        $('pv-inisial').textContent = n ? n.charAt(0).toLocaleUpperCase() : '?';
    }
    [nama, url, desc].forEach(function (el) { el.addEventListener('input', update); });
})();
</script>