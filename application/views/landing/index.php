<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$periode = $periode ?? null;
$badge = [
    'dibuka' => ['Pendaftaran sedang dibuka', 'bg-emerald-400'],
    'segera' => ['Pendaftaran segera dibuka', 'bg-amber-400'],
    'tutup' => ['Informasi periode pendaftaran', 'bg-stone-400'],
][$status_periode ?? 'tutup'];
$judul = $site['hero_judul'] ?: 'Penerimaan Santri Baru' . ($periode ? ' Tahun Ajaran ' . $periode->tahun_ajaran : '');
$subjudul = $site['hero_subjudul'] ?: 'Informasi resmi pendaftaran santri baru, tahapan seleksi, hingga daftar ulang dalam satu portal.';
$alur_ringkas = [
    ['icon-[ph--user-plus]', 'Buat akun'],
    ['icon-[ph--file-text]', 'Lengkapi formulir'],
    ['icon-[ph--list-checks]', 'Seleksi administrasi'],
    ['icon-[ph--exam]', 'Tes seleksi'],
    ['icon-[ph--flag-checkered]', 'Daftar ulang'],
];
$ringkasan = $ringkasan_persebaran ?? ['jumlah' => 0, 'diterima' => 0, 'provinsi' => [], 'kabupaten_kota' => []];
$jumlahPendaftar = (int) ($ringkasan['jumlah'] ?? 0);
$jumlahDiterima = (int) ($ringkasan['diterima'] ?? 0);
$rasioDiterima = '—';
$persenDiterima = 0;
if ($jumlahPendaftar > 0) {
    $a = max(0, $jumlahDiterima);
    $b = $jumlahPendaftar;
    $x = $a;
    $y = $b;
    while ($y !== 0) { $sisa = $x % $y; $x = $y; $y = $sisa; }
    $pembagi = max(1, $x);
    $rasioDiterima = (int) ($a / $pembagi) . ' : ' . (int) ($b / $pembagi);
    $persenDiterima = round(($a / $b) * 100, 1);
}
$maksProvinsi = !empty($ringkasan['provinsi']) ? max(array_map(function ($r) { return (int) $r->jumlah; }, $ringkasan['provinsi'])) : 0;
$maksKabupaten = !empty($ringkasan['kabupaten_kota']) ? max(array_map(function ($r) { return (int) $r->jumlah; }, $ringkasan['kabupaten_kota'])) : 0;
$dataGrafikProvinsi = array_map(function ($r) {
    return ['nama' => (string) $r->nama_wilayah, 'jumlah' => (int) $r->jumlah];
}, $ringkasan['provinsi'] ?? []);
$dataGrafikKabupaten = array_map(function ($r) {
    return ['nama' => (string) $r->nama_wilayah, 'jumlah' => (int) $r->jumlah];
}, $ringkasan['kabupaten_kota'] ?? []);
?>
<section class="pola relative overflow-hidden bg-emerald-950 text-white">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-7">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-emerald-50">
                <span class="h-2 w-2 rounded-full <?= $badge[1]; ?>"></span><?= html_escape($badge[0]); ?>
            </span>
            <h1 class="mt-6 max-w-3xl font-serif text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl"><?= html_escape($judul); ?></h1>
            <p class="mt-5 max-w-2xl text-base leading-8 text-emerald-100 sm:text-lg"><?= html_escape($subjudul); ?></p>
            <div class="mt-8 flex flex-wrap gap-3">
                <?php if (($status_periode ?? 'tutup') === 'dibuka'): ?>
                    <a href="<?= html_escape($url['daftar']); ?>" class="inline-flex items-center gap-2 rounded-md bg-amber-500 px-6 py-3.5 font-bold text-emerald-950 transition hover:bg-amber-400">Daftar sekarang <span class="icon-[ph--arrow-right]"></span></a>
                <?php else: ?>
                    <a href="<?= html_escape($url['login']); ?>" class="inline-flex items-center gap-2 rounded-md bg-amber-500 px-6 py-3.5 font-bold text-emerald-950 transition hover:bg-amber-400">Masuk portal santri <span class="icon-[ph--sign-in]"></span></a>
                <?php endif; ?>
                <a href="<?= site_url('alur'); ?>" class="inline-flex items-center gap-2 rounded-md border border-white/30 px-6 py-3.5 font-semibold text-white transition hover:bg-white/10">Pelajari alur <span class="icon-[ph--arrow-up-right]"></span></a>
            </div>
        </div>
        <aside class="rounded-lg border-t-4 border-amber-500 bg-white p-6 text-stone-800 shadow-2xl sm:p-8 lg:col-span-5">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-amber-700">Periode pendaftaran</p>
            <?php if ($periode): ?>
                <h2 class="mt-3 font-serif text-2xl font-bold text-emerald-950"><?= html_escape($periode->nama_periode); ?></h2>
                <p class="mt-1 text-sm text-stone-600">Tahun ajaran <?= html_escape($periode->tahun_ajaran); ?> · Gelombang <?= (int) $periode->gelombang; ?></p>
                <div class="mt-5 rounded-md bg-stone-50 p-4">
                    <p class="text-sm font-semibold text-emerald-900"><?= ($status_periode ?? '') === 'dibuka' ? 'Pendaftaran dibuka' : ((($status_periode ?? '') === 'segera') ? 'Pendaftaran belum dibuka' : 'Pendaftaran ditutup'); ?></p>
                    <p class="mt-1 text-sm text-stone-600"><?= tgl_indo($periode->tanggal_mulai); ?> – <?= tgl_indo($periode->tanggal_selesai); ?></p>
                </div>
                <a href="<?= site_url('jadwal'); ?>" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-emerald-800 hover:text-emerald-950">Lihat jadwal lengkap <span class="icon-[ph--arrow-right]"></span></a>
            <?php else: ?>
                <h2 class="mt-3 font-serif text-2xl font-bold text-emerald-950">Belum ada periode publik</h2>
                <p class="mt-2 text-sm leading-6 text-stone-600">Informasi periode dan jadwal akan ditampilkan setelah diumumkan panitia.</p>
                <a href="<?= site_url('jadwal'); ?>" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-emerald-800">Cek informasi jadwal <span class="icon-[ph--arrow-right]"></span></a>
            <?php endif; ?>
        </aside>
    </div>
