<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$hasil = $hasil_pencarian_pendaftaran;
$statusFormulir = [
    'draft' => 'Draft, belum dikirim',
    'terkirim' => 'Menunggu konfirmasi penerimaan',
    'diverifikasi' => 'Formulir telah diterima panitia',
    'selesai' => 'Daftar ulang selesai',
    'dibatalkan' => 'Pendaftaran dibatalkan',
];
$statusSeleksi = [
    'menunggu' => 'Belum diumumkan',
    'lolos' => 'Lolos',
    'tidak_lolos' => 'Tidak lolos',
];
$statusAkhir = [
    'proses' => ['Dalam proses seleksi', 'border-amber-200 bg-amber-50 text-amber-800'],
    'diterima' => ['Diterima', 'border-emerald-200 bg-emerald-50 text-emerald-800'],
    'tidak_diterima' => ['Tidak diterima', 'border-rose-200 bg-rose-50 text-rose-800'],
    'dibatalkan' => ['Dibatalkan', 'border-stone-200 bg-stone-100 text-stone-700'],
];
$akhir = $statusAkhir[$hasil->status_akhir] ?? ['Belum tersedia', 'border-stone-200 bg-stone-50 text-stone-700'];
$bagianAlamat = array_filter([
    trim((string) ($hasil->alamat_jalan ?? '')),
    !empty($hasil->rt) ? 'RT ' . trim((string) $hasil->rt) : '',
    !empty($hasil->rw) ? 'RW ' . trim((string) $hasil->rw) : '',
    trim((string) ($hasil->desa_kelurahan ?? '')),
    trim((string) ($hasil->kecamatan ?? '')),
    trim((string) ($hasil->kabupaten_kota ?? '')),
    trim((string) ($hasil->provinsi ?? '')),
    trim((string) ($hasil->kode_pos ?? '')),
]);
$alamat = implode(', ', $bagianAlamat);
$tahapan = [
    ['Formulir', $statusFormulir[$hasil->status_pendaftaran] ?? 'Status belum tersedia', in_array($hasil->status_pendaftaran, ['diverifikasi', 'selesai'], true) ? 'selesai' : ($hasil->status_pendaftaran === 'dibatalkan' ? 'gagal' : 'proses')],
    ['Seleksi administrasi', $statusSeleksi[$hasil->hasil_administrasi] ?? 'Belum diproses', $hasil->hasil_administrasi === 'lolos' ? 'selesai' : ($hasil->hasil_administrasi === 'tidak_lolos' ? 'gagal' : 'proses')],
    ['Tes seleksi', $statusSeleksi[$hasil->hasil_tes] ?? 'Belum diproses', $hasil->hasil_tes === 'lolos' ? 'selesai' : ($hasil->hasil_tes === 'tidak_lolos' ? 'gagal' : 'proses')],
];
?>
<div role="status" class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
    <div class="border-b border-stone-100 bg-stone-50/80 px-5 py-5 sm:px-7">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xl text-emerald-800"><span class="icon-[ph--check-circle-fill]" aria-hidden="true"></span></span>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Hasil pencarian</p>
                    <p class="mt-1 break-all font-mono text-sm font-bold text-emerald-950 sm:text-base"><?= html_escape($hasil->no_pendaftaran); ?></p>
                </div>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full border px-3.5 py-2 text-sm font-bold <?= $akhir[1]; ?>">
                <span class="h-2 w-2 rounded-full <?= $hasil->status_akhir === 'diterima' ? 'bg-emerald-600' : ($hasil->status_akhir === 'tidak_diterima' ? 'bg-rose-600' : ($hasil->status_akhir === 'dibatalkan' ? 'bg-stone-500' : 'bg-amber-500')); ?>"></span>
                <?= html_escape($akhir[0]); ?>
            </span>
        </div>
    </div>

    <?php if (!empty($hasil->nama_lengkap) || !empty($hasil->nisn) || !empty($hasil->jenjang) || $alamat !== ''): ?>
        <div class="border-b border-stone-100 px-5 py-5 sm:px-7">
            <?php if (!empty($hasil->nama_lengkap)): ?><h2 class="font-serif text-xl font-bold text-emerald-950"><?= html_escape($hasil->nama_lengkap); ?></h2><?php endif; ?>
            <dl class="mt-3 grid gap-x-8 gap-y-3 sm:grid-cols-2">
                <?php if (!empty($hasil->nisn)): ?><div><dt class="text-xs font-semibold uppercase tracking-wider text-stone-500">NISN</dt><dd class="mt-1 text-sm font-semibold tabular-nums text-stone-800"><?= html_escape($hasil->nisn); ?></dd></div><?php endif; ?>
                <?php if (!empty($hasil->jenjang)): ?><div><dt class="text-xs font-semibold uppercase tracking-wider text-stone-500">Jenjang pilihan</dt><dd class="mt-1 text-sm font-semibold text-stone-800"><?= html_escape($hasil->jenjang); ?></dd></div><?php endif; ?>
                <?php if ($alamat !== ''): ?><div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wider text-stone-500">Alamat</dt><dd class="mt-1 text-sm leading-6 text-stone-700"><?= html_escape($alamat); ?></dd></div><?php endif; ?>
            </dl>
        </div>
    <?php endif; ?>

    <div class="px-5 py-6 sm:px-7 sm:py-7">
        <h2 class="text-xs font-bold uppercase tracking-[.16em] text-stone-500">Perkembangan tahapan</h2>
        <ol class="mt-5 grid gap-0 sm:grid-cols-3 sm:gap-4">
            <?php foreach ($tahapan as $i => $t): ?>
                <?php
                $warnaTahap = $t[2] === 'selesai'
                    ? ['bg-emerald-700 text-white', 'text-emerald-800']
                    : ($t[2] === 'gagal'
                        ? ['bg-rose-600 text-white', 'text-rose-700']
                        : ['bg-amber-100 text-amber-800', 'text-stone-600']);
                ?>
                <li class="relative flex gap-3 border-l-2 border-stone-100 pb-6 pl-4 last:border-l-0 last:pb-0 sm:block sm:border-l-0 sm:pb-0 sm:pl-0">
                    <span class="absolute -left-[.7rem] top-0 flex h-5 w-5 items-center justify-center rounded-full ring-4 ring-white sm:static sm:mb-3 sm:h-8 sm:w-8 sm:ring-0 <?= $warnaTahap[0]; ?>">
                        <?php if ($t[2] === 'selesai'): ?><span class="icon-[ph--check] text-sm" aria-hidden="true"></span><?php elseif ($t[2] === 'gagal'): ?><span class="icon-[ph--x] text-sm" aria-hidden="true"></span><?php else: ?><span class="text-xs font-bold">0<?= $i + 1; ?></span><?php endif; ?>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider <?= $warnaTahap[1]; ?>">Tahap 0<?= $i + 1; ?></p>
                        <h3 class="mt-1 text-sm font-bold text-emerald-950"><?= html_escape($t[0]); ?></h3>
                        <p class="mt-1 text-sm leading-5 text-stone-600"><?= html_escape($t[1]); ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>

        <div class="mt-6 flex flex-col gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs leading-5 text-stone-500">Pemberitahuan dan rincian keputusan tersedia di akun pendaftar.</p>
            <a href="<?= html_escape(site_url('login')); ?>" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-950">
                Masuk ke akun <span class="icon-[ph--arrow-right]" aria-hidden="true"></span>
            </a>
        </div>
    </div>
</div>
