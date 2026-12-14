<?php defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($v) { return html_escape((string) ($v ?? '')); };
$statusOpts = ['draft' => 'Draft', 'terbit' => 'Terbit', 'arsip' => 'Arsip'];
$audienceLabels = ['publik' => 'Publik', 'pendaftar' => 'Pendaftar'];

// Kelas ditulis utuh agar terbaca scanner Tailwind.
$statusBadge = [
    'draft' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400',
    ],
    'terbit' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400',
    ],
    'arsip' => [
        'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
        'bg-slate-400 dark:bg-slate-500',
    ],
];
$bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$tgl = function ($d) use ($bulan) {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) : '—';
};
$baseUrl = site_url('admin/pengumuman');
$filtering = ($filters['q'] !== '' || $filters['status'] !== '' || ($filters['audiens'] ?? '') !== '');
$csrfName = $this->security->get_csrf_token_name();
$csrfHash = $this->security->get_csrf_hash();

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$sel      = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$selSm    = 'h-9 w-full appearance-none rounded-full border border-slate-200 bg-white py-0 pl-3 pr-8 text-xs font-medium text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$inpIcon  = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret    = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
$caretSm  = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-2.5 top-1/2 size-3 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';

$aksi       = 'inline-flex size-7 items-center justify-center rounded-full border transition-colors ' . $focusRing;
$aksiEdit   = 'border-amber-200 text-amber-700 hover:bg-amber-50 dark:border-amber-400/30 dark:text-amber-300 dark:hover:bg-amber-400/10';
$aksiSimpan = 'border-emerald-200 text-emerald-700 hover:bg-emerald-50 dark:border-emerald-400/30 dark:text-emerald-300 dark:hover:bg-emerald-400/10';
$aksiHapus  = 'border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-400/30 dark:text-rose-300 dark:hover:bg-rose-400/10';
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Manajemen Sistem</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Pengumuman</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Pengumuman</h2>
      <p class="mt-1 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Pilih audiens setiap pengumuman. Publik terlihat di beranda dan area santri; Pendaftar hanya terlihat setelah santri login.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <a href="<?= site_url('admin/pengumuman/tambah'); ?>" class="<?= $btnPrimary; ?>">
        <span class="icon-[ph--plus-bold] size-4"></span> Tambah pengumuman
      </a>
    </div>
  </section>

  <!-- ===== DAFTAR ===== -->
  <section class="<?= $card; ?> overflow-hidden">

    <!-- Judul + filter -->
    <div class="px-5 py-5 sm:px-6">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

        <div class="shrink-0">
          <div class="flex items-center gap-3">
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Daftar pengumuman</h3>
            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-slate-600 dark:bg-white/5 dark:text-slate-300"><?= count($rows); ?> data</span>
          </div>
          <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Periksa audiens dan status publikasi setiap pengumuman.</p>
        </div>

        <form method="get" action="<?= $baseUrl; ?>" class="flex flex-wrap items-center gap-2">
          <div class="relative min-w-[220px] flex-1 xl:w-72 xl:flex-none">
            <label for="q" class="sr-only">Cari pengumuman</label>
            <span class="icon-[ph--magnifying-glass-bold] pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
            <input id="q" type="search" name="q" value="<?= $e($filters['q']); ?>" placeholder="Judul atau nomor pengumuman" class="<?= $inpIcon; ?>">
          </div>

          <div class="relative min-w-[135px]">
            <label for="f-status" class="sr-only">Filter status</label>
            <select id="f-status" name="status" class="<?= $sel; ?>">
              <option value="">Semua status</option>
              <?php foreach ($statusOpts as $k => $v): ?><option value="<?= $k; ?>" <?= $filters['status'] === $k ? 'selected' : ''; ?>><?= $v; ?></option><?php endforeach; ?>
            </select>
            <?= $caret; ?>
          </div>

          <div class="relative min-w-[145px]">
            <label for="f-audiens" class="sr-only">Filter audiens</label>
            <select id="f-audiens" name="audiens" class="<?= $sel; ?>">
              <option value="">Semua audiens</option>
              <option value="publik" <?= ($filters['audiens'] ?? '') === 'publik' ? 'selected' : ''; ?>>Publik</option>
              <option value="pendaftar" <?= ($filters['audiens'] ?? '') === 'pendaftar' ? 'selected' : ''; ?>>Pendaftar</option>
            </select>
            <?= $caret; ?>
          </div>

          <button type="submit" class="<?= $btnPrimary; ?>">Terapkan</button>

          <?php if ($filtering): ?>
            <a href="<?= $baseUrl; ?>?_reset_filter=1" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40" title="Reset filter" aria-label="Reset filter">
              <span class="icon-[ph--x-bold] size-4"></span>
            </a>
          <?php endif; ?>
        </form>

      </div>
    </div>

    <?php if (!$rows): ?>
      <div class="border-t border-slate-100 px-6 py-16 text-center dark:border-slate-800">
        <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
          <span class="icon-[ph--megaphone-bold] size-7"></span>
        </span>
        <?php if ($filtering): ?>
          <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Tidak ada hasil</p>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba ubah kata kunci atau filter status.</p>
          <a href="<?= $baseUrl; ?>" class="<?= $btnPrimary; ?> mt-5">
            <span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span> Reset filter
          </a>
        <?php else: ?>
          <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada pengumuman</p>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Buat pengumuman baru dan tentukan audiensnya dengan jelas.</p>
          <a href="<?= site_url('admin/pengumuman/tambah'); ?>" class="<?= $btnPrimary; ?> mt-5">
            <span class="icon-[ph--plus-bold] size-4"></span> Tambah pengumuman
          </a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[920px] text-left text-sm">
          <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
            <tr>
              <th scope="col" class="px-6 py-3">Pengumuman</th>
              <th scope="col" class="px-6 py-3">Audiens</th>
              <th scope="col" class="px-6 py-3">Tanggal</th>
              <th scope="col" class="px-6 py-3">Status</th>
              <th scope="col" class="px-6 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            <?php foreach ($rows as $r):
              $b = $statusBadge[$r->status] ?? $statusBadge['draft']; ?>
              <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
                <td class="px-6 py-4">
                  <p class="flex items-center gap-1.5 font-semibold text-slate-900 dark:text-white">
                    <span><?= $e($r->judul); ?></span>
                    <?php if (!empty($r->file_path)): ?><span class="icon-[ph--paperclip-bold] size-4 shrink-0 text-slate-400 dark:text-slate-500" title="Ada lampiran"></span><?php endif; ?>
                  </p>
                  <p class="mt-1 text-xs text-slate-500 dark:text-slate-400"><?= $e($r->nomor_pengumuman ?: 'Tanpa nomor'); ?> &middot; <span class="break-all">/<?= $e($r->slug); ?></span></p>
                </td>
                <td class="px-6 py-4">
                  <?php $audiens = $r->audiens ?? 'publik'; ?>
                  <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $audiens === 'pendaftar' ? 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20' : 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20'; ?>">
                    <?php if ($audiens === 'pendaftar'): ?><span class="icon-[ph--lock-key-bold] size-3.5"></span><?php else: ?><span class="icon-[ph--globe-bold] size-3.5"></span><?php endif; ?>
                    <?= $e($audienceLabels[$audiens] ?? 'Publik'); ?>
                  </span>
                </td>
                <td class="whitespace-nowrap px-6 py-4 text-slate-700 dark:text-slate-200"><?= $e($tgl($r->tanggal_pengumuman)); ?></td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0]; ?>"><span class="size-1.5 rounded-full <?= $b[1]; ?>"></span><?= $e(ucfirst($r->status)); ?></span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center justify-end gap-2">

                    <!-- Edit: Amber -->
                    <a href="<?= site_url('admin/pengumuman/edit/' . $r->id); ?>"
                       title="Edit"
                       aria-label="Edit <?= $e($r->judul); ?>"
                       class="<?= $aksi . ' ' . $aksiEdit; ?>">
                      <span class="icon-[ph--pencil-simple-bold] size-4"></span>
                    </a>

                    <!-- Status: dropdown + simpan (emerald) -->
                    <form method="post" action="<?= site_url('admin/pengumuman/status/' . $r->id); ?>" class="flex items-center gap-1.5">
                      <input type="hidden" name="<?= $csrfName; ?>" value="<?= $csrfHash; ?>">
                      <div class="relative">
                        <select name="status" aria-label="Ubah status <?= $e($r->judul); ?>" class="<?= $selSm; ?>">
                          <?php foreach ($statusOpts as $k => $v): ?><option value="<?= $k; ?>" <?= $r->status === $k ? 'selected' : ''; ?>><?= $v; ?></option><?php endforeach; ?>
                        </select>
                        <?= $caretSm; ?>
                      </div>
                      <button type="submit"
                              title="Simpan status"
                              aria-label="Simpan status <?= $e($r->judul); ?>"
                              class="<?= $aksi . ' ' . $aksiSimpan; ?>">
                        <span class="icon-[ph--check-bold] size-4"></span>
                      </button>
                    </form>

                    <!-- Hapus: Rose -->
                    <button type="button"
                            data-delete-url="<?= site_url('admin/pengumuman/hapus/' . $r->id); ?>"
                            data-delete-name="<?= $e($r->judul); ?>"
                            data-delete-title="Hapus pengumuman?"
                            data-delete-message="Pengumuman ini akan dihapus dan tidak dapat dikembalikan."
                            title="Hapus"
                            aria-label="Hapus <?= $e($r->judul); ?>"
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
