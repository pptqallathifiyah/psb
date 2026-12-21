<?php defined('BASEPATH') OR exit('No direct script access allowed');

$esc = static function ($value) { return html_escape((string) ($value ?? '')); };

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
    $t = ucfirst(str_replace('_', ' ', (string) $v));
    return $t !== '' ? $t : '—';
};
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
   Peta label & warna (kelas ditulis utuh agar terbaca Tailwind)
   ========================================================= */
$statusLabels = ['proses' => 'Dalam proses', 'diterima' => 'Lolos tes / diterima akhir', 'tidak_diterima' => 'Tidak diterima', 'dibatalkan' => 'Dibatalkan'];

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
    'dibatalkan' => [
        'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
        'bg-slate-400 dark:bg-slate-500',
    ],
];

$jenjangBadges = [
    'MTs' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'SMA' => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
];
$jenjangDefault = 'bg-slate-100 text-slate-700 ring-slate-600/10 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';

$baseUrl   = site_url('admin/kelola-pendaftar');
$filtering = ($filters['tahun_ajaran'] !== '' || $filters['gelombang'] !== '' || $filters['jenjang'] !== '' || $filters['status'] !== '' || $filters['q'] !== '');

// Rentang "Menampilkan x–y": pakai hasil helper agar benar juga untuk pilihan "Semua"
$dari   = (int) ($pagination['from'] ?? ($total ? $offset + 1 : 0));
$sampai = (int) ($pagination['to'] ?? $total);

