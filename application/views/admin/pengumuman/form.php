<?php defined('BASEPATH') OR exit('No direct script access allowed');
$editing = !empty($row);
$val = function ($key, $default = '') use ($row) { return html_escape($row ? (string) ($row->$key ?? $default) : $default); };
$dt  = function ($v) { return $v ? date('Y-m-d\TH:i', strtotime($v)) : ''; };
$e   = function ($v) { return html_escape((string) ($v ?? '')); };
$backUrl = site_url('admin/pengumuman');
$statusOpts = ['draft' => 'Draft', 'terbit' => 'Terbit', 'arsip' => 'Arsip'];
$statusNow = $val('status', 'draft') ?: 'draft';
$audiensNow = $val('audiens', 'publik') ?: 'publik';

// Kelas ditulis utuh agar terbaca scanner Tailwind.
$statusBadge = [
    'draft' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400',
    ],
    'terbit' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400',
    ],
    'arsip' => [
        'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
        'bg-slate-400 dark:bg-slate-500',
    ],
];
$bNow = $statusBadge[$statusNow] ?? $statusBadge['draft'];

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$inp   = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:[color-scheme:dark]';
$sel   = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$caret = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
$lbl   = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';
$hint  = 'mt-1.5 block text-xs leading-5 text-slate-500 dark:text-slate-400';
$file  = 'block w-full cursor-pointer overflow-hidden rounded-full border border-slate-200 bg-white text-xs text-slate-600 transition-colors file:mr-3 file:cursor-pointer file:border-0 file:bg-emerald-800 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:border-emerald-800/40 hover:file:bg-emerald-900 focus:border-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:file:bg-emerald-500 dark:file:text-emerald-950 dark:hover:file:bg-emerald-400 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$chip  = 'mb-3 flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$h3    = 'text-base font-semibold text-slate-900 dark:text-white';
$desc  = 'mt-0.5 text-sm text-slate-500 dark:text-slate-400';
$sec   = 'grid gap-5 p-5 sm:p-6 xl:grid-cols-[14rem_minmax(0,1fr)] xl:gap-10';
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Manajemen Sistem</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <a href="<?= $backUrl; ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Pengumuman</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page"><?= $editing ? 'Edit' : 'Tambah'; ?></span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white"><?= $editing ? 'Ubah pengumuman' : 'Tambah pengumuman'; ?></h2>
      <p class="mt-1 max-w-2xl text-sm text-slate-500 dark:text-slate-400">Tentukan audiens agar pengumuman tampil hanya di kanal yang sesuai, lalu atur isi dan masa tayangnya. Kolom bertanda <span class="font-semibold text-rose-500">*</span> wajib diisi.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <?php if ($editing): ?>
        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $bNow[0]; ?>"><span class="size-1.5 rounded-full <?= $bNow[1]; ?>"></span>Status: <?= $e($statusOpts[$statusNow] ?? 'Draft'); ?></span>
      <?php else: ?>
        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10"><span class="size-1.5 rounded-full bg-slate-400 dark:bg-slate-500"></span>Belum disimpan</span>
      <?php endif; ?>
      <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">
        <span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke daftar
      </a>
    </div>
  </section>

  <?= form_open_multipart('admin/pengumuman/simpan', ['class' => 'min-w-0', 'autocomplete' => 'off']); ?>
    <input type="hidden" name="id" value="<?= $editing ? (int) $row->id : 0; ?>">

    <div class="<?= $card; ?> divide-y divide-slate-100 overflow-hidden dark:divide-slate-800">

      <!-- Informasi utama -->
      <section class="<?= $sec; ?>">
        <div>
          <span class="<?= $chip; ?>"><span class="icon-[ph--megaphone-bold] size-5"></span></span>
          <h3 class="<?= $h3; ?>">Informasi utama</h3>
          <p class="<?= $desc; ?>">Judul, nomor, status, dan isi pengumuman.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="sm:col-span-2">
            <label for="judul" class="<?= $lbl; ?>">Judul pengumuman <span class="text-rose-500" aria-hidden="true">*</span></label>
            <input id="judul" name="judul" required maxlength="220" value="<?= $val('judul'); ?>" class="<?= $inp; ?>">
          </div>
          <div>
            <label for="nomor_pengumuman" class="<?= $lbl; ?>">Nomor pengumuman</label>
            <input id="nomor_pengumuman" name="nomor_pengumuman" value="<?= $val('nomor_pengumuman'); ?>" placeholder="Contoh: 012/PSB/X/2026" class="<?= $inp; ?>">
          </div>
          <div>
            <label for="slug" class="<?= $lbl; ?>">Slug URL (opsional)</label>
            <div class="flex items-center rounded-full border border-slate-200 bg-white transition-colors hover:border-emerald-800/40 focus-within:border-emerald-800 focus-within:ring-2 focus-within:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-emerald-400/40 dark:focus-within:border-emerald-400 dark:focus-within:ring-emerald-400/20">
              <span class="select-none pl-3.5 text-sm text-slate-400 dark:text-slate-500">/</span>
              <input id="slug" name="slug" value="<?= $val('slug'); ?>" placeholder="dibuat-otomatis-dari-judul" class="min-w-0 flex-1 rounded-r-full border-0 bg-transparent py-2 pl-1.5 pr-3.5 text-sm font-medium text-slate-700 outline-none placeholder:font-normal placeholder:text-slate-400 focus:ring-0 dark:text-slate-200 dark:placeholder:text-slate-500">
            </div>
            <span class="<?= $hint; ?>">Slug akan dibuat unik otomatis.</span>
          </div>
          <div>
            <label for="tanggal_pengumuman" class="<?= $lbl; ?>">Tanggal pengumuman</label>
            <input type="date" id="tanggal_pengumuman" name="tanggal_pengumuman" value="<?= $val('tanggal_pengumuman', date('Y-m-d')); ?>" class="<?= $inp; ?>">
          </div>
          <div>
            <label for="status" class="<?= $lbl; ?>">Status publikasi</label>
            <div class="relative">
              <select id="status" name="status" class="<?= $sel; ?>">
                <?php foreach ($statusOpts as $k => $v): ?><option value="<?= $k; ?>" <?= $statusNow === $k ? 'selected' : ''; ?>><?= $v; ?></option><?php endforeach; ?>
              </select>
              <?= $caret; ?>
            </div>
          </div>
          <div class="sm:col-span-2">
            <label for="audiens" class="<?= $lbl; ?>">Ditujukan kepada <span class="text-rose-500" aria-hidden="true">*</span></label>
            <div class="relative">
              <select id="audiens" name="audiens" required class="<?= $sel; ?>">
                <option value="publik" <?= $audiensNow === 'publik' ? 'selected' : ''; ?>>Publik</option>
                <option value="pendaftar" <?= $audiensNow === 'pendaftar' ? 'selected' : ''; ?>>Pendaftar</option>
              </select>
              <?= $caret; ?>
            </div>
            <p id="audiens-hint" class="<?= $hint; ?>">Publik: tampil di beranda dan daftar pengumuman umum, dapat dibaca juga oleh santri yang login.</p>
          </div>
          <div class="sm:col-span-2">
            <div class="flex items-baseline justify-between">
              <label for="ringkasan" class="<?= $lbl; ?>">Ringkasan</label>
              <span id="ringkasan-count" class="mb-1.5 text-xs font-medium tabular-nums text-slate-400 dark:text-slate-500"></span>
            </div>
            <textarea id="ringkasan" name="ringkasan" rows="3" maxlength="1000" placeholder="Ringkasan singkat yang tampil pada daftar pengumuman" class="w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:[color-scheme:dark] resize-y leading-6"><?= $val('ringkasan'); ?></textarea>
          </div>
          <div class="sm:col-span-2">
            <label for="isi" class="<?= $lbl; ?>">Isi pengumuman</label>
            <textarea
                id="isi"
                name="isi"
                rows="10"
                placeholder="Tuliskan isi pengumuman secara lengkap..."
            ><?= $e($row->isi ?? ''); ?></textarea>

            <span class="<?= $hint; ?>">
                Gunakan toolbar untuk memformat teks, membuat daftar, tabel, tautan, dan menyusun isi pengumuman.
            </span>
          </div>
        </div>
      </section>

      <!-- Penayangan -->
      <section class="<?= $sec; ?>">
        <div>
          <span class="<?= $chip; ?>"><span class="icon-[ph--broadcast-bold] size-5"></span></span>
          <h3 class="<?= $h3; ?>">Penayangan</h3>
          <p class="<?= $desc; ?>">Atur periode tayang, prioritas, dan lampiran pengumuman.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="diterbitkan_pada" class="<?= $lbl; ?>">Mulai ditampilkan</label>
            <input type="datetime-local" id="diterbitkan_pada" name="diterbitkan_pada" value="<?= $dt($row->diterbitkan_pada ?? null); ?>" class="<?= $inp; ?>">
            <span class="<?= $hint; ?>">Jika kosong dan status Terbit, langsung ditampilkan.</span>
          </div>
          <div>
            <label for="berakhir_pada" class="<?= $lbl; ?>">Akhir penayangan (opsional)</label>
            <input type="datetime-local" id="berakhir_pada" name="berakhir_pada" value="<?= $dt($row->berakhir_pada ?? null); ?>" class="<?= $inp; ?>">
            <span class="<?= $hint; ?>">Kosongkan jika tidak memiliki batas akhir.</span>
          </div>

          <div>
            <label for="prioritas" class="<?= $lbl; ?>">Prioritas pengumuman</label>
            <input type="number" min="0" max="999" id="prioritas" name="prioritas" value="<?= $val('prioritas', '0'); ?>" class="<?= $inp; ?> tabular-nums">
            <span class="<?= $hint; ?>">Prioritas tinggi ditandai sebagai penting dan ditampilkan lebih dahulu.</span>
          </div>

          <div class="border-t border-slate-100 pt-4 dark:border-slate-800 sm:col-span-2">
            <label for="lampiran" class="<?= $lbl; ?>">Lampiran (opsional)</label>
            <?php if ($row && $row->file_path): ?>
              <div class="mb-3 flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-white/[0.03]">
                <span class="icon-[ph--paperclip-bold] size-4 shrink-0 text-slate-500 dark:text-slate-400"></span>
                <p class="min-w-0 flex-1 truncate text-sm font-medium text-slate-700 dark:text-slate-200"><?= $e($row->file_name ?: basename($row->file_path)); ?></p>
                <a href="<?= site_url('admin/pengumuman/lampiran/' . (int) $row->id); ?>" target="_blank" rel="noopener" class="shrink-0 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition-colors hover:bg-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:hover:bg-emerald-400/20">Lihat</a>
              </div>
            <?php endif; ?>
            <input type="file" id="lampiran" name="lampiran" accept=".pdf,.jpg,.jpeg,.png,.webp" class="<?= $file; ?>">
            <span class="<?= $hint; ?>">PDF atau gambar, maksimal 10 MB. Unggah file baru untuk mengganti lampiran.</span>
          </div>
        </div>
      </section>
    </div>

    <!-- Bilah simpan -->
    <div class="sticky bottom-4 z-20 mt-6 flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 sm:flex-row sm:items-center sm:justify-between">
      <p class="hidden items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400 sm:flex"><span class="icon-[ph--info-bold] size-4"></span> Pengumuman hanya tampil pada audiens yang dipilih dan jika statusnya Terbit.</p>
      <div class="flex flex-col-reverse gap-3 sm:flex-row">
        <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">Batal</a>
        <button type="submit" class="<?= $btnPrimary; ?>"><span class="icon-[ph--floppy-disk-bold] size-4"></span> Simpan pengumuman</button>
      </div>
    </div>
  <?= form_close(); ?>
