<?php defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($v) { return html_escape((string) ($v ?? '')); };
$statusLabel = ['belum_mulai' => 'Belum mulai', 'proses' => 'Dalam proses', 'lengkap' => 'Lengkap'];
// Kelas ditulis utuh agar terbaca scanner Tailwind.
$statusBadge = [
    'belum_mulai' => [
        'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
        'bg-slate-400 dark:bg-slate-500',
    ],
    'proses' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400',
    ],
    'lengkap' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400',
    ],
];
$jenjangBadges = [
    'MTs' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'SMA' => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
];
$jenjangDefault = 'bg-slate-100 text-slate-700 ring-slate-600/10 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';
$kartu = [
    ['Total data',   'total',       'ph--users-three-bold',    'bg-emerald-50 text-emerald-800 ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20'],
    ['Belum mulai',  'belum_mulai', 'ph--hourglass-bold',      'bg-slate-100 text-slate-600 ring-slate-200 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10'],
    ['Dalam proses', 'proses',      'ph--clipboard-text-bold', 'bg-amber-50 text-amber-700 ring-amber-100 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20'],
    ['Lengkap',      'lengkap',     'ph--check-circle-bold',   'bg-emerald-50 text-emerald-800 ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20'],
];
$baseUrl = site_url('admin/seleksi/daftar-ulang');

$filtering = (
    ($filters['q'] ?? '') !== '' ||
    (string) ($filters['periode_id'] ?? '') !== '' ||
    ($filters['jenjang'] ?? '') !== '' ||
    ($filters['status'] ?? '') !== ''
);

$dari = $dari ?? 0;
$sampai = $sampai ?? 0;
$perPage = $per_page ?? '10';

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$sel   = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';

