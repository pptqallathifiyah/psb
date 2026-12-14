<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* ---------- Data dasar ---------- */
$p            = $pendaftaran ?? null;
$ro           = !empty($readonly);
$detail       = !empty($detail) ? $detail : [];
$old          = !empty($old_input) ? $old_input : [];
$kel          = !empty($kelengkapan) ? $kelengkapan : [];
$opsi         = $opsi ?? [];
$riwayat      = $riwayat_pendaftaran ?? [];
$jenis_berkas = $jenis_berkas ?? [];
$berkas       = $berkas ?? [];
$csrfName     = $csrf_name ?? '';
$csrfHash     = $csrf_hash ?? '';
$namaCalon    = $calon->nama_lengkap ?? 'Santri';
$nisn         = $calon->nisn ?? '-';
$jenjang      = $calon->jenjang ?? '-';
$status       = $p->status_pendaftaran ?? null;

/* Aturan dari controller/model (satu sumber kebenaran) */
$opsiJenjangSekolah = $opsi_jenjang_sekolah ?? ['SD/MI' => 'SD/MI', 'SMP/MTs' => 'SMP/MTs'];
$polaMadrasah       = $pola_madrasah ?? '(^|[^a-z])(mi|min|mts|mtsn|mtss|ma|man|madrasah|ibtidaiyah|tsanawiyah|aliyah)([^a-z]|$)';
$aturanOrtu         = $aturan_ortu ?? ['ktp' => []];

/* ---------- Palet badge (sama dengan dashboard) ---------- */
$amber = 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200';
$hijau = 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200';
$merah = 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200';
$biru  = 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200';
$ungu  = 'bg-violet-50 text-violet-700 ring-1 ring-inset ring-violet-200';
$warnaNetral = 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200';

$statusMap = [
    'draft'        => ['Belum dikirim', $warnaNetral],
    'terkirim'     => ['Terkirim, menunggu pemeriksaan', $amber],
    'diverifikasi' => ['Diverifikasi', $hijau],
    'selesai'      => ['Proses selesai', $hijau],
    'dibatalkan'   => ['Dibatalkan', $merah],
];
$administrasiMap = ['menunggu' => ['Menunggu', $amber], 'lolos' => ['Lolos', $hijau], 'tidak_lolos' => ['Tidak lolos', $merah]];
$tesMap = [
    'belum_dijadwalkan' => ['Belum dijadwalkan', $biru],
    'terjadwal'         => ['Terjadwal', $ungu],
    'lolos'             => ['Lolos', $hijau],
    'tidak_lolos'       => ['Tidak lolos', $merah],
];
$akhirMap = [
    'proses'         => ['Dalam proses', $biru],
    'diterima'       => [($status === 'selesai' ? 'Diterima · daftar ulang selesai' : 'Lolos tes · lanjut daftar ulang'), $hijau],
    'tidak_diterima' => ['Tidak diterima', $merah],
    'dibatalkan'     => ['Dibatalkan', $merah],
];

/* Badge dari peta status; label cadangan dipakai jika kunci tidak ada */
$badge = function ($map, $key, $fallback, $extra = '') use ($warnaNetral) {
    [$label, $cls] = $map[$key] ?? [$fallback, $warnaNetral];
    return '<span class="' . $extra . ' inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ' . $cls . '">' . html_escape($label) . '</span>';
};

/* Badge status verifikasi berkas */
$badgeBerkas = function ($sv) use ($hijau, $merah, $amber) {
    $s     = strtolower((string) $sv);
    $warna = in_array($s, ['valid', 'diterima', 'terverifikasi', 'lolos', 'disetujui'], true) ? $hijau
        : (in_array($s, ['ditolak', 'tidak_valid', 'revisi', 'tidak_lolos'], true) ? $merah : $amber);
    $teks  = $s === 'menunggu' ? 'Menunggu pemeriksaan' : ucwords(str_replace('_', ' ', $s));
    return '<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ' . $warna . '">' . html_escape($teks) . '</span>';
};

/* ---------- Progres kelengkapan ---------- */
$daftarBagian  = ['biodata' => 'Biodata', 'alamat' => 'Alamat', 'orang-tua' => 'Orang tua/wali', 'sekolah-asal' => 'Sekolah asal', 'berkas' => 'Berkas'];
$jumlahLengkap = $p ? count(array_filter(array_keys($daftarBagian), function ($k) use ($kel) { return isset($kel[$k]) && !$kel[$k]; })) : 0;
$urutan        = array_keys($daftarBagian + ['kirim' => 'Kirim']);
$persen        = (int) round($jumlahLengkap / count($daftarBagian) * 100);
$semuaLengkap  = $p && $jumlahLengkap === count($daftarBagian);
$kelasBar      = [0 => 'w-0', 1 => 'w-1/5', 2 => 'w-2/5', 3 => 'w-3/5', 4 => 'w-4/5', 5 => 'w-full'][$jumlahLengkap] ?? 'w-0';

/* ---------- Helper tampilan ---------- */
$inputCls = 'block w-full min-h-12 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-base text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500 sm:min-h-11 sm:text-sm';
$attrNik  = 'inputmode="numeric" maxlength="16" pattern="[0-9]{16}" title="NIK terdiri dari 16 digit angka"';
$fokus    = 'focus:outline-none focus-visible:ring-4';

/* Nilai field: isian lama (jika validasi gagal) diutamakan daripada data tersimpan */
$v = function ($tabel, $kolom, $default = '') use ($detail, $old) {
    if (array_key_exists($kolom, $old)) { return $old[$kolom]; }
    return isset($detail[$tabel][$kolom]) ? $detail[$tabel][$kolom] : $default;
};

/* Pembuka <label> + teks label (data-req dipakai JavaScript untuk kewajiban dinamis) */
$lbl = function ($label, $required, $span = '') {
    echo '<label class="block ' . $span . '"' . ($required ? ' data-req="1"' : '') . '><span class="mb-1.5 block text-sm font-semibold text-slate-700">'
        . html_escape($label) . ($required ? ' <span class="req-star text-rose-600" aria-hidden="true">*</span>' : '') . '</span>';
};

/* Input teks / angka / tanggal / select / textarea */
$field = function ($name, $label, $tabel, $type = 'text', $required = false, $extra = []) use ($v, $ro, $inputCls, $lbl) {
    $saved = (string) $v($tabel, $name);
    if ($saved === '' && isset($extra['default'])) { $saved = (string) $extra['default']; }

    $lbl($label, $required, $extra['span'] ?? '');
    // Required ditandai untuk panduan; validasi kelengkapan dilakukan saat kirim formulir.
    $common = 'name="' . html_escape($name) . '" ' . ($ro ? 'disabled ' : '') . ($extra['attr'] ?? '') . ' class="' . $inputCls . '"';

    if ($type === 'select') {
        echo "<select $common><option value=\"\">Pilih</option>";
        foreach ($extra['options'] ?? [] as $k => $teks) {
            $sama = (is_numeric($saved) && is_numeric($k)) ? ((float) $saved === (float) $k) : ($saved === (string) $k);
            echo '<option value="' . html_escape($k) . '"' . ($sama ? ' selected' : '') . '>' . html_escape($teks) . '</option>';
        }
        echo '</select>';
    } elseif ($type === 'textarea') {
        echo "<textarea rows=\"3\" $common>" . html_escape($saved) . '</textarea>';
    } else {
        echo '<input type="' . html_escape($type) . '" value="' . html_escape($saved) . "\" $common>";
    }
    if (!empty($extra['hint'])) {
        echo '<span class="mt-1.5 block text-xs text-slate-500">' . html_escape($extra['hint']) . '</span>';
    }
    echo '</label>';
};

/* Select hirarki alamat bersumber dari referensi lokal. */
$wilayah = function ($chain, $level, $name, $label, $saved, $required = false) use ($ro, $inputCls, $lbl) {
    $induk = ['', 'provinsi', 'kabupaten/kota', 'kecamatan'];
    $awal  = $level === 0 ? 'Memuat provinsi...' : 'Pilih ' . $induk[$level] . ' terlebih dahulu';
    $lbl($label, $required);
    echo '<select name="' . html_escape($name) . '" data-chain="' . html_escape($chain) . '" data-level="' . (int) $level
        . '" data-selected="' . html_escape((string) $saved) . '" ' . (($ro || $level > 0) ? 'disabled ' : '')
        . 'class="' . $inputCls . '"><option value="">' . html_escape($awal) . '</option></select></label>';
};

