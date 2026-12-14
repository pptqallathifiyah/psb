<?php defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($v) { return html_escape((string) ($v ?? '')); };
$money = function ($v) { return 'Rp ' . number_format((float) $v, 0, ',', '.'); };
$inisial = function ($name) {
    $parts = preg_split('/\s+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
    $out = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $out .= function_exists('mb_substr') ? mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr($part, 0, 1));
    }
    return $out !== '' ? $out : '?';
};
$bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$tglWaktu = function ($d) use ($bulan) {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y, H:i', $t) : '—';
};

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
$bayarLabel = ['belum_bayar' => 'Belum bayar', 'dibayar' => 'Dibayar', 'dibebaskan' => 'Dibebaskan', 'dibatalkan' => 'Dibatalkan'];
$bayarBadge = [
    'belum_bayar' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400',
    ],
    'dibayar' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400',
    ],
    'dibebaskan' => [
        'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
        'bg-sky-500 dark:bg-sky-400',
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
$sb = $statusBadge[$item['status_daftar_ulang']] ?? $statusBadge['belum_mulai'];

$receivedCount = 0; $requiredCount = 0;
foreach ($documents as $doc) { if ((int) $doc['wajib'] === 1) { $requiredCount++; if ((int) $doc['diterima'] === 1) $receivedCount++; } }
$persen = $requiredCount > 0 ? (int) round($receivedCount / $requiredCount * 100) : 0;

$alamat = implode(', ', array_filter([$item['alamat_jalan'] ?? '', $item['desa_kelurahan'] ?? '', $item['kecamatan'] ?? '', $item['kabupaten_kota'] ?? '', $item['provinsi'] ?? '']));
$backUrl = site_url('admin/seleksi/daftar-ulang');
$formUrl = site_url('admin/seleksi/daftar-ulang/detail/' . (int) $item['daftar_ulang_id']);

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$inp   = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark]';
$inpRp = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-10 pr-3.5 text-sm tabular-nums text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$sel   = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
$lbl   = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';