$aksiDetail = 'inline-flex size-7 items-center justify-center rounded-full border border-emerald-200 text-emerald-700 transition-colors hover:bg-emerald-50 dark:border-emerald-400/30 dark:text-emerald-300 dark:hover:bg-emerald-400/10 ' . $focusRing;
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Menu Utama</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span>Seleksi</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Daftar Ulang</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Daftar ulang</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola kelengkapan berkas, status kedatangan, dan catatan pembayaran santri diterima.</p>
    </div>
  </section>

  <!-- Ringkasan -->
  <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <?php foreach ($kartu as $s): ?>
      <div class="<?= $card ?> flex items-center gap-4 p-5">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset <?= $s[3] ?>"><span class="icon-[<?= $s[2] ?>] size-5"></span></span>
        <div>
          <p class="text-2xl font-semibold leading-none tabular-nums tracking-tight text-slate-900 dark:text-white"><?= number_format((int) ($stats[$s[1]] ?? 0), 0, ',', '.') ?></p>
          <p class="mt-1.5 text-xs font-medium text-slate-500 dark:text-slate-400"><?= $s[0] ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Sinkronisasi -->
  <section class="<?= $card ?> overflow-hidden">
    <div class="flex flex-col gap-4 p-5 sm:p-6 lg:flex-row lg:items-center lg:justify-between">
      <div class="flex items-start gap-4">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20"><span class="icon-[ph--arrows-clockwise-bold] size-5"></span></span>
        <div>
          <h3 class="text-base font-semibold text-slate-900 dark:text-white">Sinkronkan santri diterima</h3>
          <p class="mt-0.5 text-sm leading-6 text-slate-500 dark:text-slate-400">Buat data daftar ulang dari santri yang berstatus diterima pada periode terpilih. Data yang sudah ada tidak digandakan.</p>
        </div>
      </div>
      <form method="post" action="<?= site_url('admin/seleksi/daftar-ulang/sinkronkan') ?>" class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
        <div class="relative sm:w-64">
          <label for="sync-periode" class="sr-only">Periode untuk sinkronisasi</label>
          <select id="sync-periode" name="periode_id" required class="<?= $sel ?>">
            <option value="">Pilih periode</option>
            <?php foreach ($periods as $period): ?><option value="<?= (int) $period['id'] ?>" <?= (string) $period['id'] === (string) $filters['periode_id'] ? 'selected' : '' ?>><?= $e($period['tahun_ajaran']) ?> Gelombang <?= (int) $period['gelombang'] ?></option><?php endforeach; ?>
          </select>
          <?= $caret ?>
        </div>
        <button type="submit" class="<?= $btnPrimary ?> whitespace-nowrap"><span class="icon-[ph--arrows-clockwise-bold] size-4"></span> Sinkronkan</button>
      </form>
    </div>
  </section>

  <!-- ===== DAFTAR ===== -->
  <section class="<?= $card ?> overflow-hidden">

    <!-- Judul + filter -->
    <div class="px-5 py-5 sm:px-6">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

        <div class="shrink-0">
          <h3 class="text-base font-semibold text-slate-900 dark:text-white">Data daftar ulang</h3>
          <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Kelola data santri yang telah diterima.</p>
        </div>

        <form method="get" action="<?= $baseUrl ?>" class="flex flex-wrap items-center gap-2">
          <!-- Pertahankan pencarian dan jumlah data -->
          <input type="hidden" name="q" value="<?= $e($filters['q'] ?? '') ?>">
          <input type="hidden" name="per_page" value="<?= $e($perPage) ?>">

          <div class="relative min-w-[170px]">
            <label for="f-periode" class="sr-only">Periode</label>
            <select id="f-periode" name="periode_id" onchange="this.form.submit()" class="<?= $sel ?>">
              <option value="">Semua periode</option>
              <?php foreach ($periods as $period): ?>
                <option value="<?= (int) $period['id'] ?>" <?= (string) $period['id'] === (string) ($filters['periode_id'] ?? '') ? 'selected' : '' ?>><?= $e($period['tahun_ajaran']) ?> · Gel. <?= (int) $period['gelombang'] ?></option>
              <?php endforeach; ?>
            </select>
            <?= $caret ?>
          </div>

          <div class="relative min-w-[130px]">
            <label for="f-jenjang" class="sr-only">Jenjang</label>
            <select id="f-jenjang" name="jenjang" onchange="this.form.submit()" class="<?= $sel ?>">
              <option value="">Semua jenjang</option>
              <option value="MTs" <?= ($filters['jenjang'] ?? '') === 'MTs' ? 'selected' : '' ?>>MTs</option>
              <option value="SMA" <?= ($filters['jenjang'] ?? '') === 'SMA' ? 'selected' : '' ?>>SMA</option>
            </select>
            <?= $caret ?>
          </div>

          <div class="relative min-w-[145px]">
            <label for="f-status" class="sr-only">Status</label>
            <select id="f-status" name="status" onchange="this.form.submit()" class="<?= $sel ?>">
              <option value="">Semua status</option>
              <?php foreach ($statusLabel as $key => $label): ?>
                <option value="<?= $e($key) ?>" <?= ($filters['status'] ?? '') === $key ? 'selected' : '' ?>><?= $e($label) ?></option>
              <?php endforeach; ?>
            </select>
            <?= $caret ?>
          </div>

          <?php if ($filtering): ?>
            <a href="<?= $baseUrl ?>?_reset_filter=1" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40" title="Reset filter" aria-label="Reset filter">
              <span class="icon-[ph--x-bold] size-4"></span>
            </a>
          <?php endif; ?>

          <button type="submit" class="sr-only">Terapkan filter</button>
        </form>

      </div>
    </div>

    <!-- Pencarian dan jumlah data per halaman -->
    <?= pagination_top([
        'action'      => $baseUrl,
        'base_url'    => $baseUrl,
        'filters'     => $filters,
        'per_page'    => $per_page,
        'keyword'     => 'q',
        'placeholder' => 'Cari nama, NISN, nomor pendaftaran, atau WhatsApp...',
    ]) ?>

    <!-- Tabel -->
    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] text-left text-sm">
        <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
          <tr>
            <th scope="col" class="px-6 py-3">Santri</th>
            <th scope="col" class="px-6 py-3">Nomor pendaftaran</th>
            <th scope="col" class="px-6 py-3">Periode</th>
            <th scope="col" class="px-6 py-3">Jenjang</th>
            <th scope="col" class="px-6 py-3">Status</th>
            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" class="px-6 py-16 text-center">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--folder-open-bold] size-7"></span></span>
            <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white"><?= $filtering ? 'Tidak ada hasil' : 'Belum ada data daftar ulang' ?></p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400"><?= $filtering ? 'Coba ubah filter atau kata kunci pencarian.' : 'Pilih periode, lalu klik Sinkronkan.' ?></p>
            <?php if ($filtering): ?>
              <a href="<?= $baseUrl ?>?_reset_filter=1" class="<?= $btnPrimary ?> mt-5"><span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span> Reset filter</a>
            <?php endif; ?>
          </td></tr>
        <?php else: foreach ($rows as $row):
          $st = $row['status_daftar_ulang'];
          $b = $statusBadge[$st] ?? $statusBadge['belum_mulai']; ?>
          <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
            <td class="px-6 py-4">
              <p class="font-semibold text-slate-900 dark:text-white"><?= ucwords(strtolower($e($row['nama_lengkap']))) ?></p>
              <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">NISN <span class="tabular-nums"><?= $e($row['nisn']) ?: '—' ?></span> &middot; <?= $e($row['no_wa']) ?: '—' ?></p>
            </td>
            <td class="whitespace-nowrap px-6 py-4 font-semibold tabular-nums text-slate-700 dark:text-slate-200"><?= $e($row['no_pendaftaran']) ?></td>
            <td class="whitespace-nowrap px-6 py-4">
              <p class="font-medium text-slate-900 dark:text-white"><?= $e($row['tahun_ajaran']) ?> &middot; Gel. <?= (int) $row['gelombang'] ?></p>
              <p class="mt-1 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300"><?= $e($row['nama_periode']) ?></p>
            </td>
            <td class="px-6 py-4"><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $jenjangBadges[$row['jenjang']] ?? $jenjangDefault ?>"><?= $e($row['jenjang']) ?></span></td>
            <td class="px-6 py-4"><span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0] ?>"><span class="size-1.5 rounded-full <?= $b[1] ?>"></span><?= $e($statusLabel[$st] ?? $st) ?></span></td>
            <td class="px-6 py-4 text-right">
              <a href="<?= site_url('admin/seleksi/daftar-ulang/detail/' . (int) $row['daftar_ulang_id']) ?>" class="<?= $aksiDetail ?>" title="Kelola daftar ulang" aria-label="Kelola daftar ulang <?= $e($row['nama_lengkap']) ?>">
                <span class="icon-[ph--eye-bold] size-4"></span>
              </a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Footer pagination -->
    <?= pagination_bottom([
        'from'  => $dari,
        'to'    => $sampai,
        'total' => $total,
        'links' => $pagination['links'],
    ]) ?>
  </section>
</div>
