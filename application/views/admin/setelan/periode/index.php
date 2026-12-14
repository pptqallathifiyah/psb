<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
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
$money = function($v){ return 'Rp '.number_format((float)$v,0,',','.'); };
$bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$tgl = function($d) use ($bulan) {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j', $t).' '.$bulan[(int)date('n', $t)].' '.date('Y', $t) : '—';
};
$countBy = function($s) use ($periods) { return count(array_filter($periods, function($x) use ($s){ return $x->status === $s; })); };
$stats = [
    ['Total periode', count($periods),          'ph--calendar-dots-bold', 'bg-emerald-50 text-emerald-800 ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20'],
    ['Sedang dibuka', $countBy('dibuka'),       'ph--door-open-bold',     'bg-emerald-50 text-emerald-800 ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20'],
    ['Belum dibuka',  $countBy('belum_dibuka'), 'ph--clock-bold',         'bg-amber-50 text-amber-700 ring-amber-100 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20'],
    ['Ditutup',       $countBy('ditutup'),      'ph--lock-key-bold',      'bg-slate-100 text-slate-600 ring-slate-200 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10'],
];

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$inpIcon = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';

$aksi      = 'inline-flex size-7 items-center justify-center rounded-full border transition-colors ' . $focusRing;
$aksiEdit  = 'border-amber-200 text-amber-700 hover:bg-amber-50 dark:border-amber-400/30 dark:text-amber-300 dark:hover:bg-amber-400/10';
$aksiHapus = 'border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-400/30 dark:text-rose-300 dark:hover:bg-rose-400/10';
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
                <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Periode Pendaftaran</span>
            </nav>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Periode pendaftaran</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola tahun ajaran, gelombang, jadwal, biaya, dan status pendaftaran.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
            <a href="<?= site_url('admin/setelan/periode/tambah'); ?>" class="<?= $btnPrimary; ?>">
                <span class="icon-[ph--plus-bold] size-4"></span> Periode baru
            </a>
        </div>
    </section>

    <!-- Ringkasan -->
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <?php foreach ($stats as $s): ?>
            <div class="<?= $card; ?> flex items-center gap-4 p-5">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset <?= $s[3]; ?>"><span class="icon-[<?= $s[2]; ?>] size-5"></span></span>
                <div>
                    <p class="text-2xl font-semibold leading-none tabular-nums tracking-tight text-slate-900 dark:text-white"><?= (int)$s[1]; ?></p>
                    <p class="mt-1.5 text-xs font-medium text-slate-500 dark:text-slate-400"><?= $s[0]; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ===== DAFTAR PERIODE ===== -->
    <section class="<?= $card; ?> overflow-hidden">
        <div class="px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div class="shrink-0">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">Daftar periode</h3>
                    <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Riwayat periode pendaftaran, dari yang terbaru.</p>
                </div>
                <?php if ($periods): ?>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <div class="relative">
                            <label for="cari-periode" class="sr-only">Cari periode</label>
                            <span class="icon-[ph--magnifying-glass-bold] pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
                            <input id="cari-periode" type="search" placeholder="Cari nama atau tahun ajaran" class="<?= $inpIcon; ?> sm:w-64">
                        </div>
                        <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-1 text-xs font-semibold dark:border-slate-700 dark:bg-white/[0.03]" role="group" aria-label="Filter status" id="filter-status">
                            <?php foreach (['' => 'Semua'] + $labels as $v => $l): ?>
                                <button type="button" data-status="<?= $e($v); ?>" class="rounded-md px-3 py-1.5 text-slate-600 transition-colors hover:text-slate-900 dark:text-slate-300 dark:hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40 data-[active=true]:bg-emerald-800 data-[active=true]:text-white data-[active=true]:shadow-sm dark:data-[active=true]:bg-emerald-500 dark:data-[active=true]:text-emerald-950" data-active="<?= $v === '' ? 'true' : 'false'; ?>"><?= $e($l); ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!$periods): ?>
            <div class="border-t border-slate-100 px-6 py-16 text-center dark:border-slate-800">
                <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
                    <span class="icon-[ph--calendar-blank-bold] size-7"></span>
                </span>
                <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Belum ada periode pendaftaran</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Buat periode pertama untuk mulai menerima pendaftar.</p>
                <a href="<?= site_url('admin/setelan/periode/tambah'); ?>" class="<?= $btnPrimary; ?> mt-5">
                    <span class="icon-[ph--plus-bold] size-4"></span> Periode baru
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Periode</th>
                            <th scope="col" class="px-6 py-3">Pendaftaran</th>
                            <th scope="col" class="px-6 py-3">Biaya</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-center">Tampilkan</th>
                            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800" id="tbody-periode">
                        <?php foreach ($periods as $item):
                            $b = $badges[$item->status] ?? $badges['belum_dibuka'];
                            $tampil = (int) ($item->tampilkan ?? 0) === 1; ?>
                            <tr class="group align-top transition-colors hover:bg-emerald-50/50 dark:hover:bg-emerald-400/5" data-status="<?= $e($item->status); ?>" data-search="<?= $e(strtolower($item->nama_periode.' '.$item->tahun_ajaran)); ?>">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900 dark:text-white"><?= $e($item->nama_periode); ?></p>
                                    <p class="mt-1 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300"><span class="tabular-nums"><?= $e($item->tahun_ajaran); ?></span>&nbsp;&middot; Gel. <?= (int)$item->gelombang; ?></p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-700 dark:text-slate-200">
                                    <?= $tgl($item->tanggal_mulai); ?>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">s.d. <?= $tgl($item->tanggal_selesai); ?></p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <p class="font-semibold tabular-nums text-slate-900 dark:text-white"><?= $money($item->biaya_pendaftaran); ?></p>
                                    <p class="mt-1 text-xs tabular-nums text-slate-500 dark:text-slate-400">Daftar ulang <?= $money($item->biaya_daftar_ulang); ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset <?= $b[0]; ?>">
                                        <span class="size-1.5 rounded-full <?= $b[1]; ?>"></span><?= $e($labels[$item->status] ?? $item->status); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex flex-col items-center gap-1.5">

                                        <label class="relative inline-flex cursor-pointer items-center">

                                            <input
                                                type="checkbox"
                                                class="peer sr-only js-toggle-tampilkan"
                                                data-id="<?= (int) $item->id; ?>"
                                                <?= $tampil ? 'checked' : ''; ?>
                                                aria-label="Tampilkan periode <?= $e($item->nama_periode); ?> gelombang <?= (int) $item->gelombang; ?>"
                                            >

                                            <span class="h-6 w-11 rounded-full bg-slate-300 transition-colors
                                                        peer-checked:bg-emerald-700
                                                        peer-focus-visible:ring-2
                                                        peer-focus-visible:ring-emerald-700/40
                                                        peer-disabled:cursor-not-allowed
                                                        peer-disabled:opacity-50
                                                        after:absolute after:start-[2px] after:top-[2px]
                                                        after:h-5 after:w-5 after:rounded-full
                                                        after:bg-white after:shadow-sm after:transition-all
                                                        peer-checked:after:translate-x-5
                                                        dark:bg-slate-600 dark:peer-checked:bg-emerald-500">
                                            </span>

                                        </label>

                                        <span class="js-label-tampilkan text-[11px] font-medium <?= $tampil ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-400 dark:text-slate-500'; ?>">
                                            <?= $tampil ? 'Ditampilkan' : 'Disembunyikan'; ?>
                                        </span>

                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        <!-- Edit: Amber -->
                                        <a href="<?= site_url('admin/setelan/periode/edit/'.(int)$item->id); ?>"
                                           title="Edit" aria-label="Edit periode <?= $e($item->nama_periode); ?>"
                                           class="<?= $aksi . ' ' . $aksiEdit; ?>">
                                            <span class="icon-[ph--pencil-simple-bold] size-4"></span>
                                        </a>

                                        <!-- Hapus: Rose -->
                                        <button type="button"
                                                data-delete-url="<?= site_url('admin/setelan/periode/hapus/' . (int) $item->id); ?>"
                                                data-delete-name="<?= html_escape($item->tahun_ajaran); ?> &middot; Gelombang <?= html_escape($item->gelombang); ?>"
                                                data-delete-title="Hapus data periode?"
                                                data-delete-message="Jika periode ini sudah digunakan, sistem akan menolak penghapusan."
                                                title="Hapus"
                                                aria-label="Hapus periode <?= html_escape($item->tahun_ajaran); ?> &middot; Gelombang <?= html_escape($item->gelombang); ?>"
                                                class="<?= $aksi . ' ' . $aksiHapus; ?>">
                                            <span class="icon-[ph--trash-bold] size-4"></span>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div id="kosong-periode" class="hidden px-6 py-12 text-center text-sm font-medium text-slate-500 dark:text-slate-400">Tidak ada periode yang cocok dengan pencarian.</div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Catatan -->
    <div class="flex items-start gap-4 rounded-2xl border border-sky-200 bg-sky-50 p-5 text-sm leading-6 text-sky-900 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-200" role="note">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300"><span class="icon-[ph--info-bold] size-5"></span></span>
        <p class="pt-1">Jadwal tes seleksi dan URL Google Forms dikelola terpisah di modul Seleksi. Periode yang sudah dipakai oleh pendaftaran atau jadwal tidak dapat dihapus karena relasi database.</p>
    </div>
