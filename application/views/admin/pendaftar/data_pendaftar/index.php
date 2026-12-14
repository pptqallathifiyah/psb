<?php defined('BASEPATH') OR exit('No direct script access allowed');

$esc = static function ($value) { return html_escape((string) ($value ?? '')); };

// Pastikan semua kunci filter tersedia
$filters = array_merge([
    'tahun_ajaran' => '',
    'gelombang'    => '',
    'jenjang'      => '',
    'status'       => '',
    'q'            => '',
], (array) ($filters ?? []));

$toTitle = function ($text) {
    $text = trim((string) preg_replace('/\s+/', ' ', (string) $text));
    return function_exists('mb_convert_case')
        ? mb_convert_case($text, MB_CASE_TITLE, 'UTF-8')
        : ucwords(strtolower($text));
};

$label = function ($v) {
    $text = ucfirst(str_replace('_', ' ', (string) $v));
    return $text !== '' ? $text : '-';
};

// Inisial: huruf pertama dari maksimal dua kata pertama (sama seperti avatar admin)
$inisial = function ($name) {
    $parts = preg_split('/\s+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
    $out = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $out .= function_exists('mb_substr')
            ? mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8')
            : strtoupper(substr($part, 0, 1));
    }
    return $out !== '' ? $out : '?';
};

/* =========================================================
   Peta label & warna
   ========================================================= */
$statusLabels = [
    'proses'         => 'Dalam proses',
    'diterima'       => 'Lolos tes / diterima akhir',
    'tidak_diterima' => 'Tidak diterima',
];

// [class badge, class titik]
$statusBadges = [
    'proses' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400',
    ],
    'diterima' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400',
    ],
    'tidak_diterima' => [
        'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
        'bg-rose-500 dark:bg-rose-400',
    ],
];

$jenjangBadges = [
    'MTs' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'SMA' => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
];
$jenjangDefault = 'bg-slate-100 text-slate-700 ring-slate-600/10 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';

$daftarUlangLabels = [
    'lengkap'     => 'Lengkap',
    'proses'      => 'Sedang diproses',
    'belum_mulai' => 'Belum dimulai',
];

$statusOptions = [
    ''               => 'Semua status',
    'diterima'       => 'Lolos tes / diterima akhir',
    'tidak_diterima' => 'Tidak diterima',
    'proses'         => 'Dalam proses',
];

$filterUrl = site_url('admin/data-pendaftar');
$resetFilterUrl = $filterUrl . '?_reset_filter=1';
$filtering = ($filters['tahun_ajaran'] !== '' || $filters['gelombang'] !== '' || $filters['jenjang'] !== '' || $filters['status'] !== '' || $filters['q'] !== '');