</section>

<section class="bg-white py-14 sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div><p class="text-xs font-bold uppercase tracking-[.18em] text-amber-700">Langkah pendaftaran</p><h2 class="mt-2 font-serif text-2xl font-bold text-emerald-950 sm:text-3xl">Dari akun hingga daftar ulang</h2></div>
            <a href="<?= site_url('alur'); ?>" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-800">Lihat panduan lengkap <span class="icon-[ph--arrow-right]"></span></a>
        </div>
        <ol class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <?php foreach ($alur_ringkas as $i => $langkah): ?>
                <li class="flex items-center gap-3 rounded-lg border border-stone-200 bg-stone-50 p-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-xl text-amber-300"><span class="<?= $langkah[0]; ?>"></span></span>
                    <span><span class="block text-xs font-semibold text-stone-400">0<?= $i + 1; ?></span><span class="mt-0.5 block text-sm font-bold text-emerald-950"><?= html_escape($langkah[1]); ?></span></span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>


<section class="py-14 sm:py-16">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <article class="rounded-lg border border-stone-200 bg-white p-6 sm:p-8">
            <span class="flex h-12 w-12 items-center justify-center rounded-md bg-emerald-50 text-2xl text-emerald-800"><span class="icon-[ph--files]"></span></span>
            <h2 class="mt-4 font-serif text-2xl font-bold text-emerald-950">Siapkan dokumen lebih awal</h2>
            <p class="mt-2 text-sm leading-7 text-stone-600">Formulir meminta data calon santri, orang tua atau wali, sekolah asal, serta dokumen pendukung. Beberapa dokumen mengikuti kondisi keluarga.</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <?php foreach (array_slice($berkas_pendaftaran ?? [], 0, 4) as $berkas): ?>
                    <span class="rounded-full bg-stone-100 px-3 py-1.5 text-xs font-medium text-stone-700"><?= html_escape($berkas->nama_berkas); ?></span>
                <?php endforeach; ?>
            </div>
            <a href="<?= site_url('persyaratan'); ?>" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-emerald-800">Semua persyaratan <span class="icon-[ph--arrow-right]"></span></a>
        </article>
        <article class="rounded-lg bg-emerald-900 p-6 text-white sm:p-8">
            <span class="flex h-12 w-12 items-center justify-center rounded-md bg-white/10 text-2xl text-amber-300"><span class="icon-[ph--magnifying-glass]"></span></span>
            <h2 class="mt-4 font-serif text-2xl font-bold">Sudah mendaftar?</h2>
            <p class="mt-2 text-sm leading-7 text-emerald-100">Cari ringkasan status pendaftaran menggunakan nomor pendaftaran. Keputusan dan pemberitahuan lengkap juga tersedia di akun santri.</p>
            <a href="<?= site_url('cek-status'); ?>" class="mt-6 inline-flex items-center gap-2 rounded-md bg-amber-500 px-5 py-3 text-sm font-bold text-emerald-950 transition hover:bg-amber-400">Cek status pendaftaran <span class="icon-[ph--arrow-right]"></span></a>
        </article>
    </div>
