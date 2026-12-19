<?php
$b = $item['biodata_santri'] ?? []; $a = $item['alamat_santri'] ?? []; $o = $item['data_orang_tua'] ?? []; $s = $item['data_sekolah_asal'] ?? [];
$opsi = $opsi ?? [];
$esc = static function ($value) { return html_escape((string) ($value ?? '')); };
$returnPage = max(1, (int) ($return_page ?? 1));
$detailUrl = site_url('admin/kelola-pendaftar/detail/' . $item['id']) . '?page=' . $returnPage;
$listUrl = site_url('admin/kelola-pendaftar') . '?page=' . $returnPage;

/* =========================================================
   Token class (selaras dengan layout & halaman lain)
   ========================================================= */
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$inp = 'w-full rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-900 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/[0.03] dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700';
$inpAlamat = 'w-full rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-900 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/[0.03] dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700';
$inpSel = $inp . ' appearance-none pr-9';
$caret  = '<span data-caret class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';

$lbl      = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';
$sec      = 'scroll-mt-24 grid gap-6 p-6 sm:p-8 xl:grid-cols-[13rem_minmax(0,1fr)]';
$secTitle = 'text-base font-semibold tracking-tight text-slate-900 dark:text-white';
$secDesc  = 'mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400';
$legend   = 'mb-4 flex items-center gap-2 text-sm font-semibold text-slate-900 dark:text-white';
$dotLg    = 'size-2 rounded-full bg-emerald-600 dark:bg-emerald-400';
$attrNik  = 'inputmode="numeric" maxlength="16" pattern="[0-9]{16}" title="16 digit angka"';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$stAyah = (string) ($o['status_ayah'] ?? ''); $stIbu = (string) ($o['status_ibu'] ?? ''); $stWali = (string) ($o['status_wali'] ?? '');
$ayahHidup = $stAyah === 'hidup'; $ibuHidup = $stIbu === 'hidup';
$nsm = trim((string) ($s['nsm'] ?? ''));
$tampilNsm = $nsm !== '' || preg_match('/' . ($pola_madrasah ?? '$^') . '/i', (string) ($s['nama_sekolah'] ?? ''));
$jenjangSekolahWajib = ($item['jenjang'] ?? '') === 'MTs' ? 'SD/MI' : 'SMP/MTs';
$s['jenjang_sekolah'] = $jenjangSekolahWajib;
$isRequired = static function ($name) { return false; };

/* Satu field: $src = array data, tipe: text|select|textarea|date|number|tel ... */
$f = function (array $src, $name, $label, $type = 'text', $options = [], $attr = '', $wide = false) use ($inp, $inpSel, $inpAlamat, $lbl, $esc, $caret, $isRequired) {
    $cur = (string) ($src[$name] ?? '');
    $required = $isRequired($name);
    echo '<label class="block ' . ($wide ? 'sm:col-span-2' : '') . '"><span class="' . $lbl . '">' . $esc($label) . ($required ? ' <span class="text-rose-500" aria-hidden="true">*</span>' : '') . '</span>';
    if ($type === 'select') {
        echo '<span class="relative block" data-select-wrap><select name="' . $name . '" ' . ($required ? 'required ' : '') . 'class="' . $inpSel . '"><option value="">Pilih</option>';
        foreach ($options as $k => $t) {
            $selected = $cur === (string) $k;
            if (!$selected && strpos($name, 'penghasilan_') === 0 && is_numeric($cur) && is_numeric($k)) $selected = (float) $cur === (float) $k;
            echo '<option value="' . $esc($k) . '"' . ($selected ? ' selected' : '') . '>' . $esc($t) . '</option>';
        }
        echo '</select>' . $caret . '</span>';
    } elseif ($type === 'textarea') {
        echo '<textarea rows="3" name="' . $name . '" ' . ($required ? 'required ' : '') . $attr . 'class="' . $inpAlamat . '">' . $esc($cur) . '</textarea>';
    } else {
        echo '<input type="' . $type . '" name="' . $name . '" value="' . $esc($cur) . '" ' . ($required ? 'required ' : '') . $attr . ' class="' . $inp . '">';
    }
    echo '</label>';
};

