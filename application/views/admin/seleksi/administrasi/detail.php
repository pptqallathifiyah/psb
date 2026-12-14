<?php defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($v) { return html_escape((string) ($v ?? '')); };
$val = function ($k) use ($item) { return html_escape((string) ($item[$k] ?? '')); };
$label = function ($v) { $t = ucfirst(str_replace('_', ' ', (string) $v)); return $t !== '' ? $t : '—'; };
$inisial = function ($name) {
    $name = trim((string) $name);
    if ($name === '') return '?';
    return function_exists('mb_substr') ? mb_strtoupper(mb_substr($name, 0, 1)) : strtoupper(substr($name, 0, 1));
};
$bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$tglWaktu = function ($d) use ($bulan) {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y, H:i', $t) : (string) $d;
};

// Kelas ditulis utuh agar tidak terhapus oleh Tailwind.
$hasilBadges = [
    'lolos'       => ['bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20', 'bg-emerald-600 dark:bg-emerald-400', 'Lolos'],
    'tidak_lolos' => ['bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20', 'bg-rose-500 dark:bg-rose-400', 'Tidak lolos'],
    'menunggu'    => ['bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20', 'bg-amber-500 dark:bg-amber-400', 'Menunggu'],
];
$verifBadges = [
    'valid'       => ['bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20', 'bg-emerald-600 dark:bg-emerald-400', 'Valid'],
    'tidak_valid' => ['bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20', 'bg-rose-500 dark:bg-rose-400', 'Tidak valid'],
    'menunggu'    => ['bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20', 'bg-amber-500 dark:bg-amber-400', 'Menunggu'],
];
$hb = $hasilBadges[$item['hasil_administrasi']] ?? $hasilBadges['menunggu'];

$totalBerkas = count($documents);
$validBerkas = 0; $wajibBelum = 0;
foreach ($documents as $d) {
    if ($d['status_verifikasi'] === 'valid') $validBerkas++;
    if (!empty($d['wajib']) && $d['status_verifikasi'] !== 'valid') $wajibBelum++;
}

$alamat = implode(', ', array_filter([
    $item['alamat_jalan'] ?? '', !empty($item['rt']) ? 'RT ' . $item['rt'] : '', !empty($item['rw']) ? 'RW ' . $item['rw'] : '',
    $item['dusun'] ?? '', $item['desa_kelurahan'] ?? '', $item['kecamatan'] ?? '', $item['kabupaten_kota'] ?? '', $item['provinsi'] ?? '', $item['kode_pos'] ?? '',
]));
$ringkasan = ['NISN'=>'nisn','Jenjang'=>'jenjang','Email'=>'email','WhatsApp'=>'no_wa','Tahun ajaran'=>'tahun_ajaran','Gelombang'=>'gelombang','Tempat lahir'=>'tempat_lahir','Tanggal lahir'=>'tanggal_lahir','Jenis kelamin'=>'jenis_kelamin','NIK'=>'nik','Nomor KK'=>'nomor_kk'];

$backUrl = site_url('admin/seleksi/administrasi');
$formUrl = site_url('admin/seleksi/administrasi/detail/' .(int) $item['pendaftaran_id']);

$card      = 'overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-white/5 ' . $focusRing;
$btnSecondarySm = 'inline-flex items-center justify-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-white/5 ' . $focusRing;

$inp = 'w-full rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark]';