</section>

<section class="bg-white py-14 sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-[.18em] text-amber-700">Informasi terbaru</p><h2 class="mt-2 font-serif text-2xl font-bold text-emerald-950 sm:text-3xl">Pengumuman panitia</h2></div><a href="<?= site_url('pengumuman'); ?>" class="shrink-0 text-sm font-bold text-emerald-800">Semua pengumuman <span class="icon-[ph--arrow-right]"></span></a></div>
        <?php if (!empty($daftar_pengumuman)): ?>
            <div class="mt-6 divide-y divide-stone-100 overflow-hidden rounded-lg border border-stone-200 bg-white">
                <?php foreach ($daftar_pengumuman as $item): ?>
                    <a href="<?= site_url('pengumuman/' . rawurlencode($item->slug)); ?>" class="flex items-center justify-between gap-4 p-4 transition hover:bg-emerald-50 sm:px-5"><span class="min-w-0"><span class="block truncate font-semibold text-emerald-950"><?= html_escape($item->judul); ?></span><span class="mt-1 block text-xs text-stone-500"><?= tgl_indo($item->tanggal_pengumuman); ?></span></span><span class="icon-[ph--arrow-up-right] shrink-0 text-lg text-emerald-700"></span></a>
                <?php endforeach; ?>
            </div>
        <?php else: ?><p class="mt-6 rounded-lg border border-dashed border-stone-300 p-8 text-center text-sm text-stone-500">Belum ada pengumuman publik.</p><?php endif; ?>
    </div>
</section>

<section class="py-14 sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-[.18em] text-amber-700">Cerita dan kabar</p><h2 class="mt-2 font-serif text-2xl font-bold text-emerald-950 sm:text-3xl">Tulisan terbaru</h2></div><a href="<?= site_url('blog'); ?>" class="shrink-0 text-sm font-bold text-emerald-800">Jelajahi blog <span class="icon-[ph--arrow-right]"></span></a></div>
        <?php if (!empty($daftar_blog)): ?>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($daftar_blog as $item): $cover = url_media($item->gambar_sampul); $tanggal = $item->diterbitkan_pada ?: $item->created_at; ?>
                    <a href="<?= site_url('blog/' . rawurlencode($item->kategori_slug) . '/' . rawurlencode($item->slug)); ?>" class="group overflow-hidden rounded-lg border border-stone-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="aspect-[16/9] bg-emerald-50"><?php if ($cover): ?><img src="<?= html_escape($cover); ?>" alt="" loading="lazy" class="h-full w-full object-cover"><?php else: ?><div class="flex h-full items-center justify-center text-4xl text-emerald-200"><span class="icon-[ph--image]"></span></div><?php endif; ?></div>
                        <div class="p-5"><?php if ($item->kategori_nama): ?><span class="text-xs font-bold uppercase tracking-wider text-amber-700"><?= html_escape($item->kategori_nama); ?></span><?php endif; ?><h3 class="mt-2 font-serif text-lg font-bold text-emerald-950 group-hover:text-emerald-700"><?= html_escape($item->judul); ?></h3><p class="mt-2 text-xs text-stone-500"><?= tgl_indo($tanggal, true); ?></p></div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?><p class="mt-6 rounded-lg border border-dashed border-stone-300 p-8 text-center text-sm text-stone-500">Belum ada tulisan yang diterbitkan.</p><?php endif; ?>
    </div>
</section>

