<?php defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($v) { return html_escape((string) ($v ?? '')); };
$label = function ($v) { $t = ucfirst(str_replace('_', ' ', (string) $v)); return $t !== '' ? $t : '—'; };

// Kelas ditulis utuh agar terbaca scanner Tailwind.
$statusBadges = [
    'draft' => [
        'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
        'bg-slate-400 dark:bg-slate-500', 'Draft',
    ],
    'terjadwal' => [
        'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
        'bg-sky-500 dark:bg-sky-400', 'Terjadwal',
    ],
    'dibuka' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400', 'Dibuka',
    ],
    'ditutup' => [
        'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
        'bg-rose-500 dark:bg-rose-400', 'Ditutup',
    ],
    'belum_diatur' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400', 'Belum diatur',
    ],
];
$jumlah = count($jadwal);

// Ringkasan status (draft dan belum diatur digabung: sama-sama belum aktif)
$hitung = ['belum' => 0, 'terjadwal' => 0, 'dibuka' => 0, 'ditutup' => 0];
foreach ($jadwal as $r) {
    $s = $r['status_tes'] ?? 'belum_diatur';
    $hitung[isset($hitung[$s]) ? $s : 'belum']++;
}
$kartu = [
    ['Draft / belum diatur', 'belum',     'ph--hourglass-bold',      'bg-slate-100 text-slate-600 ring-slate-200 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10'],
    ['Terjadwal',            'terjadwal', 'ph--calendar-check-bold', 'bg-sky-50 text-sky-700 ring-sky-100 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20'],
    ['Dibuka',               'dibuka',    'ph--check-circle-bold',   'bg-emerald-50 text-emerald-800 ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20'],
    ['Ditutup',              'ditutup',   'ph--lock-bold',           'bg-rose-50 text-rose-600 ring-rose-100 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20'],
];

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$aksiEdit = 'inline-flex size-7 items-center justify-center rounded-full border border-amber-200 text-amber-700 transition-colors hover:bg-amber-50 dark:border-amber-400/30 dark:text-amber-300 dark:hover:bg-amber-400/10 ' . $focusRing;
$linkChip   = 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;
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
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Konfigurasi Tes</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Konfigurasi tes seleksi</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Atur jadwal, jam pelaksanaan, tautan Google Form, petunjuk, dan status tes per periode pendaftaran.</p>
    </div>
  </section>

  <!-- Ringkasan -->
  <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <?php foreach ($kartu as $s): ?>
      <div class="<?= $card ?> flex items-center gap-4 p-5">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset <?= $s[3] ?>"><span class="icon-[<?= $s[2] ?>] size-5"></span></span>
        <div>
          <p class="text-2xl font-semibold leading-none tabular-nums tracking-tight text-slate-900 dark:text-white"><?= number_format($hitung[$s[1]], 0, ',', '.') ?></p>
          <p class="mt-1.5 text-xs font-medium text-slate-500 dark:text-slate-400"><?= $s[0] ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- ===== DAFTAR PERIODE ===== -->
  <section class="<?= $card ?> overflow-hidden">
    <div class="px-5 py-5 sm:px-6">
      <h3 class="text-base font-semibold text-slate-900 dark:text-white">Daftar periode pendaftaran</h3>
      <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Satu jadwal tes untuk setiap periode, mengikuti struktur database PSB.</p>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] text-left text-sm">
        <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
          <tr>
            <th scope="col" class="px-6 py-3">Periode</th>
            <th scope="col" class="px-6 py-3">Jadwal tes</th>
            <th scope="col" class="px-6 py-3">Google Form</th>
            <th scope="col" class="px-6 py-3">Status tes</th>
            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        <?php if (empty($jadwal)): ?>
          <tr><td colspan="5" class="px-6 py-16 text-center">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--calendar-blank-bold] size-7"></span></span>
            <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada periode pendaftaran</p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Buat periode terlebih dahulu pada menu Periode Pendaftaran.</p>
          </td></tr>
        <?php else: foreach ($jadwal as $row):
          $st = $row['status_tes'] ?? 'belum_diatur';
          $b  = $statusBadges[$st] ?? $statusBadges['draft'];
          $sudahAtur = !empty($row['jadwal_id']); ?>
          <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
            <td class="px-6 py-4">
              <p class="font-semibold text-slate-900 dark:text-white"><?= $e($row['nama_periode']) ?></p>
              <p class="mt-1 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300">TA <span class="ml-1 tabular-nums"><?= $e($row['tahun_ajaran']) ?></span> &middot; Gel. <?= (int) $row['gelombang'] ?></p>
            </td>
            <td class="px-6 py-4">
              <?php if ($sudahAtur): ?>
                <p class="font-semibold text-slate-900 dark:text-white"><?= $e($row['nama_seleksi']) ?></p>
                <p class="mt-1 text-xs tabular-nums text-slate-500 dark:text-slate-400"><?= date('d M Y, H:i', strtotime($row['tes_mulai'])) ?> – <?= date('d M Y, H:i', strtotime($row['tes_selesai'])) ?></p>
              <?php else: ?>
                <span class="text-slate-400 dark:text-slate-500">Belum dikonfigurasi</span>
              <?php endif; ?>
            </td>
            <td class="px-6 py-4">
              <?php if (!empty($row['google_form_url'])): ?>
                <a href="<?= $e($row['google_form_url']) ?>" target="_blank" rel="noopener noreferrer" class="<?= $linkChip ?>">Buka tautan <span class="icon-[ph--arrow-up-right-bold] size-3.5"></span></a>
              <?php else: ?>
                <span class="text-slate-400 dark:text-slate-500">Belum ada tautan</span>
              <?php endif; ?>
              <?php if (!empty($row['ditampilkan'])): ?>
                <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-emerald-700 dark:text-emerald-400"><span class="icon-[ph--eye-bold] size-3.5"></span> Ditampilkan ke peserta</p>
              <?php endif; ?>
            </td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0] ?>"><span class="size-1.5 rounded-full <?= $b[1] ?>"></span><?= $e($b[2] ?? $label($st)) ?></span>
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-right">
              <a href="<?= site_url('admin/seleksi/konfigurasi/edit/' . (int) $row['periode_id']) ?>" class="<?= $aksiEdit ?>" title="<?= $sudahAtur ? 'Ubah konfigurasi' : 'Atur tes' ?>" aria-label="<?= $sudahAtur ? 'Ubah konfigurasi' : 'Atur tes' ?> <?= $e($row['nama_periode']) ?>">
                <span class="icon-[ph--pencil-simple-bold] size-4"></span>
              </a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Catatan -->
  <div class="flex items-start gap-4 rounded-2xl border border-sky-200 bg-sky-50 p-5 text-sm leading-6 text-sky-900 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-200" role="note">
    <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300"><span class="icon-[ph--info-bold] size-5"></span></span>
    <p class="pt-1"><strong class="font-semibold">Catatan:</strong> status <em>Dibuka</em> sebaiknya digunakan setelah tautan dan waktu tes dipastikan benar. Opsi &ldquo;Ditampilkan ke peserta&rdquo; disimpan di database untuk dipakai oleh halaman peserta pada modul berikutnya.</p>
  </div>
</div>
