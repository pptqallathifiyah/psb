<?php defined('BASEPATH') OR exit('No direct script access allowed');
$editing = !empty($row);
$val = function($key, $default = '') use ($row) { return $row && isset($row->$key) ? $row->$key : $default; };
$e = static function ($value) { return html_escape((string) $value); };

$backUrl = site_url('admin/blog/tulisan');
$statusNow = $val('status', 'draft') ?: 'draft';
$statusOpts = ['draft' => 'Draft', 'terjadwal' => 'Terjadwal', 'terbit' => 'Terbit', 'arsip' => 'Arsip'];
$selTags = isset($selected_tags) ? array_map('intval', (array) $selected_tags) : [];
$tglTerbit = $val('diterbitkan_pada') ? date('Y-m-d\TH:i', strtotime($val('diterbitkan_pada'))) : '';
$sampul = $val('gambar_sampul');

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   Ditulis utuh agar terbaca scanner Tailwind.
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$inp      = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$inpTitle = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm font-semibold tracking-tight text-slate-900 outline-none transition-colors placeholder:text-base placeholder:font-normal placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$sel      = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret    = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
$lbl      = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';
$hint     = 'mt-1.5 block text-xs leading-5 text-slate-500 dark:text-slate-400';
$file     = 'block w-full cursor-pointer rounded-full border border-slate-200 bg-white text-xs text-slate-600 transition-colors file:mr-3 file:cursor-pointer file:border-0 file:bg-emerald-800 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:border-emerald-800/40 hover:file:bg-emerald-900 focus:border-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:file:bg-emerald-500 dark:file:text-emerald-950 dark:hover:file:bg-emerald-400 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$iconBox  = 'flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$notice   = 'mt-2 block rounded-lg bg-amber-50 px-3 py-2 text-xs font-medium leading-5 text-amber-800 ring-1 ring-inset ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20';
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Manajemen Sistem</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span>Blog</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <a href="<?= $backUrl; ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Tulisan</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page"><?= $editing ? 'Edit' : 'Tambah'; ?></span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white"><?= $editing ? 'Ubah tulisan' : 'Tulis artikel baru'; ?></h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Susun artikel dengan editor visual. Kolom bertanda <span class="font-semibold text-rose-500">*</span> wajib diisi.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">
        <span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke daftar
      </a>
    </div>
  </section>

  <form method="post" enctype="multipart/form-data" action="<?= site_url('admin/blog/tulisan/simpan'); ?>" class="min-w-0" id="blog-form">
    <?php if ($this->config->item('csrf_protection')): ?>
      <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" id="csrf-token">
    <?php endif; ?>
    <input type="hidden" name="id" value="<?= $editing ? (int) $row->id : 0; ?>">

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">

      <!-- Kolom utama -->
      <div class="min-w-0 space-y-6">
        <section class="<?= $card; ?> overflow-hidden">
          <div class="space-y-4 p-5 sm:p-6">
            <div>
              <label for="judul" class="<?= $lbl; ?>">Judul artikel <span class="text-rose-500" aria-hidden="true">*</span></label>
              <input id="judul" name="judul" required maxlength="220" value="<?= $e($val('judul')); ?>" placeholder="Contoh: Kegiatan Santri Menyambut Tahun Ajaran Baru" class="<?= $inpTitle; ?>">
            </div>
            <div>
              <label for="slug" class="<?= $lbl; ?>">Slug URL</label>
              <div class="flex items-center rounded-full border border-slate-200 bg-white transition-colors hover:border-emerald-800/40 focus-within:border-emerald-800 focus-within:ring-2 focus-within:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-emerald-400/40 dark:focus-within:border-emerald-400 dark:focus-within:ring-emerald-400/20">
                <span class="select-none pl-3.5 text-sm text-slate-400 dark:text-slate-500">/blog/kategori/</span>
                <input id="slug" name="slug" maxlength="240" value="<?= $e($val('slug')); ?>" placeholder="judul-artikel" class="min-w-0 flex-1 rounded-r-lg border-0 bg-transparent py-2.5 pl-1.5 pr-3.5 text-sm font-medium text-slate-700 outline-none placeholder:font-normal placeholder:text-slate-400 focus:ring-0 dark:text-slate-200 dark:placeholder:text-slate-500">
              </div>
              <span class="<?= $hint; ?>">Dibuat otomatis dari judul, tetapi dapat diubah sendiri.</span>
            </div>
            <div>
              <div class="flex items-baseline justify-between">
                <label for="ringkasan" class="<?= $lbl; ?>">Ringkasan artikel</label>
                <span class="mb-1.5 text-xs font-medium tabular-nums text-slate-400 dark:text-slate-500" id="ringkasan-count"></span>
              </div>
              <textarea id="ringkasan" name="ringkasan" rows="3" placeholder="Ringkasan singkat yang ditampilkan pada daftar artikel..." class="w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 resize-y"><?= $e($val('ringkasan')); ?></textarea>
            </div>
          </div>
        </section>

        <section class="<?= $card; ?> overflow-hidden">
          <div class="flex items-start gap-3 border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20"><span class="icon-[ph--article-bold] size-5"></span></span>
            <div>
              <h3 class="text-base font-semibold text-slate-900 dark:text-white">Isi artikel</h3>
              <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Gunakan toolbar untuk memformat teks, menambah gambar, tautan, tabel, dan daftar.</p>
            </div>
          </div>
          <div class="p-3 sm:p-5">
            <textarea id="isi" name="isi"><?= $e($val('isi')); ?></textarea>
          </div>
        </section>
      </div>

      <!-- Sidebar -->
      <aside class="space-y-6">
        <section class="<?= $card; ?> overflow-hidden">
          <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
            <span class="<?= $iconBox; ?>"><span class="icon-[ph--paper-plane-tilt-bold] size-4"></span></span>
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Publikasi</h3>
          </div>
          <div class="space-y-4 p-5">
            <div>
              <label for="status" class="<?= $lbl; ?>">Status tulisan</label>
              <div class="relative">
                <select id="status" name="status" class="<?= $sel; ?>">
                  <?php foreach ($statusOpts as $v => $l): ?>
                    <option value="<?= $v; ?>" <?= $statusNow === $v ? 'selected' : ''; ?>><?= $l; ?></option>
                  <?php endforeach; ?>
                </select>
                <?= $caret; ?>
              </div>
            </div>
            <div>
              <label for="diterbitkan_pada" class="<?= $lbl; ?>">Tanggal &amp; waktu terbit <span id="tgl-wajib" class="<?= $statusNow === 'terjadwal' ? '' : 'hidden'; ?> text-rose-500">*</span></label>
              <input type="datetime-local" id="diterbitkan_pada" name="diterbitkan_pada" value="<?= $e($tglTerbit); ?>" <?= $statusNow === 'terjadwal' ? 'required' : ''; ?> class="<?= $inp; ?>">
              <span class="<?= $hint; ?>">Untuk status terjadwal, isi tanggal dan waktu mendatang.</span>
            </div>
            <label class="flex cursor-pointer items-start justify-between gap-4 rounded-lg border border-slate-200 bg-white p-3.5 transition-colors hover:border-emerald-800/40 has-[:checked]:border-amber-300 has-[:checked]:bg-amber-50 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-emerald-400/40 dark:has-[:checked]:border-amber-400/30 dark:has-[:checked]:bg-amber-500/10">
              <span>
                <span class="block text-sm font-semibold text-slate-900 dark:text-white">Tulisan unggulan</span>
                <span class="mt-0.5 block text-xs leading-5 text-slate-500 dark:text-slate-400">Tonjolkan di halaman blog.</span>
              </span>
              <span class="relative mt-0.5 inline-flex shrink-0">
                <input type="checkbox" name="unggulan" value="1" <?= $val('unggulan') ? 'checked' : ''; ?> class="peer sr-only">
                <span class="h-6 w-11 rounded-full bg-slate-300 transition-colors peer-checked:bg-amber-500 peer-focus-visible:ring-2 peer-focus-visible:ring-amber-500/40 dark:bg-slate-600 dark:peer-checked:bg-amber-400"></span>
                <span class="absolute left-0.5 top-0.5 size-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></span>
              </span>
            </label>
          </div>
        </section>

        <section class="<?= $card; ?> overflow-hidden">
          <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
            <span class="<?= $iconBox; ?>"><span class="icon-[ph--folders-bold] size-4"></span></span>
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Kategori &amp; tag</h3>
          </div>
          <div class="space-y-4 p-5">
            <div>
              <label for="kategori_id" class="<?= $lbl; ?>">Kategori</label>
              <div class="relative">
                <select id="kategori_id" name="kategori_id" class="<?= $sel; ?>">
                  <option value="">Tanpa kategori</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat->id; ?>" <?= (int) $val('kategori_id', 0) === (int) $cat->id ? 'selected' : ''; ?>><?= $e($cat->nama); ?></option>
                  <?php endforeach; ?>
                </select>
                <?= $caret; ?>
              </div>
              <?php if (empty($categories)): ?>
                <span class="<?= $notice; ?>">Belum ada kategori. Tambahkan lewat menu Blog &rarr; Kategori.</span>
              <?php endif; ?>
            </div>
            <fieldset>
              <legend class="<?= $lbl; ?>">Tag</legend>
              <?php if (empty($tags)): ?>
                <p class="rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium leading-5 text-slate-500 ring-1 ring-inset ring-slate-200 dark:bg-white/[0.03] dark:text-slate-400 dark:ring-slate-700">Belum ada tag. Tambahkan lewat menu Blog &rarr; Tag.</p>
              <?php else: ?>
                <div class="flex max-h-56 flex-wrap gap-2 overflow-y-auto">
                  <?php foreach ($tags as $tag): ?>
                    <label class="inline-flex cursor-pointer items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20 transition-colors hover:bg-slate-200/70 has-[:checked]:bg-emerald-50 has-[:checked]:text-emerald-800 has-[:checked]:ring-emerald-700/20 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-emerald-700/40 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10 dark:hover:bg-white/10 dark:has-[:checked]:bg-emerald-400/10 dark:has-[:checked]:text-emerald-300 dark:has-[:checked]:ring-emerald-400/20">
                      <input type="checkbox" name="tag_ids[]" value="<?= (int) $tag->id; ?>" <?= in_array((int) $tag->id, $selTags, true) ? 'checked' : ''; ?> class="sr-only">
                      <?= $e($tag->nama); ?>
                    </label>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </fieldset>
          </div>
        </section>

        <section class="<?= $card; ?> overflow-hidden">
          <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
            <span class="<?= $iconBox; ?>"><span class="icon-[ph--image-bold] size-4"></span></span>
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Gambar sampul</h3>
          </div>
          <div class="space-y-4 p-5">
            <div class="flex aspect-video items-center justify-center overflow-hidden rounded-lg border border-dashed border-slate-300 bg-slate-50 dark:border-slate-700 dark:bg-white/[0.03]">
              <img id="sampul-preview" src="<?= $sampul ? base_url($sampul) : ''; ?>" alt="Pratinjau gambar sampul" class="<?= $sampul ? '' : 'hidden'; ?> h-full w-full object-cover">
              <div id="sampul-empty" class="<?= $sampul ? 'hidden' : ''; ?> text-center text-slate-400 dark:text-slate-500">
                <span class="icon-[ph--image-square-bold] mx-auto size-8"></span>
                <p class="mt-1.5 text-xs font-medium">Belum ada sampul</p>
              </div>
            </div>
            <div>
              <input type="file" name="gambar_sampul" id="sampul-input" aria-label="Pilih gambar sampul" accept="image/jpeg,image/png,image/gif,image/webp" class="<?= $file; ?>">
              <span class="<?= $hint; ?>">JPG, PNG, GIF, atau WEBP. Maksimal 5 MB.</span>
            </div>
          </div>
        </section>
      </aside>
    </div>

    <!-- Bilah simpan -->
    <div class="sticky bottom-4 z-20 mt-6 flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 sm:flex-row sm:items-center sm:justify-between">
      <p class="hidden items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400 sm:flex">
        <span class="icon-[ph--info-bold] size-4"></span> Periksa status dan tanggal terbit sebelum menyimpan.
      </p>
      <div class="flex flex-col-reverse gap-3 sm:flex-row">
        <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">Batal</a>
        <button type="submit" class="<?= $btnPrimary; ?> whitespace-nowrap">
          <span class="icon-[ph--floppy-disk-bold] size-4"></span> <?= $editing ? 'Simpan perubahan' : 'Simpan tulisan'; ?>
        </button>
      </div>
    </div>
  </form>
