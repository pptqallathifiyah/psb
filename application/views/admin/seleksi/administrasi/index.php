<?php defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($v) { return html_escape((string) ($v ?? '')); };
$label = function ($v) { $t = ucfirst(str_replace('_', ' ', (string) $v)); return $t !== '' ? $t : '—'; };

// Kelas ditulis utuh agar tidak terhapus oleh Tailwind.
$hasilBadges = [
    'lolos'       => ['bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20', 'bg-emerald-600 dark:bg-emerald-400', 'Lolos'],
    'tidak_lolos' => ['bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20', 'bg-rose-500 dark:bg-rose-400', 'Tidak lolos'],
    'menunggu'    => ['bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20', 'bg-amber-500 dark:bg-amber-400', 'Menunggu'],
];
$jenjangBadges = [
    'MTs' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'SMA' => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
];
$jenjangDefault = 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';
$baseUrl = site_url('admin/seleksi/administrasi');

$filtering = (
    ($filters['q'] ?? '') !== '' ||
    ($filters['tahun_ajaran'] ?? '') !== '' ||
    ($filters['gelombang'] ?? '') !== '' ||
    ($filters['jenjang'] ?? '') !== '' ||
    ($filters['hasil'] ?? '') !== ''
);

$dari   = $dari ?? 0;
$sampai = $sampai ?? 0;
$perPage = $per_page ?? '10';