/* Select wilayah berantai (diisi JavaScript) */
$w = function (array $src, $chain, $level, $name, $label) use ($inpSel, $lbl, $esc, $caret, $isRequired) {
    $induk = ['', 'provinsi', 'kabupaten/kota', 'kecamatan'];
    $awal  = $level === 0 ? 'Memuat provinsi...' : 'Pilih ' . $induk[$level] . ' terlebih dahulu';
    $required = $isRequired($name);
    echo '<label class="block"><span class="' . $lbl . '">' . $esc($label) . ($required ? ' <span class="text-rose-500" aria-hidden="true">*</span>' : '') . '</span><span class="relative block" data-select-wrap>';
    echo '<select name="' . $name . '" data-chain="' . $chain . '" data-level="' . (int) $level . '" data-selected="' . $esc($src[$name] ?? '') . '" ' . ($required ? 'required ' : '') . ($level > 0 ? 'disabled ' : '') . 'class="' . $inpSel . '"><option value="">' . $esc($awal) . '</option></select>';
    echo $caret . '</span></label>';
};

$kabkota = function (array $src, $name, $label) use ($inp, $lbl, $esc) {
    $id = 'kabkota-' . preg_replace('/[^a-z0-9_-]/i', '-', $name);
    $saved = trim((string) ($src[$name] ?? ''));
    echo '<label class="block"><span class="' . $lbl . '">' . $esc($label) . '</span>'
        . '<span class="relative block" data-kabupaten-wrap>'
        . '<input type="hidden" name="' . $esc($name) . '" value="' . $esc($saved) . '" data-kabupaten-value>'
        . '<button type="button" data-kabupaten-trigger data-placeholder="Pilih kabupaten/kota" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="' . $esc($id) . '" class="' . $inp . ' flex items-center justify-between gap-3 text-left">'
        . '<span data-kabupaten-label class="min-w-0 truncate ' . ($saved !== '' ? 'text-slate-900 dark:text-slate-100' : 'text-slate-400') . '">' . $esc($saved !== '' ? $saved : 'Pilih kabupaten/kota') . '</span>'
        . '<span class="icon-[ph--caret-down-bold] size-4 shrink-0 text-slate-400" aria-hidden="true"></span></button>'
        . '<div id="' . $esc($id) . '" data-kabupaten-panel hidden class="absolute z-50 mt-1 w-full rounded-2xl border border-slate-200 bg-white p-2 shadow-xl dark:border-slate-700 dark:bg-slate-900">'
        . '<input type="search" data-kabupaten-query autocomplete="off" spellcheck="false" placeholder="Cari nama kabupaten/kota" aria-label="Cari kabupaten/kota" class="' . $inp . ' mb-2">'
        . '<div data-kabupaten-results role="listbox" class="max-h-56 overflow-y-auto rounded-xl"></div>'
        . '<span data-kabupaten-status class="block px-2 py-1.5 text-xs text-slate-500 dark:text-slate-400" aria-live="polite">Gunakan pencarian untuk menemukan pilihan.</span></div>'
        . '</span></label>';
};

/* Rincian satu orang (ayah/ibu/wali) */
$rinci = function ($k, $sebut) use ($f, $kabkota, $o, $opsi, $attrNik) {
    $f($o, 'nik_' . $k, 'NIK ' . $sebut, 'text', [], $attrNik);
    $f($o, 'tanggal_lahir_' . $k, 'Tanggal lahir ' . $sebut, 'date', [], 'max="' . date('Y-m-d') . '"');
    $kabkota($o, 'tempat_lahir_' . $k, 'Kabupaten/kota tempat lahir ' . $sebut);
    $f($o, 'pendidikan_' . $k, 'Pendidikan ' . $sebut, 'select', $opsi['pendidikan'] ?? []);
    $f($o, 'pekerjaan_' . $k, 'Pekerjaan ' . $sebut, 'select', $opsi['pekerjaan'] ?? []);
    $f($o, 'penghasilan_' . $k, 'Penghasilan ' . $sebut . ' per bulan', 'select', $opsi['penghasilan'] ?? []);
    $f($o, 'no_wa_' . $k, 'WhatsApp ' . $sebut, 'tel', [], 'inputmode="tel" placeholder="081234567890"');
};