/* =========================================================
   Token class (selaras dengan layout & halaman lain)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$sel = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
$lbl   = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';

$avatar = 'flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-xs font-semibold tracking-wide text-white ring-2 ring-emerald-100 dark:bg-emerald-500 dark:text-emerald-950 dark:ring-emerald-400/20';

$aksi = 'inline-flex size-7 items-center justify-center rounded-full border transition-colors ' . $focusRing;
$aksiDetail = 'border-emerald-200 text-emerald-700 hover:bg-emerald-50 dark:border-emerald-400/30 dark:text-emerald-300 dark:hover:bg-emerald-400/10';
$aksiEdit = 'border-amber-200 text-amber-700 hover:bg-amber-50 dark:border-amber-400/30 dark:text-amber-300 dark:hover:bg-amber-400/10';
$aksiPdf = 'border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-400/30 dark:text-rose-300 dark:hover:bg-rose-400/10';
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Menu Utama</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Kelola Pendaftar</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Kelola pendaftar</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Lihat detail, perbarui data, reset password, dan cetak formulir.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <a href="<?= site_url('admin/formulir-offline'); ?>" target="_blank" rel="noopener" class="<?= $btnSecondary; ?>">
        <span class="icon-[ph--printer-bold] size-4" aria-hidden="true"></span> Cetak formulir kosong
      </a>
      <button type="button" onclick="document.getElementById('modal-ekspor').showModal()" class="<?= $btnPrimary; ?>">
        <span class="icon-[ph--file-xls-bold] size-4"></span> Ekspor Excel
      </button>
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

        <form id="filter-kelola-pendaftar" method="get" action="<?= $baseUrl ?>" class="flex flex-wrap items-center gap-2">
          <!-- Pertahankan pencarian & jumlah data per halaman -->
          <input type="hidden" name="q" value="<?= $esc($filters['q']) ?>">
          <input type="hidden" name="per_page" value="<?= $esc($per_page ?? '10') ?>">

          <div class="relative min-w-[140px]">
            <label for="f-tahun" class="sr-only">Tahun ajaran</label>
            <select id="f-tahun" name="tahun_ajaran" onchange="this.form.submit()" class="<?= $sel ?>">
              <option value="">Semua tahun</option>
              <?php foreach ($options['tahun_ajaran'] as $o): ?>
                <option value="<?= $esc($o['tahun_ajaran']) ?>" <?= $filters['tahun_ajaran'] === (string) $o['tahun_ajaran'] ? 'selected' : '' ?>><?= $esc($o['tahun_ajaran']) ?></option>
              <?php endforeach; ?>
            </select>
            <?= $caret ?>
          </div>

          <div class="relative min-w-[150px]">
            <label for="f-gelombang" class="sr-only">Gelombang</label>
            <select id="f-gelombang" name="gelombang" onchange="this.form.submit()" class="<?= $sel ?>">
              <option value="">Semua gelombang</option>
              <?php foreach ($options['gelombang'] as $o): ?>
                <option value="<?= (int) $o['gelombang'] ?>" <?= $filters['gelombang'] === (string) $o['gelombang'] ? 'selected' : '' ?>>Gelombang <?= (int) $o['gelombang'] ?></option>
              <?php endforeach; ?>
            </select>
            <?= $caret ?>
          </div>

          <div class="relative min-w-[130px]">
            <label for="f-jenjang" class="sr-only">Jenjang</label>
            <select id="f-jenjang" name="jenjang" onchange="this.form.submit()" class="<?= $sel ?>">
              <option value="">Semua jenjang</option>
              <option value="MTs" <?= $filters['jenjang'] === 'MTs' ? 'selected' : '' ?>>MTs</option>
              <option value="SMA" <?= $filters['jenjang'] === 'SMA' ? 'selected' : '' ?>>SMA</option>
            </select>
            <?= $caret ?>
          </div>

          <div class="relative min-w-[145px]">
            <label for="f-status" class="sr-only">Status akhir</label>
            <select id="f-status" name="status" onchange="this.form.submit()" class="<?= $sel ?>">
              <option value="">Semua status</option>
              <?php foreach ($statusLabels as $k => $v): ?>
                <option value="<?= $k ?>" <?= $filters['status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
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

    <!-- Kontrol tabel (jumlah data + pencarian) -->
    <?= pagination_top([
      'action'      => $baseUrl,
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
            <th scope="col" class="px-6 py-3 sm:pl-6">No.</th>
            <th scope="col" class="px-6 py-3">Pendaftar</th>
            <th scope="col" class="px-6 py-3">Jenjang / periode</th>
            <th scope="col" class="px-6 py-3">Status</th>
            <th scope="col" class="px-6 py-3">Hasil seleksi</th>
            <th scope="col" class="px-6 py-3 text-right sm:pr-6">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        <?php if (empty($rows)): ?>
          <tr>
            <td colspan="6" class="px-6 py-16 text-center">
              <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
                <span class="icon-[ph--users-three-bold] size-7"></span>
              </span>
              <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Data tidak ditemukan</p>
              <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba ubah kata kunci atau filter.</p>
              <?php if ($filtering): ?>
                <a href="<?= $baseUrl ?>" class="<?= $btnPrimary; ?> mt-5">
                  <span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span> Reset filter
                </a>
              <?php endif; ?>
            </td>
          </tr>
        <?php else: foreach ($rows as $i => $r):
          $b    = $statusBadges[$r['status_akhir']] ?? $statusBadges['proses'];
          $nama = $toTitle($r['nama_lengkap']); ?>
          <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
            <td class="px-6 py-4 text-xs font-semibold tabular-nums text-slate-400 dark:text-slate-500 sm:pl-6"><?= number_format($offset + $i + 1, 0, ',', '.') ?></td>

            <!-- Pendaftar -->
            <td class="px-6 py-4">
              <div class="flex items-start gap-3">
                <div class="min-w-0">
                  <p class="font-semibold text-slate-900 dark:text-white"><?= $esc($nama) ?></p>
                  <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">NISN <span class="tabular-nums"><?= $esc($r['nisn']) !== '' ? $esc($r['nisn']) : '—' ?></span></p>
                  <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">No. daftar <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200"><?= $esc($r['no_pendaftaran']) ?></span></p>
                </div>
              </div>
            </td>

            <!-- Jenjang / periode -->
            <td class="whitespace-nowrap px-6 py-4">
              <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $jenjangBadges[$r['jenjang']] ?? $jenjangDefault ?>"><?= $esc($r['jenjang']) ?></span>
              <p class="mt-2 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300"><?= $esc($r['tahun_ajaran'] ?: '—') ?> &middot; Gel. <?= $esc($r['gelombang'] ?: '—') ?></p>
            </td>

            <!-- Status -->
            <td class="px-6 py-4">
              <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0] ?>"><span class="size-1.5 rounded-full <?= $b[1] ?>"></span><?= $esc($statusLabels[$r['status_akhir']] ?? $label($r['status_akhir'])) ?></span>
            </td>

            <!-- Hasil seleksi -->
            <td class="px-6 py-4">
              <dl class="space-y-1.5 text-xs">
                <div class="flex gap-2"><dt class="w-24 shrink-0 text-slate-400 dark:text-slate-500">Administrasi</dt><dd class="font-medium text-slate-800 dark:text-slate-200"><?= $esc($label($r['hasil_administrasi'])) ?></dd></div>
                <div class="flex gap-2"><dt class="w-24 shrink-0 text-slate-400 dark:text-slate-500">Tes</dt><dd class="font-medium text-slate-800 dark:text-slate-200"><?= $esc($label($r['hasil_tes'])) ?></dd></div>
              </dl>
            </td>

            <!-- Aksi -->
            <td class="px-6 py-4 sm:pr-6">
              <div class="flex items-center justify-end gap-2">
                <a href="<?= site_url('admin/kelola-pendaftar/detail/' . $r['id']) . '?page=' . (int) $page ?>" title="Detail" aria-label="Detail <?= $esc($r['nama_lengkap']) ?>" class="<?= $aksi . ' ' . $aksiDetail ?>">
                  <span class="icon-[ph--eye-bold] size-4"></span>
                </a>
                <a href="<?= site_url('admin/kelola-pendaftar/edit/' . $r['id']) . '?page=' . (int) $page ?>" title="Edit" aria-label="Edit <?= $esc($r['nama_lengkap']) ?>" class="<?= $aksi . ' ' . $aksiEdit ?>">
                  <span class="icon-[ph--pencil-simple-bold] size-4"></span>
                </a>
                <a href="<?= site_url('admin/kelola-pendaftar/formulir-pdf/' . $r['id']) ?>" target="_blank" rel="noopener" title="Formulir PDF" aria-label="Formulir PDF <?= $esc($r['nama_lengkap']) ?>" class="<?= $aksi . ' ' . $aksiPdf ?>">
                  <span class="icon-[ph--file-pdf-bold] size-4"></span>
                </a>
              </div>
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

<!-- Modal pilihan data yang akan diekspor -->
<dialog id="modal-ekspor" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-white p-0 text-slate-800 shadow-xl ring-1 ring-slate-200 backdrop:bg-slate-900/50 backdrop:backdrop-blur-sm dark:bg-slate-900 dark:text-slate-200 dark:ring-slate-800"
        onclick="if (event.target === this) this.close()">
  <form method="get" action="<?= site_url('admin/kelola-pendaftar/ekspor-excel') ?>"
        onsubmit="var d = this.closest('dialog'); setTimeout(function () { d.close(); }, 400);">
    <div class="flex items-start justify-between gap-4 px-6 py-5">
      <div class="flex items-start gap-3">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20">
          <span class="icon-[ph--file-xls-bold] size-5"></span>
        </span>
        <div>
          <h2 class="text-base font-semibold text-slate-900 dark:text-white">Ekspor data ke Excel</h2>
          <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Pilih data yang ingin diekspor. Kosongkan pilihan untuk mengekspor semuanya.</p>
        </div>
      </div>
      <button type="button" onclick="this.closest('dialog').close()" class="inline-flex size-8 shrink-0 items-center justify-center rounded-full text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-white/5 dark:hover:text-slate-200 <?= $focusRing ?>" aria-label="Tutup">
        <span class="icon-[ph--x-bold] size-4"></span>
      </button>
    </div>

    <div class="space-y-4 px-6 pb-5">
      <div>
        <label for="e-tahun" class="<?= $lbl ?>">Tahun ajaran</label>
        <div class="relative">
          <select id="e-tahun" name="tahun_ajaran" class="<?= $sel ?>">
            <option value="">Semua tahun ajaran</option>
            <?php foreach ($options['tahun_ajaran'] as $o): ?><option value="<?= $esc($o['tahun_ajaran']) ?>" <?= $filters['tahun_ajaran'] === (string) $o['tahun_ajaran'] ? 'selected' : '' ?>><?= $esc($o['tahun_ajaran']) ?></option><?php endforeach; ?>
          </select>
          <?= $caret ?>
        </div>
      </div>
      <div>
        <label for="e-gelombang" class="<?= $lbl ?>">Gelombang</label>
        <div class="relative">
          <select id="e-gelombang" name="gelombang" class="<?= $sel ?>">
            <option value="">Semua gelombang</option>
            <?php foreach ($options['gelombang'] as $o): ?><option value="<?= (int) $o['gelombang'] ?>" <?= $filters['gelombang'] === (string) $o['gelombang'] ? 'selected' : '' ?>>Gelombang <?= (int) $o['gelombang'] ?></option><?php endforeach; ?>
          </select>
          <?= $caret ?>
        </div>
      </div>
      <div>
        <label for="e-jenjang" class="<?= $lbl ?>">Jenjang</label>
        <div class="relative">
          <select id="e-jenjang" name="jenjang" class="<?= $sel ?>">
            <option value="">Semua jenjang</option>
            <option value="MTs" <?= $filters['jenjang'] === 'MTs' ? 'selected' : '' ?>>MTs</option>
            <option value="SMA" <?= $filters['jenjang'] === 'SMA' ? 'selected' : '' ?>>SMA</option>
          </select>
          <?= $caret ?>
        </div>
      </div>
      <p class="rounded-xl bg-slate-50 px-3.5 py-3 text-xs leading-5 text-slate-500 ring-1 ring-inset ring-slate-200 dark:bg-white/[0.03] dark:text-slate-400 dark:ring-slate-700">
        File berisi biodata santri, alamat, data ayah, ibu, dan wali, asal sekolah, serta status seleksi.
      </p>
    </div>

    <div class="flex items-center justify-end gap-2 border-t border-slate-100 bg-slate-50 px-6 py-3 dark:border-slate-800 dark:bg-white/[0.02]">
      <button type="button" onclick="this.closest('dialog').close()" class="<?= $btnSecondary ?>">Batal</button>
      <button type="submit" class="<?= $btnPrimary ?>">
        <span class="icon-[ph--download-simple-bold] size-4"></span> Unduh Excel
      </button>
    </div>
  </form>
</dialog>