$avatar   = 'flex size-12 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-sm font-semibold tracking-wide text-white ring-2 ring-emerald-100 dark:bg-emerald-500 dark:text-emerald-950 dark:ring-emerald-400/20';
$cardHead = 'flex items-center gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800 sm:px-6';
$iconTile = 'flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$h3       = 'text-base font-semibold text-slate-900 dark:text-white';
$dt       = 'text-xs text-slate-400 dark:text-slate-500';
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
        <a href="<?= $backUrl ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Daftar Ulang</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Detail</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Detail daftar ulang</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Periksa berkas fisik, perbarui status, dan catat pembayaran.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $sb[0] ?>"><span class="size-1.5 rounded-full <?= $sb[1] ?>"></span><?= $e($statusLabel[$item['status_daftar_ulang']] ?? $item['status_daftar_ulang']) ?></span>
      <a href="<?= $backUrl ?>" class="<?= $btnSecondary ?>"><span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali</a>
    </div>
  </section>

  <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">

    <!-- Kolom utama -->
    <div class="min-w-0 space-y-6">

      <!-- Informasi santri -->
      <section class="<?= $card ?>">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
          <div class="flex min-w-0 items-center gap-4">
            <span class="<?= $avatar ?>" aria-hidden="true"><?= $e($inisial($item['nama_lengkap'])) ?></span>
            <div class="min-w-0">
              <h3 class="truncate text-base font-semibold text-slate-900 dark:text-white"><?= ucwords(strtolower($e($item['nama_lengkap']))) ?></h3>
              <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400"><span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200"><?= $e($item['no_pendaftaran']) ?></span> &middot; NISN <span class="tabular-nums"><?= $e($item['nisn']) ?></span></p>
            </div>
          </div>
          <span class="inline-flex shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $jenjangBadges[$item['jenjang']] ?? $jenjangDefault ?>"><?= $e($item['jenjang']) ?></span>
        </div>
        <dl class="grid gap-x-6 gap-y-5 p-5 text-sm sm:grid-cols-2 sm:p-6">
          <div>
            <dt class="<?= $dt ?>">Periode pendaftaran</dt>
            <dd class="mt-1 font-semibold text-slate-900 dark:text-white"><?= $e($item['nama_periode']) ?></dd>
            <dd class="text-slate-500 dark:text-slate-400"><?= $e($item['tahun_ajaran']) ?> &middot; Gelombang <?= (int) $item['gelombang'] ?></dd>
          </div>
          <div>
            <dt class="<?= $dt ?>">Kontak</dt>
            <dd class="mt-1 font-semibold text-slate-900 dark:text-white"><?= $e($item['no_wa']) ?: '—' ?></dd>
            <dd class="break-all text-slate-500 dark:text-slate-400"><?= $e($item['email']) ?: '—' ?></dd>
          </div>
          <div>
            <dt class="<?= $dt ?>">Orang tua / wali</dt>
            <dd class="mt-1 space-y-0.5 text-slate-700 dark:text-slate-200">
              <p><span class="inline-block w-12 text-slate-400 dark:text-slate-500">Ayah</span><span class="font-medium"><?= $e($item['nama_ayah'] ?: '—') ?></span></p>
              <p><span class="inline-block w-12 text-slate-400 dark:text-slate-500">Ibu</span><span class="font-medium"><?= $e($item['nama_ibu'] ?: '—') ?></span></p>
              <p><span class="inline-block w-12 text-slate-400 dark:text-slate-500">Wali</span><span class="font-medium"><?= $e($item['nama_wali'] ?: '—') ?></span></p>
            </dd>
          </div>
          <div>
            <dt class="<?= $dt ?>">Alamat</dt>
            <dd class="mt-1 leading-6 text-slate-700 dark:text-slate-200"><?= $alamat !== '' ? $e($alamat) : '<span class="text-slate-400 dark:text-slate-500">Belum diisi</span>' ?></dd>
          </div>
        </dl>
      </section>

      <!-- Checklist berkas -->
      <section class="<?= $card ?>">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between sm:px-6">
          <div class="flex items-center gap-3">
            <span class="<?= $iconTile ?>"><span class="icon-[ph--files-bold] size-5"></span></span>
            <div>
              <h3 class="<?= $h3 ?>">Checklist berkas fisik</h3>
              <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Tandai berkas yang benar-benar sudah diterima.</p>
            </div>
          </div>
          <div class="sm:w-48">
            <p class="text-right text-xs font-semibold tabular-nums text-slate-600 dark:text-slate-300"><?= $receivedCount ?> / <?= $requiredCount ?> berkas wajib</p>
            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700" role="progressbar" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Berkas wajib diterima">
              <div class="h-full rounded-full <?= ($requiredCount > 0 && $receivedCount >= $requiredCount) ? 'bg-emerald-600 dark:bg-emerald-400' : 'bg-amber-500 dark:bg-amber-400' ?>" style="width: <?= $persen ?>%"></div>
            </div>
          </div>
        </div>

        <form method="post" action="<?= $formUrl ?>" class="p-5 sm:p-6">
          <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
          <input type="hidden" name="action" value="berkas">

          <?php if (empty($documents)): ?>
            <div class="rounded-xl border border-dashed border-slate-300 px-6 py-12 text-center dark:border-slate-700">
              <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--files-bold] size-7"></span></span>
              <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Jenis berkas belum dikonfigurasi</p>
              <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tambahkan jenis berkas di tabel <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs dark:bg-white/10">jenis_berkas_daftar_ulang</code> terlebih dahulu.</p>
            </div>
          <?php else: ?>
            <div class="space-y-3">
              <?php foreach ($documents as $doc): $jid = (int) $doc['jenis_berkas_id']; ?>
                <div class="rounded-lg border border-slate-200 bg-white p-4 transition-colors has-[:checked]:border-emerald-700/40 has-[:checked]:bg-emerald-50 dark:border-slate-700 dark:bg-slate-900 dark:has-[:checked]:border-emerald-400/30 dark:has-[:checked]:bg-emerald-400/10">
                  <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                    <label class="flex flex-1 cursor-pointer items-start gap-3">
                      <input type="checkbox" name="berkas[<?= $jid ?>][diterima]" value="1" <?= (int) $doc['diterima'] === 1 ? 'checked' : '' ?> class="mt-1 size-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600 dark:border-slate-600 dark:bg-slate-800 dark:text-emerald-500">
                      <span>
                        <span class="block text-sm font-semibold text-slate-900 dark:text-white"><?= $e($doc['nama_berkas']) ?>
                          <?php if ((int) $doc['wajib'] === 1): ?><span class="ml-1 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20">Wajib</span><?php else: ?><span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10">Opsional</span><?php endif; ?>
                        </span>
                        <?php if (!empty($doc['deskripsi'])): ?><span class="mt-1 block text-sm leading-6 text-slate-500 dark:text-slate-400"><?= $e($doc['deskripsi']) ?></span><?php endif; ?>
                      </span>
                    </label>
                    <div class="w-full sm:max-w-xs">
                      <label for="catatan-<?= $jid ?>" class="mb-1 block text-xs text-slate-400 dark:text-slate-500">Catatan berkas</label>
                      <input id="catatan-<?= $jid ?>" type="text" name="berkas[<?= $jid ?>][catatan]" value="<?= $e($doc['catatan']) ?>" placeholder="Mis. asli sudah diterima" class="<?= $inp ?>">
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="mt-5 flex justify-end border-t border-slate-100 pt-5 dark:border-slate-800">
              <button type="submit" class="<?= $btnPrimary ?>"><span class="icon-[ph--floppy-disk-bold] size-4"></span> Simpan checklist</button>
            </div>
          <?php endif; ?>
        </form>
      </section>

      <!-- Pembayaran -->
      <section class="<?= $card ?>">
        <div class="<?= $cardHead ?>">
          <span class="<?= $iconTile ?>"><span class="icon-[ph--receipt-bold] size-5"></span></span>
          <div>
            <h3 class="<?= $h3 ?>">Catatan pembayaran</h3>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Catat pembayaran daftar ulang atau biaya lainnya.</p>
          </div>
        </div>

        <form method="post" action="<?= site_url('admin/seleksi/daftar-ulang/pembayaran/' . (int) $item['daftar_ulang_id']) ?>" class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-3">
          <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
          <div>
            <label for="jenis_biaya" class="<?= $lbl ?>">Jenis biaya</label>
            <div class="relative">
              <select id="jenis_biaya" name="jenis_biaya" class="<?= $sel ?>"><option value="daftar_ulang">Daftar ulang</option><option value="lainnya">Lainnya</option></select>
              <?= $caret ?>
            </div>
          </div>
          <div>
            <label for="nominal" class="<?= $lbl ?>">Nominal <span class="text-rose-500" aria-hidden="true">*</span></label>
            <div class="relative">
              <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400 dark:text-slate-500">Rp</span>
              <input id="nominal" name="nominal" type="number" min="0" step="0.01" required placeholder="0" class="<?= $inpRp ?>">
            </div>
          </div>
          <div>
            <label for="status_bayar" class="<?= $lbl ?>">Status pembayaran</label>
            <div class="relative">
              <select id="status_bayar" name="status_bayar" class="<?= $sel ?>"><?php foreach ($bayarLabel as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select>
              <?= $caret ?>
            </div>
          </div>
          <div>
            <label for="metode" class="<?= $lbl ?>">Metode</label>
            <div class="relative">
              <select id="metode" name="metode" class="<?= $sel ?>"><option value="tunai">Tunai</option><option value="transfer">Transfer</option><option value="lainnya">Lainnya</option></select>
              <?= $caret ?>
            </div>
          </div>
          <div>
            <label for="keterangan" class="<?= $lbl ?>">Keterangan</label>
            <input id="keterangan" name="keterangan" maxlength="200" placeholder="Mis. biaya daftar ulang" class="<?= $inp ?>">
          </div>
          <div>
            <label for="tanggal_bayar" class="<?= $lbl ?>">Tanggal bayar</label>
            <input id="tanggal_bayar" type="datetime-local" name="tanggal_bayar" class="<?= $inp ?>">
          </div>
          <div class="sm:col-span-2 lg:col-span-3">
            <label for="catatan_pembayaran" class="<?= $lbl ?>">Catatan</label>
            <input id="catatan_pembayaran" name="catatan_pembayaran" placeholder="Nomor bukti atau keterangan tambahan" class="<?= $inp ?>">
          </div>
          <div class="flex justify-end border-t border-slate-100 pt-5 dark:border-slate-800 sm:col-span-2 lg:col-span-3">
            <button type="submit" class="<?= $btnPrimary ?>"><span class="icon-[ph--plus-bold] size-4"></span> Simpan pembayaran</button>
          </div>
        </form>

        <div class="overflow-x-auto border-t border-slate-100 dark:border-slate-800">
          <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs font-medium text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
              <tr>
                <th scope="col" class="px-6 py-3">Tanggal</th><th scope="col" class="px-6 py-3">Keterangan</th><th scope="col" class="px-6 py-3">Nominal</th><th scope="col" class="px-6 py-3">Status</th><th scope="col" class="px-6 py-3">Metode</th><th scope="col" class="px-6 py-3">Kwitansi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              <?php if (empty($payments)): ?>
                <tr><td colspan="6" class="px-6 py-12 text-center">
                  <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--receipt-bold] size-7"></span></span>
                  <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">Belum ada catatan pembayaran.</p>
                </td></tr>
              <?php else: foreach ($payments as $payment):
                $pb = $bayarBadge[$payment['status']] ?? $bayarBadge['dibatalkan']; ?>
                <tr class="align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
                  <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-300"><?= $e($tglWaktu($payment['tanggal_bayar'] ?: $payment['created_at'])) ?></td>
                  <td class="px-6 py-4">
                    <p class="font-semibold text-slate-900 dark:text-white"><?= $e($payment['keterangan'] ?: ($payment['jenis_biaya'] === 'daftar_ulang' ? 'Biaya daftar ulang' : 'Biaya lainnya')) ?></p>
                    <?php if (!empty($payment['catatan'])): ?><p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400"><?= $e($payment['catatan']) ?></p><?php endif; ?>
                  </td>
                  <td class="whitespace-nowrap px-6 py-4 font-semibold tabular-nums text-slate-900 dark:text-white"><?= $money($payment['nominal']) ?></td>
                  <td class="px-6 py-4"><span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $pb[0] ?>"><span class="size-1.5 rounded-full <?= $pb[1] ?>"></span><?= $e($bayarLabel[$payment['status']] ?? ucfirst(str_replace('_', ' ', $payment['status']))) ?></span></td>
                  <td class="px-6 py-4 text-slate-700 dark:text-slate-200"><?= $e(ucfirst($payment['metode'] ?: '—')) ?></td>
                  <td class="px-6 py-4 text-xs tabular-nums text-slate-500 dark:text-slate-400"><?= $e($payment['nomor_kwitansi'] ?: '—') ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </div>

    <!-- Sidebar -->
    <aside class="space-y-6 xl:sticky xl:top-6">
      <section class="<?= $card ?>">
        <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800">
          <h3 class="<?= $h3 ?>">Status daftar ulang</h3>
          <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Perbarui status proses dan waktu kedatangan.</p>
        </div>
        <form method="post" action="<?= $formUrl ?>" class="space-y-4 p-5">
          <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
          <input type="hidden" name="action" value="status">
          <div>
            <label for="status" class="<?= $lbl ?>">Status <span class="text-rose-500" aria-hidden="true">*</span></label>
            <div class="relative">
              <select id="status" name="status" required class="<?= $sel ?>">
                <?php foreach ($statusLabel as $key => $label): ?><option value="<?= $e($key) ?>" <?= $item['status_daftar_ulang'] === $key ? 'selected' : '' ?>><?= $e($label) ?></option><?php endforeach; ?>
              </select>
              <?= $caret ?>
            </div>
          </div>
          <div>
            <label for="tanggal_kedatangan" class="<?= $lbl ?>">Tanggal kedatangan</label>
            <input id="tanggal_kedatangan" type="datetime-local" name="tanggal_kedatangan" value="<?= !empty($item['tanggal_kedatangan']) ? $e(date('Y-m-d\TH:i', strtotime($item['tanggal_kedatangan']))) : '' ?>" class="<?= $inp ?>">
          </div>
          <div>
            <label for="catatan" class="<?= $lbl ?>">Catatan admin</label>
            <textarea id="catatan" name="catatan" rows="4" placeholder="Catatan proses daftar ulang..." class="w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark] resize-y"><?= $e($item['catatan_daftar_ulang']) ?></textarea>
          </div>
          <button type="submit" class="<?= $btnPrimary ?> w-full"><span class="icon-[ph--floppy-disk-bold] size-4"></span> Simpan status</button>
        </form>
      </section>

      <section class="<?= $card ?>">
        <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800"><h3 class="<?= $h3 ?>">Ringkasan pembayaran</h3></div>
        <dl class="space-y-3.5 p-5 text-sm">
          <div class="flex items-center justify-between gap-3"><dt class="flex items-center gap-2 text-slate-500 dark:text-slate-400"><span class="size-2 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>Sudah dibayar</dt><dd class="font-semibold tabular-nums text-emerald-700 dark:text-emerald-400"><?= $money($payment_summary['dibayar'] ?? 0) ?></dd></div>
          <div class="flex items-center justify-between gap-3"><dt class="flex items-center gap-2 text-slate-500 dark:text-slate-400"><span class="size-2 rounded-full bg-amber-500 dark:bg-amber-400"></span>Belum dibayar</dt><dd class="font-semibold tabular-nums text-amber-700 dark:text-amber-300"><?= $money($payment_summary['belum_bayar'] ?? 0) ?></dd></div>
          <div class="flex items-center justify-between gap-3"><dt class="flex items-center gap-2 text-slate-500 dark:text-slate-400"><span class="size-2 rounded-full bg-sky-500 dark:bg-sky-400"></span>Dibebaskan</dt><dd class="font-semibold tabular-nums text-slate-700 dark:text-slate-200"><?= $money($payment_summary['dibebaskan'] ?? 0) ?></dd></div>
        </dl>
        <p class="border-t border-slate-100 px-5 py-4 text-xs leading-5 text-slate-500 dark:border-slate-800 dark:text-slate-400">Pencatatan ini tidak memproses pembayaran online. Simpan sesuai bukti pembayaran yang sudah diverifikasi.</p>
      </section>
    </aside>
  </div>
</div>