</div>

<script>
(function () {
  'use strict';
  var $ = function (id) { return document.getElementById(id); };

  // Slug otomatis dari judul (berhenti jika slug diubah manual)
  var judul = $('judul'), slug = $('slug');
  if (judul && slug) {
    var manual = slug.value.trim() !== '';
    slug.addEventListener('input', function () { manual = this.value.trim() !== ''; });
    judul.addEventListener('input', function () {
      if (manual) return;
      slug.value = this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 200);
    });
  }

  // Penghitung karakter ringkasan
  var r = $('ringkasan'), c = $('ringkasan-count');
  if (r && c) {
    var upd = function () { c.textContent = r.value.length + ' / 1000'; };
    r.addEventListener('input', upd); upd();
  }

  // Akhir penayangan tidak boleh sebelum waktu mulai
  var mulai = $('diterbitkan_pada'), akhir = $('berakhir_pada');
  if (mulai && akhir) {
    var sync = function () { akhir.min = mulai.value || ''; };
    mulai.addEventListener('change', sync); sync();
  }

  // Audiens mengatur ketersediaan pengumuman pada area publik atau akun.
  var audiens = $('audiens');
  var audiensHint = $('audiens-hint');
  if (audiens) {
    var syncAudiens = function () {
      var untukPendaftar = audiens.value === 'pendaftar';
      if (audiensHint) audiensHint.textContent = untukPendaftar
        ? 'Pendaftar: hanya tampil di dashboard dan menu pengumuman setelah masuk ke akun.'
        : 'Publik: tampil di beranda dan daftar pengumuman umum, dapat dibaca juga oleh santri yang login.';
    };
    audiens.addEventListener('change', syncAudiens);
    syncAudiens();
  }
})();
</script>

