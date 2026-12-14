<?php defined('BASEPATH') OR exit('No direct script access allowed');
$esc   = static function ($value) { return html_escape((string) ($value ?? '')); };
$label = static function ($v) { $t = ucfirst(str_replace('_', ' ', (string) $v)); return $t !== '' ? $t : '—'; };
$val = function ($key, $default = '') use ($jadwal) {
    $posted = $this->input->post($key, false);
    if ($this->input->method(true) === 'POST' && $posted !== null) return $posted;
    if (!$jadwal || !array_key_exists($key, $jadwal) || $jadwal[$key] === null) return $default;
    if (in_array($key, ['tanggal_mulai', 'tanggal_selesai'], true)) return date('Y-m-d\TH:i', strtotime($jadwal[$key]));
    return $jadwal[$key];
};

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   Ditulis utuh agar terbaca scanner Tailwind.
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$inp   = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700 dark:[color-scheme:dark]';
$sel   = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
$lbl   = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';
$hint  = 'mt-1.5 block text-xs leading-5 text-slate-500 dark:text-slate-400';
$chip  = 'mb-3 flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$h3    = 'text-base font-semibold text-slate-900 dark:text-white';
$desc  = 'mt-0.5 text-sm text-slate-500 dark:text-slate-400';
$sec   = 'scroll-mt-24 grid gap-5 p-5 sm:p-6 xl:grid-cols-[13rem_minmax(0,1fr)] xl:gap-10';