?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div class="min-w-0">
      <nav class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Menu Utama</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <a href="<?= $listUrl ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Kelola Pendaftar</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-slate-500 dark:text-slate-400" aria-current="page"><?= $esc($item['nama_lengkap']) ?></span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Edit</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Edit data pendaftar</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Isian mengikuti formulir pendaftaran santri dan boleh disimpan bertahap. Format akan diperiksa pada kolom yang diisi. Pendaftar: <span class="font-semibold text-slate-800 dark:text-slate-100"><?= $esc($item['nama_lengkap']) ?></span>.</p>
    </div>
    <a href="<?= $detailUrl ?>" class="<?= $btnSecondary ?> self-start sm:self-auto"><span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke detail</a>
  </section>

  <?php if (validation_errors()): ?>
    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-900 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-200" role="alert">
      <div class="flex items-center gap-2 font-semibold"><span class="icon-[ph--warning-circle-fill] size-5 text-rose-600 dark:text-rose-400"></span> Data belum tersimpan</div>
      <p class="mt-1 text-rose-800/80 dark:text-rose-200/80">Periksa kembali isian berikut:</p>
      <ul class="mt-2 list-inside list-disc space-y-1"><?= validation_errors('<li>', '</li>') ?></ul>
    </div>
  <?php endif; ?>

  <form id="form-edit" method="post" action="<?= site_url('admin/kelola-pendaftar/edit/' . $item['id']) . '?page=' . $returnPage ?>" class="min-w-0" autocomplete="off">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900">

      <!-- Identitas -->
      <section id="identitas" class="<?= $sec ?>">
        <div>
          <h3 class="<?= $secTitle ?>">Identitas pendaftar</h3>
          <p class="<?= $secDesc ?>">NISN dan nomor pendaftaran tidak dapat diubah.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
          <label class="block"><span class="<?= $lbl ?>">NISN</span><input value="<?= $esc($item['nisn']) ?>" disabled class="<?= $inp ?>"></label>
          <label class="block"><span class="<?= $lbl ?>">Nomor pendaftaran</span><input value="<?= $esc($item['no_pendaftaran']) ?>" disabled class="<?= $inp ?>"></label>
          <label class="block"><span class="<?= $lbl ?>">Nama lengkap</span><input name="nama_lengkap" minlength="3" maxlength="150" value="<?= $esc($item['nama_lengkap']) ?>" class="<?= $inp ?>"></label>
          <label class="block"><span class="<?= $lbl ?>">Email</span><input name="email" type="email" maxlength="190" value="<?= $esc($item['email']) ?>" class="<?= $inp ?>"></label>
          <label class="block"><span class="<?= $lbl ?>">Nomor WhatsApp</span><input name="no_wa" minlength="9" maxlength="25" pattern="[0-9+() .-]+" inputmode="tel" value="<?= $esc($item['no_wa']) ?>" class="<?= $inp ?>"></label>
          <label class="block"><span class="<?= $lbl ?>">Jenjang</span>
            <span class="relative block" data-select-wrap>
              <select name="jenjang" class="<?= $inpSel ?>">
                <option value="MTs" <?= $item['jenjang'] === 'MTs' ? 'selected' : '' ?>>MTs</option>
                <option value="SMA" <?= $item['jenjang'] === 'SMA' ? 'selected' : '' ?>>SMA</option>
              </select>
              <?= $caret ?>
            </span>
          </label>
        </div>
      </section>

      <!-- Biodata -->
      <section id="biodata" class="<?= $sec ?>">
        <div>
          <h3 class="<?= $secTitle ?>">Biodata santri</h3>
          <p class="<?= $secDesc ?>">Sesuai dokumen kependudukan.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
          <?php
          $f($b, 'nik', 'NIK', 'text', [], $attrNik);
          $f($b, 'nomor_kk', 'Nomor KK', 'text', [], 'inputmode="numeric" maxlength="16" pattern="[0-9]{16}" title="16 digit angka"');
          $kabkota($b, 'tempat_lahir', 'Kabupaten/kota tempat lahir');
          $f($b, 'tanggal_lahir', 'Tanggal lahir', 'date', [], 'max="' . date('Y-m-d') . '"');
          $f($b, 'jenis_kelamin', 'Jenis kelamin', 'select', $opsi['jenis_kelamin'] ?? []);
          $f($b, 'agama', 'Agama', 'select', $opsi['agama'] ?? []);
          $f($b, 'kewarganegaraan', 'Kewarganegaraan', 'select', $opsi['kewarganegaraan'] ?? []);
          $f($b, 'anak_ke', 'Anak ke-', 'number', [], 'min="1" max="30"');
          $f($b, 'jumlah_saudara', 'Jumlah saudara', 'number', [], 'min="0" max="30"');
          $f($b, 'hobi', 'Hobi');
          $f($b, 'kebutuhan_khusus', 'Kebutuhan khusus', 'select', $opsi['kebutuhan_khusus'] ?? []);
          ?>
        </div>
      </section>

      <!-- Alamat -->
      <section id="alamat" class="<?= $sec ?>">
        <div>
          <h3 class="<?= $secTitle ?>">Alamat domisili</h3>
          <p class="<?= $secDesc ?>">Alamat tempat tinggal calon santri.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
          <?php
          $w($a, 'alamat', 0, 'provinsi', 'Provinsi');
          $w($a, 'alamat', 1, 'kabupaten_kota', 'Kabupaten/kota');
          $w($a, 'alamat', 2, 'kecamatan', 'Kecamatan');
          $w($a, 'alamat', 3, 'desa_kelurahan', 'Desa/kelurahan');
          $f($a, 'rt', 'RT', 'text', [], 'inputmode="numeric" maxlength="3"');
          $f($a, 'rw', 'RW', 'text', [], 'inputmode="numeric" maxlength="3"');
          $f($a, 'kode_pos', 'Kode pos', 'text', [], 'inputmode="numeric" maxlength="5" pattern="[0-9]{5}" title="5 digit angka"');
          $f($a, 'alamat_jalan', 'Alamat', 'textarea', [], '', true);
          ?>
        </div>
      </section>

      <!-- Orang tua / wali -->
      <section id="ortu" class="<?= $sec ?>">
        <div>
          <h3 class="<?= $secTitle ?>">Orang tua / wali</h3>
          <p class="<?= $secDesc ?>">Data lengkap ayah/ibu hanya disimpan jika berstatus hidup. Wali dapat disalin dari ayah/ibu.</p>
        </div>
        <div class="space-y-8">
          <?php foreach (['ayah' => 'Ayah kandung', 'ibu' => 'Ibu kandung'] as $k => $judul): $hid = $k === 'ayah' ? $ayahHidup : $ibuHidup; ?>
            <fieldset class="<?= $k === 'ibu' ? 'border-t border-slate-100 pt-8 dark:border-slate-800' : '' ?>">
              <legend class="<?= $legend ?>"><span class="<?= $dotLg ?>"></span><?= $judul ?></legend>
              <div class="grid gap-5 sm:grid-cols-2">
                <?php
                $f($o, 'status_' . $k, 'Status ' . $k, 'select', $opsi['status_hidup'] ?? []);
                $f($o, 'nama_' . $k, 'Nama ' . $k);
                ?>
                <div data-detail="<?= $k ?>" class="<?= $hid ? 'contents' : 'hidden' ?>"><?php $rinci($k, $k); ?></div>
              </div>
            </fieldset>
          <?php endforeach; ?>

          <fieldset class="border-t border-slate-100 pt-8 dark:border-slate-800">
            <legend class="mb-1 flex items-center gap-2 text-sm font-semibold text-slate-900 dark:text-white"><span class="<?= $dotLg ?>"></span>Wali</legend>
            <p id="wali-hint" class="mb-4 text-xs text-slate-500 dark:text-slate-400">Opsional. Wajib dipertimbangkan bila ayah dan ibu tidak berstatus hidup.</p>
            <div class="grid gap-5 sm:grid-cols-2">
              <label class="block"><span class="<?= $lbl ?>">Status wali</span>
                <span class="relative block" data-select-wrap>
              <select name="status_wali" class="<?= $inpSel ?>">
                    <option value="">Tidak ada / pilih</option>
                    <option value="sama_ayah" <?= $stWali === 'sama_ayah' ? 'selected' : '' ?>>Sama dengan ayah kandung</option>
                    <option value="sama_ibu" <?= $stWali === 'sama_ibu' ? 'selected' : '' ?>>Sama dengan ibu kandung</option>
                    <option value="lainnya" <?= $stWali === 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                  </select>
                  <?= $caret ?>
                </span>
              </label>
              <p id="wali-note" class="rounded-xl bg-sky-50 px-3.5 py-3 text-sm font-medium text-sky-800 ring-1 ring-inset ring-sky-600/10 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20 <?= in_array($stWali, ['sama_ayah', 'sama_ibu'], true) ? '' : 'hidden' ?>"></p>
              <div data-detail="wali" class="<?= $stWali === 'lainnya' ? 'contents' : 'hidden' ?>">
                <?php $f($o, 'nama_wali', 'Nama wali'); $f($o, 'hubungan_wali', 'Hubungan dengan wali', 'text', [], 'maxlength="100"'); $rinci('wali', 'wali'); ?>
              </div>
            </div>
          </fieldset>
        </div>
      </section>

      <!-- Sekolah asal -->
      <section id="sekolah" class="<?= $sec ?>">
        <div>
          <h3 class="<?= $secTitle ?>">Sekolah asal</h3>
          <p class="<?= $secDesc ?>">Informasi sekolah terakhir. NSM hanya untuk madrasah.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
          <?php
          $f($s, 'nama_sekolah', 'Nama sekolah', 'text', [], '', true);
          $f($s, 'npsn', 'NPSN', 'text', [], 'inputmode="numeric" maxlength="8" pattern="[0-9]{8}" title="8 digit angka"');
          ?>
          <div id="wrap-nsm" class="<?= $tampilNsm ? '' : 'hidden' ?>">
            <?php $f($s, 'nsm', 'NSM (khusus madrasah)', 'text', [], 'inputmode="numeric" maxlength="12" pattern="[0-9]{12}" title="12 digit angka" placeholder="12 digit angka"'); ?>
          </div>
          <?php
          $f($s, 'jenjang_sekolah', 'Jenjang sekolah', 'select', $opsi_jenjang_sekolah ?? [$jenjangSekolahWajib => $jenjangSekolahWajib]);
          $f($s, 'status_sekolah', 'Status sekolah', 'select', $opsi['status_sekolah'] ?? []);
          $w($s, 'sekolah', 0, 'provinsi_sekolah', 'Provinsi sekolah');
          $w($s, 'sekolah', 1, 'kabupaten_sekolah', 'Kabupaten/kota sekolah');
          $w($s, 'sekolah', 2, 'kecamatan_sekolah', 'Kecamatan sekolah');
          $f($s, 'tahun_lulus', 'Tahun lulus', 'number', [], 'min="1990" max="' . ((int) date('Y') + 1) . '"');
          ?>
        </div>
      </section>
    </div>

    <!-- Bar aksi -->
    <div class="sticky bottom-4 z-20 mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white/90 px-5 py-3.5 shadow-lg shadow-slate-900/5 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-black/30 sm:flex-row sm:items-center sm:justify-between">
      <p class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400"><span id="dirty-dot" class="size-2 rounded-full bg-slate-300 transition-colors dark:bg-slate-600"></span><span id="dirty-text">Belum ada perubahan</span></p>
      <div class="flex flex-col-reverse gap-3 sm:flex-row">
        <a href="<?= $detailUrl ?>" class="<?= $btnSecondary ?>">Batal</a>
        <button type="submit" class="<?= $btnPrimary ?>"><span class="icon-[ph--floppy-disk-bold] size-4"></span> Simpan perubahan</button>
      </div>
    </div>
  </form>