/* Pencarian tempat lahir langsung dari daftar kabupaten/kota ref_wilayah. */
$kabupatenKota = function ($name, $label, $saved, $required = false) use ($ro, $inputCls, $lbl) {
    $lbl($label, $required);
    echo '<span class="relative block" data-kabupaten-wrap>'
        . '<input type="hidden" name="' . html_escape($name) . '" value="' . html_escape((string) $saved) . '" data-kabupaten-value>'
        . '<button type="button" data-kabupaten-trigger data-placeholder="Pilih kabupaten/kota" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kabkota-' . html_escape($name) . '" '
        . (($ro) ? 'disabled ' : '') . 'class="' . $inputCls . ' flex items-center justify-between gap-3 text-left">'
        . '<span data-kabupaten-label class="min-w-0 truncate ' . ($saved ? 'text-slate-800' : 'text-slate-400') . '">' . html_escape((string) ($saved ?: 'Pilih kabupaten/kota')) . '</span>'
        . '<span class="icon-[ph--caret-down-bold] size-4 shrink-0 text-slate-400" aria-hidden="true"></span></button>'
        . '<div id="kabkota-' . html_escape($name) . '" data-kabupaten-panel hidden class="absolute z-50 mt-1 w-full rounded-2xl border border-slate-200 bg-white p-2 shadow-xl dark:border-slate-700 dark:bg-slate-900">'
        . '<input type="search" data-kabupaten-query autocomplete="off" spellcheck="false" placeholder="Cari nama kabupaten/kota" aria-label="Cari kabupaten/kota" class="' . $inputCls . ' mb-2">'
        . '<div data-kabupaten-results role="listbox" class="max-h-56 overflow-y-auto rounded-xl"></div>'
        . '<span data-kabupaten-status class="block px-2 py-1.5 text-xs text-slate-500" aria-live="polite">Gunakan pencarian untuk menemukan pilihan.</span>'
        . '</div>'
        . '</span></label>';
};

/* Pembuka kartu bagian formulir (penutupnya cukup </section>) */
$open = function ($id, $title, $desc, $icon, $key = null) use ($kel, $p, $urutan) {
    $chip = '';
    if ($p && $key !== null && isset($kel[$key])) {
        $chip = $kel[$key]
            ? '<span class="mt-2 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">' . count($kel[$key]) . ' isian belum lengkap</span>'
            : '<span class="mt-2 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200"><span class="icon-[ph--check-circle-fill] text-sm" aria-hidden="true"></span>Lengkap</span>';
    }
    $langkah = (int) array_search($id, $urutan, true) + 1;
    echo '<section id="' . html_escape($id) . '" role="tabpanel" data-panel class="' . ($id === 'biodata' ? '' : 'hidden ') . 'scroll-mt-4 overflow-visible rounded-2xl border border-slate-200 bg-white shadow-sm">'
        . '<div class="flex items-start gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">'
        . '<span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><span class="icon-[' . $icon . '] text-xl" aria-hidden="true"></span></span>'
        . '<div class="min-w-0"><p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Langkah ' . $langkah . ' dari ' . count($urutan) . '</p>'
        . '<h2 class="text-base font-bold text-slate-900">' . html_escape($title) . '</h2><p class="mt-0.5 text-sm text-slate-500">' . html_escape($desc) . '</p>' . $chip . '</div></div>'
        . '<div class="p-4 sm:p-6">';
};

/* Penutup kartu bagian formulir */
$close = function () { echo '</div></section>'; };

/* Input tersembunyi: id pendaftaran + token CSRF */
$hidden = function () use ($p, $csrfName, $csrfHash) {
    echo '<input type="hidden" name="pendaftaran_id" value="' . (int) ($p->id ?? 0) . '">'
        . '<input type="hidden" name="' . html_escape($csrfName) . '" value="' . html_escape($csrfHash) . '">';
};

/* Tombol bawah tiap tab: Sebelumnya + (Simpan dan lanjutkan | Lanjutkan) */
$navTab = function ($id, $simpan = false) use ($urutan, $ro, $fokus) {
    $i    = array_search($id, $urutan, true);
    $prev = $urutan[$i - 1] ?? null;
    $next = $urutan[$i + 1] ?? null;
    $btn  = 'inline-flex min-h-12 cursor-pointer items-center justify-center gap-2 rounded-xl px-4 text-sm font-semibold transition active:scale-[0.99] ' . $fokus . ' ';
    $arah = function ($icon) { return '<span class="icon-[ph--' . $icon . '] text-base" aria-hidden="true"></span>'; };

    echo '<div class="flex items-center gap-3 border-t border-slate-100 pt-5 sm:justify-between">';
    echo $prev
        ? '<button type="button" data-goto="' . $prev . '" class="' . $btn . 'border border-slate-200 bg-white text-slate-600 shadow-sm hover:border-slate-300 hover:bg-slate-50 focus-visible:ring-slate-200">' . $arah('arrow-left') . 'Kembali</button>'
        : '<span class="hidden sm:block"></span>';
    if ($next) {
        $primer = $btn . 'flex-1 bg-emerald-700 text-white shadow-sm hover:bg-emerald-800 focus-visible:ring-emerald-600/25 sm:flex-none" ';
        echo ($simpan && !$ro)
            ? '<button type="submit" data-busy data-lanjut="' . $next . '" class="' . $primer . '>Simpan dan lanjutkan' . $arah('arrow-right') . '</button>'
            : '<button type="button" data-goto="' . $next . '" class="' . $primer . '>Lanjutkan' . $arah('arrow-right') . '</button>';
    }
    echo '</div>';
};

/* Kotak pemberitahuan. $html harus sudah aman (di-escape oleh pemanggil) */
$alert = function ($cls, $icon, $html, $role = 'status', $radius = 'rounded-2xl') {
    echo '<div class="flex items-start gap-3 ' . $radius . ' border p-4 text-sm leading-6 shadow-sm ' . $cls . '" role="' . $role . '">'
        . '<span class="icon-[' . $icon . '] mt-0.5 shrink-0 text-xl" aria-hidden="true"></span><p class="min-w-0">' . $html . '</p></div>';
};

/* Isian rinci satu orang (ayah/ibu/wali) */
$rincianOrtu = function ($key, $sebut) use ($field, $kabupatenKota, $v, $opsi, $attrNik) {
    $t = 'data_orang_tua';
    $field('nik_' . $key, 'NIK ' . $sebut, $t, 'text', true, ['attr' => $attrNik, 'hint' => '16 digit angka.']);
    $field('tanggal_lahir_' . $key, 'Tanggal lahir ' . $sebut, $t, 'date', true, ['attr' => 'max="' . date('Y-m-d') . '"']);
    $kabupatenKota('tempat_lahir_' . $key, 'Kabupaten/kota tempat lahir ' . $sebut, $v($t, 'tempat_lahir_' . $key), true);
    $field('pendidikan_' . $key, 'Pendidikan ' . $sebut, $t, 'select', true, ['options' => $opsi['pendidikan'] ?? []]);
    $field('pekerjaan_' . $key, 'Pekerjaan ' . $sebut, $t, 'select', true, ['options' => $opsi['pekerjaan'] ?? []]);
    $field('penghasilan_' . $key, 'Penghasilan ' . $sebut . ' per bulan', $t, 'select', false, ['options' => $opsi['penghasilan'] ?? []]);
    $field('no_wa_' . $key, 'WhatsApp ' . $sebut, $t, 'tel', false, ['attr' => 'inputmode="tel" autocomplete="off" placeholder="081234567890"']);
};

$namaPeriode = $p ? html_escape($p->nama_periode ?? 'Periode pendaftaran')
    : (!empty($periode_aktif) ? html_escape($periode_aktif->nama_periode) : 'Menunggu periode dibuka');

$btnPrimer = 'inline-flex min-h-12 cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 active:scale-[0.99] ' . $fokus . ' focus-visible:ring-emerald-600/25 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-emerald-700 disabled:active:scale-100';
?>

