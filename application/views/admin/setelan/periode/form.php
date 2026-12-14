<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$p = $period;
$e = function($v){ return html_escape((string)($v ?? '')); };

$labels = ['belum_dibuka'=>'Belum dibuka','dibuka'=>'Dibuka','ditutup'=>'Ditutup'];
// Kelas ditulis utuh agar terbaca scanner Tailwind.
$badges = [
    'belum_dibuka' => [
        'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'bg-amber-500 dark:bg-amber-400',
    ],
    'dibuka' => [
        'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'bg-emerald-600 dark:bg-emerald-400',
    ],
    'ditutup' => [
        'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
        'bg-slate-400 dark:bg-slate-500',
    ],
];

$tahunSekarang = (int) date('Y');
$tahunTerpilih = $p->tahun_ajaran ?: ($tahunSekarang . '/' . ($tahunSekarang + 1));
$tahunOpsi = [];
for ($i = $tahunSekarang - 1; $i <= $tahunSekarang + 2; $i++) { $tahunOpsi[] = $i . '/' . ($i + 1); }
if (!in_array($tahunTerpilih, $tahunOpsi, true)) { $tahunOpsi[] = $tahunTerpilih; sort($tahunOpsi); }

$backUrl = site_url('admin/setelan/periode');
$b = $badges[$p->status] ?? $badges['belum_dibuka'];