</div>

<script>
(function () {
  'use strict';
  var api = <?= json_encode(site_url('admin/wilayah/')) ?>;
  var cache = {}, kinds = ['provinces', 'regencies', 'districts', 'villages'];
  var names = ['provinsi', 'kabupaten/kota', 'kecamatan', 'desa/kelurahan'];
  var form = document.getElementById('form-edit');

  /* ---------- Wilayah berantai ---------- */
  function fetchRows(path) {
    if (!cache[path]) {
      cache[path] = fetch(api + path, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(function (j) { var rows = Array.isArray(j) ? j : j.data; if (!Array.isArray(rows)) throw new Error('Format salah'); return rows; })
        .catch(function (e) { delete cache[path]; throw e; });
    }
    return cache[path];
  }
  function regionId(sel) { var o = sel.options[sel.selectedIndex]; return o ? (o.dataset.regionId || '') : ''; }
  function reset(sel, text) { sel.innerHTML = ''; sel.appendChild(new Option(text, '')); sel.disabled = true; }
  function fill(sel, rows, ph, selected) {
    sel.innerHTML = ''; sel.appendChild(new Option(ph, ''));
    rows.slice().sort(function (a, b) { return a.name.localeCompare(b.name, 'id', { sensitivity: 'base' }); }).forEach(function (row) {
      var opt = new Option(row.name, row.name);
      opt.dataset.regionId = row.code || row.id || '';
      if (selected && row.name.toLocaleLowerCase('id') === selected.toLocaleLowerCase('id')) opt.selected = true;
      sel.appendChild(opt);
    });
    sel.disabled = false;
  }
  async function load(chain, level, parentId, selected) {
    var sel = chain[level];
    if (!sel || sel.tagName !== 'SELECT') return;
    for (var i = level + 1; i < chain.length; i++) if (chain[i].tagName === 'SELECT') reset(chain[i], 'Pilih ' + names[i - 1] + ' terlebih dahulu');
    if (level > 0 && !parentId) { reset(sel, 'Pilih ' + names[level - 1] + ' terlebih dahulu'); return; }
    reset(sel, 'Memuat ' + names[level] + '...');
    try {
      var rows = await fetchRows(level === 0 ? 'provinces' : kinds[level] + '/' + parentId);
      fill(sel, rows, 'Pilih ' + names[level], selected);
      var next = chain[level + 1];
      if (selected && next && next.tagName === 'SELECT') await load(chain, level + 1, regionId(sel), next.dataset.selected || '');
    } catch (e) {
      reset(sel, 'Referensi wilayah lokal gagal dimuat');
      var statusBox = document.getElementById('wilayah-status');
      if (statusBox) {
        statusBox.textContent = 'Referensi wilayah lokal gagal dimuat. Muat ulang halaman atau hubungi admin.';
        statusBox.classList.remove('hidden');
        statusBox.classList.add('flex');
      }
    }
  }
  var groups = {};
  document.querySelectorAll('select[data-chain]').forEach(function (s) {
    (groups[s.dataset.chain] = groups[s.dataset.chain] || [])[parseInt(s.dataset.level, 10)] = s;
  });
  Object.keys(groups).forEach(function (g) {
    var chain = groups[g];
    chain.forEach(function (sel, level) {
      if (level >= chain.length - 1) return;
      sel.addEventListener('change', function () { load(chain, level + 1, regionId(sel), ''); });
    });
    load(chain, 0, '', chain[0].dataset.selected || '');
  });

  /* ---------- Orang tua / wali ---------- */
  function setBlok(el, tampil) {
    if (!el) return;
    el.classList.toggle('hidden', !tampil);
    el.classList.toggle('contents', tampil);
    /* input di blok tersembunyi dinonaktifkan agar tidak ikut terkirim */
    el.querySelectorAll('input, select, textarea').forEach(function (c) {
      c.disabled = !tampil;
      c.required = false;
    });
  }
  function val(n) { var e = form.elements[n]; return e ? e.value : ''; }
  function sinkron() {
    var ayah = val('status_ayah') === 'hidup', ibu = val('status_ibu') === 'hidup';
    var waliWajib = val('status_ayah') !== '' && val('status_ibu') !== '' && !ayah && !ibu;
    var sw = form.elements['status_wali'];
    setBlok(form.querySelector('[data-detail="ayah"]'), ayah);
    setBlok(form.querySelector('[data-detail="ibu"]'), ibu);
    if (sw) {
      Array.prototype.forEach.call(sw.options, function (o) {
        var mati = (o.value === 'sama_ayah' && !ayah) || (o.value === 'sama_ibu' && !ibu);
        o.hidden = mati; o.disabled = mati;
      });
      if ((sw.value === 'sama_ayah' && !ayah) || (sw.value === 'sama_ibu' && !ibu)) sw.value = '';
      if (waliWajib && sw.value === '') sw.value = 'lainnya';
      sw.required = false;
      setBlok(form.querySelector('[data-detail="wali"]'), sw.value === 'lainnya');
      var note = document.getElementById('wali-note');
      if (note) {
        var sama = sw.value === 'sama_ayah' || sw.value === 'sama_ibu';
        note.classList.toggle('hidden', !sama);
        note.textContent = sw.value === 'sama_ibu' ? 'Data wali akan disalin dari data ibu kandung.' : 'Data wali akan disalin dari data ayah kandung.';
      }
    }
    var hint = document.getElementById('wali-hint');
    if (hint) hint.textContent = waliWajib ? 'Wajib diisi karena ayah dan ibu kandung tidak berstatus hidup.' : 'Opsional. Pilih jika santri memiliki wali.';
  }
  ['status_ayah', 'status_ibu', 'status_wali'].forEach(function (n) {
    var e = form.elements[n]; if (e) e.addEventListener('change', sinkron);
  });
  sinkron();

  /* Jenjang sekolah asal hanya satu pilihan dan mengikuti jenjang pendaftar. */
  var jenjang = form.elements['jenjang'], jenjangSekolah = form.elements['jenjang_sekolah'];
  function sinkronJenjangSekolah() {
    if (!jenjang || !jenjangSekolah) return;
    var target = jenjang.value === 'MTs' ? 'SD/MI' : 'SMP/MTs';
    jenjangSekolah.innerHTML = '';
    jenjangSekolah.appendChild(new Option(target, target, true, true));
  }
  if (jenjang) jenjang.addEventListener('change', sinkronJenjangSekolah);
  sinkronJenjangSekolah();

  /* ---------- NSM hanya untuk madrasah ---------- */
  var wrap = document.getElementById('wrap-nsm'), nama = form.elements['nama_sekolah'];
  var pola = new RegExp(<?= json_encode($pola_madrasah ?? '$^') ?>, 'i');
  if (wrap && nama) {
    var nsm = wrap.querySelector('input');
    var cek = function () {
      var tampil = pola.test(nama.value) || (nsm && nsm.value.trim() !== '');
      wrap.classList.toggle('hidden', !tampil);
      if (nsm) nsm.disabled = !tampil;
      if (nsm) nsm.required = false;
    };
    nama.addEventListener('input', cek); cek();
  }

  /* ---------- Penanda perubahan belum disimpan ---------- */
  var dot = document.getElementById('dirty-dot'), text = document.getElementById('dirty-text'), dirty = false;
  var mark = function () {
    if (dirty) return; dirty = true;
    dot.className = 'size-2 rounded-full bg-amber-400 transition-colors';
    text.textContent = 'Ada perubahan yang belum disimpan';
  };
  form.addEventListener('input', mark);
  form.addEventListener('change', mark);
  form.addEventListener('submit', function () { dirty = false; });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
})();
</script>
<?php $this->load->view('shared/kabupaten_kota_search_script'); ?>
