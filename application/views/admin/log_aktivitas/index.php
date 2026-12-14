<?php defined('BASEPATH') OR exit('No direct script access allowed');
$esc = static function ($value) { return html_escape((string) ($value ?? '')); };

// Kelas ditulis utuh agar terbaca scanner Tailwind.
$badgeAksi = [
    'LOGIN'    => 'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
    'LOGOUT'   => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
    'CREATE'   => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'UPDATE'   => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
    'DELETE'   => 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
    'UPLOAD'   => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
    'EXPORT'   => 'bg-cyan-50 text-cyan-700 ring-cyan-600/20 dark:bg-cyan-500/10 dark:text-cyan-300 dark:ring-cyan-400/20',
    'VERIFY'   => 'bg-teal-50 text-teal-700 ring-teal-600/20 dark:bg-teal-500/10 dark:text-teal-300 dark:ring-teal-400/20',
    'DECISION' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-400/20',
    'SYNC'     => 'bg-orange-50 text-orange-700 ring-orange-600/20 dark:bg-orange-500/10 dark:text-orange-300 dark:ring-orange-400/20',
    'VIEW'     => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
];
$badgeDefault = 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';

$filterUrl = site_url('admin/log-aktivitas');
$resetFilterUrl = $filterUrl . '?_reset_filter=1';

$filtering = (
    ($filters['q'] ?? '') !== '' ||
    ($filters['aksi'] ?? '') !== '' ||
    ($filters['tanggal_mulai'] ?? '') !== '' ||
    ($filters['tanggal_selesai'] ?? '') !== ''
);

$start_number = $start_number ?? 0;
$end_number = $end_number ?? 0;
$perPage = $per_page ?? '10';

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$sel   = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$inp   = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark]';
$caret = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';