<div class="w-full space-y-5 sm:space-y-6">

    <!-- Header: judul, progres, dan identitas dalam satu blok -->
    <section class="relative overflow-hidden rounded-3xl bg-emerald-700 px-5 py-6 text-white shadow-sm sm:px-8 sm:py-7">
        <span class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-white/5" aria-hidden="true"></span>
        <span class="icon-[ph--clipboard-text] pointer-events-none absolute -bottom-8 -right-3 hidden text-[170px] text-white/10 sm:block" aria-hidden="true"></span>

        <div class="relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Pendaftaran Santri Baru</h1>
                <?php if ($p): ?>
                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ring-white/25">
                        <span class="icon-[ph--identification-card] text-base" aria-hidden="true"></span><?= html_escape($p->no_pendaftaran); ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if ($p): ?>
                <div class="mt-5 max-w-xl">
                    <div class="flex items-center justify-between text-xs font-semibold text-emerald-100">
                        <span><?= (int) $jumlahLengkap; ?> dari <?= count($daftarBagian); ?> bagian lengkap</span>
                        <span><?= $persen; ?>%</span>
                    </div>
                    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-white/20" role="progressbar" aria-label="Kelengkapan pendaftaran" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $persen; ?>">
                        <div class="h-full rounded-full bg-white transition-all duration-500 motion-reduce:transition-none <?= $kelasBar; ?>"></div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-emerald-100">
                <span class="text-sm font-bold text-white"><?= html_escape(ucwords(strtolower($namaCalon))); ?></span>
                <span>NISN <?= html_escape($nisn); ?></span>
                <span>Jenjang <?= html_escape($jenjang); ?></span>
                <span><?= $namaPeriode; ?></span>
                <?= $badge($statusMap, $status, 'Belum dimulai'); ?>
            </div>
        </div>
    </section>

    <!-- Flash dipindahkan ke panel formulir yang sedang aktif oleh JavaScript. -->
    <?php if (!empty($flash_success) || !empty($flash_error)):
        $flashIsError = !empty($flash_error);
        $flashText = $flashIsError ? (string) $flash_error : (string) $flash_success;
    ?>
        <?php $this->load->view('santri/shared/flash_alert', [
            'flash_type' => $flashIsError ? 'error' : 'success',
            'flash_message' => $flashText,
            'flash_id' => 'santri-flash-alert',
            'flash_placement' => 'form-panel',
        ]); ?>
    <?php endif; ?>

<?php if (!$p): ?>

    <!-- Belum ada pendaftaran -->
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="px-5 py-10 text-center sm:px-6">
            <span class="mx-auto flex size-16 items-center justify-center rounded-full <?= !empty($periode_aktif) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-400'; ?>">
                <span class="icon-[ph--clipboard-text] text-4xl" aria-hidden="true"></span>
            </span>
            <h2 class="mt-4 text-base font-bold text-slate-900"><?= !empty($periode_aktif) ? 'Periode pendaftaran sedang dibuka' : 'Belum ada periode pendaftaran aktif'; ?></h2>
            <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-slate-500">
                <?= !empty($periode_aktif) ? html_escape($periode_aktif->nama_periode) . '. Mulai isi formulir pendaftaran sekarang.' : 'Kembali lagi saat panitia membuka periode pendaftaran.'; ?>
            </p>
            <?php if (!empty($periode_aktif)): ?>
                <form method="post" action="<?= site_url('santri/pendaftaran/mulai'); ?>" class="mt-6">
                    <input type="hidden" name="<?= html_escape($csrfName); ?>" value="<?= html_escape($csrfHash); ?>">
                    <button type="submit" data-busy class="<?= $btnPrimer; ?> w-full sm:w-auto">
                        <span class="icon-[ph--play-circle-bold] text-lg" aria-hidden="true"></span>Mulai pendaftaran
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Persiapan -->
        <div class="border-t border-slate-100 bg-slate-50/60 px-4 py-5 sm:px-6">
            <h3 class="text-sm font-bold text-slate-800">Siapkan data berikut agar pengisian lebih cepat</h3>
            <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                <?php foreach ([
                    ['ph--identification-card', 'Biodata santri', 'NIK dan nomor Kartu Keluarga.'],
                    ['ph--map-pin-area', 'Alamat domisili', 'Alamat lengkap beserta kode pos.'],
                    ['ph--users-three', 'Orang tua / wali', 'NIK, pekerjaan, dan nomor WhatsApp.'],
                    ['ph--files', 'Berkas persyaratan', 'Foto atau pindaian dokumen (PDF, JPG, PNG).'],
                ] as [$ikonP, $judulP, $ketP]): ?>
                    <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <span class="<?= 'icon-[' . $ikonP . ']'; ?> text-xl" aria-hidden="true"></span>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800"><?= $judulP; ?></p>
                            <p class="mt-0.5 text-xs text-slate-500"><?= $ketP; ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