/* =========================================================
   Token class (selaras dengan halaman Periode pendaftaran)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-white/5 ' . $focusRing;

$sel = 'min-w-0 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark]';

$aksiDetail = 'inline-flex size-7 items-center justify-center rounded-full border border-emerald-200 text-emerald-700 transition-colors hover:bg-emerald-50 dark:border-emerald-400/30 dark:text-emerald-300 dark:hover:bg-emerald-400/10 ' . $focusRing;

// Pagination (markup dari helper pagination_bottom)
$pgn = implode(' ', [
    '[&_.pagination-links]:flex [&_.pagination-links]:flex-wrap [&_.pagination-links]:items-center [&_.pagination-links]:gap-1.5 [&_.pagination-links]:text-[.8125rem]',
    '[&_.pagination-links_ul]:m-0 [&_.pagination-links_ul]:flex [&_.pagination-links_ul]:list-none [&_.pagination-links_ul]:flex-wrap [&_.pagination-links_ul]:gap-1.5 [&_.pagination-links_ul]:p-0',
    '[&_.pagination-links_:is(a,strong,li>span)]:inline-flex [&_.pagination-links_:is(a,strong,li>span)]:h-9 [&_.pagination-links_:is(a,strong,li>span)]:min-w-9 [&_.pagination-links_:is(a,strong,li>span)]:items-center [&_.pagination-links_:is(a,strong,li>span)]:justify-center',
    '[&_.pagination-links_:is(a,strong,li>span)]:rounded-lg [&_.pagination-links_:is(a,strong,li>span)]:border [&_.pagination-links_:is(a,strong,li>span)]:border-slate-200 [&_.pagination-links_:is(a,strong,li>span)]:bg-white [&_.pagination-links_:is(a,strong,li>span)]:px-3 [&_.pagination-links_:is(a,strong,li>span)]:font-semibold [&_.pagination-links_:is(a,strong,li>span)]:text-slate-600',
    'dark:[&_.pagination-links_:is(a,strong,li>span)]:border-slate-700 dark:[&_.pagination-links_:is(a,strong,li>span)]:bg-slate-900 dark:[&_.pagination-links_:is(a,strong,li>span)]:text-slate-300',
    '[&_.pagination-links_:is(a,strong,li>span)]:no-underline [&_.pagination-links_:is(a,strong,li>span)]:transition-colors',
    '[&_.pagination-links_a:hover]:!bg-emerald-50 [&_.pagination-links_a:hover]:!text-emerald-900 dark:[&_.pagination-links_a:hover]:!bg-emerald-400/10 dark:[&_.pagination-links_a:hover]:!text-emerald-300',
    '[&_.pagination-links_a:focus-visible]:outline-none [&_.pagination-links_a:focus-visible]:ring-2 [&_.pagination-links_a:focus-visible]:ring-emerald-700/40',
    '[&_.pagination-links_strong]:!border-emerald-800 [&_.pagination-links_strong]:!bg-emerald-800 [&_.pagination-links_strong]:!text-white dark:[&_.pagination-links_strong]:!border-emerald-500 dark:[&_.pagination-links_strong]:!bg-emerald-500 dark:[&_.pagination-links_strong]:!text-emerald-950',
    '[&_.pagination-links_.active>a]:!border-emerald-800 [&_.pagination-links_.active>a]:!bg-emerald-800 [&_.pagination-links_.active>a]:!text-white [&_.pagination-links_.active>span]:!border-emerald-800 [&_.pagination-links_.active>span]:!bg-emerald-800 [&_.pagination-links_.active>span]:!text-white',
    'dark:[&_.pagination-links_.active>a]:!border-emerald-500 dark:[&_.pagination-links_.active>a]:!bg-emerald-500 dark:[&_.pagination-links_.active>a]:!text-emerald-950 dark:[&_.pagination-links_.active>span]:!border-emerald-500 dark:[&_.pagination-links_.active>span]:!bg-emerald-500 dark:[&_.pagination-links_.active>span]:!text-emerald-950',
    '[&_.pagination-links_.disabled>a]:pointer-events-none [&_.pagination-links_.disabled>a]:opacity-50 [&_.pagination-links_.disabled>span]:pointer-events-none [&_.pagination-links_.disabled>span]:opacity-50',
]);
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
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Administrasi</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Seleksi administrasi</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Periksa kelengkapan berkas dan tetapkan hasil administrasi calon santri.</p>
    </div>
  </section>

  <!-- ===== DAFTAR ===== -->
  <section class="<?= $card ?> overflow-hidden">

    <!-- Judul + filter -->
    <div class="px-5 py-5 sm:px-6">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

        <div class="shrink-0">
          <h3 class="text-base font-semibold text-slate-900 dark:text-white">Daftar calon santri</h3>
          <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Daftar seluruh calon santri yang terdaftar.</p>
        </div>

        <form method="get" action="<?= $baseUrl ?>" class="flex flex-wrap items-center gap-2">
          <!-- Pertahankan kata kunci pencarian & jumlah data -->
          <input type="hidden" name="q" value="<?= $e($filters['q'] ?? '') ?>">
          <input type="hidden" name="per_page" value="<?= $e($perPage) ?>">

          <div>
            <label for="f-tahun" class="sr-only">Tahun ajaran</label>
            <select id="f-tahun" name="tahun_ajaran" onchange="this.form.submit()" class="<?= $sel ?> min-w-[140px]">
              <option value="">Semua tahun</option>
              <?php foreach ($options['tahun'] as $o): ?>
                <option value="<?= $e($o['tahun_ajaran']) ?>" <?= ($filters['tahun_ajaran'] ?? '') === $o['tahun_ajaran'] ? 'selected' : '' ?>><?= $e($o['tahun_ajaran']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label for="f-gelombang" class="sr-only">Gelombang</label>
            <select id="f-gelombang" name="gelombang" onchange="this.form.submit()" class="<?= $sel ?> min-w-[130px]">
              <option value="">Semua gelombang</option>
              <?php foreach ($options['gelombang'] as $o): ?>
                <option value="<?= $e($o['gelombang']) ?>" <?= ($filters['gelombang'] ?? '') === (string) $o['gelombang'] ? 'selected' : '' ?>>Gelombang <?= $e($o['gelombang']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label for="f-jenjang" class="sr-only">Jenjang</label>
            <select id="f-jenjang" name="jenjang" onchange="this.form.submit()" class="<?= $sel ?> min-w-[115px]">
              <option value="">Semua jenjang</option>
              <option value="MTs" <?= ($filters['jenjang'] ?? '') === 'MTs' ? 'selected' : '' ?>>MTs</option>
              <option value="SMA" <?= ($filters['jenjang'] ?? '') === 'SMA' ? 'selected' : '' ?>>SMA</option>
            </select>
          </div>

          <div>
            <label for="f-hasil" class="sr-only">Hasil administrasi</label>
            <select id="f-hasil" name="hasil" onchange="this.form.submit()" class="<?= $sel ?> min-w-[135px]">
              <option value="">Semua hasil</option>
              <?php foreach ($hasilBadges as $k => $b): ?>
                <option value="<?= $k ?>" <?= ($filters['hasil'] ?? '') === $k ? 'selected' : '' ?>><?= $b[2] ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <?php if ($filtering): ?>
            <a href="<?= $baseUrl ?>?_reset_filter=1" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 <?= $focusRing ?>" title="Reset semua filter" aria-label="Reset semua filter">
              <span class="icon-[ph--x-bold] size-4"></span>
            </a>
          <?php endif; ?>

          <button type="submit" class="sr-only">Terapkan filter</button>
        </form>

      </div>
    </div>

    <!-- Pencarian dan jumlah data -->
    <?= pagination_top([
        'base_url'    => $baseUrl,
        'filters'     => $filters,
        'per_page'    => $per_page,
        'keyword'     => 'q',
        'placeholder' => 'Cari berdasarkan Nama, NISN, atau No. Daftar ...',
    ]) ?>

    <!-- Tabel -->
    <div class="overflow-x-auto">
      <table class="w-full min-w-[1000px] text-left text-sm">
        <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
          <tr>
            <th scope="col" class="px-6 py-3">No.</th>
            <th scope="col" class="px-6 py-3">Calon santri</th>
            <th scope="col" class="px-6 py-3">Periode</th>
            <th scope="col" class="px-6 py-3">Berkas valid</th>
            <th scope="col" class="px-6 py-3">Hasil administrasi</th>
            <th scope="col" class="px-6 py-3">Status pendaftaran</th>
            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        <?php if (empty($rows)): ?>
          <tr><td colspan="7" class="px-6 py-16 text-center">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--clipboard-text-bold] size-7"></span></span>
            <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada data yang cocok</p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba ubah filter atau kata kunci pencarian.</p>
            <?php if ($filtering): ?><a href="<?= $baseUrl ?>?_reset_filter=1" class="<?= $btnSecondary ?> mt-5">Reset filter</a><?php endif; ?>
          </td></tr>
        <?php else: foreach ($rows as $i => $r):
          $h = $r['hasil_administrasi'];
          $b = $hasilBadges[$h] ?? $hasilBadges['menunggu'];
          $valid = (int) $r['berkas_valid']; $jumlah = (int) $r['jumlah_berkas'];
          $persen = $jumlah > 0 ? (int) round($valid / $jumlah * 100) : 0;
          $lengkap = $jumlah > 0 && $valid >= $jumlah; ?>
          <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
            <td class="px-6 py-4 text-xs font-medium tabular-nums text-slate-500 dark:text-slate-400"><?= number_format((int) $offset + $i + 1, 0, ',', '.') ?></td>

            <!-- Calon santri -->
            <td class="px-6 py-4">
              <div class="min-w-0">
                <p class="font-semibold text-slate-900 dark:text-white"><?= ucwords(strtolower($e($r['nama_lengkap']))) ?></p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">NISN <span class="tabular-nums"><?= $e($r['nisn']) ?: '—' ?></span> &middot; <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200"><?= $e($r['no_pendaftaran']) ?></span></p>
                <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                  <span class="inline-flex rounded-md px-2 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $jenjangBadges[$r['jenjang']] ?? $jenjangDefault ?>"><?= $e($r['jenjang']) ?></span>
                  <?php if (!empty($r['alamat'])): ?><span class="max-w-[260px] truncate"><?= $e($r['alamat']) ?></span><?php endif; ?>
                </p>
              </div>
            </td>

            <!-- Periode -->
            <td class="whitespace-nowrap px-6 py-4">
              <p class="font-semibold tabular-nums text-slate-900 dark:text-white"><?= $e($r['tahun_ajaran']) ?></p>
              <p class="mt-1 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300">Gelombang <?= $e($r['gelombang']) ?></p>
            </td>

            <!-- Berkas valid -->
            <td class="px-6 py-4">
              <p class="text-sm font-semibold tabular-nums text-slate-900 dark:text-white"><?= $valid ?> <span class="font-normal text-slate-400 dark:text-slate-500">/</span> <?= $jumlah ?></p>
              <div class="mt-2 h-1.5 w-24 overflow-hidden rounded-full bg-slate-200 dark:bg-white/10" role="progressbar" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Berkas valid">
                <div class="h-full rounded-full <?= $lengkap ? 'bg-emerald-600 dark:bg-emerald-400' : 'bg-amber-500 dark:bg-amber-400' ?>" style="width: <?= $persen ?>%"></div>
              </div>
              <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">berkas valid</p>
            </td>

            <!-- Hasil administrasi -->
            <td class="px-6 py-4">
              <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0] ?>"><span class="size-1.5 rounded-full <?= $b[1] ?>"></span><?= $e($hasilBadges[$h][2] ?? $label($h)) ?></span>
            </td>

            <td class="px-6 py-4 font-medium text-slate-700 dark:text-slate-200"><?= $e($label($r['status_pendaftaran'])) ?></td>

            <!-- Aksi -->
            <td class="px-6 py-4 text-right">
              <a href="<?= site_url('admin/seleksi/administrasi/detail/' . $r['pendaftaran_id']) ?>" class="<?= $aksiDetail ?>" title="Periksa berkas" aria-label="Periksa berkas <?= $e($r['nama_lengkap']) ?>">
                <span class="icon-[ph--eye-bold] size-4"></span>
              </a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Footer pagination -->
    <div class="<?= $pgn ?>">
      <?= pagination_bottom([
          'from'  => $dari,
          'to'    => $sampai,
          'total' => $total,
          'links' => $pagination['links'],
      ]) ?>
    </div>
  </section>
</div>
