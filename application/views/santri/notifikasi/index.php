<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman daftar notifikasi santri.
 * Kerangka halaman (hero, kartu, tombol) diselaraskan dengan dashboard santri.
 *
 * Variabel dari controller: $notifikasi (array), $jumlah_belum_dibaca (int)
 * Helper: psb_format_tanggal(), psb_ikon_notifikasi()
 */

$CI = &get_instance();

$daftar            = isset($notifikasi) && is_array($notifikasi) ? $notifikasi : [];
$jumlahBelumDibaca = (int) ($jumlah_belum_dibaca ?? 0);
$jumlahTotal       = count($daftar);
$jumlahSudahDibaca = max(0, $jumlahTotal - $jumlahBelumDibaca);

$namaBulanPendek = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$namaHari        = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$tanggalHariIni  = $namaHari[(int) date('w')] . ', ' . date('d') . ' ' . $namaBulanPendek[(int) date('n') - 1] . ' ' . date('Y');

/* Kelas bersama (sama dengan dashboard & formulir) */
$fokus       = 'focus:outline-none focus-visible:ring-4';
$btnUtama    = 'inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 active:scale-[0.99] ' . $fokus . ' focus-visible:ring-emerald-600/25 sm:w-auto';
$btnHero     = 'inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-50 active:scale-[0.99] ' . $fokus . ' focus-visible:ring-white/40 sm:w-auto';

/* Tipe notifikasi: [label, warna ikon saat belum dibaca] (sama dengan dropdown header) */
$tipeNotif = [
    'pendaftaran' => ['Pemberitahuan pendaftaran', 'bg-sky-50 text-sky-600'],
    'jadwal'      => ['Jadwal seleksi',            'bg-violet-50 text-violet-600'],
    'pengumuman'  => ['Pengumuman',                'bg-indigo-50 text-indigo-600'],
    'sukses'      => ['Berhasil',                  'bg-emerald-50 text-emerald-600'],
    'peringatan'  => ['Peringatan',                'bg-amber-50 text-amber-600'],
    'info'        => ['Informasi dari panitia',    'bg-slate-100 text-slate-600'],
];

$csrf = function () use ($CI) {
    if (!$CI->config->item('csrf_protection')) { return ''; }
    return '<input type="hidden" name="' . html_escape($CI->security->get_csrf_token_name())
        . '" value="' . html_escape($CI->security->get_csrf_hash()) . '">';
};

/* Kepala kartu (judul + deskripsi + ikon), sama dengan dashboard */
$kepala = function ($judul, $desc, $icon = null, $iconCls = '') {
    $ikon = $icon
        ? '<span class="flex size-10 shrink-0 items-center justify-center rounded-xl ' . $iconCls . '"><span class="icon-[' . $icon . '] text-xl"></span></span>'
        : '';
    return '<div class="flex items-start gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">' . $ikon
        . '<div class="min-w-0"><h2 class="text-base font-bold text-slate-900">' . $judul
        . '</h2><p class="mt-0.5 text-sm text-slate-500">' . $desc . '</p></div></div>';
};

/* Tombol tab filter: [kunci, label, jumlah] */
$tabFilter = [
    ['semua',  'Semua',         $jumlahTotal],
    ['belum',  'Belum dibaca',  $jumlahBelumDibaca],
    ['sudah',  'Sudah dibaca',  $jumlahSudahDibaca],
];
?>

