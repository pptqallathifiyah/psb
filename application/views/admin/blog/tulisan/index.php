<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$e = static function ($value) { return html_escape((string) $value); };

$tabs = ['semua' => 'Semua', 'draft' => 'Draft', 'terjadwal' => 'Terjadwal', 'terbit' => 'Terbit', 'arsip' => 'Arsip'];

// Kelas ditulis utuh agar terbaca scanner Tailwind.
$badges = [
    'draft' => [
        'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
        'bg-slate-400 dark:bg-slate-500',
    ],
    'terjadwal' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400',
    ],
    'terbit' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400',
    ],
    'arsip' => [
        'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
        'bg-violet-500 dark:bg-violet-400',
    ],
];
$bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$tgl = function($d) use ($bulan) {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j', $t).' '.$bulan[(int)date('n', $t)].' '.date('Y', $t) : null;
};
$jam = function($d) { $t = $d ? strtotime($d) : false; return $t ? date('H:i', $t) : ''; };

$filtering = ($filters['q'] !== '' || (int) $filters['kategori_id'] > 0 || $filters['status'] !== '');

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$sel      = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$inpIcon  = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret    = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';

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
        <span>Blog</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Tulisan</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Tulisan</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola berita, artikel, dan informasi pesantren.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <a href="<?= site_url('admin/blog/tulisan/tambah'); ?>" class="<?= $btnPrimary; ?>">
        <span class="icon-[ph--plus-bold] size-4"></span> Tulis artikel
      </a>
    </div>
  </section>

  <!-- Ringkasan / tab status -->
  <nav class="grid grid-cols-2 gap-4 sm:grid-cols-5" aria-label="Filter status cepat">
    <?php foreach ($tabs as $key => $label):
      $active = $filters['status'] === ($key === 'semua' ? '' : $key); ?>
      <a href="<?= site_url('admin/blog/tulisan' . ($key === 'semua' ? '' : '?status=' . $key)); ?>"
         class="block rounded-2xl border p-5 transition-colors <?= $focusRing; ?> <?= $active
            ? 'border-emerald-800 bg-emerald-800 dark:border-emerald-500 dark:bg-emerald-500'
            : 'border-slate-200 bg-white hover:border-emerald-800/40 hover:bg-emerald-50/50 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/5'; ?>" <?= $active ? 'aria-current="page"' : ''; ?>>
        <p class="text-2xl font-semibold leading-none tabular-nums tracking-tight <?= $active ? 'text-white dark:text-emerald-950' : 'text-slate-900 dark:text-white'; ?>"><?= number_format((int) ($stats[$key] ?? 0)); ?></p>
        <p class="mt-1.5 text-xs font-medium <?= $active ? 'text-emerald-100 dark:text-emerald-900' : 'text-slate-500 dark:text-slate-400'; ?>"><?= $label; ?></p>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- ===== DAFTAR ===== -->
  <section class="<?= $card; ?> overflow-hidden">

    <div class="px-5 py-5 sm:px-6">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

        <div class="flex shrink-0 items-center gap-3">
          <div>
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Daftar tulisan</h3>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Cari berdasarkan judul atau ringkasan.</p>
          </div>
          <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-slate-600 dark:bg-white/5 dark:text-slate-300"><?= count($rows); ?> artikel</span>
        </div>

        <form method="get" class="flex flex-wrap items-center gap-2">
          <div class="relative min-w-[200px] flex-1 xl:w-64 xl:flex-none">
            <label for="f-q" class="sr-only">Cari tulisan</label>
            <span class="icon-[ph--magnifying-glass-bold] pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
            <input id="f-q" type="search" name="q" value="<?= $e($filters['q']); ?>" placeholder="Cari judul atau ringkasan" class="<?= $inpIcon; ?>">
          </div>

          <div class="relative min-w-[150px]">
            <label for="f-kategori" class="sr-only">Filter kategori</label>
            <select id="f-kategori" name="kategori_id" class="<?= $sel; ?>">
              <option value="">Semua kategori</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat->id; ?>" <?= (int) $filters['kategori_id'] === (int) $cat->id ? 'selected' : ''; ?>><?= $e($cat->nama); ?></option>
              <?php endforeach; ?>
            </select>
            <?= $caret; ?>
          </div>

          <div class="relative min-w-[135px]">
            <label for="f-status" class="sr-only">Filter status</label>
            <select id="f-status" name="status" class="<?= $sel; ?>">
              <option value="">Semua status</option>
              <?php foreach ($statuses as $st): ?>
                <option value="<?= $e($st); ?>" <?= $filters['status'] === $st ? 'selected' : ''; ?>><?= $e(ucfirst($st)); ?></option>
              <?php endforeach; ?>
            </select>
            <?= $caret; ?>
          </div>

          <button type="submit" class="<?= $btnPrimary; ?>">Terapkan</button>

          <?php if ($filtering): ?>
            <a href="<?= site_url('admin/blog/tulisan?_reset_filter=1'); ?>" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40" title="Reset filter" aria-label="Reset filter">
              <span class="icon-[ph--x-bold] size-4"></span>
            </a>
          <?php endif; ?>
        </form>

      </div>
    </div>

    <?php if (empty($rows)): ?>
      <div class="border-t border-slate-100 px-6 py-16 text-center dark:border-slate-800">
        <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
          <span class="icon-[ph--article-bold] size-7"></span>
        </span>
        <?php if ($filtering): ?>
          <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Tidak ada hasil</p>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba ubah kata kunci atau filter.</p>
          <a href="<?= site_url('admin/blog/tulisan'); ?>" class="<?= $btnPrimary; ?> mt-5">
            <span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span> Reset filter
          </a>
        <?php else: ?>
          <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada tulisan</p>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Mulai dengan membuat artikel pertama untuk blog pesantren.</p>
          <a href="<?= site_url('admin/blog/tulisan/tambah'); ?>" class="<?= $btnPrimary; ?> mt-5">
            <span class="icon-[ph--plus-bold] size-4"></span> Tulis artikel
          </a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] text-left text-sm">
          <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
            <tr>
              <th scope="col" class="px-6 py-3">Artikel</th>
              <th scope="col" class="px-6 py-3">Kategori</th>
              <th scope="col" class="px-6 py-3">Status</th>
              <th scope="col" class="px-6 py-3">Diterbitkan</th>
              <th scope="col" class="px-6 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            <?php foreach ($rows as $item):
              $b = $badges[$item->status] ?? $badges['draft'];
              $tglTerbit = $tgl($item->diterbitkan_pada); ?>
              <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
                <td class="px-6 py-4">
                  <div class="flex items-start gap-4">
                    <?php if ($item->gambar_sampul): ?>
                      <img src="<?= base_url($item->gambar_sampul); ?>" alt="" loading="lazy" class="h-14 w-20 shrink-0 rounded-lg object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                    <?php else: ?>
                      <div class="flex h-14 w-20 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--image-bold] size-5"></span></div>
                    <?php endif; ?>
                    <div class="min-w-0">
                      <p class="flex items-center gap-1.5 font-semibold text-slate-900 dark:text-white">
                        <span><?= $e($item->judul); ?></span>
                        <?php if ($item->unggulan): ?><span class="icon-[ph--star-fill] size-4 shrink-0 text-amber-500 dark:text-amber-400" title="Tulisan unggulan"></span><?php endif; ?>
                      </p>
                      <p class="mt-1 max-w-md truncate text-xs font-medium text-emerald-800 dark:text-emerald-400">/<?= $e($item->slug); ?></p>
                      <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400"><span class="tabular-nums"><?= number_format((int) $item->views); ?></span> tayangan<?= $item->nama_penulis ? ' &middot; ' . $e($item->nama_penulis) : ''; ?></p>
                    </div>
                  </div>
                </td>
                <td class="whitespace-nowrap px-6 py-4 text-slate-700 dark:text-slate-200"><?= $e($item->nama_kategori ?: 'Tanpa kategori'); ?></td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0]; ?>">
                    <span class="size-1.5 rounded-full <?= $b[1]; ?>"></span><?= $e(ucfirst($item->status)); ?>
                  </span>
                </td>
                <td class="whitespace-nowrap px-6 py-4 text-slate-700 dark:text-slate-200">
                  <?php if ($tglTerbit): ?>
                    <?= $tglTerbit; ?>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400"><span class="tabular-nums"><?= $jam($item->diterbitkan_pada); ?></span> WIB</p>
                  <?php else: ?>
                    <span class="text-slate-400 dark:text-slate-500">—</span>
                  <?php endif; ?>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center justify-end gap-2">

                    <!-- Edit: Amber -->
                    <a href="<?= site_url('admin/blog/tulisan/edit/' . (int) $item->id); ?>"
                       title="Edit" aria-label="Edit tulisan <?= $e($item->judul); ?>"
                       class="<?= $aksi . ' ' . $aksiEdit; ?>">
                      <span class="icon-[ph--pencil-simple-bold] size-4"></span>
                    </a>

                    <!-- Hapus: Rose -->
                    <button type="button"
                            data-delete-url="<?= site_url('admin/blog/tulisan/hapus/' . (int) $item->id); ?>"
                            data-delete-name="<?= html_escape($item->judul); ?>"
                            data-delete-title="Hapus tulisan?"
                            data-delete-message="Tulisan ini akan dihapus permanen dan tidak dapat dikembalikan."
                            title="Hapus"
                            aria-label="Hapus tulisan <?= html_escape($item->judul); ?>"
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