$backUrl = site_url('admin/seleksi/konfigurasi');
$statusOptions = ['draft' => 'Draft', 'terjadwal' => 'Terjadwal', 'dibuka' => 'Dibuka', 'ditutup' => 'Ditutup'];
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
        <a href="<?= $backUrl ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Konfigurasi Tes</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Atur Jadwal</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Atur jadwal tes seleksi</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Konfigurasi tes untuk periode <span class="font-semibold text-emerald-800 dark:text-emerald-400"><?= $esc($periode['nama_periode']) ?></span>.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10">TA <span class="tabular-nums"><?= $esc($periode['tahun_ajaran']) ?></span> &middot; Gel. <span class="tabular-nums"><?= (int) $periode['gelombang'] ?></span></span>
      <a href="<?= $backUrl ?>" class="<?= $btnSecondary ?>"><span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke konfigurasi tes</a>
    </div>
  </section>

  <?php if (!empty($errors)): ?>
    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-900 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-200" role="alert">
      <div class="flex items-center gap-3 font-semibold">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-rose-100 text-rose-600 dark:bg-rose-500/20 dark:text-rose-300"><span class="icon-[ph--warning-circle-bold] size-5"></span></span>
        <div>
          <p>Data belum tersimpan</p>
          <p class="mt-0.5 font-normal text-rose-800/80 dark:text-rose-300/80">Periksa kembali isian berikut:</p>
        </div>
      </div>
      <div class="mt-3 space-y-1 pl-13 [&_ul]:list-inside [&_ul]:list-disc"><?= $errors ?></div>
    </div>
  <?php endif; ?>

  <?= form_open(current_url(), ['class' => 'min-w-0', 'autocomplete' => 'off']) ?>

    <div class="<?= $card ?> divide-y divide-slate-100 overflow-hidden dark:divide-slate-800">

      <!-- Periode (hanya baca) -->
      <section id="periode" class="<?= $sec ?>">
        <div>
          <span class="<?= $chip ?>"><span class="icon-[ph--calendar-blank-bold] size-5"></span></span>
          <h3 class="<?= $h3 ?>">Periode pendaftaran</h3>
          <p class="<?= $desc ?>">Data periode tidak dapat diubah dari halaman ini.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="sm:col-span-2">
            <label for="f-nama_periode" class="<?= $lbl ?>">Nama periode</label>
            <input id="f-nama_periode" value="<?= $esc($periode['nama_periode']) ?>" disabled class="<?= $inp ?>">
          </div>
          <div>
            <label for="f-tahun_ajaran" class="<?= $lbl ?>">Tahun ajaran</label>
            <input id="f-tahun_ajaran" value="<?= $esc($periode['tahun_ajaran']) ?>" disabled class="<?= $inp ?>">
          </div>
          <div>
            <label for="f-gelombang" class="<?= $lbl ?>">Gelombang</label>
            <input id="f-gelombang" value="<?= (int) $periode['gelombang'] ?>" disabled class="<?= $inp ?>">
          </div>
          <div>
            <label for="f-status_periode" class="<?= $lbl ?>">Status pendaftaran</label>
            <input id="f-status_periode" value="<?= $esc($label($periode['status'])) ?>" disabled class="<?= $inp ?>">
          </div>
        </div>
      </section>

      <!-- Jadwal & tautan -->
      <section id="jadwal" class="<?= $sec ?>">
        <div>
          <span class="<?= $chip ?>"><span class="icon-[ph--calendar-check-bold] size-5"></span></span>
          <h3 class="<?= $h3 ?>">Jadwal &amp; tautan tes</h3>
          <p class="<?= $desc ?>">Nama tes, waktu pelaksanaan, dan Google Form yang digunakan.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="sm:col-span-2">
            <label for="nama_seleksi" class="<?= $lbl ?>">Nama tes <span class="text-rose-500" aria-hidden="true">*</span></label>
            <input id="nama_seleksi" name="nama_seleksi" required maxlength="150" value="<?= $esc($val('nama_seleksi', 'Tes Seleksi')) ?>" class="<?= $inp ?>">
            <span class="<?= $hint ?>">Contoh: Tes Seleksi Calon Santri Baru.</span>
          </div>
          <div>
            <label for="tanggal_mulai" class="<?= $lbl ?>">Tanggal dan jam mulai <span class="text-rose-500" aria-hidden="true">*</span></label>
            <input type="datetime-local" id="tanggal_mulai" name="tanggal_mulai" required value="<?= $esc($val('tanggal_mulai')) ?>" class="<?= $inp ?>">
          </div>
          <div>
            <label for="tanggal_selesai" class="<?= $lbl ?>">Tanggal dan jam selesai <span class="text-rose-500" aria-hidden="true">*</span></label>
            <input type="datetime-local" id="tanggal_selesai" name="tanggal_selesai" required value="<?= $esc($val('tanggal_selesai')) ?>" class="<?= $inp ?>">
          </div>
          <div class="sm:col-span-2">
            <label for="google_form_url" class="<?= $lbl ?>">Link Google Form</label>
            <input type="url" id="google_form_url" name="google_form_url" value="<?= $esc($val('google_form_url')) ?>" placeholder="https://docs.google.com/forms/d/e/.../viewform" class="<?= $inp ?>">
            <span class="<?= $hint ?>">Masukkan tautan formulir yang digunakan untuk tes. Link wajib diisi ketika status tes diatur menjadi Dibuka.</span>
          </div>
        </div>
      </section>

      <!-- Petunjuk -->
      <section id="petunjuk-tes" class="<?= $sec ?>">
        <div>
          <span class="<?= $chip ?>"><span class="icon-[ph--clipboard-text-bold] size-5"></span></span>
          <h3 class="<?= $h3 ?>">Petunjuk pelaksanaan</h3>
          <p class="<?= $desc ?>">Ketentuan dan instruksi yang perlu diketahui peserta.</p>
        </div>
        <div>
          <label for="petunjuk" class="<?= $lbl ?>">Petunjuk</label>
          <textarea id="petunjuk" name="petunjuk" rows="6" placeholder="Tuliskan ketentuan, persiapan, dan instruksi pengerjaan tes..." class="w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700 dark:[color-scheme:dark] resize-y leading-6"><?= $esc($val('petunjuk')) ?></textarea>
        </div>
      </section>

      <!-- Status & publikasi -->
      <section id="status-tes" class="<?= $sec ?>">
        <div>
          <span class="<?= $chip ?>"><span class="icon-[ph--broadcast-bold] size-5"></span></span>
          <h3 class="<?= $h3 ?>">Status &amp; publikasi</h3>
          <p class="<?= $desc ?>">Atur kapan tes aktif dan apakah jadwal tampil ke peserta.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="status" class="<?= $lbl ?>">Status jadwal <span class="text-rose-500" aria-hidden="true">*</span></label>
            <div class="relative">
              <select id="status" name="status" required class="<?= $sel ?>">
                <?php foreach ($statusOptions as $key => $opt): ?>
                  <option value="<?= $key ?>" <?= $val('status', 'draft') === $key ? 'selected' : '' ?>><?= $opt ?></option>
                <?php endforeach; ?>
              </select>
              <?= $caret ?>
            </div>
            <span class="<?= $hint ?>">Draft: belum diumumkan. Terjadwal: menunggu waktu tes. Dibuka: tes aktif. Ditutup: tes berakhir.</span>
          </div>
          <div>
            <span class="<?= $lbl ?>">Publikasi</span>
            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-white p-4 transition-colors hover:border-emerald-800/40 has-[:checked]:border-emerald-700/40 has-[:checked]:bg-emerald-50 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-emerald-400/40 dark:has-[:checked]:border-emerald-400/30 dark:has-[:checked]:bg-emerald-400/10">
              <input type="checkbox" name="ditampilkan" value="1" <?= (string) $val('ditampilkan', '0') === '1' ? 'checked' : '' ?> class="mt-0.5 size-4 rounded border-slate-300 text-emerald-700 focus:ring-2 focus:ring-emerald-600/30 dark:border-slate-600 dark:bg-slate-800 dark:text-emerald-500">
              <span>
                <span class="block text-sm font-semibold text-slate-800 dark:text-white">Tampilkan kepada peserta</span>
                <span class="mt-0.5 block text-xs leading-5 text-slate-500 dark:text-slate-400">Menyimpan pilihan publikasi jadwal untuk digunakan pada halaman peserta.</span>
              </span>
            </label>
          </div>
        </div>
      </section>
    </div>

    <!-- Bilah simpan -->
    <div class="sticky bottom-4 z-20 mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 sm:flex-row sm:items-center sm:justify-between">
      <p class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400"><span id="dirty-dot" class="size-2 rounded-full bg-slate-300 transition-colors dark:bg-slate-600"></span><span id="dirty-text">Belum ada perubahan</span></p>
      <div class="flex flex-col-reverse gap-3 sm:flex-row">
        <a href="<?= $backUrl ?>" class="<?= $btnSecondary ?>">Batal</a>
        <button type="submit" class="<?= $btnPrimary ?>"><span class="icon-[ph--floppy-disk-bold] size-4"></span> Simpan konfigurasi</button>
      </div>
    </div>
  <?= form_close() ?>
</div>

<script>
(function () {
  'use strict';

  // Penanda perubahan belum disimpan
  var form = document.querySelector('form[method="post"]');
  var dot = document.getElementById('dirty-dot'), text = document.getElementById('dirty-text');
  if (form && dot && text) {
    var dirty = false;
    var mark = function () {
      if (dirty) return;
      dirty = true;
      // Kelas ditulis utuh (termasuk varian dark) agar terbaca Tailwind
      dot.classList.remove('bg-slate-300', 'dark:bg-slate-600');
      dot.classList.add('bg-amber-500', 'dark:bg-amber-400');
      text.textContent = 'Ada perubahan yang belum disimpan';
    };
    form.addEventListener('input', mark);
    form.addEventListener('change', mark);
    form.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  }
})();
</script>