<div class="space-y-5 sm:space-y-6">

    <!-- ===================================================================
         KEPALA HALAMAN (hero hijau, serasi dengan dashboard)
         =================================================================== -->
    <section class="relative overflow-hidden rounded-3xl bg-emerald-700 px-5 py-6 text-white shadow-sm sm:px-8 sm:py-8">
        <span class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-white/5" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-24 right-24 hidden size-64 rounded-full bg-white/5 sm:block" aria-hidden="true"></span>
        <span class="icon-[ph--bell] pointer-events-none absolute -bottom-8 -right-3 hidden text-[190px] text-white/10 sm:block" aria-hidden="true"></span>

        <div class="relative z-10 min-w-0">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-emerald-100/90">
                <a href="<?= site_url('santri/dashboard'); ?>" class="transition hover:text-white">Dashboard</a>
                <span class="icon-[ph--caret-right] text-xs" aria-hidden="true"></span>
                <span class="font-semibold text-white" aria-current="page">Notifikasi</span>
                <span class="hidden text-emerald-100/60 sm:inline" aria-hidden="true">•</span>
                <span class="hidden text-emerald-100/90 sm:inline"><?= html_escape($tanggalHariIni); ?></span>
            </nav>

            <h1 class="mt-3 break-words text-2xl font-extrabold tracking-tight sm:text-3xl">Notifikasi</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-emerald-50/90">
                Semua informasi dan pemberitahuan terkait pendaftaranmu.
            </p>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                    <span class="icon-[ph--bell-ringing] shrink-0 text-base" aria-hidden="true"></span>
                    <?= $jumlahBelumDibaca; ?> belum dibaca
                </span>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                    <span class="icon-[ph--tray] shrink-0 text-base" aria-hidden="true"></span>
                    <?= $jumlahTotal; ?> total
                </span>
            </div>

            <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                <?php if ($jumlahBelumDibaca > 0): ?>
                    <form method="post" action="<?= site_url('santri/notifikasi/baca_semua'); ?>" class="contents">
                        <?= $csrf(); ?>
                        <button type="submit" class="<?= $btnHero; ?>">
                            <span class="icon-[ph--checks-bold] text-lg" aria-hidden="true"></span>
                            Tandai semua dibaca
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?= site_url('santri/dashboard'); ?>" class="<?= $btnHero; ?>">
                        <span class="icon-[ph--arrow-left] text-base" aria-hidden="true"></span>
                        Kembali ke Dashboard
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if (!empty($daftar)): ?>

        <!-- ===================================================================
             RINGKASAN
             =================================================================== -->
        <section aria-label="Ringkasan notifikasi" class="grid grid-cols-1 divide-y divide-slate-100 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="flex items-center gap-3 px-4 py-4 sm:px-5">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                    <span class="icon-[ph--tray] text-2xl" aria-hidden="true"></span>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">Total notifikasi</p>
                    <p class="mt-0.5 text-lg font-bold text-slate-900"><?= $jumlahTotal; ?></p>
                </div>
            </div>

            <div class="flex items-center gap-3 px-4 py-4 sm:px-5">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <span class="icon-[ph--bell-ringing] text-2xl" aria-hidden="true"></span>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">Belum dibaca</p>
                    <p class="mt-0.5 text-lg font-bold text-slate-900"><?= $jumlahBelumDibaca; ?></p>
                </div>
            </div>

            <div class="flex items-center gap-3 px-4 py-4 sm:px-5">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <span class="icon-[ph--envelope-open] text-2xl" aria-hidden="true"></span>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">Sudah dibaca</p>
                    <p class="mt-0.5 text-lg font-bold text-slate-900"><?= $jumlahSudahDibaca; ?></p>
                </div>
            </div>
        </section>

    <?php endif; ?>

    <!-- ===================================================================
         DAFTAR NOTIFIKASI
         =================================================================== -->
    <section aria-label="Daftar notifikasi" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <?= $kepala(
            'Daftar Notifikasi',
            'Pemberitahuan terbaru dari panitia dan sistem pendaftaran.',
            'ph--bell',
            'bg-sky-50 text-sky-600'
        ); ?>

        <?php if (empty($daftar)): ?>

            <!-- Kosong -->
            <div class="flex flex-col items-center px-5 py-12 text-center sm:px-6">
                <span class="flex size-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <span class="icon-[ph--bell-slash] text-3xl" aria-hidden="true"></span>
                </span>
                <p class="mt-3 text-sm font-semibold text-slate-800">Belum ada notifikasi</p>
                <p class="mt-1 max-w-sm text-sm text-slate-500">
                    Pemberitahuan pendaftaran dan informasi penting akan muncul di halaman ini.
                </p>
                <a href="<?= site_url('santri/dashboard'); ?>" class="<?= $btnUtama; ?> mt-5">
                    <span class="icon-[ph--arrow-left] text-lg" aria-hidden="true"></span>
                    Kembali ke dashboard
                </a>
            </div>

        <?php else: ?>

            <!-- Filter -->
            <div class="flex items-center gap-2 overflow-x-auto border-b border-slate-100 px-4 py-3 sm:px-6" role="tablist" aria-label="Filter notifikasi">
                <?php foreach ($tabFilter as $i => [$kunci, $labelTab, $jumlahTab]): ?>
                    <button
                        type="button"
                        role="tab"
                        data-filter="<?= $kunci; ?>"
                        aria-selected="<?= $i === 0 ? 'true' : 'false'; ?>"
                        class="group inline-flex min-h-10 shrink-0 cursor-pointer items-center gap-2 rounded-full px-3.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/20 aria-selected:bg-emerald-700 aria-selected:text-white aria-selected:hover:bg-emerald-700"
                    >
                        <?= $labelTab; ?>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600 group-aria-selected:bg-white/20 group-aria-selected:text-white"><?= $jumlahTab; ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Daftar -->
            <ul id="daftarNotifikasi" class="divide-y divide-slate-100">
                <?php foreach ($daftar as $item): ?>
                    <?php
                        $sudahDibaca = !empty($item->dibaca_pada);
                        $tipe        = (string) ($item->tipe ?? '');
                        $judul       = trim((string) ($item->judul ?? ''));
                        $judul       = $judul !== '' ? $judul : 'Notifikasi';
                        $ringkasan = trim(preg_replace(
                            '/\s+/',
                            ' ',
                            html_entity_decode(
                                strip_tags((string) ($item->pesan ?? '')),
                                ENT_QUOTES | ENT_HTML5,
                                'UTF-8'
                            )
                        ));
                        $waktu = psb_format_tanggal($item->created_at ?? null);
                        $ikon  = psb_ikon_notifikasi($tipe);
                        [$label, $warnaTipe] = $tipeNotif[$tipe] ?? $tipeNotif['info'];
                    ?>

                    <li data-status="<?= $sudahDibaca ? 'sudah' : 'belum'; ?>">
                        <a
                            href="<?= site_url('santri/notifikasi/lihat/' . (int) $item->id); ?>"
                            class="group flex gap-3 px-4 py-4 transition hover:bg-slate-50 focus:outline-none focus-visible:bg-slate-50 focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-600/30 sm:px-6 <?= $sudahDibaca ? 'bg-white' : 'bg-emerald-50/40'; ?>"
                        >
                            <!-- Ikon -->
                            <span class="relative flex size-11 shrink-0 items-center justify-center rounded-xl <?= $sudahDibaca ? 'bg-slate-100 text-slate-500' : $warnaTipe; ?>">
                                <span class="<?= $ikon; ?> text-2xl" aria-hidden="true"></span>

                                <?php if (!$sudahDibaca): ?>
                                    <span class="absolute -right-1 -top-1 size-3 rounded-full border-2 border-white bg-emerald-600" aria-hidden="true"></span>
                                <?php endif; ?>
                            </span>

                            <!-- Isi -->
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                    <h3 class="text-sm <?= $sudahDibaca ? 'font-semibold text-slate-700' : 'font-bold text-slate-900'; ?>">
                                        <?= html_escape($judul); ?>
                                    </h3>

                                    <span class="inline-flex shrink-0 items-center gap-1.5 text-xs text-slate-400">
                                        <span class="icon-[ph--calendar-blank] text-base" aria-hidden="true"></span>
                                        <?= html_escape($waktu); ?>
                                    </span>
                                </div>

                                <?php if ($ringkasan !== ''): ?>
                                    <p class="mt-1 line-clamp-2 text-sm leading-6 text-slate-500"><?= html_escape($ringkasan); ?></p>
                                <?php endif; ?>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-x-3 gap-y-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset <?= $sudahDibaca ? 'bg-slate-100 text-slate-600 ring-slate-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200'; ?>">
                                            <span class="<?= $sudahDibaca ? 'icon-[ph--envelope-open]' : 'icon-[ph--envelope]'; ?> text-sm" aria-hidden="true"></span>
                                            <?= $sudahDibaca ? 'Sudah dibaca' : 'Belum dibaca'; ?>
                                        </span>

                                        <span class="text-xs text-slate-500"><?= html_escape($label); ?></span>
                                    </div>

                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 transition group-hover:gap-2 group-hover:text-emerald-900">
                                        Lihat detail
                                        <span class="icon-[ph--arrow-right] text-base" aria-hidden="true"></span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- Kosong setelah difilter -->
            <div id="filterKosong" class="hidden flex-col items-center px-5 py-12 text-center sm:px-6">
                <span class="flex size-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <span class="icon-[ph--envelope-open] text-3xl" aria-hidden="true"></span>
                </span>
                <p class="mt-3 text-sm font-semibold text-slate-800">Tidak ada notifikasi di kategori ini</p>
                <p class="mt-1 max-w-sm text-sm text-slate-500">Pilih kategori lain untuk melihat notifikasi lainnya.</p>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/50 px-4 py-3 sm:px-6">
                <p class="text-xs text-slate-500">
                    Menampilkan <?= $jumlahTotal; ?> notifikasi
                </p>

                <a href="<?= site_url('santri/dashboard'); ?>" class="inline-flex min-h-10 items-center gap-1.5 text-sm font-semibold text-emerald-700 transition hover:text-emerald-900">
                    <span class="icon-[ph--arrow-left] text-base" aria-hidden="true"></span>
                    Dashboard
                </a>
            </div>

        <?php endif; ?>

    </section>

</div>

<?php if (!empty($daftar)): ?>
<script>
(function () {
    'use strict';

    var tabs   = document.querySelectorAll('[data-filter]');
    var items  = document.querySelectorAll('#daftarNotifikasi > li');
    var daftar = document.getElementById('daftarNotifikasi');
    var kosong = document.getElementById('filterKosong');

    function terapkan(kunci) {
        var tampil = 0;

        items.forEach(function (li) {
            var cocok = kunci === 'semua' || li.dataset.status === kunci;
            li.classList.toggle('hidden', !cocok);
            if (cocok) tampil++;
        });

        tabs.forEach(function (t) {
            t.setAttribute('aria-selected', t.dataset.filter === kunci ? 'true' : 'false');
        });

        daftar.classList.toggle('hidden', tampil === 0);
        kosong.classList.toggle('hidden', tampil !== 0);
        kosong.classList.toggle('flex', tampil === 0);
    }

    tabs.forEach(function (t) {
        t.addEventListener('click', function () { terapkan(t.dataset.filter); });
    });
})();
</script>
<?php endif; ?>