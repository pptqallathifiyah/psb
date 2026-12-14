<?php defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($v) { return html_escape((string) ($v ?? '')); };

$badgeCls  = 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset';
$diterima  = (($item['status_pendaftaran'] ?? '') !== 'terkirim');

// Kelas ditulis utuh agar terbaca scanner Tailwind.
$badgeOk   = 'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$dotOk     = 'bg-emerald-600 dark:bg-emerald-400';
$badgeWait = 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20';
$dotWait   = 'bg-amber-500 dark:bg-amber-400';
$statusCls = $diterima ? $badgeOk : $badgeWait;
$dotCls    = $diterima ? $dotOk : $dotWait;
$statusTxt = $diterima ? 'Diterima admin' : 'Menunggu konfirmasi';
$listUrl   = site_url('admin/seleksi/verifikasi');

$focusRing    = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';
$card         = 'overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$details = [
    ['Nomor pendaftaran', $item['no_pendaftaran'] ?? '', true],
    ['Nama lengkap',      ucwords(strtolower($item['nama_lengkap'] ?? '')),   false],
    ['NISN',              $item['nisn'] ?? '',           true],
    ['Jenjang pilihan',   $item['jenjang'] ?? '',        false],
    ['Email',             $item['email'] ?? '',          false],
    ['Nomor WhatsApp',    $item['no_wa'] ?? '',          true],
    ['Tahun ajaran',      $item['tahun_ajaran'] ?? '',   true],
    ['Nama periode',      $item['nama_periode'] ?? '',   false],
    ['Gelombang',         (string) ($item['gelombang'] ?? ''), false],
    ['Tanggal pengiriman', !empty($item['tanggal_kirim']) ? date('d/m/Y H:i', strtotime($item['tanggal_kirim'])) : '', true],
];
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
        <a href="<?= $listUrl ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Verifikasi Formulir</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Detail</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Detail formulir pendaftaran</h2>
      <p class="mt-1 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Halaman ini hanya untuk memastikan data pendaftaran sudah diterima admin. Tidak ada pemeriksaan dokumen atau keputusan seleksi di sini.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <a href="<?= $listUrl ?>" class="<?= $btnSecondary ?>"><span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke daftar</a>
    </div>
  </section>

  <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px] lg:items-start">

    <!-- Informasi formulir -->
    <section class="<?= $card ?>">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800 sm:px-6">
        <div class="flex items-center gap-3">
          <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20"><span class="icon-[ph--file-text-bold] size-5"></span></span>
          <div>
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Informasi formulir dan pendaftar</h3>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Data sesuai yang dikirim melalui website.</p>
          </div>
        </div>
        <span class="<?= $badgeCls ?> <?= $statusCls ?>"><span class="size-1.5 rounded-full <?= $dotCls ?>"></span><?= $e($statusTxt) ?></span>
      </div>
      <dl class="grid gap-x-6 gap-y-5 p-5 sm:grid-cols-2 sm:p-6">
        <?php foreach ($details as $d): $val = trim((string) $d[1]); ?>
          <div>
            <dt class="text-xs text-slate-400 dark:text-slate-500"><?= $e($d[0]) ?></dt>
            <dd class="mt-1 break-words text-sm font-medium text-slate-900 dark:text-white <?= $d[2] ? 'tabular-nums' : '' ?>"><?= $val !== '' ? $e($val) : '<span class="text-slate-400 dark:text-slate-500">—</span>' ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </section>

    <aside class="space-y-6">
      <!-- Status penerimaan -->
      <section class="<?= $card ?> p-5">
        <h3 class="text-base font-semibold text-slate-900 dark:text-white">Status penerimaan formulir</h3>
        <div class="mt-4">
          <?php if (!$diterima): ?>
            <span class="<?= $badgeCls ?> <?= $badgeWait ?>"><span class="size-1.5 rounded-full <?= $dotWait ?>"></span>Menunggu konfirmasi admin</span>
            <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Pastikan data formulir yang ditampilkan sesuai dengan pendaftaran yang masuk. Tombol konfirmasi hanya mencatat bahwa formulir telah diterima.</p>
            <form method="post" action="<?= site_url('admin/seleksi/verifikasi/konfirmasi/' . (int) $item['pendaftaran_id']) ?>" class="mt-5"
                data-confirm
                data-confirm-title="Konfirmasi formulir diterima?"
                data-confirm-message="Formulir/data pendaftar ini akan ditandai sudah diterima admin. Tindakan ini bukan keputusan seleksi."
                data-confirm-label="Ya, konfirmasi"
                data-confirm-tone="emerald"
                data-confirm-icon="check">
              <?php if (isset($csrf_name, $csrf_hash)): ?><input type="hidden" name="<?= $e($csrf_name) ?>" value="<?= $e($csrf_hash) ?>"><?php endif; ?>
              <button type="submit" class="<?= $btnPrimary ?> w-full"><span class="icon-[ph--check-circle-bold] size-4"></span> Konfirmasi formulir diterima</button>
          </form>
          <?php else: ?>
            <span class="<?= $badgeCls ?> <?= $badgeOk ?>"><span class="size-1.5 rounded-full <?= $dotOk ?>"></span>Formulir sudah diterima admin</span>
            <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Penerimaan formulir sudah dikonfirmasi. Tidak ada tindakan lanjutan pada menu ini.</p>
          <?php endif; ?>
        </div>
      </section>

      <!-- Batas fungsi -->
      <div class="rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm leading-6 text-sky-900 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-200" role="note">
        <p class="flex items-center gap-2 font-semibold"><span class="icon-[ph--info-fill] size-5 shrink-0 text-sky-600 dark:text-sky-400"></span> Batas fungsi menu</p>
        <ul class="mt-2 list-disc space-y-1.5 pl-5 marker:text-sky-400">
          <li>Tidak memeriksa atau menyatakan berkas valid.</li>
          <li>Tidak menentukan lolos atau tidak lolos administrasi.</li>
          <li>Tidak mengubah hasil tes atau status akhir santri.</li>
        </ul>
      </div>
    </aside>
  </div>
</div>