<section class="bg-emerald-950 py-14 text-white sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-amber-400">Data pendaftar</p>
            <h2 class="mt-2 font-serif text-2xl font-bold sm:text-3xl">Persebaran pendaftar</h2>
            <p class="mt-2 text-sm leading-6 text-emerald-100">Ringkasan seluruh formulir yang sudah dikirim dari semua periode pendaftaran.</p>
        </div>

        <div class="mt-7 grid gap-4 sm:grid-cols-3">
            <article class="rounded-xl border border-white/10 bg-white/[.06] p-5">
                <p class="text-sm text-emerald-100">Total pendaftar</p>
                <p class="mt-2 font-serif text-3xl font-bold tabular-nums"><?= number_format($jumlahPendaftar, 0, ',', '.'); ?></p>
                <p class="mt-1 text-xs text-emerald-200/70">Formulir terkirim</p>
            </article>
            <article class="rounded-xl border border-white/10 bg-white/[.06] p-5">
                <p class="text-sm text-emerald-100">Diterima</p>
                <p class="mt-2 font-serif text-3xl font-bold tabular-nums text-amber-300"><?= number_format($jumlahDiterima, 0, ',', '.'); ?></p>
                <p class="mt-1 text-xs text-emerald-200/70">Keputusan akhir diterima</p>
            </article>
            <article class="rounded-xl border border-amber-400/30 bg-amber-400/10 p-5">
                <p class="text-sm text-amber-100">Rasio diterima : total pendaftar</p>
                <p class="mt-2 font-serif text-3xl font-bold tabular-nums text-amber-300"><?= html_escape($rasioDiterima); ?></p>
                <?php if ($jumlahPendaftar > 0): ?><p class="mt-1 text-xs text-amber-100/80"><?= number_format($persenDiterima, 1, ',', '.'); ?>% · <?= number_format($jumlahDiterima, 0, ',', '.'); ?> dari <?= number_format($jumlahPendaftar, 0, ',', '.'); ?> pendaftar</p><?php else: ?><p class="mt-1 text-xs text-amber-100/80">Belum ada data pendaftar terkirim</p><?php endif; ?>
            </article>
        </div>

        <div class="mt-5 grid gap-5 lg:grid-cols-2">
            <?php foreach ([['provinsi', 'Provinsi', $ringkasan['provinsi'] ?? [], 'text-amber-300'], ['kabupaten', 'Kabupaten/kota', $ringkasan['kabupaten_kota'] ?? [], 'text-emerald-300']] as $kelompok): ?>
                <article class="rounded-xl border border-white/10 bg-white/[.06] p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-serif text-lg font-bold text-white">Pendaftar berdasarkan <?= html_escape($kelompok[1]); ?></h3>
                        <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold <?= $kelompok[3]; ?>">Top <?= count($kelompok[2]); ?></span>
                    </div>
                    <?php if (!empty($kelompok[2])): ?>
                        <div class="relative mt-5 h-72 sm:h-80"><canvas id="grafik-sebaran-<?= $kelompok[0]; ?>" role="img" aria-label="Grafik jumlah pendaftar berdasarkan <?= html_escape(strtolower($kelompok[1])); ?>"></canvas></div>
                    <?php else: ?>
                        <p class="mt-5 rounded-lg border border-dashed border-white/15 px-4 py-6 text-center text-sm text-emerald-100/70">Data wilayah belum tersedia.</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="mt-4 text-xs leading-5 text-emerald-200/60">Grafik merangkum provinsi dan kabupaten/kota dengan jumlah pendaftar terbanyak.</p>
    </div>
</section>