$aksiDetail = 'inline-flex size-7 items-center justify-center rounded-full border border-emerald-200 text-emerald-700 transition-colors hover:bg-emerald-50 dark:border-emerald-400/30 dark:text-emerald-300 dark:hover:bg-emerald-400/10 ' . $focusRing;
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Manajemen Sistem</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Log Aktivitas</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Log aktivitas</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Riwayat aktivitas dan perubahan data pada sistem PSB.</p>
    </div>
    <button type="button" id="open-log-delete-range" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 transition-colors hover:bg-rose-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20">
      <span class="icon-[ph--trash-bold] size-4"></span> Hapus log
    </button>
  </section>

  <!-- ===== DAFTAR ===== -->
  <section class="<?= $card; ?> overflow-hidden">

    <!-- Judul + filter -->
    <div class="px-5 py-5 sm:px-6">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

        <div class="shrink-0">
          <h3 class="text-base font-semibold text-slate-900 dark:text-white">Riwayat aktivitas</h3>
          <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Riwayat aktivitas dan perubahan data sistem.</p>
        </div>

        <form id="filter-log-aktivitas"
              method="get"
              action="<?= $filterUrl ?>"
              class="flex flex-wrap items-center gap-2">

          <!-- Filter aksi -->
          <div class="relative min-w-[135px]">
            <label for="f-aksi" class="sr-only">Aksi</label>
            <select id="f-aksi" name="aksi" class="<?= $sel ?>">
              <option value="">Semua aksi</option>
              <?php foreach ($actions as $action): ?>
                <option value="<?= $esc($action->aksi) ?>" <?= ($filters['aksi'] ?? '') === (string) $action->aksi ? 'selected' : '' ?>><?= $esc($action->aksi) ?></option>
              <?php endforeach; ?>
            </select>
            <?= $caret ?>
          </div>

          <!-- Tanggal mulai -->
          <div class="min-w-[150px]">
            <label for="f-mulai" class="sr-only">Tanggal mulai</label>
            <input id="f-mulai" type="date" name="tanggal_mulai" value="<?= $esc($filters['tanggal_mulai'] ?? '') ?>" class="<?= $inp ?>">
          </div>

          <!-- Tanggal selesai -->
          <div class="min-w-[150px]">
            <label for="f-selesai" class="sr-only">Tanggal selesai</label>
            <input id="f-selesai" type="date" name="tanggal_selesai" value="<?= $esc($filters['tanggal_selesai'] ?? '') ?>" class="<?= $inp ?>">
          </div>

          <!-- Pertahankan pencarian dan jumlah data -->
          <input type="hidden" name="q" value="<?= $esc($filters['q'] ?? '') ?>">
          <input type="hidden" name="per_page" value="<?= $esc($perPage) ?>">

          <?php if ($filtering): ?>
            <a href="<?= $resetFilterUrl ?>" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40" title="Reset filter" aria-label="Reset filter">
              <span class="icon-[ph--x-bold] size-4"></span>
            </a>
          <?php endif; ?>

        </form>

      </div>
    </div>

    <!-- Pencarian dan jumlah data per halaman -->
    <?= pagination_top([
        'action'      => $filterUrl,
        'base_url'    => $filterUrl,
        'filters'     => $filters,
        'per_page'    => $per_page,
        'keyword'     => 'q',
        'placeholder' => 'Cari aktivitas, entitas, ID referensi, IP, atau user...',
    ]) ?>

    <!-- Tabel -->
    <div class="overflow-x-auto">
      <table class="w-full min-w-[1100px] text-left text-sm">
        <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
          <tr>
            <th scope="col" class="whitespace-nowrap px-6 py-3">No.</th>
            <th scope="col" class="whitespace-nowrap px-6 py-3">Waktu</th>
            <th scope="col" class="whitespace-nowrap px-6 py-3">User</th>
            <th scope="col" class="whitespace-nowrap px-6 py-3">Aksi</th>
            <th scope="col" class="whitespace-nowrap px-6 py-3">Entitas</th>
            <th scope="col" class="whitespace-nowrap px-6 py-3">Label</th>
            <th scope="col" class="whitespace-nowrap px-6 py-3">Perubahan</th>
            <th scope="col" class="whitespace-nowrap px-6 py-3">IP</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        <?php if (empty($rows)): ?>
          <tr>
            <td colspan="8" class="px-6 py-16 text-center">
              <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
                <span class="icon-[ph--clipboard-text-bold] size-7"></span>
              </span>
              <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white"><?= $filtering ? 'Log aktivitas tidak ditemukan' : 'Belum ada log aktivitas' ?></p>
              <p class="mt-1 text-sm text-slate-500 dark:text-slate-400"><?= $filtering ? 'Coba ubah filter atau kata kunci pencarian.' : 'Data aktivitas akan muncul setelah ada aktivitas yang tercatat.' ?></p>
              <?php if ($filtering): ?>
                <a href="<?= $resetFilterUrl ?>" class="<?= $btnPrimary; ?> mt-5">
                  <span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span> Reset filter
                </a>
              <?php endif; ?>
            </td>
          </tr>
        <?php else: foreach ($rows as $i => $row):
          $aksi       = strtoupper((string) $row->aksi);
          $badgeClass = $badgeAksi[$aksi] ?? $badgeDefault;
          $waktu      = strtotime($row->created_at);
        ?>
          <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
            <td class="px-6 py-4 text-xs font-semibold tabular-nums text-slate-400 dark:text-slate-500"><?= number_format((int) $start_number + $i, 0, ',', '.') ?></td>
            <td class="whitespace-nowrap px-6 py-4">
              <p class="font-semibold text-slate-900 dark:text-white"><?= date('d M Y', $waktu) ?></p>
              <p class="mt-1 text-xs tabular-nums text-slate-500 dark:text-slate-400"><?= date('H:i:s', $waktu) ?> WIB</p>
            </td>
            <td class="px-6 py-4">
              <?php if (!empty($row->user_nama)): ?>
                <p class="font-semibold text-slate-900 dark:text-white"><?= $esc($row->user_nama) ?></p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400"><?= $esc($row->user_email) ?></p>
              <?php else: ?>
                <p class="font-semibold text-slate-700 dark:text-slate-200">Sistem</p>
                <p class="mt-1 text-xs text-slate-400 dark:text-slate-500">User tidak tersedia</p>
              <?php endif; ?>
            </td>
            <td class="px-6 py-4">
              <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $badgeClass ?>"><?= $esc($aksi) ?></span>
            </td>
            <td class="px-6 py-4">
              <p class="font-medium text-slate-900 dark:text-white"><?= $esc($row->tabel_referensi ?: '-') ?></p>
              <?php if (!empty($row->referensi_id)): ?>
                <p class="mt-1 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300">ID <span class="ml-1 tabular-nums">#<?= (int) $row->referensi_id ?></span></p>
              <?php endif; ?>
            </td>
            <td class="max-w-[220px] px-6 py-4">
              <p class="line-clamp-2 leading-5 text-slate-700 dark:text-slate-200"><?= $esc($row->label ?: '-') ?></p>
            </td>
            <td class="px-6 py-4">
              <?php if (!in_array($aksi, ['LOGIN', 'LOGOUT'], true)): ?>
                <a href="<?= site_url('admin/log-aktivitas/detail/' . (int) $row->id) ?>" class="<?= $aksiDetail ?>" title="Lihat detail" aria-label="Lihat detail aktivitas <?= (int) $row->id ?>">
                  <span class="icon-[ph--eye-bold] size-4"></span>
                </a>
              <?php else: ?>
                <span class="text-slate-300 dark:text-slate-600" aria-label="Tidak ada detail">—</span>
              <?php endif; ?>
            </td>
            <td class="whitespace-nowrap px-6 py-4">
              <span class="font-mono text-xs tabular-nums text-slate-600 dark:text-slate-300"><?= $esc($row->ip_address ?: '-') ?></span>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Footer pagination -->
    <?= pagination_bottom([
        'from'  => $start_number,
        'to'    => $end_number,
        'total' => $total_rows,
        'links' => $pagination['links'],
    ]) ?>
  </section>
</div>