$chip     = 'flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$cardHead = 'flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6 dark:border-slate-800';
$h3       = 'text-base font-semibold text-slate-900 dark:text-white';
$sub      = 'mt-0.5 text-sm text-slate-500 dark:text-slate-400';
$sideH    = 'flex items-center gap-2 text-sm font-semibold text-slate-900 dark:text-white';
$sideIc   = 'size-4 text-emerald-700 dark:text-emerald-400';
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
        <a href="<?= $backUrl ?>" class="transition-colors hover:text-emerald-800 hover:underline dark:hover:text-emerald-400">Administrasi</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Pemeriksaan</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Pemeriksaan administrasi</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400"><span class="font-semibold text-slate-700 dark:text-slate-200"><?= ucwords(strtolower($val('nama_lengkap'))) ?></span> &middot; <span class="tabular-nums"><?= $val('no_pendaftaran') ?></span></p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $hb[0] ?>"><span class="size-1.5 rounded-full <?= $hb[1] ?>"></span>Hasil: <?= $e($hasilBadges[$item['hasil_administrasi']][2] ?? $label($item['hasil_administrasi'])) ?></span>
      <a href="<?= $backUrl ?>" class="<?= $btnSecondary ?>"><span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali</a>
    </div>
  </section>

  <div class="grid items-start gap-6 xl:grid-cols-[22rem_minmax(0,1fr)]">

    <!-- Kolom kiri: data pendaftar -->
    <div class="space-y-6 xl:sticky xl:top-6">
      <section class="<?= $card ?>">
        <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
          <span class="<?= $chip ?> size-11 text-base font-semibold" aria-hidden="true"><?= $e($inisial($item['nama_lengkap'] ?? '')) ?></span>
          <div class="min-w-0">
            <h3 class="truncate text-base font-semibold text-slate-900 dark:text-white"><?= ucwords(strtolower($val('nama_lengkap'))) ?></h3>
            <p class="<?= $sub ?>">Ringkasan pendaftar</p>
          </div>
        </div>
        <dl class="divide-y divide-slate-100 px-5 text-sm dark:divide-slate-800">
          <?php foreach ($ringkasan as $lab => $key): $v = $val($key); ?>
            <div class="flex items-start justify-between gap-4 py-3">
              <dt class="shrink-0 text-slate-500 dark:text-slate-400"><?= $e($lab) ?></dt>
              <dd class="break-words text-right font-semibold text-slate-900 dark:text-white"><?= $v !== '' ? $v : '<span class="text-slate-400 dark:text-slate-500">—</span>' ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </section>

      <section class="<?= $card ?>">
        <div class="space-y-5 p-5 text-sm">
          <div>
            <h3 class="<?= $sideH ?>"><span class="icon-[ph--map-pin-bold] <?= $sideIc ?>"></span> Alamat</h3>
            <p class="mt-2 leading-6 text-slate-600 dark:text-slate-300"><?= $alamat !== '' ? $e($alamat) : '<span class="text-slate-400 dark:text-slate-500">Belum diisi</span>' ?></p>
          </div>
          <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
            <h3 class="<?= $sideH ?>"><span class="icon-[ph--graduation-cap-bold] <?= $sideIc ?>"></span> Sekolah asal</h3>
            <p class="mt-2 leading-6 text-slate-600 dark:text-slate-300"><?= $val('nama_sekolah') !== '' ? $val('nama_sekolah') : '<span class="text-slate-400 dark:text-slate-500">Belum diisi</span>' ?><?= !empty($item['tahun_lulus']) ? ' &middot; Lulus ' . $val('tahun_lulus') : '' ?></p>
          </div>
          <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
            <h3 class="<?= $sideH ?>"><span class="icon-[ph--users-bold] <?= $sideIc ?>"></span> Orang tua / wali</h3>
            <dl class="mt-2 space-y-1.5 leading-6 text-slate-600 dark:text-slate-300">
              <div class="flex gap-2"><dt class="w-12 shrink-0 text-slate-500 dark:text-slate-400">Ayah</dt><dd class="font-medium"><?= $val('nama_ayah') !== '' ? $val('nama_ayah') : '—' ?></dd></div>
              <div class="flex gap-2"><dt class="w-12 shrink-0 text-slate-500 dark:text-slate-400">Ibu</dt><dd class="font-medium"><?= $val('nama_ibu') !== '' ? $val('nama_ibu') : '—' ?></dd></div>
              <div class="flex gap-2"><dt class="w-12 shrink-0 text-slate-500 dark:text-slate-400">Wali</dt><dd class="font-medium"><?= $val('nama_wali') !== '' ? $val('nama_wali') : '—' ?></dd></div>
            </dl>
          </div>
        </div>
      </section>
    </div>

    <!-- Kolom kanan: pemeriksaan -->
    <div class="min-w-0 space-y-6">

      <!-- Verifikasi berkas -->
      <section class="<?= $card ?>">
        <div class="<?= $cardHead ?>">
          <div class="flex items-center gap-3">
            <span class="<?= $chip ?>"><span class="icon-[ph--files-bold] size-5"></span></span>
            <div>
              <h3 class="<?= $h3 ?>">Verifikasi berkas</h3>
              <p class="<?= $sub ?>">Tinjau file dan simpan status setiap berkas.</p>
            </div>
          </div>
          <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-slate-600 dark:bg-white/5 dark:text-slate-300"><?= $validBerkas ?> / <?= $totalBerkas ?> valid</span>
        </div>

        <div class="space-y-4 p-5 sm:p-6">
          <?php if (!$documents): ?>
            <div class="rounded-xl border border-dashed border-slate-300 px-6 py-12 text-center dark:border-slate-700">
              <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500"><span class="icon-[ph--paperclip-bold] size-7"></span></span>
              <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada berkas</p>
              <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pendaftar belum mengunggah berkas apa pun.</p>
            </div>
          <?php else: foreach ($documents as $d):
            $st = $d['status_verifikasi'];
            $vb = $verifBadges[$st] ?? $verifBadges['menunggu']; ?>
            <article class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-white/[0.03] sm:p-5">
              <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex min-w-0 items-start gap-3">
                  <span class="flex size-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-emerald-800 dark:border-slate-700 dark:bg-slate-900 dark:text-emerald-300"><span class="icon-[ph--file-text-bold] size-5"></span></span>
                  <div class="min-w-0">
                    <p class="font-semibold text-slate-900 dark:text-white"><?= $e($d['nama_berkas']) ?><?php if (!empty($d['wajib'])): ?> <span class="ml-1 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20">Wajib</span><?php endif; ?></p>
                    <p class="mt-1 break-all text-xs text-slate-500 dark:text-slate-400"><?= $e($d['nama_file_asli']) ?> &middot; <?= $e($d['mime_type']) ?> &middot; <?= number_format(((int) $d['ukuran_byte']) / 1024, 1) ?> KB</p>
                    <?php if (!empty($d['catatan_verifikasi'])): ?><p class="mt-2 text-sm font-medium text-rose-700 dark:text-rose-300">Catatan: <?= $e($d['catatan_verifikasi']) ?></p><?php endif; ?>
                  </div>
                </div>
                <span class="inline-flex w-fit shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $vb[0] ?>"><span class="size-1.5 rounded-full <?= $vb[1] ?>"></span><?= $e($vb[2]) ?></span>
              </div>

              <?php
              $berkasUrl = site_url(
                  'admin/seleksi/administrasi/berkas/' . (int) $d['id']
              );

              $mimeBerkas = strtolower(trim($d['mime_type'] ?? ''));

              $isImage = in_array($mimeBerkas, [
                  'image/jpeg',
                  'image/png',
                  'image/webp',
              ], true);

              $isPdf = $mimeBerkas === 'application/pdf';
              ?>

              <div class="mt-3">
                  <a
                      href="<?= html_escape($berkasUrl) ?>"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="<?= $btnSecondarySm ?>"
                  >
                      <?php if ($isImage): ?>
                          <span class="icon-[ph--arrow-square-out-bold] size-3.5"></span>
                          Lihat berkas
                      <?php elseif ($isPdf): ?>
                          <span class="icon-[ph--arrow-square-out-bold] size-3.5"></span>
                          Lihat berkas
                      <?php else: ?>
                          <span class="icon-[ph--arrow-square-out-bold] size-3.5"></span>
                          Lihat berkas
                      <?php endif; ?>
                  </a>
              </div>

              <form method="post" action="<?= $formUrl ?>" class="mt-4 grid grid-cols-1 gap-2 border-t border-slate-200 pt-4 dark:border-slate-800 sm:grid-cols-[10rem_minmax(0,1fr)_auto]">
                <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
                <input type="hidden" name="action" value="berkas">
                <input type="hidden" name="berkas_id" value="<?= (int) $d['id'] ?>">
                <select name="status_verifikasi" aria-label="Status verifikasi <?= $e($d['nama_berkas']) ?>" class="w-full rounded-full border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark]">
                  <option value="menunggu" <?= $st === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                  <option value="valid" <?= $st === 'valid' ? 'selected' : '' ?>>Valid</option>
                  <option value="tidak_valid" <?= $st === 'tidak_valid' ? 'selected' : '' ?>>Tidak valid</option>
                </select>
                <input name="catatan_verifikasi" value="<?= $e($d['catatan_verifikasi']) ?>" placeholder="Catatan pemeriksaan (opsional)" aria-label="Catatan pemeriksaan" class="w-full rounded-full border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:[color-scheme:dark]">
                <button type="submit" class="<?= $btnPrimary ?>"><span class="icon-[ph--floppy-disk-bold] size-4"></span> Simpan</button>
              </form>
            </article>
          <?php endforeach; endif; ?>
        </div>
      </section>

      <!-- Keputusan -->
      <section class="<?= $card ?>">
        <div class="<?= $cardHead ?> justify-start">
          <span class="<?= $chip ?>"><span class="icon-[ph--seal-check-bold] size-5"></span></span>
          <div>
            <h3 class="<?= $h3 ?>">Keputusan seleksi administrasi</h3>
            <p class="<?= $sub ?>">Calon santri hanya dapat dinyatakan lolos jika semua berkas wajib telah diunggah dan berstatus valid.</p>
          </div>
        </div>
        <form method="post" action="<?= $formUrl ?>" class="space-y-5 p-5 sm:p-6" id="form-keputusan">
          <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
          <input type="hidden" name="action" value="keputusan">

          <?php if ($wajibBelum > 0): ?>
            <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3.5 text-sm leading-6 text-amber-900 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200" role="status">
              <span class="icon-[ph--warning-bold] mt-0.5 size-5 shrink-0 text-amber-600 dark:text-amber-300"></span>
              <p><?= (int) $wajibBelum ?> berkas wajib belum berstatus valid, sehingga keputusan &ldquo;Lolos&rdquo; mungkin ditolak sistem.</p>
            </div>
          <?php endif; ?>

          <fieldset>
            <legend class="mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200">Hasil administrasi</legend>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
              <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-white p-4 transition-colors hover:border-emerald-800/40 has-[:checked]:border-emerald-700 has-[:checked]:bg-emerald-50 has-[:checked]:ring-1 has-[:checked]:ring-emerald-700/30 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-emerald-700/40 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-emerald-400/40 dark:has-[:checked]:border-emerald-400 dark:has-[:checked]:bg-emerald-400/10 dark:has-[:checked]:ring-emerald-400/30">
                <input type="radio" name="hasil_administrasi" value="lolos" required <?= $item['hasil_administrasi'] === 'lolos' ? 'checked' : '' ?> class="mt-1 size-4 border-slate-300 text-emerald-700 focus:ring-emerald-600 dark:border-slate-600 dark:bg-slate-900">
                <span><span class="block text-sm font-semibold text-emerald-800 dark:text-emerald-300">Lolos</span><span class="mt-0.5 block text-xs leading-5 text-slate-500 dark:text-slate-400">Dapat diproses ke tes seleksi</span></span>
              </label>
              <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-white p-4 transition-colors hover:border-rose-600/40 has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:ring-1 has-[:checked]:ring-rose-600/30 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-rose-600/40 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-rose-400/40 dark:has-[:checked]:border-rose-400 dark:has-[:checked]:bg-rose-500/10 dark:has-[:checked]:ring-rose-400/30">
                <input type="radio" name="hasil_administrasi" value="tidak_lolos" required <?= $item['hasil_administrasi'] === 'tidak_lolos' ? 'checked' : '' ?> class="mt-1 size-4 border-slate-300 text-rose-700 focus:ring-rose-600 dark:border-slate-600 dark:bg-slate-900">
                <span><span class="block text-sm font-semibold text-rose-700 dark:text-rose-300">Tidak lolos</span><span class="mt-0.5 block text-xs leading-5 text-slate-500 dark:text-slate-400">Alasan wajib diisi</span></span>
              </label>
            </div>
          </fieldset>

          <div>
            <label for="alasan" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">Alasan tidak lolos / catatan keputusan <span id="alasan-wajib" class="hidden text-rose-500">*</span></label>
            <textarea id="alasan" name="alasan" rows="3" placeholder="Jelaskan kekurangan atau alasan keputusan..." class="<?= $inp ?> resize-y leading-6"><?= $val('alasan_tidak_lolos_administrasi') ?></textarea>
          </div>

          <div class="flex justify-end border-t border-slate-100 pt-5 dark:border-slate-800">
              <button type="submit"
                      data-confirm
                      data-confirm-title="Simpan keputusan seleksi?"
                      data-confirm-message="Keputusan seleksi administrasi akan disimpan. Periksa kembali pilihan Anda sebelum melanjutkan."
                      data-confirm-label="Ya, simpan"
                      data-confirm-tone="emerald"
                      data-confirm-icon="save"
                      class="<?= $btnPrimary ?>"><span class="icon-[ph--check-circle-bold] size-4"></span> Simpan keputusan</button>
          </div>
        </form>
      </section>

      <!-- Riwayat -->
      <section class="<?= $card ?>">
        <div class="<?= $cardHead ?> justify-start">
          <span class="<?= $chip ?>"><span class="icon-[ph--clock-counter-clockwise-bold] size-5"></span></span>
          <div>
            <h3 class="<?= $h3 ?>">Riwayat status</h3>
            <p class="<?= $sub ?>">Perubahan status yang pernah dilakukan.</p>
          </div>
        </div>
        <?php if (!$history): ?>
          <p class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400">Belum ada riwayat status.</p>
        <?php else: ?>
          <ol class="p-5 sm:p-6">
            <?php $nh = count($history); foreach ($history as $hi => $h): ?>
              <li class="relative flex gap-4 <?= $hi < $nh - 1 ? 'pb-6' : '' ?>">
                <?php if ($hi < $nh - 1): ?><span class="absolute left-[0.4375rem] top-4 h-full w-px bg-slate-200 dark:bg-slate-700" aria-hidden="true"></span><?php endif; ?>
                <span class="relative mt-1.5 size-3.5 shrink-0 rounded-full border-2 border-emerald-700 bg-emerald-100 dark:border-emerald-400 dark:bg-emerald-950" aria-hidden="true"></span>
                <div class="min-w-0">
                  <p class="text-sm font-semibold text-slate-900 dark:text-white"><?= $e($h['tahap']) ?>: <span class="font-medium text-slate-500 dark:text-slate-400"><?= $e($h['status_lama']) ?></span> <span class="text-slate-400 dark:text-slate-500">&rarr;</span> <?= $e($h['status_baru']) ?></p>
                  <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400"><?= $e($tglWaktu($h['created_at'])) ?> &middot; <?= $e($h['nama_admin'] ?: 'Admin') ?></p>
                  <?php if (!empty($h['catatan'])): ?><p class="mt-1.5 text-sm leading-6 text-slate-600 dark:text-slate-300"><?= $e($h['catatan']) ?></p><?php endif; ?>
                </div>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php endif; ?>
      </section>
    </div>
  </div>
</div>

<script>
(function () {
  'use strict';
  var form = document.getElementById('form-keputusan');
  if (!form) return;
  var alasan = document.getElementById('alasan');
  var star = document.getElementById('alasan-wajib');
  var radios = form.querySelectorAll('input[name="hasil_administrasi"]');

  // Alasan wajib diisi jika hasilnya "tidak lolos".
  function sync() {
    var checked = form.querySelector('input[name="hasil_administrasi"]:checked');
    var on = !!checked && checked.value === 'tidak_lolos';
    alasan.required = on;
    star.classList.toggle('hidden', !on);
  }
  radios.forEach(function (r) { r.addEventListener('change', sync); });
  sync();
})();
</script>