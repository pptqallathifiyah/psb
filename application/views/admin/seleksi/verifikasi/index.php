<?php defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($v) { return html_escape((string) ($v ?? '')); };

// Kelas ditulis utuh agar terbaca scanner Tailwind. Format: [kelas badge, kelas titik, teks]
$statusBadges = [
    'terkirim' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400', 'Menunggu',
    ],
    'diverifikasi' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400', 'Diverifikasi',
    ],
];
$jenjangBadges = [
    'MTs' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'SMA' => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
];
$jenjangDefault = 'bg-slate-100 text-slate-700 ring-slate-600/10 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';
$badgeCls = 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset';
$baseUrl = site_url('admin/seleksi/verifikasi');

$filters   = $filters ?? [];
$filtering = (($filters['q'] ?? '') !== '' || ($filters['tahun_ajaran'] ?? '') !== '' || ($filters['gelombang'] ?? '') !== '' || ($filters['jenjang'] ?? '') !== '' || ($filters['status'] ?? '') !== '');
$jumlah    = is_array($rows ?? null) ? count($rows) : 0;

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$sel     = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$inpIcon = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret   = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
$lbl     = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';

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
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Verifikasi Formulir</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Verifikasi penerimaan formulir</h2>
      <p class="mt-1 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Pastikan formulir atau data pendaftar yang dikirim melalui website sudah diterima admin. Menu ini bukan pemeriksaan berkas, bukan seleksi administrasi, dan bukan penentuan kelulusan.</p>
    </div>
  </section>

  <!-- ===== DAFTAR ===== -->
  <section class="<?= $card ?> overflow-hidden">
    <div class="flex items-center justify-between gap-3 px-5 py-5 sm:px-6">
      <div>
        <h3 class="text-base font-semibold text-slate-900 dark:text-white">Data formulir yang sudah dikirim</h3>
        <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Maksimal 100 data ditampilkan.</p>
      </div>
    </div>

    <form method="get" action="<?= $baseUrl ?>" class="border-y border-slate-100 bg-slate-50 px-5 py-5 dark:border-slate-800 dark:bg-white/[0.03] sm:px-6">
      <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 xl:grid-cols-12 xl:gap-4">
        <div class="min-w-0 sm:col-span-2 xl:col-span-5">
          <label for="q" class="<?= $lbl ?>">Cari pendaftar</label>
          <div class="relative">
            <span class="icon-[ph--magnifying-glass-bold] pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
            <input id="q" type="search" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Nama, NISN, nomor pendaftaran" class="<?= $inpIcon ?>">
          </div>
        </div>
        <div class="min-w-0 xl:col-span-2">
          <label for="jenjang" class="<?= $lbl ?>">Jenjang</label>
          <div class="relative">
            <select id="jenjang" name="jenjang" class="<?= $sel ?>">
              <option value="">Semua jenjang</option>
              <?php foreach (['MTs', 'SMA'] as $j): ?><option value="<?= $j ?>" <?= ($filters['jenjang'] ?? '') === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach; ?>
            </select>
            <?= $caret ?>
          </div>
        </div>
        <div class="min-w-0 xl:col-span-3">
          <label for="status" class="<?= $lbl ?>">Status penerimaan</label>
          <div class="relative">
            <select id="status" name="status" class="<?= $sel ?>">
              <option value="">Semua status</option>
              <option value="terkirim" <?= ($filters['status'] ?? '') === 'terkirim' ? 'selected' : '' ?>>Menunggu konfirmasi</option>
              <option value="diverifikasi" <?= ($filters['status'] ?? '') === 'diverifikasi' ? 'selected' : '' ?>>Sudah diterima admin</option>
            </select>
            <?= $caret ?>
          </div>
        </div>
        <div class="flex items-center justify-end gap-2 sm:col-span-2 xl:col-span-2">
          <?php if ($filtering): ?>
            <a href="<?= $baseUrl ?>?_reset_filter=1" class="inline-flex size-10 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 <?= $focusRing ?>" title="Reset semua filter" aria-label="Reset semua filter">
              <span class="icon-[ph--x-bold] size-4"></span>
            </a>
          <?php endif; ?>
          <button type="submit" class="<?= $btnPrimary ?> px-4"><span class="icon-[ph--funnel-bold] size-4"></span> Terapkan</button>
        </div>
      </div>
    </form>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] text-left text-sm">
        <thead class="border-b border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
          <tr>
            <th scope="col" class="px-6 py-3">No. pendaftaran</th>
            <th scope="col" class="px-6 py-3">Data pendaftar</th>
            <th scope="col" class="px-6 py-3">Periode</th>
            <th scope="col" class="px-6 py-3">Tanggal dikirim</th>
            <th scope="col" class="px-6 py-3">Status penerimaan</th>
            <th scope="col" class="px-6 py-3">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" class="px-6 py-16 text-center">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--file-text-bold] size-7"></span></span>
            <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada data formulir yang sesuai</p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Ubah filter atau periksa kembali data pendaftaran yang sudah dikirim.</p>
            <?php if ($filtering): ?>
              <a href="<?= $baseUrl ?>?_reset_filter=1" class="<?= $btnPrimary ?> mt-5"><span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span> Reset filter</a>
            <?php endif; ?>
          </td></tr>
        <?php else: foreach ($rows as $r):
          $sb = $statusBadges[$r['status_pendaftaran'] ?? ''] ?? $statusBadges['diverifikasi'];
          $jn = $jenjangBadges[$r['jenjang'] ?? ''] ?? $jenjangDefault; ?>
          <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
            <td class="whitespace-nowrap px-6 py-4 font-semibold tabular-nums text-slate-900 dark:text-white"><?= $e($r['no_pendaftaran'] ?? '-') ?></td>
            <td class="min-w-56 px-6 py-4">
              <p class="font-semibold text-slate-900 dark:text-white"><?= ucwords(strtolower($e($r['nama_lengkap'] ?? '-'))) ?></p>
              <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">NISN <span class="tabular-nums"><?= $e($r['nisn'] ?? '-') ?></span></p>
              <p class="mt-1.5"><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $jn ?>"><?= $e($r['jenjang'] ?? '-') ?></span></p>
            </td>
            <td class="min-w-48 px-6 py-4">
              <p class="font-medium tabular-nums text-slate-900 dark:text-white"><?= $e($r['tahun_ajaran'] ?? '-') ?></p>
              <p class="mt-1 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300"><?= $e($r['nama_periode'] ?? 'Periode pendaftaran') ?> &middot; Gel. <?= $e($r['gelombang'] ?? '-') ?></p>
            </td>
            <td class="whitespace-nowrap px-6 py-4 tabular-nums text-slate-600 dark:text-slate-300"><?= !empty($r['tanggal_kirim']) ? $e(date('d/m/Y H:i', strtotime($r['tanggal_kirim']))) : '—' ?></td>
            <td class="px-6 py-4"><span class="<?= $badgeCls ?> <?= $sb[0] ?>"><span class="size-1.5 rounded-full <?= $sb[1] ?>"></span><?= $e($sb[2]) ?></span></td>
            <td class="px-6 py-4">
              <a href="<?= site_url('admin/seleksi/verifikasi/detail/' . (int) $r['pendaftaran_id']) ?>" class="<?= $aksiDetail ?>" title="Lihat data" aria-label="Lihat data <?= $e($r['nama_lengkap']) ?>"><span class="icon-[ph--eye-bold] size-4"></span></a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Catatan -->
  <div class="flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm leading-6 text-sky-900 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-200" role="note">
    <span class="icon-[ph--info-fill] mt-0.5 size-5 shrink-0 text-sky-600 dark:text-sky-400"></span>
    <p><strong class="font-semibold">Perhatian:</strong> konfirmasi penerimaan hanya mencatat bahwa formulir sudah diterima admin. Pemeriksaan berkas dan penentuan lolos administrasi dilakukan pada menu lain.</p>
  </div>
</div>