</div>

<script>
(function () {
    'use strict';
    var tbody = document.getElementById('tbody-periode');
    if (!tbody) return;

    var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
    var search = document.getElementById('cari-periode');
    var buttons = document.querySelectorAll('#filter-status [data-status]');
    var empty = document.getElementById('kosong-periode');
    var status = '';

    function apply() {
        var q = (search.value || '').trim().toLowerCase();
        var shown = 0;
        rows.forEach(function (tr) {
            var ok = (!status || tr.dataset.status === status) && (!q || tr.dataset.search.indexOf(q) !== -1);
            tr.classList.toggle('hidden', !ok);
            if (ok) shown++;
        });
        empty.classList.toggle('hidden', shown !== 0);
    }

    search.addEventListener('input', apply);
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            status = btn.dataset.status;
            buttons.forEach(function (b) { b.dataset.active = String(b === btn); });
            apply();
        });
    });
})();
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const switches = document.querySelectorAll('.js-toggle-tampilkan');

    const endpointBase = <?= json_encode(
        site_url('admin/setelan_periode/toggle_tampilkan/')
    ); ?>;

    let csrfName = <?= json_encode(
        $this->security->get_csrf_token_name()
    ); ?>;

    let csrfHash = <?= json_encode(
        $this->security->get_csrf_hash()
    ); ?>;

    const csrfEnabled = <?= $this->config->item('csrf_protection') ? 'true' : 'false'; ?>;

    function updateLabels() {
        switches.forEach(function (toggle) {
            const container = toggle.closest('td');
            const label = container.querySelector('.js-label-tampilkan');

            // Kelas ditulis utuh (termasuk varian dark) agar terbaca Tailwind
            if (toggle.checked) {
                label.textContent = 'Ditampilkan';
                label.classList.remove('text-slate-400', 'dark:text-slate-500');
                label.classList.add('text-emerald-700', 'dark:text-emerald-400');
            } else {
                label.textContent = 'Disembunyikan';
                label.classList.remove('text-emerald-700', 'dark:text-emerald-400');
                label.classList.add('text-slate-400', 'dark:text-slate-500');
            }
        });
    }

    switches.forEach(function (toggle) {
        toggle.addEventListener('change', async function () {
            const id = this.dataset.id;
            const tampilkan = this.checked ? 1 : 0;
            const previousChecked = !this.checked;

            switches.forEach(el => el.disabled = true);

            const body = new URLSearchParams();
            body.append('tampilkan', tampilkan);

            if (csrfEnabled) {
                body.append(csrfName, csrfHash);
            }

            try {
                const response = await fetch(endpointBase + id, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: body.toString()
                });

                const result = await response.json();

                if (result.csrf_name && result.csrf_hash) {
                    csrfName = result.csrf_name;
                    csrfHash = result.csrf_hash;
                }

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal memperbarui periode.');
                }

                if (tampilkan === 1) {
                    switches.forEach(function (el) {
                        el.checked = el === toggle;
                    });
                } else {
                    toggle.checked = false;
                }

                updateLabels();

            } catch (error) {
                toggle.checked = previousChecked;
                updateLabels();

                if (window.psbFlashAlert) {
                    window.psbFlashAlert('error', 'Perubahan gagal disimpan', error.message || 'Terjadi kesalahan.');
                }
            } finally {
                switches.forEach(el => el.disabled = false);
            }
        });
    });
});
</script>