<!-- Modal pemilihan rentang tanggal sebelum konfirmasi hapus global -->
<div id="logDeleteRangeModal" class="fixed inset-0 z-[9998] hidden items-center justify-center overflow-y-auto p-4" role="dialog" aria-modal="true" aria-labelledby="logDeleteRangeTitle">
  <button type="button" id="logDeleteRangeBackdrop" class="absolute inset-0 bg-slate-900/50" aria-label="Tutup dialog"></button>
  <div class="relative z-10 w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-slate-800">
    <button type="button" id="closeLogDeleteRange" title="Tutup" aria-label="Tutup" class="absolute right-3 top-3 inline-flex size-8 items-center justify-center rounded-full text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-white/5 dark:hover:text-slate-200"><span class="icon-[ph--x-bold] size-4"></span></button>
    <form id="logDeleteRangeForm" class="space-y-5 p-6">
      <div>
        <span class="inline-flex size-11 items-center justify-center rounded-full bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400"><span class="icon-[ph--calendar-x-bold] size-5"></span></span>
        <h3 id="logDeleteRangeTitle" class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">Pilih rentang tanggal</h3>
        <p class="mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400">Semua log aktivitas pada tanggal yang dipilih akan dihapus permanen. Anda akan diminta mengonfirmasi sekali lagi.</p>
      </div>
      <div class="grid gap-3 sm:grid-cols-2">
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Dari tanggal
          <input id="logDeleteDateStart" type="date" required class="mt-1.5 <?= $inp ?> dark:[color-scheme:dark]">
        </label>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Sampai tanggal
          <input id="logDeleteDateEnd" type="date" required class="mt-1.5 <?= $inp ?> dark:[color-scheme:dark]">
        </label>
      </div>
      <p id="logDeleteRangeError" class="hidden text-sm font-medium text-rose-600 dark:text-rose-300" role="alert"></p>
      <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 dark:border-slate-800 sm:flex-row sm:justify-end">
        <button type="button" id="cancelLogDeleteRange" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">Batal</button>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-rose-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40"><span class="icon-[ph--arrow-right-bold] size-4"></span> Lanjutkan</button>
      </div>
    </form>
  </div>
</div>

<button type="button" id="confirm-log-delete-trigger" class="sr-only" tabindex="-1" aria-hidden="true"></button>

<script>
(function () {
    'use strict';

    var form = document.getElementById('filter-log-aktivitas');

    if (!form) return;

    function submitFilters() {
        var params = new URLSearchParams(new FormData(form));

        // Filter baru selalu dimulai dari halaman pertama.
        params.delete('page');

        window.location.href = form.action + (
            params.toString() ? '?' + params.toString() : ''
        );
    }

    // Terapkan filter otomatis saat pilihan berubah.
    form.querySelectorAll('select, input[type="date"]').forEach(function (el) {
        el.addEventListener('change', submitFilters);
    });
})();

(function () {
    'use strict';

    var modal = document.getElementById('logDeleteRangeModal');
    var openButton = document.getElementById('open-log-delete-range');
    var form = document.getElementById('logDeleteRangeForm');
    if (!modal || !openButton || !form) return;

    var start = document.getElementById('logDeleteDateStart');
    var end = document.getElementById('logDeleteDateEnd');
    var error = document.getElementById('logDeleteRangeError');
    var lastFocus = null;

    function openRange() {
        lastFocus = document.activeElement;
        error.classList.add('hidden');
        error.textContent = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        start.focus();
    }

    function closeRange(restoreFocus) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        if (restoreFocus && lastFocus) lastFocus.focus();
    }

    openButton.addEventListener('click', openRange);
    document.getElementById('cancelLogDeleteRange').addEventListener('click', function () { closeRange(true); });
    document.getElementById('closeLogDeleteRange').addEventListener('click', function () { closeRange(true); });
    document.getElementById('logDeleteRangeBackdrop').addEventListener('click', function () { closeRange(true); });

    document.addEventListener('keydown', function (event) {
        if (!modal.classList.contains('hidden') && event.key === 'Escape') closeRange(true);
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!form.reportValidity()) return;
        if (start.value > end.value) {
            error.textContent = 'Tanggal mulai tidak boleh melewati tanggal selesai.';
            error.classList.remove('hidden');
            end.focus();
            return;
        }

        var deleteForm = document.getElementById('globalDeleteForm');
        var trigger = document.getElementById('confirm-log-delete-trigger');
        if (!deleteForm || !trigger) return;

        deleteForm.querySelectorAll('[data-log-delete-date]').forEach(function (input) { input.remove(); });
        [['tanggal_mulai', start.value], ['tanggal_selesai', end.value]].forEach(function (pair) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = pair[0];
            input.value = pair[1];
            input.setAttribute('data-log-delete-date', '1');
            deleteForm.appendChild(input);
        });

        var dateLabel = start.value + ' sampai ' + end.value;
        trigger.dataset.deleteUrl = <?= json_encode(site_url('admin/log-aktivitas/hapus-rentang')) ?>;
        trigger.dataset.deleteTitle = 'Hapus log aktivitas?';
        trigger.dataset.deleteMessage = 'Log pada rentang tanggal ini akan dihapus permanen dan tidak dapat dipulihkan.';
        trigger.dataset.deleteName = dateLabel;
        closeRange(false);
        trigger.click();
    });
})();
</script>