/* =========================================================
   Token class (selaras dengan halaman Daftar periode)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-white/5 ' . $focusRing;

$inp  = 'w-full rounded-full border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:[color-scheme:dark]';
$lbl  = 'mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200';
$hint = 'mt-1.5 block text-xs leading-5 text-slate-500 dark:text-slate-400';
$chip = 'flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$h3   = 'mt-4 text-base font-semibold text-slate-900 dark:text-white';
$desc = 'mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400';
$sec  = 'grid gap-6 p-5 sm:p-6 xl:grid-cols-[15rem_minmax(0,1fr)]';
?>
<div class="space-y-6">

    <!-- ===== HEADER HALAMAN ===== -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div class="min-w-0">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
                <span>Manajemen Sistem</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span>Setelan</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <a href="<?= $backUrl; ?>" class="transition-colors hover:text-emerald-800 hover:underline dark:hover:text-emerald-400">Periode Pendaftaran</a>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span class="text-emerald-800 dark:text-emerald-400" aria-current="page"><?= $is_edit ? 'Edit' : 'Tambah'; ?></span>
            </nav>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white"><?= $is_edit ? 'Ubah periode' : 'Periode baru'; ?></h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                <?= $is_edit ? 'Perbarui data periode <span class="font-semibold text-slate-700 dark:text-slate-200">' . $e($p->nama_periode) . '</span>.' : 'Isi data periode pendaftaran.'; ?>
                Kolom bertanda <span class="text-rose-500">*</span> wajib diisi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
            <?php if ($is_edit): ?>
                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300"><span class="tabular-nums"><?= $e($p->tahun_ajaran); ?></span>&nbsp;&middot; Gel. <?= (int) $p->gelombang; ?></span>
                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0]; ?>">
                    <span class="size-1.5 rounded-full <?= $b[1]; ?>"></span><?= $e($labels[$p->status] ?? $p->status); ?>
                </span>
            <?php endif; ?>
            <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">
                <span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke daftar
            </a>
        </div>
    </section>

    <?= form_open('admin/setelan/periode/simpan', ['class' => 'min-w-0', 'id' => 'form-periode', 'autocomplete' => 'off']); ?>
        <input type="hidden" name="id" value="<?= $e($p->id); ?>">

        <div class="<?= $card; ?> divide-y divide-slate-100 overflow-hidden dark:divide-slate-800">

            <!-- Informasi periode -->
            <section class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--calendar-dots-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Informasi periode</h3>
                    <p class="<?= $desc; ?>">Nama, tahun ajaran, gelombang, dan status.</p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="nama_periode" class="<?= $lbl; ?>">Nama periode <span class="text-rose-500">*</span></label>
                        <input id="nama_periode" name="nama_periode" required maxlength="150" value="<?= $e($p->nama_periode); ?>" placeholder="Penerimaan Santri Baru 2027/2028" class="<?= $inp; ?>">
                    </div>
                    <div>
                        <label for="tahun_ajaran" class="<?= $lbl; ?>">Tahun ajaran <span class="text-rose-500">*</span></label>
                        <select id="tahun_ajaran" name="tahun_ajaran" required class="<?= $inp; ?>">
                            <?php foreach ($tahunOpsi as $tahun): ?>
                                <option value="<?= $e($tahun); ?>" <?= $tahunTerpilih === $tahun ? 'selected' : ''; ?>><?= $e($tahun); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="gelombang" class="<?= $lbl; ?>">Gelombang <span class="text-rose-500">*</span></label>
                        <select id="gelombang" name="gelombang" required class="<?= $inp; ?>">
                            <?php for ($g = 1; $g <= 4; $g++): ?>
                                <option value="<?= $g; ?>" <?= (int)$p->gelombang === $g ? 'selected' : ''; ?>>Gelombang <?= $g; ?></option>
                            <?php endfor; ?>
                        </select>
                        <span class="<?= $hint; ?>">Kombinasi tahun ajaran dan gelombang harus unik.</span>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="status" class="<?= $lbl; ?>">Status <span class="text-rose-500">*</span></label>
                        <select id="status" name="status" required class="<?= $inp; ?>">
                            <?php foreach ($labels as $v => $l): ?>
                                <option value="<?= $e($v); ?>" <?= $p->status === $v ? 'selected' : ''; ?>><?= $e($l); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="<?= $hint; ?>">Status &ldquo;Dibuka&rdquo; menandai periode pendaftaran yang sedang berjalan.</span>
                    </div>
                </div>
            </section>

            <!-- Jadwal -->
            <section class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--calendar-check-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Jadwal</h3>
                    <p class="<?= $desc; ?>">Rentang tanggal tiap tahap. Jadwal tes dan Google Forms diatur di modul Seleksi.</p>
                </div>
                <div class="space-y-6">
                    <?php
                    $groups = [
                        ['Pendaftaran', [['tanggal_mulai','Mulai',true],['tanggal_selesai','Selesai',true]]],
                        ['Seleksi administrasi', [['tanggal_mulai_seleksi_administrasi','Mulai',false],['tanggal_selesai_seleksi_administrasi','Selesai',false]]],
                        ['Daftar ulang', [['tanggal_mulai_daftar_ulang','Mulai',false],['tanggal_selesai_daftar_ulang','Selesai',false]]],
                    ];
                    foreach ($groups as $gi => $group): ?>
                        <fieldset class="<?= $gi > 0 ? 'border-t border-slate-100 pt-6 dark:border-slate-800' : ''; ?>">
                            <legend class="text-sm font-semibold text-slate-900 dark:text-white"><?= $group[0]; ?><?php if ($group[1][0][2]): ?> <span class="text-rose-500">*</span><?php endif; ?></legend>
                            <div class="mt-3 grid gap-5 sm:grid-cols-2">
                                <?php foreach ($group[1] as $f): ?>
                                    <div>
                                        <label for="<?= $f[0]; ?>" class="<?= $lbl; ?>"><?= $f[1]; ?></label>
                                        <input id="<?= $f[0]; ?>" type="date" name="<?= $f[0]; ?>" <?= $f[2] ? 'required' : ''; ?> value="<?= $e($p->{$f[0]}); ?>" class="<?= $inp; ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Biaya -->
            <section class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--money-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Biaya</h3>
                    <p class="<?= $desc; ?>">Isi 0 jika tidak ada biaya.</p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <?php foreach ([['biaya_pendaftaran','Biaya pendaftaran'],['biaya_daftar_ulang','Biaya daftar ulang']] as $f): ?>
                        <div>
                            <label for="<?= $f[0]; ?>" class="<?= $lbl; ?>"><?= $f[1]; ?> <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400 dark:text-slate-500" aria-hidden="true">Rp</span>
                                <input id="<?= $f[0]; ?>" type="number" min="0" step="1" required name="<?= $f[0]; ?>" value="<?= $e($p->{$f[0]}); ?>" class="<?= $inp; ?> pl-10 tabular-nums">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Informasi tambahan -->
            <section class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--note-pencil-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Informasi tambahan</h3>
                    <p class="<?= $desc; ?>">Catatan admin hanya terlihat di panel admin.</p>
                </div>
                <div class="space-y-5">
                    <div>
                        <label for="deskripsi" class="<?= $lbl; ?>">Deskripsi periode</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:[color-scheme:dark] resize-y leading-6"><?= $e($p->deskripsi); ?></textarea>
                    </div>
                    <div>
                        <label for="catatan_admin" class="<?= $lbl; ?>">Catatan admin</label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:[color-scheme:dark] resize-y leading-6"><?= $e($p->catatan_admin); ?></textarea>
                    </div>
                </div>
            </section>
        </div>

        <!-- Bilah simpan -->
        <div class="sticky bottom-4 z-20 mt-6 flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white/90 px-5 py-4 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 sm:flex-row sm:items-center sm:justify-between">
            <p class="hidden items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400 sm:flex">
                <span class="icon-[ph--info-bold] size-4"></span> Periksa kembali tanggal sebelum menyimpan.
            </p>
            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">Batal</a>
                <button type="submit" class="<?= $btnPrimary; ?>">
                    <span class="icon-[ph--floppy-disk-bold] size-4"></span> <?= $is_edit ? 'Simpan perubahan' : 'Simpan periode'; ?>
                </button>
            </div>
        </div>
    <?= form_close(); ?>
</div>

<script>
(function () {
    'use strict';
    var $ = function (id) { return document.getElementById(id); };

    // Tanggal selesai tidak boleh sebelum tanggal mulai (batas pada kalender).
    [
        ['tanggal_mulai', 'tanggal_selesai'],
        ['tanggal_mulai_seleksi_administrasi', 'tanggal_selesai_seleksi_administrasi'],
        ['tanggal_mulai_daftar_ulang', 'tanggal_selesai_daftar_ulang']
    ].forEach(function (pair) {
        var start = $(pair[0]), end = $(pair[1]);
        if (!start || !end) return;
        var sync = function () { end.min = start.value || ''; };
        start.addEventListener('change', sync);
        sync();
    });

    // Usulan nama periode selama kolom nama belum diisi sendiri.
    var nama = $('nama_periode'), tahun = $('tahun_ajaran'), gel = $('gelombang');
    if (nama && tahun && gel) {
        var touched = nama.value.trim() !== '';
        nama.addEventListener('input', function () { touched = true; });
        var suggest = function () {
            if (touched) return;
            nama.value = 'Penerimaan Santri Baru ' + tahun.value + ' Gelombang ' + gel.value;
        };
        tahun.addEventListener('change', suggest);
        gel.addEventListener('change', suggest);
    }
})();
</script>