<?php if (!empty($dataGrafikProvinsi) || !empty($dataGrafikKabupaten)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';
    if (typeof Chart === 'undefined') return;

    const charts = [
        {
            id: 'grafik-sebaran-provinsi',
            rows: <?= json_encode($dataGrafikProvinsi, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
            color: '#fbbf24'
        },
        {
            id: 'grafik-sebaran-kabupaten',
            rows: <?= json_encode($dataGrafikKabupaten, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
            color: '#6ee7b7'
        }
    ];

    charts.forEach(function (item) {
        const canvas = document.getElementById(item.id);
        if (!canvas || !item.rows.length) return;
        const labels = item.rows.map(function (row) { return row.nama; });
        const values = item.rows.map(function (row) { return row.jumlah; });

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: item.color,
                    hoverBackgroundColor: '#f59e0b',
                    borderRadius: 7,
                    borderSkipped: false,
                    barThickness: 17,
                    maxBarThickness: 22
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 650, easing: 'easeOutQuart' },
                layout: { padding: { right: 12 } },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        displayColors: false,
                        backgroundColor: '#022c22',
                        titleColor: '#fef3c7',
                        bodyColor: '#ffffff',
                        padding: 12,
                        callbacks: {
                            label: function (context) {
                                return new Intl.NumberFormat('id-ID').format(context.parsed.x) + ' pendaftar';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: 'rgba(236, 253, 245, .12)', drawBorder: false },
                        border: { display: false },
                        ticks: {
                            color: 'rgba(236, 253, 245, .7)',
                            precision: 0,
                            font: { family: 'Plus Jakarta Sans, sans-serif', size: 11 }
                        }
                    },
                    y: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            color: '#ecfdf5',
                            autoSkip: false,
                            font: { family: 'Plus Jakarta Sans, sans-serif', size: 11, weight: '600' }
                        }
                    }
                }
            }
        });
    });
})();
</script>
<?php endif; ?>

<section class="bg-white py-12 sm:py-14" aria-labelledby="info-resmi-heading">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-emerald-800">Informasi resmi</p>
            <h2 id="info-resmi-heading" class="mt-2 font-serif text-2xl font-bold text-emerald-950 sm:text-3xl">Tentang pesantren dan layanan PSB</h2>
            <p class="mt-2 text-sm leading-6 text-stone-600">Pelajari profil lembaga, cara menghubungi panitia, dan ketentuan penggunaan portal.</p>
        </div>
        <nav class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4" aria-label="Informasi resmi pesantren">
            <a href="<?= html_escape(site_url('tentang')); ?>" class="group flex items-center justify-between rounded-xl border border-stone-200 p-4 font-semibold text-stone-800 transition hover:border-emerald-700 hover:text-emerald-800">
                <span>Tentang Pesantren</span><span class="icon-[ph--arrow-up-right] text-lg text-emerald-700 transition group-hover:translate-x-0.5"></span>
            </a>
            <a href="<?= html_escape(site_url('kontak')); ?>" class="group flex items-center justify-between rounded-xl border border-stone-200 p-4 font-semibold text-stone-800 transition hover:border-emerald-700 hover:text-emerald-800">
                <span>Kontak Panitia</span><span class="icon-[ph--arrow-up-right] text-lg text-emerald-700 transition group-hover:translate-x-0.5"></span>
            </a>
            <a href="<?= html_escape(site_url('kebijakan-privasi')); ?>" class="group flex items-center justify-between rounded-xl border border-stone-200 p-4 font-semibold text-stone-800 transition hover:border-emerald-700 hover:text-emerald-800">
                <span>Kebijakan Privasi</span><span class="icon-[ph--arrow-up-right] text-lg text-emerald-700 transition group-hover:translate-x-0.5"></span>
            </a>
            <a href="<?= html_escape(site_url('syarat-ketentuan')); ?>" class="group flex items-center justify-between rounded-xl border border-stone-200 p-4 font-semibold text-stone-800 transition hover:border-emerald-700 hover:text-emerald-800">
                <span>Syarat dan Ketentuan</span><span class="icon-[ph--arrow-up-right] text-lg text-emerald-700 transition group-hover:translate-x-0.5"></span>
            </a>
        </nav>
    </div>
</section>

<section class="bg-amber-50 py-12">
    <div class="mx-auto flex max-w-6xl flex-col gap-5 px-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <div><p class="text-xs font-bold uppercase tracking-[.18em] text-amber-800">Butuh bantuan?</p><h2 class="mt-2 font-serif text-2xl font-bold text-emerald-950">Tanyakan langsung kepada panitia</h2><p class="mt-1 text-sm text-stone-600">Informasi kontak tersedia untuk pertanyaan seputar proses penerimaan.</p></div>
        <a href="<?= site_url('kontak'); ?>" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md bg-emerald-800 px-5 py-3 font-bold text-white transition hover:bg-emerald-950">Halaman kontak <span class="icon-[ph--arrow-right]"></span></a>
    </div>
</section>