/* =========================================================
   Token class (selaras dengan layout & dashboard)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$sel = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';

$caret = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';

$avatar = 'flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-xs font-semibold tracking-wide text-white ring-2 ring-emerald-100 dark:bg-emerald-500 dark:text-emerald-950 dark:ring-emerald-400/20';
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Menu Utama</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Data pendaftar</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Data pendaftar</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pantau dan telusuri data pendaftaran berdasarkan periode, jenjang, dan status akhir.</p>
    </div>
  </section>

  <!-- ===== DAFTAR ===== -->
  <section class="<?= $card; ?> overflow-hidden">

    <!-- Judul + filter -->
    <div class="px-5 py-5 sm:px-6">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

        <div class="shrink-0">
          <h3 class="text-base font-semibold text-slate-900 dark:text-white">Daftar calon santri</h3>
          <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Data seluruh calon santri yang terdaftar.</p>
        </div>

        <form
          id="filter-data-pendaftar"
          method="get"
          action="<?= $filterUrl ?>"
          class="flex flex-wrap items-center gap-2"
        >
          <input type="hidden" name="per_page" value="<?= html_escape((string) $per_page) ?>">

          <div class="relative min-w-[140px]">
            <label for="f-tahun" class="sr-only">Tahun ajaran</label>
            <select id="f-tahun" name="tahun_ajaran" class="<?= $sel ?>">
              <option value="">Semua tahun</option>
              <?php foreach ($options['tahun_ajaran'] as $item): ?>
                <option
                  value="<?= $esc($item['tahun_ajaran']) ?>"
                  <?= $filters['tahun_ajaran'] === (string) $item['tahun_ajaran'] ? 'selected' : '' ?>
                >
                  <?= $esc($item['tahun_ajaran']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?= $caret; ?>
          </div>

          <div class="relative min-w-[150px]">
            <label for="f-gelombang" class="sr-only">Gelombang</label>
            <select id="f-gelombang" name="gelombang" class="<?= $sel ?>">
              <option value="">Semua gelombang</option>
              <?php foreach ($options['gelombang'] as $item): ?>
                <?php
                if (
                  $filters['tahun_ajaran'] !== '' &&
                  $filters['tahun_ajaran'] !== (string) $item['tahun_ajaran']
                ) {
                  continue;
                }
                ?>
                <option
                  value="<?= (int) $item['gelombang'] ?>"
                  data-tahun="<?= $esc($item['tahun_ajaran']) ?>"
                  <?= $filters['gelombang'] === (string) $item['gelombang'] ? 'selected' : '' ?>
                >
                  Gelombang <?= (int) $item['gelombang'] ?>
                  <?= $filters['tahun_ajaran'] === '' ? ' (' . $esc($item['tahun_ajaran']) . ')' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?= $caret; ?>
          </div>

          <div class="relative min-w-[130px]">
            <label for="f-jenjang" class="sr-only">Jenjang</label>
            <select id="f-jenjang" name="jenjang" class="<?= $sel ?>">
              <option value="">Semua jenjang</option>
              <option value="MTs" <?= $filters['jenjang'] === 'MTs' ? 'selected' : '' ?>>MTs</option>
              <option value="SMA" <?= $filters['jenjang'] === 'SMA' ? 'selected' : '' ?>>SMA</option>
            </select>
            <?= $caret; ?>
          </div>

          <div class="relative min-w-[145px]">
            <label for="f-status" class="sr-only">Status akhir</label>
            <select id="f-status" name="status" class="<?= $sel ?>">
              <?php foreach ($statusOptions as $value => $text): ?>
                <option
                  value="<?= $esc($value) ?>"
                  <?= $filters['status'] === (string) $value ? 'selected' : '' ?>
                >
                  <?= $esc($text) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?= $caret; ?>
          </div>

          <?php if ($filtering): ?>
            <a
                href="<?= html_escape($resetFilterUrl) ?>"
                class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40"
                title="Reset filter"
                aria-label="Reset filter"
            >
              <span class="icon-[ph--x-bold] size-4"></span>
            </a>
          <?php endif; ?>

          <button type="submit" class="sr-only">Terapkan filter</button>
        </form>

      </div>
    </div>

    <!-- Kontrol tabel (jumlah data + pencarian) -->
    <?= pagination_top([
      'action'      => site_url('admin/data-pendaftar'),
      'filters'     => $filters,
      'per_page'    => $per_page,
      'keyword'     => 'q',
      'placeholder' => 'Cari calon santri...',
    ]); ?>

    <!-- Tabel -->
    <div class="overflow-x-auto">
      <table class="w-full min-w-[1050px] text-left text-sm">

        <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
          <tr>
            <th scope="col" class="px-6 py-3 sm:pl-6">No.</th>
            <th scope="col" class="px-6 py-3">Calon santri</th>
            <th scope="col" class="px-6 py-3">Alamat</th>
            <th scope="col" class="px-6 py-3">Periode</th>
            <th scope="col" class="px-6 py-3">Jenjang</th>
            <th scope="col" class="px-6 py-3">Status akhir</th>
            <th scope="col" class="px-6 py-3 sm:pr-6">Status proses</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

          <?php if (empty($rows)): ?>

            <tr>
              <td colspan="7" class="px-6 py-16 text-center">
                <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
                  <span class="icon-[ph--users-three-bold] size-7"></span>
                </span>
                <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Data pendaftar tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba ubah filter atau kata kunci pencarian.</p>

                <?php if ($filtering): ?>
                  <a
                    href="<?= html_escape($resetFilterUrl); ?>"
                    class="<?= $btnPrimary; ?> mt-5"
                  >
                    <span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span>
                    Reset filter
                  </a>
                <?php endif; ?>
              </td>
            </tr>

          <?php else: ?>

            <?php foreach ($rows as $i => $row): ?>

              <?php
              $status = $row['kategori_status'];
              $b = $statusBadges[$status] ?? $statusBadges['proses'];

              $alamat = array_filter([
                $row['alamat_jalan'],
                $row['desa_kelurahan'],
                $row['kecamatan'],
                $row['kabupaten_kota'],
                $row['provinsi'],
              ]);

              $statusDaftarUlang = $row['status_daftar_ulang'] ?? null;
              $nisn = (string) ($row['nisn'] ?? '');
              $nama = $toTitle($row['nama_lengkap']);
              ?>

              <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">

                <td class="px-6 py-4 text-xs font-semibold tabular-nums text-slate-400 dark:text-slate-500 sm:pl-6">
                  <?= number_format($offset + $i + 1, 0, ',', '.'); ?>
                </td>

                <!-- Calon santri -->
                <td class="px-6 py-4">
                  <div class="flex items-start gap-3">
                    <div class="min-w-0">
                      <p class="font-semibold text-slate-900 dark:text-white"><?= $esc($nama); ?></p>
                      <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        NISN <span class="tabular-nums"><?= $nisn !== '' ? $esc($nisn) : '-'; ?></span>
                      </p>
                      <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        No. daftar <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200"><?= $esc($row['no_pendaftaran']); ?></span>
                      </p>
                    </div>
                  </div>
                </td>

                <!-- Alamat -->
                <td class="max-w-xs px-6 py-4">
                  <?php if (!empty($alamat)): ?>
                    <p class="leading-5 text-slate-700 dark:text-slate-300"><?= $esc(implode(', ', $alamat)); ?></p>
                  <?php else: ?>
                    <p class="text-slate-400 dark:text-slate-500">Belum diisi</p>
                  <?php endif; ?>
                </td>

                <!-- Periode -->
                <td class="whitespace-nowrap px-6 py-4">
                  <p class="font-semibold text-slate-900 dark:text-white"><?= $esc($row['tahun_ajaran']); ?></p>
                  <p class="mt-1 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300">
                    Gelombang <?= (int) $row['gelombang']; ?>
                  </p>
                </td>

                <!-- Jenjang -->
                <td class="px-6 py-4">
                  <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $jenjangBadges[$row['jenjang']] ?? $jenjangDefault; ?>">
                    <?= $esc($row['jenjang']); ?>
                  </span>
                </td>

                <!-- Status akhir -->
                <td class="px-6 py-4">
                  <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0]; ?>">
                    <span class="size-1.5 rounded-full <?= $b[1]; ?>"></span>
                    <?= $esc($statusLabels[$status] ?? $status); ?>
                  </span>
                </td>

                <!-- Status proses -->
                <td class="px-6 py-4 sm:pr-6">
                  <dl class="space-y-1.5 text-xs">
                    <div class="flex gap-2">
                      <dt class="w-24 shrink-0 text-slate-400 dark:text-slate-500">Pendaftaran</dt>
                      <dd class="font-medium text-slate-800 dark:text-slate-200"><?= $esc($label($row['status_pendaftaran'])); ?></dd>
                    </div>
                    <div class="flex gap-2">
                      <dt class="w-24 shrink-0 text-slate-400 dark:text-slate-500">Administrasi</dt>
                      <dd class="font-medium text-slate-800 dark:text-slate-200"><?= $esc($label($row['hasil_administrasi'])); ?></dd>
                    </div>
                    <div class="flex gap-2">
                      <dt class="w-24 shrink-0 text-slate-400 dark:text-slate-500">Tes</dt>
                      <dd class="font-medium text-slate-800 dark:text-slate-200"><?= $esc($label($row['hasil_tes'])); ?></dd>
                    </div>
                    <div class="flex gap-2">
                      <dt class="w-24 shrink-0 text-slate-400 dark:text-slate-500">Daftar ulang</dt>
                      <dd class="font-medium text-slate-800 dark:text-slate-200"><?= $esc($daftarUlangLabels[$statusDaftarUlang] ?? 'Belum tersedia'); ?></dd>
                    </div>
                  </dl>
                </td>

              </tr>

            <?php endforeach; ?>

          <?php endif; ?>

        </tbody>
      </table>
    </div>

    <!-- Footer pagination (sudah memiliki styling sendiri dari helper) -->
    <?= pagination_bottom([
      'from'  => $dari,
      'to'    => $sampai,
      'total' => $total,
      'links' => $pagination['links'],
    ]); ?>

  </section>
</div>

<script>
(function () {
  'use strict';

  var form = document.getElementById('filter-data-pendaftar');
  // Kolom pencarian berada di form pagination_top(), bukan di form filter ini.
  var search = document.getElementById('pagination_search');
  if (!form) return;

  var timer;
  var tahun = form.elements.tahun_ajaran;
  var gelombang = form.elements.gelombang;
  var focusKey = 'psb-focus-search';

  // Satukan nilai filter + kata kunci, lalu muat ulang dari halaman 1.
  function submitFilters(fromSearch) {
    if (fromSearch) {
      try { sessionStorage.setItem(focusKey, '1'); } catch (e) {}
    }

    var params = new URLSearchParams(new FormData(form));
    if (search) params.set('q', search.value.trim());

    // Buang parameter kosong agar URL tetap bersih.
    Array.from(params.keys()).forEach(function (key) {
      if (params.get(key) === '') params.delete(key);
    });

    var query = params.toString();
    window.location.href = form.action + (query ? '?' + query : '');
  }

  // Setelah muat ulang karena pencarian, kembalikan fokus ke kolom pencarian.
  try {
    if (search && sessionStorage.getItem(focusKey) === '1') {
      sessionStorage.removeItem(focusKey);
      search.focus();
      var end = search.value.length;
      search.setSelectionRange(end, end);
    }
  } catch (e) {}

  form.querySelectorAll('select').forEach(function (el) {
    el.addEventListener('change', function () {
      // Jika tahun ajaran diganti, gelombang dari tahun lain dikosongkan.
      if (el === tahun) {
        var selected = gelombang.options[gelombang.selectedIndex];
        if (selected && selected.value && selected.dataset.tahun && tahun.value && selected.dataset.tahun !== tahun.value) {
          gelombang.value = '';
        }
      }
      submitFilters(false);
    });
  });

  if (search) {
    search.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(function () { submitFilters(true); }, 450);
    });
    search.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') { e.preventDefault(); clearTimeout(timer); submitFilters(true); }
    });
  }
})();
</script>