<?php else: ?>

    <?php
    if ($ro) {
        $infoReadonly = [
            'terkirim'     => ['bg-amber-50 border-amber-200 text-amber-900', 'Pendaftaran sudah dikirim dan menunggu pemeriksaan administrasi. Data dikunci selama proses pemeriksaan.'],
            'diverifikasi' => ['bg-sky-50 border-sky-200 text-sky-900', 'Pendaftaran telah diverifikasi oleh panitia. Data hanya dapat diubah jika panitia meminta revisi.'],
            'selesai'      => ['bg-emerald-50 border-emerald-200 text-emerald-900', 'Proses pendaftaran sudah selesai. Informasi hasil dapat dilihat pada status di bawah.'],
            'dibatalkan'   => ['bg-rose-50 border-rose-200 text-rose-900', 'Pendaftaran ini telah dibatalkan dan tidak dapat diubah.'],
        ];
        [$cls, $teks] = $infoReadonly[$status] ?? ['bg-slate-50 border-slate-200 text-slate-700', 'Pendaftaran sedang dalam mode baca saja.'];
        $alert($cls, 'ph--lock-simple-fill', html_escape($teks));
    } elseif ($status === 'diverifikasi') {
        $alert('border-amber-200 bg-amber-50 text-amber-900', 'ph--arrow-counter-clockwise',
            '<strong>Revisi berkas diperlukan.</strong> Perbaiki data atau unggah ulang berkas yang ditolak. Tombol pengiriman awal tidak ditampilkan lagi; perubahan akan tersedia untuk ditinjau panitia.');
    }
    ?>

    <!-- Navigasi bagian (stepper) -->
    <nav id="nav-bagian" class="flex gap-1 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" role="tablist" aria-label="Bagian formulir">
        <?php foreach ($daftarBagian + ['kirim' => 'Kirim'] as $id => $teks):
            $selesai = $id === 'kirim' ? $semuaLengkap : (isset($kel[$id]) && !$kel[$id]);
            $nomor   = (int) array_search($id, $urutan, true) + 1;
        ?>
            <a href="#<?= $id; ?>" data-nav="<?= $id; ?>" role="tab" class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-xl px-3 text-sm font-semibold <?= $id === 'biodata' ? 'bg-emerald-50 text-emerald-800' : 'text-slate-600'; ?> transition hover:bg-slate-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/20">
                <span class="flex size-6 shrink-0 items-center justify-center rounded-full text-xs font-bold <?= $selesai ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500 ring-1 ring-inset ring-slate-200'; ?>">
                    <?php if ($selesai): ?><span class="icon-[ph--check-bold] text-sm" aria-hidden="true"></span><?php else: ?><?= $nomor; ?><?php endif; ?>
                </span>
                <?= html_escape($teks); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if (!$ro): ?>
        <p class="-mt-2 flex items-start gap-2 px-1 text-xs leading-5 text-slate-500">
            <span class="icon-[ph--info] mt-0.5 shrink-0 text-sm" aria-hidden="true"></span>
            <span>Tanda <span class="font-bold text-rose-600">*</span> menunjukkan data yang wajib dilengkapi sebelum formulir dikirim. Kamu boleh melewati bagian dan melengkapinya nanti; kelengkapan diperiksa pada langkah pengiriman.</span>
        </p>
    <?php endif; ?>

    <!-- 1. Biodata -->
    <?php $open('biodata', 'Biodata Santri', 'Isi sesuai dokumen kependudukan.', 'ph--identification-card', 'biodata'); ?>
    <form method="post" action="<?= site_url('santri/pendaftaran/simpan/biodata'); ?>" class="space-y-6" novalidate>
        <?php $hidden(); ?>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Nama lengkap diambil dari data akun, tidak diubah di sini -->
            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-700">Nama lengkap <span class="text-rose-600" aria-hidden="true">*</span></span>
                <input type="text" value="<?= html_escape(ucwords(strtolower($namaCalon))); ?>" disabled class="<?= $inputCls; ?>">
                <span class="mt-1.5 block text-xs text-slate-500">Diambil dari data akun.</span>
            </label>
            <?php
            $t = 'biodata_santri';
            $field('nik', 'NIK', $t, 'text', true, ['attr' => $attrNik, 'hint' => '16 digit angka sesuai Kartu Keluarga.']);
            $field('nomor_kk', 'Nomor KK', $t, 'text', true, ['attr' => 'inputmode="numeric" maxlength="16" pattern="[0-9]{16}" title="Nomor KK terdiri dari 16 digit angka"', 'hint' => '16 digit angka.']);
            ?>
            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-700">Kabupaten/kota tempat lahir <span class="text-rose-600" aria-hidden="true">*</span></span>
                <input type="text" value="<?= html_escape($calon->tempat_lahir ?? ''); ?>" disabled class="<?= $inputCls; ?>">
                <span class="mt-1.5 block text-xs text-slate-500">Identitas awal akun; hubungi admin jika perlu dikoreksi.</span>
            </label>
            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal lahir <span class="text-rose-600" aria-hidden="true">*</span></span>
                <input type="date" value="<?= html_escape($calon->tanggal_lahir ?? ''); ?>" disabled class="<?= $inputCls; ?>">
                <span class="mt-1.5 block text-xs text-slate-500">Identitas awal akun; hubungi admin jika perlu dikoreksi.</span>
            </label>
            <?php
            $field('jenis_kelamin', 'Jenis kelamin', $t, 'select', true, ['options' => $opsi['jenis_kelamin'] ?? []]);
            $field('agama', 'Agama', $t, 'select', true, ['options' => $opsi['agama'] ?? []]);
            $field('kewarganegaraan', 'Kewarganegaraan', $t, 'select', true, ['options' => $opsi['kewarganegaraan'] ?? []]);
            $field('anak_ke', 'Anak ke-', $t, 'number', false, ['attr' => 'inputmode="numeric" min="1" max="30"']);
            $field('jumlah_saudara', 'Jumlah saudara', $t, 'number', false, ['attr' => 'inputmode="numeric" min="0" max="30"']);
            $field('hobi', 'Hobi', $t);
            $field('kebutuhan_khusus', 'Kebutuhan khusus', $t, 'select', false, ['options' => $opsi['kebutuhan_khusus'] ?? []]);
            ?>
        </div>
        <?php $navTab('biodata', true); ?>
    </form>
    <?php $close(); ?>

    <!-- 2. Alamat -->
    <?php $open('alamat', 'Alamat Domisili', 'Alamat tempat tinggal calon santri.', 'ph--map-pin-area', 'alamat'); ?>
    <form method="post" action="<?= site_url('santri/pendaftaran/simpan/alamat'); ?>" class="space-y-6" novalidate>
        <?php $hidden(); ?>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php
            $t = 'alamat_santri';
            $wilayah('alamat', 0, 'provinsi', 'Provinsi', $v($t, 'provinsi'), true);
            $wilayah('alamat', 1, 'kabupaten_kota', 'Kabupaten/kota', $v($t, 'kabupaten_kota'), true);
            $wilayah('alamat', 2, 'kecamatan', 'Kecamatan', $v($t, 'kecamatan'), true);
            $wilayah('alamat', 3, 'desa_kelurahan', 'Desa/kelurahan', $v($t, 'desa_kelurahan'), true);
            $field('rt', 'RT', $t, 'text', false, ['attr' => 'inputmode="numeric" maxlength="3"']);
            $field('rw', 'RW', $t, 'text', false, ['attr' => 'inputmode="numeric" maxlength="3"']);
            $field('kode_pos', 'Kode pos', $t, 'text', true, ['attr' => 'inputmode="numeric" maxlength="5" pattern="[0-9]{5}" title="Kode pos terdiri dari 5 digit angka" autocomplete="postal-code"', 'hint' => '5 digit angka.']);
            $field('alamat_jalan', 'Alamat', $t, 'textarea', true, ['span' => 'sm:col-span-2 lg:col-span-3', 'hint' => 'Nama jalan, dusun, atau nomor rumah.']);
            ?>
        </div>
        <?php $navTab('alamat', true); ?>
    </form>
    <?php $close(); ?>

    <!-- 3. Orang tua / wali -->
    <?php
    $stAyah = (string) $v('data_orang_tua', 'status_ayah');
    $stIbu  = (string) $v('data_orang_tua', 'status_ibu');
    $stWali = (string) $v('data_orang_tua', 'status_wali');

    $ayahHidup = ($stAyah === 'hidup');
    $ibuHidup  = ($stIbu === 'hidup');
    $waliWajib = ($stAyah !== '' && $stIbu !== '' && !$ayahHidup && !$ibuHidup);
    if ($waliWajib && $stWali === '') { $stWali = 'lainnya'; }
    if (($stWali === 'sama_ayah' && !$ayahHidup) || ($stWali === 'sama_ibu' && !$ibuHidup)) { $stWali = ''; }

    $opsiWali = [
        'sama_ayah' => ['Sama dengan ayah kandung', $ayahHidup],
        'sama_ibu'  => ['Sama dengan ibu kandung', $ibuHidup],
        'lainnya'   => ['Lainnya', true],
    ];
    $open('orang-tua', 'Data Orang Tua / Wali', 'Pilih status ayah dan ibu kandung. Data lengkap hanya diperlukan jika berstatus hidup.', 'ph--users-three', 'orang-tua');
    ?>
    <form id="form-orang-tua" method="post" action="<?= site_url('santri/pendaftaran/simpan/orang-tua'); ?>" class="space-y-6" novalidate>
        <?php $hidden(); ?>

        <?php foreach (['ayah' => 'Ayah Kandung', 'ibu' => 'Ibu Kandung'] as $key => $judul):
            $sebut    = strtolower($judul);
            $hidupIni = ($key === 'ayah') ? $ayahHidup : $ibuHidup;
        ?>
            <div>
                <h3 class="mb-3 flex items-center gap-2 text-sm font-bold text-slate-800">
                    <span class="icon-[ph--user-circle] text-lg text-emerald-700" aria-hidden="true"></span><?= html_escape($judul); ?>
                </h3>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <?php
                    $field('status_' . $key, 'Status ' . $sebut, 'data_orang_tua', 'select', true, ['options' => $opsi['status_hidup'] ?? []]);
                    $field('nama_' . $key, 'Nama ' . $sebut, 'data_orang_tua', 'text', true);
                    ?>
                    <div data-detail="<?= $key; ?>" class="<?= $hidupIni ? 'contents' : 'hidden'; ?>"><?php $rincianOrtu($key, $sebut); ?></div>
                </div>
            </div>
            <div class="h-px bg-slate-100"></div>
        <?php endforeach; ?>

        <!-- Wali -->
        <div>
            <h3 class="mb-1 flex items-center gap-2 text-sm font-bold text-slate-800">
                <span class="icon-[ph--user-circle-plus] text-lg text-emerald-700" aria-hidden="true"></span>Wali
            </h3>
            <p id="wali-hint" class="mb-3 text-xs text-slate-500"><?= $waliWajib ? 'Wajib diisi karena ayah dan ibu kandung tidak berstatus hidup.' : 'Opsional. Pilih jika santri memiliki wali.'; ?></p>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-semibold text-slate-700">Status wali <span class="req-star text-rose-600<?= $waliWajib ? '' : ' hidden'; ?>" aria-hidden="true">*</span></span>
                    <select name="status_wali" <?= $ro ? 'disabled ' : ''; ?>class="<?= $inputCls; ?>">
                        <option value="">Pilih</option>
                        <?php foreach ($opsiWali as $nilai => $info): ?>
                            <option value="<?= $nilai; ?>"<?= $stWali === $nilai ? ' selected' : ''; ?><?= $info[1] ? '' : ' hidden disabled'; ?>><?= html_escape($info[0]); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <p id="wali-note" class="rounded-xl border border-sky-200 bg-sky-50 px-3 py-2.5 text-sm text-sky-800 sm:col-span-2 <?= in_array($stWali, ['sama_ayah', 'sama_ibu'], true) ? '' : 'hidden'; ?>">
                    Data wali akan disalin dari data <?= $stWali === 'sama_ibu' ? 'ibu' : 'ayah'; ?> kandung.
                </p>

                <div data-detail="wali" class="<?= $stWali === 'lainnya' ? 'contents' : 'hidden'; ?>">
                    <?php $field('nama_wali', 'Nama wali', 'data_orang_tua', 'text', true); ?>
                    <?php $field('hubungan_wali', 'Hubungan dengan wali', 'data_orang_tua', 'text', true, ['attr' => 'maxlength="100"', 'hint' => 'Contoh: paman, nenek, atau wali lainnya.']); ?>
                    <?php $rincianOrtu('wali', 'wali'); ?>
                </div>
            </div>
        </div>
        <?php $navTab('orang-tua', true); ?>
    </form>
    <?php $close(); ?>

    <!-- 4. Sekolah asal -->
    <?php
    $nsmTersimpan   = trim((string) $v('data_sekolah_asal', 'nsm'));
    $tampilNsm      = $nsmTersimpan !== '' || preg_match('/' . $polaMadrasah . '/i', (string) $v('data_sekolah_asal', 'nama_sekolah'));
    $defaultJenjang = count($opsiJenjangSekolah) === 1 ? (string) key($opsiJenjangSekolah) : '';
    $t = 'data_sekolah_asal';
    $open('sekolah-asal', 'Data Sekolah Asal', 'Informasi sekolah terakhir.', 'ph--student', 'sekolah-asal');
    ?>
    <form method="post" action="<?= site_url('santri/pendaftaran/simpan/sekolah-asal'); ?>" class="space-y-6" novalidate>
        <?php $hidden(); ?>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php
            $field('nama_sekolah', 'Nama sekolah', $t, 'text', true);
            $field('npsn', 'NPSN', $t, 'text', false, ['attr' => 'inputmode="numeric" maxlength="8" pattern="[0-9]{8}" title="NPSN terdiri dari 8 digit angka"', 'hint' => 'Opsional; isi 8 digit angka jika diketahui.']);
            ?>
            <!-- NSM: hanya tampil untuk madrasah dan tetap opsional -->
            <div id="wrap-nsm" class="<?= $tampilNsm ? '' : 'hidden'; ?>">
                <?php $field('nsm', 'NSM (khusus madrasah)', $t, 'text', false, ['attr' => 'inputmode="numeric" maxlength="12" pattern="[0-9]{12}" title="NSM terdiri dari 12 digit angka" placeholder="12 digit angka"', 'hint' => 'Opsional; isi 12 digit angka jika diketahui.']); ?>
            </div>
            <?php
            $field('jenjang_sekolah', 'Jenjang sekolah', $t, 'select', true, ['options' => $opsiJenjangSekolah, 'default' => $defaultJenjang]);
            $field('status_sekolah', 'Status sekolah', $t, 'select', true, ['options' => $opsi['status_sekolah'] ?? []]);
            $wilayah('sekolah', 0, 'provinsi_sekolah', 'Provinsi sekolah', $v($t, 'provinsi_sekolah'), true);
            $wilayah('sekolah', 1, 'kabupaten_sekolah', 'Kabupaten/kota sekolah', $v($t, 'kabupaten_sekolah'), true);
            $wilayah('sekolah', 2, 'kecamatan_sekolah', 'Kecamatan sekolah', $v($t, 'kecamatan_sekolah'), true);
            $field('tahun_lulus', 'Tahun lulus', $t, 'number', true, ['attr' => 'inputmode="numeric" min="1990" max="' . ((int) date('Y') + 1) . '"']);
            ?>
        </div>
        <?php $navTab('sekolah-asal', true); ?>
    </form>
    <?php $close(); ?>

    <!-- 5. Berkas -->
    <?php
    $kodeKtp  = ['ktp_ayah', 'ktp_ibu', 'ktp_wali'];
    $ktpAktif = $aturanOrtu['ktp'] ?? [];
    $ketKtp   = [
        'ktp_ayah' => 'Wajib karena ayah kandung berstatus hidup.',
        'ktp_ibu'  => 'Wajib karena ibu kandung berstatus hidup.',
        'ktp_wali' => 'Wajib karena wali memiliki data tersendiri.',
    ];

    /* Normalisasi kode (KTP_AYAH → ktp_ayah). KTP hanya tampil jika berlaku menurut status orang tua/wali. */
    $daftarBerkas = [];
    $adaJenisKtp  = $adaKtpAktif = false;
    foreach ($jenis_berkas as $j) {
        $j->_kode_normal = strtolower(trim((string) $j->kode));
        if (in_array($j->_kode_normal, $kodeKtp, true)) {
            $adaJenisKtp = true;
            if (empty($ktpAktif[$j->_kode_normal])) { continue; }
            $adaKtpAktif = true;
        }
        $daftarBerkas[] = $j;
    }

    $open('berkas', 'Unggah Berkas', 'Unggah dokumen pada kartu masing-masing sesuai format dan ukuran yang ditetapkan.', 'ph--files', 'berkas');

    if ($adaJenisKtp && !$adaKtpAktif) {
        echo '<div class="mb-4">';
        $alert('border-sky-200 bg-sky-50 text-sky-800', 'ph--info-fill',
            'Tidak ada KTP orang tua/wali yang wajib diunggah berdasarkan status yang tersimpan. Jika status baru saja diubah, pastikan data pada bagian '
            . '<a href="#orang-tua" class="font-semibold underline-offset-2 hover:underline">Orang tua/wali</a> sudah disimpan.');
        echo '</div>';
    }
    ?>

    <?php if (empty($daftarBerkas)): ?>
        <div class="py-8 text-center">
            <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-slate-100 text-slate-400"><span class="icon-[ph--files] text-3xl" aria-hidden="true"></span></span>
            <p class="mt-3 text-sm font-semibold text-slate-800">Belum ada berkas yang perlu diunggah</p>
            <p class="mt-1 text-sm text-slate-500">Daftar dokumen akan tampil setelah ditetapkan oleh panitia.</p>
        </div>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($daftarBerkas as $j):
                $b        = $berkas[$j->id] ?? null;
                $kode     = $j->_kode_normal;
                $isKtp    = in_array($kode, $kodeKtp, true);
                $wajib    = $isKtp ? !empty($ktpAktif[$kode]) : ((int) $j->wajib === 1); // KTP mengikuti status orang tua/wali
                $wajibCls = $wajib ? $merah : $biru;
                $formatD  = array_filter(array_map('trim', explode(',', strtolower($j->format_diizinkan ?: 'pdf,jpg,jpeg,png'))));
                $accept   = '.' . implode(',.', $formatD);
            ?>
                <div class="space-y-3 rounded-2xl border border-slate-200 p-3.5 sm:p-4">
                    <div class="flex items-start gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl <?= $b ? 'bg-emerald-50 text-emerald-600' : ($wajib ? 'bg-rose-50 text-rose-600' : 'bg-sky-50 text-sky-600'); ?>">
                            <span class="<?= $b ? 'icon-[ph--file-text]' : 'icon-[ph--file-dashed]'; ?> text-2xl" aria-hidden="true"></span>
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="flex flex-wrap items-center gap-2 font-semibold text-slate-800">
                                <?= html_escape($j->nama_berkas); ?>
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold <?= $wajibCls; ?>"><?= $wajib ? 'Wajib' : 'Opsional'; ?></span>
                            </p>
                            <p class="mt-0.5 text-xs text-slate-500"><?= html_escape(strtoupper(implode(', ', $formatD))); ?>, maksimal <?= (int) $j->ukuran_maks_mb; ?> MB</p>
                            <?php if ($isKtp): ?>
                                <p class="mt-0.5 text-xs text-slate-500"><?= html_escape($ketKtp[$kode] ?? 'Kewajiban mengikuti status orang tua/wali.'); ?></p>
                            <?php endif; ?>

                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <?php if ($b): ?>
                                    <?= $badgeBerkas($b->status_verifikasi); ?>
                                <?php else: ?>
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?= $wajib ? $merah : $warnaNetral; ?>">Belum diunggah</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($b): ?>

                                <?php
                                $ekstensiBerkas = strtolower(
                                    pathinfo($b->nama_file_asli ?? '', PATHINFO_EXTENSION)
                                );

                                $isImage = in_array($ekstensiBerkas, [
                                    'jpg', 'jpeg', 'png', 'webp'
                                ], true);

                                $isPdf = $ekstensiBerkas === 'pdf';

                                $labelLihat = $isImage
                                    ? 'Lihat'
                                    : ($isPdf ? 'Lihat' : 'Lihat');

                                $iconLihat = $isImage
                                    ? 'icon-[ph--eye]'
                                    : ($isPdf ? 'icon-[ph--eye]' : 'icon-[ph--eye]');
                                ?>

                                <p class="mt-2 break-all text-sm text-slate-600">
                                    <?= html_escape($b->nama_file_asli); ?>
                                </p>

                                <?php if (!empty($b->catatan_verifikasi)): ?>
                                    <p class="mt-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs leading-5 text-rose-700">
                                        Catatan panitia:
                                        <?= html_escape($b->catatan_verifikasi); ?>
                                    </p>
                                <?php endif; ?>

                                <div class="-ml-3 mt-2 flex flex-wrap items-center gap-1">

                                    <!-- Lihat Berkas -->
                                    <a
                                        href="<?= site_url('santri/pendaftaran/berkas/' . (int) $b->id); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-10 items-center gap-1.5 rounded-lg px-3 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50 <?= $fokus; ?> focus-visible:ring-emerald-600/20"
                                    >
                                        <span class="<?= $iconLihat; ?> text-base" aria-hidden="true"></span>
                                        <?= $labelLihat; ?>
                                    </a>

                                    <?php if (!$ro): ?>
                                        <form
                                            method="post"
                                            action="<?= site_url('santri/pendaftaran/hapus-berkas/' . (int) $b->id); ?>"
                                            data-confirm
                                            data-confirm-title="Hapus berkas?"
                                            data-confirm-message="Berkas ini akan dihapus dan tidak dapat dikembalikan. Anda perlu mengunggah ulang jika masih dibutuhkan."
                                            data-confirm-label="Ya, hapus"
                                        >
                                            <?php $hidden(); ?>

                                            <button
                                                type="submit"
                                                class="inline-flex min-h-10 cursor-pointer items-center gap-1.5 rounded-lg px-3 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 <?= $fokus; ?> focus-visible:ring-rose-500/20"
                                            >
                                                <span class="icon-[ph--trash] text-base" aria-hidden="true"></span>
                                                Hapus
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                </div>

                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!$ro): ?>
                        <form method="post" enctype="multipart/form-data" action="<?= site_url('santri/pendaftaran/unggah_berkas'); ?>" class="flex flex-col gap-2 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-3 sm:flex-row sm:items-center">
                            <?php $hidden(); ?>
                            <input type="hidden" name="jenis_berkas_id" value="<?= (int) $j->id; ?>">
                            <div class="flex min-w-0 flex-1 flex-col gap-2 sm:flex-row sm:items-center">
                                <label class="relative inline-flex min-h-11 w-fit shrink-0 cursor-pointer items-center justify-center overflow-hidden rounded-xl bg-emerald-700 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800">
                                    <input id="berkas-<?= (int) $j->id; ?>" type="file" name="berkas" required accept="<?= html_escape($accept); ?>" data-max="<?= (int) $j->ukuran_maks_mb; ?>"
                                           aria-label="Pilih file <?= html_escape($j->nama_berkas); ?>"
                                           class="peer absolute inset-0 z-10 size-full cursor-pointer opacity-0 focus:outline-none">
                                    <span class="pointer-events-none inline-flex items-center gap-2 peer-focus-visible:ring-4 peer-focus-visible:ring-emerald-300/70">
                                        <span class="icon-[ph--paperclip-bold] text-base" aria-hidden="true"></span>Pilih berkas
                                    </span>
                                </label>
                                <span data-file-name class="min-w-0 break-all text-xs font-medium text-slate-500">Belum ada berkas dipilih</span>
                            </div>
                            <button type="submit" data-busy data-upload-submit data-upload-text="<?= $b ? 'Ganti berkas' : 'Unggah berkas'; ?>" disabled class="<?= $btnPrimer; ?> shrink-0 disabled:bg-slate-300 disabled:text-slate-600 disabled:shadow-none disabled:hover:bg-slate-300 dark:disabled:bg-slate-700 dark:disabled:text-slate-400 dark:disabled:hover:bg-slate-700">
                                <span class="icon-[ph--upload-simple-bold] text-base" aria-hidden="true"></span><span data-upload-label>Pilih berkas dulu</span>
                            </button>
                            <p data-file-error role="alert" class="hidden text-xs font-semibold text-rose-600 sm:basis-full"></p>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="mt-5"><?php $navTab('berkas'); ?></div>
    <?php $close(); ?>

    <!-- 6. Pemeriksaan dan pengiriman -->
    <?php $open('kirim', 'Pemeriksaan dan Pengiriman', 'Periksa kembali semua data sebelum mengirim.', 'ph--paper-plane-tilt'); ?>
    <p class="text-sm leading-6 text-slate-600">Setelah dikirim, pendaftaran masuk ke pemeriksaan administrasi dan tidak dapat diubah kecuali panitia membuka revisi.</p>

    <!-- Daftar periksa kelengkapan -->
    <ul class="mt-4 divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200" aria-label="Kelengkapan data">
        <?php foreach ($daftarBagian as $k => $teks):
            $lengkapIni = isset($kel[$k]) && !$kel[$k];
        ?>
            <li class="flex items-center justify-between gap-3 px-4 py-3">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full <?= $lengkapIni ? 'bg-emerald-600 text-white' : 'bg-amber-100 text-amber-700'; ?>">
                        <span class="<?= $lengkapIni ? 'icon-[ph--check-bold]' : 'icon-[ph--warning-bold]'; ?> text-base" aria-hidden="true"></span>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800"><?= html_escape($teks); ?></p>
                        <p class="mt-0.5 text-xs <?= $lengkapIni ? 'text-emerald-700' : 'text-amber-700'; ?>">
                            <?= $lengkapIni ? 'Lengkap' : html_escape(!empty($kel[$k]) ? implode(', ', $kel[$k]) : 'Belum diisi'); ?>
                        </p>
                    </div>
                </div>
                <?php if (!$lengkapIni): ?>
                    <a href="#<?= $k; ?>" class="shrink-0 rounded-lg px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50">Lengkapi</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php
    $barisStatus = [
        ['Status pendaftaran', $badge($statusMap, $status, '-')],
        ['Seleksi administrasi', $badge($administrasiMap, $p->hasil_administrasi ?? '', 'Belum ada data')],
        ['Tes seleksi', $badge($tesMap, $p->hasil_tes ?? '', 'Belum ada data')],
    ];
    ?>
    <div class="mt-4 space-y-3.5 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
        <?= implode('<div class="h-px bg-slate-200"></div>', array_map(function ($r) {
            return '<div class="flex items-center justify-between gap-3"><p class="text-sm font-semibold text-slate-800">' . $r[0] . '</p>' . $r[1] . '</div>';
        }, $barisStatus)); ?>
    </div>

    <?php if (!$ro && $status === 'draft'): ?>
        <div class="mt-4">
            <?php if ($semuaLengkap): ?>
                <?php $alert('border-emerald-200 bg-emerald-50 text-emerald-800', 'ph--check-circle-fill', 'Semua data wajib sudah lengkap. Kamu bisa mengirim pendaftaran.'); ?>
            <?php else: ?>
                <?php $alert('border-amber-200 bg-amber-50 text-amber-900', 'ph--warning-fill', 'Masih ada data wajib yang belum lengkap. Lengkapi bagian bertanda peringatan di atas sebelum mengirim.'); ?>
            <?php endif; ?>
        </div>

        <form method="post" action="<?= site_url('santri/pendaftaran/kirim'); ?>" class="mt-4 space-y-4 border-t border-slate-100 pt-4">
            <?php $hidden(); ?>
            <label class="flex min-h-12 cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 text-sm text-slate-600 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50">
                <input type="checkbox" name="konfirmasi" value="1" required class="mt-0.5 size-5 shrink-0 cursor-pointer rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <span>Saya menyatakan seluruh data dan dokumen yang diisi sudah benar.</span>
            </label>
            <button type="submit" data-busy class="<?= $btnPrimer; ?> w-full sm:w-auto">
                <span class="icon-[ph--paper-plane-tilt-bold] text-lg" aria-hidden="true"></span>Kirim pendaftaran
            </button>
        </form>
    <?php elseif ($status !== 'draft' && !$ro): ?>
        <div class="mt-4"><?php $alert('border-sky-200 bg-sky-50 text-sky-900', 'ph--info-fill', 'Data revisi tersimpan pada formulir. Tidak ada tombol kirim ulang di tahap ini; panitia akan meninjau pembaruan sesuai alur verifikasi.'); ?></div>
    <?php endif; ?>
    <div class="mt-5"><?php $navTab('kirim'); ?></div>
    <?php $close(); ?>

    <!-- Riwayat -->
    <?php if (count($riwayat) > 1): ?>
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-start gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600"><span class="icon-[ph--clock-counter-clockwise] text-xl" aria-hidden="true"></span></span>
                <div class="min-w-0">
                    <h2 class="text-base font-bold text-slate-900">Riwayat Pendaftaran</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Pendaftaran pada periode sebelumnya.</p>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($riwayat as $r): ?>
                    <div class="flex flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-800"><?= html_escape($r->nama_periode ?? '-'); ?></p>
                            <p class="mt-1 text-sm text-slate-500"><?= html_escape($r->no_pendaftaran); ?></p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <?= $badge($statusMap, $r->status_pendaftaran, $r->status_pendaftaran); ?>
                            <?= $badge($akhirMap, $r->status_akhir, $r->status_akhir); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