<!-- TinyMCE: gunakan API key yang sama dengan halaman form artikel -->
<script src="https://cdn.tiny.cloud/1/m3gdokzo3yjfukkcr4sj918ei82qeprauwiftji746f7y6i8/tinymce/7/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

<script>
(function () {
    'use strict';

    if (!window.tinymce) return;

    tinymce.init({
        selector: '#isi',
        height: 600,

        menubar: 'edit view insert format tools table help',
        promotion: false,
        branding: false,

        plugins: [
            'lists',
            'link',
            'table',
            'code',
            'fullscreen',
            'autoresize',
            'wordcount',
            'searchreplace',
            'visualblocks',
            'charmap',
            'anchor',
            'preview'
        ],

        toolbar: [
            'undo redo | blocks fontfamily fontsize',
            '| bold italic underline strikethrough',
            '| forecolor backcolor',
            '| alignleft aligncenter alignright alignjustify',
            '| bullist numlist outdent indent',
            '| link table',
            '| blockquote hr',
            '| removeformat | preview fullscreen code'
        ].join(' '),

        toolbar_mode: 'sliding',

        content_style: `
            body {
                font-family: Arial, sans-serif;
                font-size: 16px;
                line-height: 1.75;
                padding: 12px;
            }

            table {
                border-collapse: collapse;
                width: 100%;
            }

            table td,
            table th {
                border: 1px solid #cbd5e1;
                padding: 8px;
            }

            img {
                max-width: 100%;
                height: auto;
            }
        `,

        setup: function (editor) {
            editor.on('change input undo redo', function () {
                editor.save();
            });
        }
    });

    // Pastikan konten TinyMCE tersinkron sebelum form dikirim.
    var form = document.querySelector('form');

    if (form) {
        form.addEventListener('submit', function () {
            tinymce.triggerSave();
        });
    }
})();
</script>