</div>

<script src="https://cdn.tiny.cloud/1/m3gdokzo3yjfukkcr4sj918ei82qeprauwiftji746f7y6i8/tinymce/7/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
<script>
/* ===== UI: slug otomatis, penghitung, sampul, status terjadwal ===== */
(function () {
    'use strict';
    var $ = function (id) { return document.getElementById(id); };

    // Slug otomatis dari judul (berhenti jika slug diubah manual)
    var slugInput = $('slug'), titleInput = $('judul');
    var slugManuallyChanged = Boolean(slugInput.value);
    slugInput.addEventListener('input', function () { slugManuallyChanged = true; });
    titleInput.addEventListener('input', function () {
        if (slugManuallyChanged) return;
        slugInput.value = this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 220);
    });

    // Penghitung karakter ringkasan
    var ringkasan = $('ringkasan'), counter = $('ringkasan-count');
    if (ringkasan && counter) {
        var upd = function () { counter.textContent = ringkasan.value.length + ' karakter'; };
        ringkasan.addEventListener('input', upd); upd();
    }

    // Pratinjau langsung gambar sampul
    var input = $('sampul-input'), img = $('sampul-preview'), empty = $('sampul-empty');
    if (input && img) {
        input.addEventListener('change', function () {
            var f = this.files && this.files[0];
            if (!f || !f.type.startsWith('image/')) return;
            img.src = URL.createObjectURL(f);
            img.classList.remove('hidden');
            if (empty) empty.classList.add('hidden');
        });
    }

    // Status "terjadwal" mewajibkan tanggal terbit
    var status = $('status'), tgl = $('diterbitkan_pada'), star = $('tgl-wajib');
    if (status && tgl) {
        var sync = function () {
            var on = status.value === 'terjadwal';
            tgl.required = on;
            if (star) star.classList.toggle('hidden', !on);
        };
        status.addEventListener('change', sync); sync();
    }
})();
</script>
<script>
/* ===== Editor TinyMCE (konfigurasi asli dipertahankan) ===== */
(function () {
    'use strict';
    if (!window.tinymce) return;
    tinymce.init({
        selector: '#isi', height: 600, menubar: 'file edit view insert format tools table help', promotion: false, branding: false,
        plugins: 'lists link image table code fullscreen autoresize wordcount searchreplace visualblocks charmap anchor preview',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image table | blockquote hr | removeformat | preview fullscreen code',
        toolbar_mode: 'sliding',
        content_style: 'body { font-family: Arial, sans-serif; font-size: 16px; line-height: 1.75; padding: 12px; } img { max-width: 100%; height: auto; }',
        images_upload_url: '<?= site_url('admin/blog/tulisan/upload-gambar'); ?>', automatic_uploads: true, images_reuse_filename: false,
        images_upload_credentials: true,
        images_upload_handler: function (blobInfo, progress) {
            return new Promise(function (resolve, reject) {
                const xhr = new XMLHttpRequest(); xhr.withCredentials = true;
                xhr.open('POST', '<?= site_url('admin/blog/tulisan/upload-gambar'); ?>');
                xhr.upload.onprogress = function (e) { if (e.lengthComputable) progress(e.loaded / e.total * 100); };
                xhr.onload = function () {
                    if (xhr.status < 200 || xhr.status >= 300) { reject('Unggah gambar gagal: ' + xhr.status); return; }
                    let json;
                    try { json = JSON.parse(xhr.responseText); } catch (e) { reject('Respons server tidak valid.'); return; }
                    if (!json || typeof json.location !== 'string') {
                        reject(json && json.error && json.error.message ? json.error.message : 'Server tidak mengembalikan URL gambar.');
                        return;
                    }
                    resolve(json.location);
                };
                xhr.onerror = function () { reject('Tidak dapat terhubung ke server saat mengunggah gambar.'); };
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                const csrf = document.getElementById('csrf-token');
                if (csrf) formData.append(csrf.name, csrf.value);
                xhr.send(formData);
            });
        },
        setup: function (editor) { editor.on('change', function () { editor.save(); }); }
    });
})();
</script>