<?php
$b = $item['biodata_santri']; $a = $item['alamat_santri']; $o = $item['data_orang_tua']; $s = $item['data_sekolah_asal'];

$esc = static function ($value) { return html_escape((string) ($value ?? '')); };
$fmt = function ($v) {
    return ($v !== null && $v !== '')
        ? html_escape((string) $v)
        : '<span class="text-slate-400 dark:text-slate-500">—</span>';
};
$label = function ($v) { $t = ucfirst(str_replace('_', ' ', (string) $v)); return $t !== '' ? $t : '—'; };

$toTitle = function ($text) {
    $text = trim((string) preg_replace('/\s+/', ' ', (string) $text));
    return function_exists('mb_convert_case')
        ? mb_convert_case($text, MB_CASE_TITLE, 'UTF-8')
        : ucwords(strtolower($text));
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

$bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tglKirim = null;
if (!empty($item['tanggal_kirim']) && ($t = strtotime($item['tanggal_kirim']))) {
    $tglKirim = date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y, H:i', $t);
}

$namaTitle = $toTitle($item['nama_lengkap']);

/* =========================================================
   Peta label & warna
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
$sb = $statusBadges[$item['status_akhir']] ?? $statusBadges['proses'];

$verifBadge = function ($v) {
    $v = strtolower((string) $v);
    if (in_array($v, ['valid', 'terverifikasi', 'diterima', 'disetujui', 'lengkap'], true)) {
        return 'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
    }
    if (in_array($v, ['ditolak', 'tidak_valid', 'invalid', 'tidak_lengkap'], true)) {
        return 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20';
    }
    if (in_array($v, ['menunggu', 'belum', 'belum_diverifikasi', 'pending', 'proses'], true)) {
        return 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20';
    }
    return 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';
};

$identitas = [
    'Nama lengkap' => $namaTitle, 'NISN' => $item['nisn'], 'Email' => $item['email'], 'WhatsApp' => $item['no_wa'],
    'Username' => $item['username'], 'Jenjang' => $item['jenjang'], 'Tahun ajaran' => $item['tahun_ajaran'],
    'Gelombang' => $item['gelombang'], 'Tanggal kirim' => $tglKirim,
];
$sections = [
    'Biodata santri' => ['ph--identification-card-bold', $b, ['nik' => 'NIK', 'nomor_kk' => 'Nomor KK', 'tempat_lahir' => 'Tempat lahir', 'tanggal_lahir' => 'Tanggal lahir', 'jenis_kelamin' => 'Jenis kelamin', 'agama' => 'Agama', 'kewarganegaraan' => 'Kewarganegaraan', 'anak_ke' => 'Anak ke', 'jumlah_saudara' => 'Jumlah saudara', 'status_dalam_keluarga' => 'Status dalam keluarga', 'cita_cita' => 'Cita-cita', 'hobi' => 'Hobi', 'kebutuhan_khusus' => 'Kebutuhan khusus']],
    'Alamat' => ['ph--map-pin-bold', $a, ['alamat_jalan' => 'Alamat jalan', 'rt' => 'RT', 'rw' => 'RW', 'dusun' => 'Dusun', 'desa_kelurahan' => 'Desa/Kelurahan', 'kecamatan' => 'Kecamatan', 'kabupaten_kota' => 'Kabupaten/Kota', 'provinsi' => 'Provinsi', 'kode_pos' => 'Kode pos', 'jenis_tinggal' => 'Jenis tinggal']],
    'Orang tua / wali' => ['ph--users-bold', $o, ['nama_ayah' => 'Nama ayah', 'nik_ayah' => 'NIK ayah', 'pendidikan_ayah' => 'Pendidikan ayah', 'pekerjaan_ayah' => 'Pekerjaan ayah', 'penghasilan_ayah' => 'Penghasilan ayah', 'no_wa_ayah' => 'WhatsApp ayah', 'nama_ibu' => 'Nama ibu', 'nik_ibu' => 'NIK ibu', 'pendidikan_ibu' => 'Pendidikan ibu', 'pekerjaan_ibu' => 'Pekerjaan ibu', 'penghasilan_ibu' => 'Penghasilan ibu', 'no_wa_ibu' => 'WhatsApp ibu', 'nama_wali' => 'Nama wali', 'hubungan_wali' => 'Hubungan wali', 'nik_wali' => 'NIK wali', 'pekerjaan_wali' => 'Pekerjaan wali', 'penghasilan_wali' => 'Penghasilan wali', 'no_wa_wali' => 'WhatsApp wali', 'alamat_orang_tua' => 'Alamat orang tua', 'alamat_wali' => 'Alamat wali', 'penanggung_jawab' => 'Penanggung jawab']],
    'Sekolah asal' => ['ph--graduation-cap-bold', $s, ['nama_sekolah' => 'Nama sekolah', 'npsn' => 'NPSN', 'jenjang_sekolah' => 'Jenjang sekolah', 'status_sekolah' => 'Status sekolah', 'alamat_sekolah' => 'Alamat sekolah', 'kabupaten_sekolah' => 'Kabupaten', 'provinsi_sekolah' => 'Provinsi', 'tahun_lulus' => 'Tahun lulus', 'nomor_ijazah' => 'Nomor ijazah']],
];

/* =========================================================
   Token class (selaras dengan layout & halaman lain)
   ========================================================= */
$card      = 'overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$cardHead  = 'flex items-center gap-3 border-b border-slate-100 px-6 py-4 dark:border-slate-800 sm:px-8';
$cardTitle = 'text-base font-semibold tracking-tight text-slate-900 dark:text-white';
$iconTile  = 'flex size-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$dt        = 'text-xs font-medium text-slate-400 dark:text-slate-500';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$returnPage = max(1, (int) ($return_page ?? 1));
$backUrl = site_url('admin/kelola-pendaftar') . '?page=' . $returnPage;
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="space-y-4">
    <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
      <span>Menu Utama</span>
      <span class="icon-[ph--caret-right-bold] size-3"></span>
      <a href="<?= $backUrl ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Kelola Pendaftar</a>
      <span class="icon-[ph--caret-right-bold] size-3"></span>
      <span class="text-slate-500 dark:text-slate-400" aria-current="page"><?= $esc($namaTitle) ?></span>
      <span class="icon-[ph--caret-right-bold] size-3"></span>
      <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Detail</span>
    </nav>

    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
      <div class="flex min-w-0 items-center gap-4">
        <span class="flex size-14 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-lg font-semibold tracking-wide text-white ring-4 ring-emerald-100 dark:bg-emerald-500 dark:text-emerald-950 dark:ring-emerald-400/20" aria-hidden="true"><?= $esc($inisial($namaTitle)) ?></span>
        <div class="min-w-0">
          <h2 class="truncate text-2xl font-semibold tracking-tight text-slate-900 dark:text-white"><?= $esc($namaTitle) ?></h2>
          <p class="mt-1.5 flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
            <span class="font-semibold tabular-nums text-emerald-800 dark:text-emerald-400"><?= $esc($item['no_pendaftaran']) ?></span>
            <span aria-hidden="true">&middot;</span>
            <span><?= $esc($item['tahun_ajaran'] ?: '—') ?></span>
            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $jenjangBadges[$item['jenjang']] ?? $jenjangDefault ?>"><?= $esc($item['jenjang']) ?></span>
          </p>
        </div>
      </div>

      <div class="flex flex-wrap gap-2">
        <a href="<?= $backUrl ?>" class="<?= $btnSecondary ?>"><span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali</a>
        <a href="<?= site_url('admin/kelola-pendaftar/formulir-pdf/' . $item['id']) ?>" target="_blank" rel="noopener" class="<?= $btnSecondary ?>"><span class="icon-[ph--file-pdf-bold] size-4 text-rose-500 dark:text-rose-400"></span> Unduh formulir PDF</a>
        <a href="<?= site_url('admin/kelola-pendaftar/edit/' . $item['id']) . '?page=' . $returnPage ?>" class="<?= $btnPrimary ?>"><span class="icon-[ph--pencil-simple-bold] size-4"></span> Edit data</a>
      </div>
    </div>
  </section>

  <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">

    <!-- Kolom utama -->
    <div class="min-w-0 space-y-6">

      <section class="<?= $card ?>">
        <div class="<?= $cardHead ?>">
          <span class="<?= $iconTile ?>"><span class="icon-[ph--identification-badge-bold] size-5"></span></span>
          <h3 class="<?= $cardTitle ?>">Identitas pendaftaran</h3>
        </div>
        <dl class="grid gap-x-6 gap-y-5 p-6 sm:grid-cols-2 sm:p-8 lg:grid-cols-3">
          <?php foreach ($identitas as $lab => $value): ?>
            <div><dt class="<?= $dt ?>"><?= $lab ?></dt><dd class="mt-1 break-words text-sm font-semibold text-slate-900 dark:text-white"><?= $fmt($value) ?></dd></div>
          <?php endforeach; ?>
        </dl>
      </section>

      <?php foreach ($sections as $title => $sec): ?>
        <section class="<?= $card ?>">
          <div class="<?= $cardHead ?>">
            <span class="<?= $iconTile ?>"><span class="icon-[<?= $sec[0] ?>] size-5"></span></span>
            <h3 class="<?= $cardTitle ?>"><?= $title ?></h3>
          </div>
          <dl class="grid gap-x-6 gap-y-5 p-6 sm:grid-cols-2 sm:p-8 lg:grid-cols-3">
            <?php foreach ($sec[2] as $key => $lab): ?>
              <div><dt class="<?= $dt ?>"><?= $lab ?></dt><dd class="mt-1 break-words text-sm font-medium text-slate-900 dark:text-slate-100"><?= $fmt($sec[1][$key] ?? null) ?></dd></div>
            <?php endforeach; ?>
          </dl>
        </section>
      <?php endforeach; ?>

      <section class="<?= $card ?>">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-6 py-4 dark:border-slate-800 sm:px-8">
          <div class="flex items-center gap-3">
            <span class="<?= $iconTile ?>"><span class="icon-[ph--paperclip-bold] size-5"></span></span>
            <h3 class="<?= $cardTitle ?>">Berkas pendaftaran</h3>
          </div>
          <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold tabular-nums text-slate-600 dark:bg-white/5 dark:text-slate-300"><?= count($item['berkas'] ?? []) ?> berkas</span>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
              <tr><th scope="col" class="px-6 py-3 sm:pl-8">Nama berkas</th><th scope="col" class="px-6 py-3">File</th><th scope="col" class="px-6 py-3">Verifikasi</th><th scope="col" class="px-6 py-3 sm:pr-8">Catatan</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              <?php if (empty($item['berkas'])): ?>
                <tr><td colspan="4" class="px-6 py-14 text-center">
                  <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--paperclip-bold] size-7"></span></span>
                  <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">Belum ada berkas yang diunggah.</p>
                </td></tr>
              <?php else: foreach ($item['berkas'] as $f): ?>
                <tr class="align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5">
                  <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white sm:pl-8"><?= $esc($f['nama_berkas'] ?? 'Berkas') ?><?php if (!empty($f['wajib'])): ?> <span class="ml-1 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20">Wajib</span><?php endif; ?></td>
                  <td class="break-all px-6 py-4 text-slate-700 dark:text-slate-300"><?= $esc($f['nama_file_asli']) ?></td>
                  <td class="px-6 py-4"><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $verifBadge($f['status_verifikasi']) ?>"><?= $esc($label($f['status_verifikasi'])) ?></span></td>
                  <td class="px-6 py-4 text-slate-600 dark:text-slate-400 sm:pr-8"><?= $fmt($f['catatan_verifikasi'] ?? '') ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </div>

    <!-- Sidebar -->
    <aside class="space-y-6 xl:sticky xl:top-24">
      <section class="<?= $card ?>">
        <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800"><h3 class="<?= $cardTitle ?>">Status seleksi</h3></div>
        <div class="space-y-4 p-5">
          <div>
            <p class="<?= $dt ?>">Status akhir</p>
            <span class="mt-1.5 inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $sb[0] ?>"><span class="size-1.5 rounded-full <?= $sb[1] ?>"></span><?= $esc($statusLabels[$item['status_akhir']] ?? $label($item['status_akhir'])) ?></span>
          </div>
          <dl class="space-y-3 border-t border-slate-100 pt-4 text-sm dark:border-slate-800">
            <div class="flex items-center justify-between gap-4"><dt class="text-slate-400 dark:text-slate-500">Pendaftaran</dt><dd class="font-semibold text-slate-900 dark:text-white"><?= $esc($label($item['status_pendaftaran'])) ?></dd></div>
            <div class="flex items-center justify-between gap-4"><dt class="text-slate-400 dark:text-slate-500">Administrasi</dt><dd class="font-semibold text-slate-900 dark:text-white"><?= $esc($label($item['hasil_administrasi'])) ?></dd></div>
            <div class="flex items-center justify-between gap-4"><dt class="text-slate-400 dark:text-slate-500">Tes</dt><dd class="font-semibold text-slate-900 dark:text-white"><?= $esc($label($item['hasil_tes'])) ?></dd></div>
          </dl>
        </div>
      </section>

      <section class="overflow-hidden rounded-2xl border border-rose-200 bg-white dark:border-rose-400/20 dark:bg-slate-900">
        <div class="flex items-center gap-3 border-b border-rose-100 bg-rose-50/70 px-5 py-4 dark:border-rose-400/10 dark:bg-rose-500/10">
          <span class="flex size-9 items-center justify-center rounded-xl bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300"><span class="icon-[ph--lock-key-bold] size-5"></span></span>
          <h3 class="<?= $cardTitle ?>">Reset password akun</h3>
        </div>
        <form method="post" action="<?= site_url('admin/kelola-pendaftar/reset-password/' . $item['id']) ?>" class="space-y-4 p-5"
              data-confirm
              data-confirm-title="Reset password akun?"
              data-confirm-message="Password lama akan diganti dengan password baru yang Anda isi. Berikan password baru kepada pendaftar secara langsung."
              data-confirm-name="<?= html_escape($item['nama_lengkap'] ?? '') ?>"
              data-confirm-label="Ya, reset password"
              data-confirm-tone="rose"
              data-confirm-icon="key">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <p class="text-sm leading-6 text-slate-500 dark:text-slate-400">Password disimpan dalam bentuk hash. Berikan password baru kepada pendaftar secara langsung.</p>
          <div>
            <label for="password_baru" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Password baru</label>
            <input id="password_baru" type="password" name="password_baru" minlength="8" maxlength="72" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-900 outline-none transition-colors placeholder:text-slate-400 hover:border-rose-400/60 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:hover:border-rose-400/40 dark:focus:border-rose-400">
          </div>
          <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-rose-700 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-rose-600/25"><span class="icon-[ph--key-bold] size-4"></span> Reset password</button>
        </form>
      </section>
    </aside>
  </div>
</div>
