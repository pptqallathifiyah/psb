<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$e = static function ($value) { return html_escape((string) $value); };

// Kelas ditulis utuh agar terbaca scanner Tailwind.
$stats = [
    ['Total tautan', (int) $total,          'ph--link-bold',      'bg-emerald-50 text-emerald-800 ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20'],
    ['Aktif',        (int) $total_aktif,    'ph--eye-bold',       'bg-emerald-50 text-emerald-800 ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20'],
    ['Nonaktif',     (int) $total_nonaktif, 'ph--eye-slash-bold', 'bg-slate-100 text-slate-600 ring-slate-200 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10'],
];
$filtering = ($keyword !== '' || $status_filter !== '');

/* =========================================================
   Token class (selaras dengan halaman Periode pendaftaran)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-white/5 ' . $focusRing;

$inp = 'w-full rounded-full border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark]';

$aksi      = 'inline-flex size-7 items-center justify-center rounded-full border transition-colors ' . $focusRing;
$aksiEdit  = 'border-amber-200 text-amber-700 hover:bg-amber-50 dark:border-amber-400/30 dark:text-amber-300 dark:hover:bg-amber-400/10';
$aksiHapus = 'border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-400/30 dark:text-rose-300 dark:hover:bg-rose-400/10';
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
                <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Tautan Aplikasi</span>
            </nav>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Tautan aplikasi</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola tautan aplikasi dan layanan terkait yang ditampilkan pada website PSB.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
            <a href="<?= site_url('admin/konten/tautan/tambah'); ?>" class="<?= $btnPrimary; ?>">
                <span class="icon-[ph--plus-bold] size-4"></span> Tambah tautan
            </a>
        </div>
    </section>

    <!-- Ringkasan -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <?php foreach ($stats as $s): ?>
            <div class="<?= $card; ?> flex items-center gap-4 p-5">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset <?= $s[3]; ?>"><span class="icon-[<?= $s[2]; ?>] size-5"></span></span>
                <div>
                    <p class="text-2xl font-semibold leading-none tabular-nums tracking-tight text-slate-900 dark:text-white"><?= number_format($s[1]); ?></p>
                    <p class="mt-1.5 text-xs font-medium text-slate-500 dark:text-slate-400"><?= $s[0]; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ===== DAFTAR ===== -->
    <section class="<?= $card; ?> overflow-hidden">

        <!-- Judul + filter -->
        <div class="px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                <div class="shrink-0">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">Daftar tautan aplikasi</h3>
                    <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Urutan kecil tampil lebih dulu di website.</p>
                </div>

                <?= form_open('admin/konten/tautan', ['method' => 'get', 'class' => 'flex flex-wrap items-center gap-2']); ?>
                    <div class="relative min-w-[220px] flex-1 xl:w-72 xl:flex-none">
                        <label for="cari-tautan" class="sr-only">Cari tautan</label>
                        <span class="icon-[ph--magnifying-glass-bold] pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
                        <input id="cari-tautan" type="search" name="keyword" value="<?= $e($keyword); ?>" placeholder="Cari nama, URL, atau deskripsi" class="<?= $inp; ?> pl-10">
                    </div>

                    <select name="status" aria-label="Filter status" class="<?= $inp; ?> min-w-[135px] sm:w-auto">
                        <option value="">Semua status</option>
                        <option value="aktif" <?= $status_filter === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?= $status_filter === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>

                    <button type="submit" class="<?= $btnPrimary; ?> whitespace-nowrap">Terapkan</button>

                    <?php if ($filtering): ?>
                        <a href="<?= site_url('admin/konten/tautan?_reset_filter=1'); ?>" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40" title="Reset filter" aria-label="Reset filter">
                            <span class="icon-[ph--x-bold] size-4"></span>
                        </a>
                    <?php endif; ?>
                <?= form_close(); ?>

            </div>
        </div>

        <?php if (empty($items)): ?>
            <div class="border-t border-slate-100 px-6 py-16 text-center dark:border-slate-800">
                <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--link-bold] size-7"></span></span>
                <?php if ($filtering): ?>
                    <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Tidak ada hasil</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba ubah kata kunci atau filter status.</p>
                    <a href="<?= site_url('admin/konten/tautan?_reset_filter=1'); ?>" class="<?= $btnSecondary; ?> mt-5">Reset filter</a>
                <?php else: ?>
                    <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada tautan aplikasi</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tambahkan tautan agar pengunjung mudah menemukan layanan terkait.</p>
                    <a href="<?= site_url('admin/konten/tautan/tambah'); ?>" class="<?= $btnPrimary; ?> mt-5">
                        <span class="icon-[ph--plus-bold] size-4"></span> Tambah tautan
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Aplikasi</th>
                            <th scope="col" class="px-6 py-3">Urutan</th>
                            <th scope="col" class="px-6 py-3">Tampil di website</th>
                            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <?php foreach ($items as $item):
                            $aktif = (int) $item->aktif === 1;
                            $inisial = function_exists('mb_substr') ? mb_strtoupper(mb_substr((string) $item->nama, 0, 1)) : strtoupper(substr((string) $item->nama, 0, 1)); ?>
                            <tr class="group align-middle transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
                                <td class="px-6 py-4">
                                    <div class="flex items-start gap-3">
                                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-base font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20" aria-hidden="true"><?= $e($inisial); ?></span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900 dark:text-white"><?= $e($item->nama); ?></p>
                                            <a href="<?= $e($item->url); ?>" target="_blank" rel="noopener noreferrer" class="mt-0.5 block max-w-[340px] truncate text-xs font-medium text-emerald-700 transition-colors hover:text-emerald-900 hover:underline dark:text-emerald-400 dark:hover:text-emerald-300"><?= $e($item->url); ?></a>
                                            <?php if (!empty($item->deskripsi)): ?>
                                                <p class="mt-1 max-w-[360px] text-xs leading-5 text-slate-500 dark:text-slate-400"><?= $e($item->deskripsi); ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($item->icon)): ?>
                                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Ikon: <?= $e($item->icon); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold tabular-nums text-slate-700 dark:text-slate-200"><?= (int) $item->urutan; ?></td>
                                <td class="px-6 py-4">
                                    <?= form_open('admin/konten/tautan/status/' . (int) $item->id, ['class' => 'inline-flex items-center gap-3']); ?>
                                        <button type="submit" role="switch" aria-checked="<?= $aktif ? 'true' : 'false'; ?>" aria-label="<?= $aktif ? 'Nonaktifkan' : 'Aktifkan'; ?> <?= $e($item->nama); ?>"
                                                class="relative h-6 w-11 shrink-0 rounded-full transition-colors <?= $focusRing; ?> <?= $aktif ? 'bg-emerald-700 dark:bg-emerald-500' : 'bg-slate-300 dark:bg-slate-600'; ?>">
                                            <span class="absolute left-0.5 top-0.5 size-5 rounded-full bg-white shadow-sm transition-transform <?= $aktif ? 'translate-x-5' : ''; ?>"></span>
                                        </button>
                                        <span class="text-xs font-medium <?= $aktif ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-400 dark:text-slate-500'; ?>"><?= $aktif ? 'Aktif' : 'Nonaktif'; ?></span>
                                    <?= form_close(); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        <!-- Edit: Amber -->
                                        <a href="<?= site_url('admin/konten/tautan/edit/' . (int) $item->id); ?>"
                                           title="Edit" aria-label="Edit tautan <?= $e($item->nama); ?>"
                                           class="<?= $aksi . ' ' . $aksiEdit; ?>">
                                            <span class="icon-[ph--pencil-simple-bold] size-4"></span>
                                        </a>

                                        <!-- Hapus: Rose -->
                                        <button type="button"
                                                data-delete-url="<?= site_url('admin/konten/tautan/hapus/' . (int) $item->id); ?>"
                                                data-delete-name="<?= html_escape($item->nama); ?>"
                                                data-delete-title="Hapus tautan aplikasi?"
                                                data-delete-message="Tautan aplikasi ini akan dihapus dan tidak dapat dikembalikan."
                                                title="Hapus"
                                                aria-label="Hapus tautan <?= html_escape($item->nama); ?>"
                                                class="<?= $aksi . ' ' . $aksiHapus; ?>">
                                            <span class="icon-[ph--trash-bold] size-4"></span>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
