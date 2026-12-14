<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$e = static function ($value) { return html_escape((string) $value); };

$baseUrl = site_url('admin/blog/kategori');
$isEdit  = !empty($edit);
$searching = ((string) $q !== '');

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   Ditulis utuh agar terbaca scanner Tailwind.
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$cardEdit  = 'rounded-2xl border border-sky-300 bg-white ring-2 ring-sky-300/30 dark:border-sky-400/40 dark:bg-slate-900 dark:ring-sky-400/20';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$inpPlain = 'w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$inpIcon  = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$lbl      = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';
$iconLead = 'pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400';

$aksi     = 'inline-flex size-7 items-center justify-center rounded-full border transition-colors ' . $focusRing;
$aksiEdit = 'border-amber-200 text-amber-700 hover:bg-amber-50 dark:border-amber-400/30 dark:text-amber-300 dark:hover:bg-amber-400/10';
$aksiHapus = 'border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-400/30 dark:text-rose-300 dark:hover:bg-rose-400/10';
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
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Kategori</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Kategori blog</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola kategori untuk mengelompokkan tulisan.</p>
    </div>
  </section>

  <div class="grid items-start gap-6 lg:grid-cols-[22rem_minmax(0,1fr)]">

    <!-- ===== FORM TAMBAH / UBAH ===== -->
    <section id="form-kategori" class="<?= $isEdit ? $cardEdit : $card; ?> scroll-mt-24 overflow-hidden lg:sticky lg:top-6">
      <div class="px-5 pt-5 sm:px-6 sm:pt-6">
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-start gap-3">
            <?php if ($isEdit): ?>
              <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-100 dark:bg-sky-400/10 dark:text-sky-300 dark:ring-sky-400/20"><span class="icon-[ph--pencil-simple-bold] size-5"></span></span>
            <?php else: ?>
              <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20"><span class="icon-[ph--plus-bold] size-5"></span></span>
            <?php endif; ?>
            <div>
              <h3 class="text-base font-semibold text-slate-900 dark:text-white"><?= $isEdit ? 'Ubah kategori' : 'Tambah kategori'; ?></h3>
              <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Slug dibuat otomatis dari nama jika dikosongkan.</p>
            </div>
          </div>
          <?php if ($isEdit): ?>
            <span class="inline-flex shrink-0 items-center rounded-full bg-sky-50 px-2.5 py-0.5 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20">Edit</span>
          <?php endif; ?>
        </div>
      </div>

      <?= form_open('admin/blog/kategori/simpan', ['class' => 'space-y-4 p-5 sm:p-6', 'autocomplete' => 'off']); ?>
        <input type="hidden" name="id" value="<?= $isEdit ? (int) $edit->id : 0; ?>">

        <div>
          <label for="nama" class="<?= $lbl; ?>">Nama kategori <span class="text-rose-500" aria-hidden="true">*</span></label>
          <input id="nama" name="nama" required maxlength="120" value="<?= $e($isEdit ? $edit->nama : ''); ?>" placeholder="Contoh: Kegiatan Pesantren" class="<?= $inpPlain; ?>">
        </div>

        <div>
          <label for="deskripsi" class="<?= $lbl; ?>">Deskripsi</label>
          <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Keterangan singkat kategori (opsional)" class="<?= $inpPlain; ?> resize-y"><?= $e($isEdit ? (string) $edit->deskripsi : ''); ?></textarea>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 dark:border-slate-800 sm:flex-row sm:justify-end">
          <?php if ($isEdit): ?>
            <a href="<?= $baseUrl; ?>" class="<?= $btnSecondary; ?>">Batal</a>
          <?php endif; ?>
          <button type="submit" class="<?= $btnPrimary; ?> flex-1 whitespace-nowrap sm:flex-none">
            <span class="icon-[ph--floppy-disk-bold] size-4"></span> <?= $isEdit ? 'Simpan perubahan' : 'Tambah kategori'; ?>
          </button>
        </div>
      <?= form_close(); ?>
    </section>

    <!-- ===== DAFTAR ===== -->
    <section class="<?= $card; ?> min-w-0 overflow-hidden">

      <div class="px-5 py-5 sm:px-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
          <div class="shrink-0">
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Daftar kategori</h3>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Nama dan slug harus unik.</p>
          </div>

          <?= form_open('admin/blog/kategori', ['method' => 'get', 'class' => 'flex flex-wrap items-center gap-2']); ?>
            <div class="relative min-w-[200px] flex-1 xl:w-64 xl:flex-none">
              <label for="q-kategori" class="sr-only">Cari kategori</label>
              <span class="icon-[ph--magnifying-glass-bold] <?= $iconLead; ?>" aria-hidden="true"></span>
              <input id="q-kategori" type="search" name="q" value="<?= $e($q); ?>" placeholder="Cari kategori" class="<?= $inpIcon; ?>">
            </div>

            <button type="submit" class="<?= $btnPrimary; ?>">Cari</button>

            <?php if ($searching): ?>
              <a href="<?= $baseUrl; ?>?_reset_filter=1" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40" title="Reset pencarian" aria-label="Reset pencarian">
                <span class="icon-[ph--x-bold] size-4"></span>
              </a>
            <?php endif; ?>
          <?= form_close(); ?>
        </div>
      </div>

      <?php if (empty($kategori)): ?>
        <div class="border-t border-slate-100 px-6 py-16 text-center dark:border-slate-800">
          <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
            <span class="icon-[ph--folders-bold] size-7"></span>
          </span>
          <?php if ($searching): ?>
            <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Tidak ada hasil</p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tidak ada kategori yang cocok dengan &ldquo;<?= $e($q); ?>&rdquo;.</p>
            <a href="<?= $baseUrl; ?>?_reset_filter=1" class="<?= $btnPrimary; ?> mt-5">
              <span class="icon-[ph--arrow-counter-clockwise-bold] size-4"></span> Reset pencarian
            </a>
          <?php else: ?>
            <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada kategori</p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tambahkan kategori pertama melalui formulir.</p>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
              <tr>
                <th scope="col" class="px-6 py-3">Kategori</th>
                <th scope="col" class="px-6 py-3">Slug</th>
                <th scope="col" class="px-6 py-3">Deskripsi</th>
                <th scope="col" class="px-6 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              <?php foreach ($kategori as $item):
                $sedangEdit = $isEdit && (int) $edit->id === (int) $item->id; ?>
                <tr class="group align-top transition-colors <?= $sedangEdit ? 'bg-sky-50/60 dark:bg-sky-400/5' : 'hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5'; ?>">
                  <td class="px-6 py-4">
                    <p class="font-semibold text-slate-900 dark:text-white"><?= $e($item->nama); ?></p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">ID <span class="tabular-nums">#<?= (int) $item->id; ?></span></p>
                  </td>
                  <td class="px-6 py-4">
                    <code class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20"><?= $e($item->slug); ?></code>
                  </td>
                  <td class="max-w-xs px-6 py-4 text-slate-600 dark:text-slate-300"><?= $item->deskripsi ? $e($item->deskripsi) : '<span class="text-slate-400 dark:text-slate-500">—</span>'; ?></td>
                  <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">

                      <!-- Edit: Amber -->
                      <a href="<?= site_url('admin/blog/kategori?edit=' . (int) $item->id); ?>#form-kategori"
                         title="Edit" aria-label="Edit kategori <?= $e($item->nama); ?>"
                         class="<?= $aksi . ' ' . $aksiEdit; ?>">
                        <span class="icon-[ph--pencil-simple-bold] size-4"></span>
                      </a>

                      <!-- Hapus: Rose -->
                      <button type="button"
                              data-delete-url="<?= site_url('admin/blog/kategori/hapus/' . (int) $item->id); ?>"
                              data-delete-name="<?= html_escape($item->nama); ?>"
                              data-delete-title="Hapus kategori blog?"
                              data-delete-message="Kategori ini akan dihapus. Tulisan terkait akan tetap tersimpan tanpa kategori."
                              title="Hapus"
                              aria-label="Hapus kategori <?= html_escape($item->nama); ?>"
                              class="<?= $aksi . ' ' . $aksiHapus; ?>">
                        <span class="icon-[ph--trash-bold] size-4"></span>
                      </button>

                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>
</div>

<script>
(function () {
    'use strict';
    var nama = document.getElementById('nama');
    var slug = document.getElementById('slug');
    if (!nama || !slug) return;

    // Slug otomatis dari nama, berhenti jika slug diubah manual.
    var manual = slug.value.trim() !== '';
    slug.addEventListener('input', function () { manual = this.value.trim() !== ''; });
    nama.addEventListener('input', function () {
        if (manual) return;
        slug.value = this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 150);
    });
})();
</script>