<?php endif; ?>

</div>

<script>
/* Tombol kirim/simpan: cegah klik ganda dan beri umpan balik (berlaku juga saat belum ada pendaftaran) */
(function () {
    'use strict';

    document.addEventListener('submit', function (e) {
        var b = e.submitter;
        if (!b || !b.hasAttribute('data-busy')) { return; }
        var form = e.target;
        setTimeout(function () {
            if (e.defaultPrevented || !form.isConnected) { return; }
            b.dataset.html = b.innerHTML;
            b.disabled = true;
            b.innerHTML = '<span class="icon-[ph--circle-notch] animate-spin text-lg" aria-hidden="true"></span>Memproses...';
        }, 0);
    });

    /* Tombol Back browser (bfcache): pulihkan tombol yang tadinya dikunci */
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) { return; }
        document.querySelectorAll('[data-busy][data-html]').forEach(function (b) {
            b.innerHTML = b.dataset.html;
            b.disabled = false;
            delete b.dataset.html;
        });
    });
})();
</script>

<?php if ($p): ?>
<script>
(function () {
    'use strict';

    var api    = <?= json_encode(site_url('santri/pendaftaran/wilayah_api')); ?>;
    var locked = <?= $ro ? 'true' : 'false'; ?>;
    var cache  = {};
    var kinds  = ['provinces', 'regencies', 'districts', 'villages'];
    var names  = ['provinsi', 'kabupaten/kota', 'kecamatan', 'desa/kelurahan'];

    /* ---------- Data wilayah (cache per halaman) ---------- */
    function fetchRows(path) {
        if (!cache[path]) {
            cache[path] = fetch(api + '?path=' + encodeURIComponent(path), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { if (!r.ok) { throw new Error('HTTP ' + r.status); } return r.json(); })
                .then(function (j) {
                    var rows = Array.isArray(j) ? j : j.data;
                    if (!Array.isArray(rows)) { throw new Error('Format data wilayah tidak sesuai'); }
                    return rows;
                })
                .catch(function (e) { delete cache[path]; throw e; });
        }
        return cache[path];
    }

    function regionId(select) {
        var opt = select.options[select.selectedIndex];
        return opt ? (opt.dataset.regionId || '') : '';
    }

    function reset(select, text) {
        select.innerHTML = '';
        select.appendChild(new Option(text, ''));
        select.disabled = true;
    }

    function fill(select, rows, placeholder, selected) {
        select.innerHTML = '';
        select.appendChild(new Option(placeholder, ''));
        rows.slice().sort(function (a, b) { return a.name.localeCompare(b.name, 'id', { sensitivity: 'base' }); }).forEach(function (row) {
            var opt = new Option(row.name, row.name);
            opt.dataset.regionId = row.code || row.id || '';
            if (selected && row.name.toLocaleLowerCase('id') === selected.toLocaleLowerCase('id')) { opt.selected = true; }
            select.appendChild(opt);
        });
        select.disabled = locked;
    }

    async function load(chain, level, parentId, selected) {
        var sel = chain[level];
        if (!sel || sel.tagName !== 'SELECT') { return; }

        for (var i = level + 1; i < chain.length; i++) {
            if (chain[i].tagName === 'SELECT') { reset(chain[i], 'Pilih ' + names[i - 1] + ' terlebih dahulu'); }
        }
        if (level > 0 && !parentId) { reset(sel, 'Pilih ' + names[level - 1] + ' terlebih dahulu'); return; }

        reset(sel, 'Memuat ' + names[level] + '...');
        try {
            var rows = await fetchRows(level === 0 ? 'provinces.json' : kinds[level] + '/' + parentId + '.json');
            fill(sel, rows, 'Pilih ' + names[level], selected);

            var next = chain[level + 1];
            if (selected && next && next.tagName === 'SELECT') {
                await load(chain, level + 1, regionId(sel), next.dataset.selected || '');
            }
        } catch (e) {
            reset(sel, 'Referensi wilayah lokal gagal dimuat. Muat ulang halaman.');
        }
    }

    /* ---------- Inisialisasi semua rantai wilayah ---------- */
    var groups = {};
    document.querySelectorAll('select[data-chain]').forEach(function (s) {
        (groups[s.dataset.chain] = groups[s.dataset.chain] || [])[parseInt(s.dataset.level, 10)] = s;
    });

    Object.keys(groups).forEach(function (g) {
        var chain = groups[g];
        chain.forEach(function (sel, level) {
            if (level < chain.length - 1) {
                sel.addEventListener('change', function () { load(chain, level + 1, regionId(sel), ''); });
            }
        });
        load(chain, 0, '', chain[0].dataset.selected || '');
    });

    /* ---------- Isian angka: hanya digit (NIK, KK, kode pos, NPSN, NSM, RT, RW) ---------- */
    document.querySelectorAll('input[type="text"][inputmode="numeric"]').forEach(function (inp) {
        inp.addEventListener('input', function () {
            var bersih = inp.value.replace(/\D/g, '');
            if (bersih !== inp.value) { inp.value = bersih; }
        });
    });

    /* ---------- Orang tua / wali: tampilan dan kewajiban mengikuti status ---------- */
    var fo = document.getElementById('form-orang-tua');
    if (fo) {
        var blok = {
            ayah: fo.querySelector('[data-detail="ayah"]'),
            ibu:  fo.querySelector('[data-detail="ibu"]'),
            wali: fo.querySelector('[data-detail="wali"]')
        };
        var selWali  = fo.elements['status_wali'];
        var noteWali = document.getElementById('wali-note');
        var hintWali = document.getElementById('wali-hint');

        function nilai(nama) { var el = fo.elements[nama]; return el ? el.value : ''; }

        /* Tampilkan/sembunyikan rincian sesuai status orang tua/wali. */
        function setBlok(el, tampil) {
            if (!el) { return; }
            el.classList.toggle('hidden', !tampil);
            el.classList.toggle('contents', tampil);
            el.querySelectorAll('input, select, textarea').forEach(function (control) {
                control.disabled = locked || !tampil;
                // Kelengkapan wajib diperiksa saat tombol Kirim formulir ditekan,
                // bukan saat santri menyimpan satu bagian secara bertahap.
                control.required = false;
            });
            el.querySelectorAll('[data-req]').forEach(function (lab) {
                var star = lab.querySelector('.req-star');
                if (star) { star.classList.toggle('hidden', !tampil); }
            });
        }

        function sinkron() {
            var a = nilai('status_ayah'), i = nilai('status_ibu');
            var ayah = (a === 'hidup'), ibu = (i === 'hidup');
            var waliWajib = (a !== '' && i !== '' && !ayah && !ibu);

            setBlok(blok.ayah, ayah);
            setBlok(blok.ibu, ibu);

            if (selWali) {
                Array.prototype.forEach.call(selWali.options, function (o) {
                    var mati = (o.value === 'sama_ayah' && !ayah) || (o.value === 'sama_ibu' && !ibu);
                    o.hidden = mati;
                    o.disabled = mati;
                });
                if ((selWali.value === 'sama_ayah' && !ayah) || (selWali.value === 'sama_ibu' && !ibu)) { selWali.value = ''; }
                if (waliWajib && selWali.value === '') { selWali.value = 'lainnya'; }

                var star = selWali.parentNode.querySelector('.req-star');
                if (star) { star.classList.toggle('hidden', !waliWajib); }

                var w = selWali.value;
                setBlok(blok.wali, w === 'lainnya');

                if (noteWali) {
                    noteWali.classList.toggle('hidden', !(w === 'sama_ayah' || w === 'sama_ibu'));
                    noteWali.textContent = 'Data wali akan disalin dari data ' + (w === 'sama_ibu' ? 'ibu' : 'ayah') + ' kandung.';
                }
            }

            if (hintWali) {
                hintWali.textContent = waliWajib ? 'Wajib diisi karena ayah dan ibu kandung tidak berstatus hidup.' : 'Opsional. Pilih jika santri memiliki wali.';
            }
        }

        ['status_ayah', 'status_ibu', 'status_wali'].forEach(function (nama) {
            var el = fo.elements[nama];
            if (el) { el.addEventListener('change', sinkron); }
        });
        sinkron();
    }

    /* ---------- Sekolah asal: tampilkan NSM hanya untuk madrasah ---------- */
    var nsmWrap = document.getElementById('wrap-nsm');
    var namaSek = document.querySelector('input[name="nama_sekolah"]');
    var polaMdr = new RegExp(<?= json_encode($polaMadrasah); ?>, 'i');

    if (nsmWrap && namaSek) {
        var nsmInput = nsmWrap.querySelector('input');

        function cekMadrasah() {
            var tampil = polaMdr.test(namaSek.value) || (nsmInput && nsmInput.value.trim() !== '');
            nsmWrap.classList.toggle('hidden', !tampil);
            if (nsmInput) { nsmInput.disabled = locked || !tampil; }
        }

        namaSek.addEventListener('input', cekMadrasah);
        cekMadrasah();
    }

    /* ---------- Unggah berkas: cek ukuran file sebelum dikirim ---------- */
    document.querySelectorAll('input[type="file"][data-max]').forEach(function (inp) {
        inp.addEventListener('cancel', function () { inp.blur(); });
        inp.addEventListener('change', function () {
            var batasMb = parseInt(inp.dataset.max || '0', 10);
            var pesan   = inp.form ? inp.form.querySelector('[data-file-error]') : null;
            var tooBig  = batasMb && inp.files[0] && inp.files[0].size > batasMb * 1024 * 1024;
            var namaFile = inp.form ? inp.form.querySelector('[data-file-name]') : null;
            var tombol   = inp.form ? inp.form.querySelector('[data-upload-submit]') : null;

            if (tooBig) { inp.value = ''; }
            var dipilih = !!(inp.files && inp.files.length && !tooBig);
            if (namaFile) {
                namaFile.textContent = dipilih ? inp.files[0].name : 'Belum ada berkas dipilih';
                namaFile.classList.toggle('text-slate-500', !dipilih);
                namaFile.classList.toggle('font-medium', !dipilih);
                namaFile.classList.toggle('font-semibold', dipilih);
                namaFile.classList.toggle('text-emerald-800', dipilih);
            }
            if (tombol) {
                tombol.disabled = !dipilih;
                var labelTombol = tombol.querySelector('[data-upload-label]');
                if (labelTombol) labelTombol.textContent = dipilih ? tombol.dataset.uploadText : 'Pilih berkas dulu';
            }
            if (pesan) {
                pesan.textContent = tooBig ? 'Ukuran file melebihi ' + batasMb + ' MB. Pilih file yang lebih kecil.' : '';
                pesan.classList.toggle('hidden', !tooBig);
            }
            inp.blur();
        });
    });

    /* ---------- Tab bagian: hanya satu panel yang tampil ---------- */
    var nav    = document.getElementById('nav-bagian');
    var panels = {}, tabs = {};
    var KEY    = 'tab-pendaftaran';       // tab yang sedang dibuka
    var NEXT   = 'tab-pendaftaran-next';  // tujuan setelah "Simpan dan lanjutkan"
    var galat  = <?= (!empty($flash_error) || !empty($old_input)) ? 'true' : 'false'; ?>;
    var aktifCls = ['bg-emerald-50', 'text-emerald-800'];
    var flash = document.getElementById('santri-flash-alert');

    document.querySelectorAll('[data-panel]').forEach(function (s) { panels[s.id] = s; });
    if (nav) { nav.querySelectorAll('a[data-nav]').forEach(function (a) { tabs[a.dataset.nav] = a; }); }

    function pindahFlash(id) {
        var panel = panels[id];
        if (!flash || !panel || panel.children.length < 2) { return; }
        var content = panel.children[1];
        if (flash.parentElement !== content) { content.insertBefore(flash, content.firstChild); }
        flash.classList.remove('hidden');
    }

    function tampil(id, gulir) {
        if (!panels[id]) { return; }
        Object.keys(panels).forEach(function (k) {
            var on = (k === id), a = tabs[k];
            panels[k].classList.toggle('hidden', !on);
            if (!a) { return; }
            aktifCls.forEach(function (c) { a.classList.toggle(c, on); });
            a.classList.toggle('text-slate-600', !on);
            a.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) { nav.scrollTo({ left: a.offsetLeft - (nav.clientWidth - a.offsetWidth) / 2, behavior: 'smooth' }); }
        });
        pindahFlash(id);
        try { sessionStorage.setItem(KEY, id); } catch (e) {}
        if (gulir) {
            var scrollRoot = document.getElementById('santriContent');
            if (scrollRoot) {
                var rootRect = scrollRoot.getBoundingClientRect();
                var panelRect = panels[id].getBoundingClientRect();
                var offset = 16;
                var targetTop = scrollRoot.scrollTop + panelRect.top - rootRect.top - offset;
                scrollRoot.scrollTo({ top: Math.max(0, targetTop), behavior: 'smooth' });
            } else {
                panels[id].scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }

    /* Tab di navigasi, tautan #bagian, dan tombol Kembali/Lanjutkan */
    document.addEventListener('click', function (e) {
        var g  = e.target.closest('[data-goto], a[href^="#"]');
        var id = !g ? '' : (g.dataset.goto || g.getAttribute('href').slice(1));
        if (!panels[id]) { return; }
        e.preventDefault();
        tampil(id, true);
        history.replaceState(null, '', '#' + id);
    });

    /* "Simpan dan lanjutkan": catat tab tujuan hanya jika validasi browser lolos (event submit) */
    document.addEventListener('submit', function (e) {
        var b = e.submitter;
        if (b && b.dataset.lanjut) { try { sessionStorage.setItem(NEXT, b.dataset.lanjut); } catch (x) {} }
    });

    /* Tab awal: tujuan setelah simpan (kecuali ada galat) → URL → tab terakhir → biodata */
    var awal = '';
    try { awal = galat ? '' : (sessionStorage.getItem(NEXT) || ''); sessionStorage.removeItem(NEXT); } catch (e) {}
    if (!panels[awal]) { awal = location.hash.slice(1); }
    if (!panels[awal]) { try { awal = sessionStorage.getItem(KEY) || ''; } catch (e) { awal = ''; } }
    tampil(panels[awal] ? awal : 'biodata', false);

    // Setelah redirect simpan/kirim, bawa alert ke area terlihat pada ponsel.
    // Browser memulai halaman hasil redirect dari scroll paling atas.
    if (flash && !flash.classList.contains('hidden')) {
        var scrollRoot = document.getElementById('santriContent');
        if (scrollRoot) {
            requestAnimationFrame(function () {
                var rootRect = scrollRoot.getBoundingClientRect();
                var flashRect = flash.getBoundingClientRect();
                var offset = 16;
                var targetTop = scrollRoot.scrollTop + flashRect.top - rootRect.top - offset;
                scrollRoot.scrollTo({ top: Math.max(0, targetTop), behavior: 'instant' });
            });
        }
    }
})();
</script>
<?php $this->load->view('shared/kabupaten_kota_search_script'); ?>
<?php endif; ?>
