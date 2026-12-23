<?php defined('BASEPATH') OR exit('No direct script access allowed');

/* ---------- Helper & data dasar ---------- */
$e   = function ($v) { return html_escape((string) ($v ?? '')); };
$st  = $settings ?? [];
$cfg = function ($key, $default) use ($st) { return !empty($st[$key]) ? $st[$key] : $default; };

$brand   = $cfg('nama_website', 'Penerimaan Santri Baru');
$pondok  = $cfg('nama_pesantren', 'Pondok Pesantren');
$logo    = $cfg('logo', null);
$favicon = $cfg('favicon', 'assets/img/favicon.png');

$errors = isset($errors) && is_array($errors) ? $errors : [];
$old    = isset($old) && is_array($old) ? $old : [];
$error  = isset($error) ? $error : '';

/* ---------- Tombol Bantuan (WhatsApp) ---------- */

// Ambil nomor WhatsApp dari pengaturan website
$waNumber = $this->db
    ->select('nilai')
    ->where('kunci', 'no_wa')
    ->get('pengaturan')
    ->row('nilai');

// Bersihkan nomor dari spasi, tanda +, strip, dan karakter lainnya
$waNumber = preg_replace('/\D+/', '', (string) $waNumber);

// Konversi nomor lokal 08xxx menjadi internasional 628xxx
if (substr($waNumber, 0, 1) === '0') {
    $waNumber = '62' . substr($waNumber, 1);
}

$waText = "Assalamu'alaikum, saya butuh bantuan terkait login di " . $brand . '.';

$waLink = !empty($waNumber)
    ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText)
    : '#';

/* ---------- Kelas bersama (sama dengan halaman login) ----------
   Ditulis utuh agar tidak terhapus oleh Tailwind. */
$card      = 'rounded-3xl bg-white shadow-2xl shadow-black/20 ring-1 ring-white/10';
$lbl       = 'mb-2 block text-xs font-bold text-slate-600';
$input_cls = 'h-12 w-full rounded-xl border-0 bg-slate-100 pl-11 pr-4 text-base font-semibold text-slate-800 outline-none ring-1 ring-transparent transition placeholder:font-medium placeholder:text-slate-400 hover:bg-slate-200/70 focus:bg-white focus:ring-2 focus:ring-emerald-500 sm:text-sm aria-invalid:bg-rose-50 aria-invalid:ring-rose-300 aria-invalid:hover:bg-rose-50 aria-invalid:focus:bg-white aria-invalid:focus:ring-rose-500';

$invalid = function ($name) use ($errors) {
    return isset($errors[$name]) ? 'true' : 'false';
};

// Menghubungkan input dengan pesan error / petunjuk untuk pembaca layar.
$describe = function ($name, $hasHint = false) use ($errors) {
    if (isset($errors[$name])) return ' aria-describedby="err-' . $name . '"';
    return $hasHint ? ' aria-describedby="hint-' . $name . '"' : '';
};

// Pesan error (server/JS) + hint opsional
$field_msg = function ($name, $hint = '') use ($errors) {
    $msg = isset($errors[$name]) ? trim(strip_tags($errors[$name])) : '';
    $out = '<p id="err-' . $name . '" role="alert" class="mt-2 flex items-start gap-1.5 text-xs font-bold text-rose-600' . ($msg === '' ? ' hidden' : '') . '">'
         . '<span class="icon-[ph--warning-circle-bold] mt-px size-4 shrink-0"></span>'
         . '<span data-msg>' . html_escape($msg) . '</span></p>';
    if ($hint !== '') {
        $out .= '<p id="hint-' . $name . '" class="mt-2 text-xs leading-5 text-slate-500' . ($msg !== '' ? ' hidden' : '') . '">' . html_escape($hint) . '</p>';
    }
    return $out;
};

$langkah = [
    ['Buat akun', 'Isi identitas awal, lalu masuk dengan NISN.'],
    ['Lengkapi formulir', 'Isi biodata, alamat, keluarga, sekolah, dan unggah berkas.'],
    ['Pantau seleksi', 'Lihat tahap dan hasil pendaftaran lewat akunmu.'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#022c22">
    <title><?= $e($title ?? 'Daftar'); ?> | PSB Al Lathifiyah Marzuqi</title>

    <link rel="icon" href="<?= base_url($favicon); ?>" type="image/png">

    <!-- Font (hapus 3 baris ini jika ingin memakai font sistem saja) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css'); ?>">
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif; }
        /* Pola bintang bersudut delapan, khas ornamen pesantren */
        .pola-bintang {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64' fill='none' stroke='white' stroke-opacity='.09'%3E%3Crect x='18' y='18' width='28' height='28'/%3E%3Crect x='18' y='18' width='28' height='28' transform='rotate(45 32 32)'/%3E%3C/svg%3E");
            -webkit-mask-image: linear-gradient(to bottom, #000 0%, transparent 85%);
                    mask-image: linear-gradient(to bottom, #000 0%, transparent 85%);
        }
    </style>
</head>
<body class="bg-emerald-950 text-slate-900 antialiased">

<div id="page" class="relative isolate flex min-h-dvh flex-col items-center justify-center overflow-x-clip px-4 pb-28 pt-10 sm:px-6">

    <!-- Latar -->
    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute -right-24 -top-24 size-96 rounded-full bg-lime-400/25 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-24 size-96 rounded-full bg-teal-500/25 blur-3xl"></div>
        <div class="pola-bintang absolute inset-0"></div>
    </div>

    <div class="w-full max-w-xl">

        <!-- Brand -->
        <a href="<?= base_url(); ?>" class="mx-auto mb-7 flex w-fit flex-col items-center gap-3 rounded-2xl text-center focus:outline-none focus-visible:ring-4 focus-visible:ring-lime-300/50">
            <span class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg shadow-black/20 ring-1 ring-white/20">
                <?php if ($logo): ?>
                    <img src="<?= base_url($logo); ?>" alt="<?= $e($brand); ?>" class="size-full object-contain p-2">
                <?php else: ?>
                    <span class="icon-[ph--graduation-cap-bold] size-7 text-emerald-700"></span>
                <?php endif; ?>
            </span>
            <span class="leading-tight">
                <span class="block text-base font-black tracking-tight text-white"><?= $e($brand); ?></span>
                <span class="mt-1 block text-xs font-medium text-emerald-100/70"><?= $e($pondok); ?></span>
            </span>
        </a>

        <!-- Kartu daftar -->
        <div class="<?= $card; ?> p-6 sm:p-8">

            <header class="mb-6">
                <h1 class="text-2xl font-black tracking-tighter text-slate-900">Buat akun baru</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan email dan nomor WhatsApp yang aktif agar informasi pendaftaran sampai ke kamu.</p>
            </header>

            <!-- Alur singkat -->
            <details class="group mb-6 rounded-2xl bg-slate-100">
                <summary class="flex cursor-pointer list-none items-center justify-between rounded-2xl px-4 py-3 text-xs font-bold text-slate-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-300/60 [&::-webkit-details-marker]:hidden">
                    Alur pendaftaran
                    <span class="icon-[ph--caret-down-bold] size-4 text-slate-400 transition group-open:rotate-180"></span>
                </summary>
                <ol class="space-y-3 border-t border-slate-200 px-4 py-4">
                    <?php foreach ($langkah as $i => $s): ?>
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-lg bg-lime-300 text-xs font-black text-emerald-950"><?= $i + 1; ?></span>
                            <p class="text-sm leading-6 text-slate-600"><span class="font-bold text-slate-800"><?= $s[0]; ?>.</span> <?= $s[1]; ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </details>

            <?php if (!empty($error)): ?>
                <div role="alert" class="mb-5 flex gap-3 rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700 ring-1 ring-rose-200">
                    <span class="icon-[ph--warning-circle-bold] mt-0.5 size-5 shrink-0"></span>
                    <p><?= $e($error); ?></p>
                </div>
            <?php endif; ?>

            <?php if (empty($status_pendaftaran['terbuka'])): ?>

                <?php
                // Kondisi: 'belum_dibuka' (oranye) atau 'ditutup' (merah)
                $kondisi = isset($status_pendaftaran['status']) ? $status_pendaftaran['status'] : 'ditutup';
                $p       = !empty($status_pendaftaran['periode']) ? $status_pendaftaran['periode'] : null;

                $kata_status = ($kondisi === 'belum_dibuka') ? 'belum dibuka' : 'sudah ditutup';
                if ($p) {
                    $gel   = trim((string) $p->gelombang);
                    $gel   = (stripos($gel, 'gelombang') === 0) ? $gel : 'Gelombang ' . $gel;
                    $judul = 'Pendaftaran Tahun Ajaran ' . $p->tahun_ajaran . ' ' . $gel . ' ' . $kata_status . '.';
                } else {
                    $judul = $status_pendaftaran['pesan'] ?? 'Pendaftaran belum tersedia.';
                }

                $tema = [
                    'belum_dibuka' => [
                        'box'    => 'bg-orange-50 text-orange-800 ring-1 ring-orange-200',
                        'icon'   => 'icon-[ph--hourglass-medium-bold] text-orange-600',
                        'lanjut' => 'Pantau terus informasi resmi dari panitia. Pendaftaran bisa dilakukan setelah jadwal dibuka, jadi siapkan NISN, email, dan nomor WhatsApp aktifmu dari sekarang.',
                    ],
                    'ditutup' => [
                        'box'    => 'bg-red-50 text-red-800 ring-1 ring-red-200',
                        'icon'   => 'icon-[ph--lock-key-bold] text-red-600',
                        'lanjut' => 'Pantau terus informasi resmi untuk pembukaan gelombang berikutnya, atau tanyakan ke panitia lewat tombol Bantuan. Kalau sudah punya akun, kamu tetap bisa masuk.',
                    ],
                ];
                $t = isset($tema[$kondisi]) ? $tema[$kondisi] : $tema['ditutup'];
                ?>

                <div role="alert" class="flex items-start gap-3 rounded-2xl p-4 text-sm font-medium leading-6 <?= $t['box']; ?>">
                    <span class="<?= $t['icon']; ?> mt-0.5 size-5 shrink-0"></span>
                    <div>
                        <p class="font-black"><?= $e($judul); ?></p>
                        <p class="mt-1 font-normal opacity-90"><?= $e($t['lanjut']); ?></p>
                    </div>
                </div>

            <?php else: ?>

                <?= form_open('register/proses', ['class' => 'space-y-5', 'autocomplete' => 'on', 'novalidate' => 'novalidate', 'id' => 'register-form']); ?>

                    <!-- NISN -->
                    <div>
                        <label for="nisn" class="<?= $lbl; ?>">NISN</label>
                        <div class="relative">
                            <span class="icon-[ph--identification-card-bold] pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"></span>
                            <input id="nisn" name="nisn" type="text" inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10"
                                   autocomplete="username" enterkeyhint="next"
                                   value="<?= $e($old['nisn'] ?? ''); ?>" placeholder="10 digit NISN"
                                   class="<?= $input_cls; ?>" aria-invalid="<?= $invalid('nisn'); ?>"<?= $describe('nisn', true); ?>>
                        </div>
                        <?= $field_msg('nisn', 'NISN dipakai sebagai username dan password awal.'); ?>
                        <a href="https://nisn.data.kemendikdasmen.go.id/" target="_blank" rel="noopener noreferrer"
                           class="mt-2 inline-flex items-center gap-1.5 rounded-md text-xs font-bold text-emerald-700 underline-offset-4 transition hover:text-emerald-900 hover:underline focus:outline-none focus-visible:ring-4 focus-visible:ring-lime-300/50">
                            <span class="icon-[ph--magnifying-glass-bold] size-4"></span>
                            Belum tahu NISN? Cek di situs Kemendikdasmen
                            <span class="icon-[ph--arrow-square-out-bold] size-3.5"></span>
                            <span class="sr-only">(buka di tab baru)</span>
                        </a>
                    </div>

                    <!-- Nama -->
                    <div>
                        <label for="nama_lengkap" class="<?= $lbl; ?>">Nama lengkap</label>
                        <div class="relative">
                            <span class="icon-[ph--user-bold] pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"></span>
                            <input id="nama_lengkap" name="nama_lengkap" type="text" maxlength="150"
                                   autocomplete="name" autocapitalize="words" enterkeyhint="next"
                                   value="<?= $e($old['nama_lengkap'] ?? ''); ?>" placeholder="Nama sesuai dokumen resmi"
                                   class="<?= $input_cls; ?>" aria-invalid="<?= $invalid('nama_lengkap'); ?>"<?= $describe('nama_lengkap'); ?>>
                        </div>
                        <?= $field_msg('nama_lengkap'); ?>
                    </div>

                    <!-- Tempat dan tanggal lahir: identitas akun, hanya dapat dikoreksi admin -->
                    <div>
                        <label for="tempat_lahir" class="<?= $lbl; ?>">Kabupaten/kota tempat lahir</label>
                        <?php $kotaLahir = trim((string) ($old['tempat_lahir'] ?? '')); ?>
                        <div class="relative" data-kabupaten-wrap>
                            <input type="hidden" name="tempat_lahir" value="<?= $e($kotaLahir); ?>" data-kabupaten-value>
                            <button id="tempat_lahir" type="button" data-kabupaten-trigger data-placeholder="Pilih kabupaten/kota" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kabkota-tempat-lahir"
                                    aria-invalid="<?= $invalid('tempat_lahir'); ?>"<?= $describe('tempat_lahir'); ?>
                                    class="<?= $input_cls; ?> relative flex items-center text-left pr-11">
                                <span class="icon-[ph--map-pin-bold] pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
                                <span data-kabupaten-label class="min-w-0 truncate <?= $kotaLahir !== '' ? 'text-slate-800' : 'text-slate-400'; ?>"><?= $e($kotaLahir !== '' ? $kotaLahir : 'Pilih kabupaten/kota'); ?></span>
                                <span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>
                            </button>
                            <div id="kabkota-tempat-lahir" data-kabupaten-panel hidden class="absolute z-50 mt-1 w-full rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                                <input type="search" data-kabupaten-query autocomplete="off" spellcheck="false" placeholder="Cari nama kabupaten/kota" aria-label="Cari kabupaten/kota" class="<?= $input_cls; ?> mb-2">
                                <div data-kabupaten-results role="listbox" class="max-h-56 overflow-y-auto rounded-xl"></div>
                                <span data-kabupaten-status class="block px-2 py-1.5 text-xs text-slate-500" aria-live="polite">Gunakan pencarian untuk menemukan pilihan.</span>
                            </div>
                        </div>
                        <?= $field_msg('tempat_lahir'); ?>
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="<?= $lbl; ?>">Tanggal lahir</label>
                        <div class="relative">
                            <span class="icon-[ph--calendar-blank-bold] pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"></span>
                            <input id="tanggal_lahir" name="tanggal_lahir" type="date" max="<?= date('Y-m-d'); ?>" autocomplete="bday" enterkeyhint="next"
                                   value="<?= $e($old['tanggal_lahir'] ?? ''); ?>" class="<?= $input_cls; ?>" aria-invalid="<?= $invalid('tanggal_lahir'); ?>"<?= $describe('tanggal_lahir'); ?>>
                        </div>
                        <?= $field_msg('tanggal_lahir'); ?>
                    </div>

                    <!-- Nomor WhatsApp -->
                    <div>
                        <label for="no_wa" class="<?= $lbl; ?>">WhatsApp aktif</label>
                        <div class="relative">
                            <span class="icon-[ph--whatsapp-logo-bold] pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"></span>
                            <input id="no_wa" name="no_wa" type="tel" inputmode="tel" maxlength="25"
                                   autocomplete="tel" enterkeyhint="next"
                                   value="<?= $e($old['no_wa'] ?? ''); ?>" placeholder="08xxxxxxxxxx"
                                   class="<?= $input_cls; ?>" aria-invalid="<?= $invalid('no_wa'); ?>"<?= $describe('no_wa'); ?>>
                        </div>
                        <?= $field_msg('no_wa'); ?>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="<?= $lbl; ?>">Email aktif</label>
                        <div class="relative">
                            <span class="icon-[ph--envelope-simple-bold] pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"></span>
                            <input id="email" name="email" type="email" inputmode="email" maxlength="190"
                                    autocomplete="email" autocapitalize="none" spellcheck="false" enterkeyhint="next"
                                    value="<?= $e($old['email'] ?? ''); ?>" placeholder="nama@gmail.com"
                                    class="<?= $input_cls; ?>" aria-invalid="<?= $invalid('email'); ?>"<?= $describe('email'); ?>>
                        </div>
                        <?= $field_msg('email'); ?>
                    </div>

                    <!-- Jenjang -->
                    <fieldset>
                        <legend class="<?= $lbl; ?>">Jenjang pilihan</legend>
                        <div class="grid grid-cols-2 gap-3">
                            <?php
                            $pilihan = ['MTs' => 'Madrasah Tsanawiyah', 'SMA' => 'Sekolah Menengah Atas'];
                            $dipilih = $old['jenjang'] ?? '';
                            foreach ($pilihan as $kode => $nama): ?>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="jenjang" value="<?= $kode; ?>" class="peer sr-only" <?= $dipilih === $kode ? 'checked' : ''; ?>>
                                    <span class="block rounded-2xl bg-slate-100 px-4 py-3 ring-1 ring-transparent transition hover:bg-slate-200/70 peer-checked:bg-lime-50 peer-checked:ring-2 peer-checked:ring-emerald-500 peer-focus-visible:ring-4 peer-focus-visible:ring-lime-300/50">
                                        <span class="block text-sm font-black text-slate-900"><?= $kode; ?></span>
                                        <span class="mt-0.5 block text-xs leading-4 text-slate-500"><?= $nama; ?></span>
                                    </span>
                                    <span class="icon-[ph--check-circle-fill] absolute right-3 top-3 size-5 text-emerald-600 opacity-0 transition peer-checked:opacity-100" aria-hidden="true"></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <?= $field_msg('jenjang'); ?>
                    </fieldset>

                    <!-- Info password -->
                    <div class="flex items-start gap-3 rounded-2xl bg-amber-50 p-4 text-sm leading-6 text-amber-900 ring-1 ring-amber-200">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700"><span class="icon-[ph--info-bold] size-4"></span></span>
                        <p class="pt-0.5">Password awal sama dengan NISN. Setelah berhasil masuk, segera ganti password agar akunmu lebih aman.</p>
                    </div>

                    <button type="submit" id="submit-btn"
                            class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-emerald-950 px-5 text-sm font-bold text-lime-300 shadow-lg shadow-emerald-950/25 transition hover:bg-emerald-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/30 active:scale-[.99] disabled:cursor-not-allowed disabled:opacity-70">
                        <span class="icon-[ph--circle-notch-bold] hidden size-5 animate-spin" data-spinner></span>
                        <span data-label>Buat akun</span>
                    </button>

                <?= form_close(); ?>

            <?php endif; ?>

            <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="<?= site_url('login'); ?>" class="font-bold text-emerald-700 underline-offset-4 transition hover:text-emerald-900 hover:underline">Masuk di sini</a>
            </p>
        </div>

        <!-- Di bawah kartu -->
        <div class="mt-6 flex flex-col items-center gap-3 text-center">
            <a href="<?= base_url(); ?>" class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 text-xs font-bold text-emerald-100/80 transition hover:text-lime-300 focus:outline-none focus-visible:ring-4 focus-visible:ring-lime-300/50">
                <span class="icon-[ph--arrow-left-bold] size-3.5"></span>
                Kembali ke beranda
            </a>
            <p class="text-xs font-medium text-emerald-100/60">&copy; <?= date('Y'); ?> <?= $e($pondok); ?></p>
        </div>
    </div>

    <!-- Tombol Bantuan mengambang -->
    <a href="<?= $e($waLink); ?>" target="_blank" rel="noopener noreferrer"
       aria-label="Bantuan via WhatsApp (buka di tab baru)"
       class="fixed bottom-4 right-4 z-40 inline-flex h-12 items-center gap-2.5 rounded-full bg-white py-1.5 pl-1.5 pr-4 text-sm font-bold text-emerald-950 shadow-xl shadow-black/25 ring-1 ring-slate-900/5 transition hover:-translate-y-0.5 hover:shadow-2xl focus:outline-none focus-visible:ring-4 focus-visible:ring-lime-300/60 sm:bottom-6 sm:right-6"
       style="margin-bottom: env(safe-area-inset-bottom, 0px);">
        <span class="relative flex size-9 items-center justify-center rounded-full bg-green-500 text-white">
            <span class="absolute inset-0 rounded-full bg-green-500 opacity-40 motion-safe:animate-ping" aria-hidden="true"></span>
            <span class="icon-[ph--whatsapp-logo-bold] relative size-5"></span>
        </span>
        Bantuan
    </a>
</div>

<?php $this->load->view('shared/kabupaten_kota_search_script'); ?>
<script>
(() => {
    const form = document.getElementById('register-form');
    if (!form) return;

    const fields = ['nisn', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'no_wa', 'email', 'jenjang'];
    const btn = document.getElementById('submit-btn');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const value = (f) => {
        if (f === 'jenjang') {
            const checked = form.querySelector('input[name="jenjang"]:checked');
            return checked ? checked.value : '';
        }
        if (f === 'tempat_lahir') {
            const selectedCity = form.querySelector('[data-kabupaten-value]');
            return selectedCity ? selectedCity.value.trim() : '';
        }
        return form.elements[f].value.trim();
    };

    const rules = {
        nisn: (v) => !v ? 'NISN wajib diisi.' : !/^\d{10}$/.test(v) ? 'NISN harus terdiri dari 10 digit angka.' : '',
        nama_lengkap: (v) => !v ? 'Nama lengkap wajib diisi.' : v.length < 3 ? 'Nama lengkap minimal 3 karakter.' : v.length > 150 ? 'Nama lengkap maksimal 150 karakter.' : '',
        tempat_lahir: (v) => !v ? 'Kabupaten/kota tempat lahir wajib diisi.' : v.length > 150 ? 'Nama kabupaten/kota terlalu panjang.' : '',
        tanggal_lahir: (v) => !v ? 'Tanggal lahir wajib diisi.' : v > new Date().toISOString().slice(0, 10) ? 'Tanggal lahir tidak boleh di masa depan.' : '',
        no_wa: (v) => !v ? 'Nomor WhatsApp wajib diisi.'
            : !/^[0-9+() .-]+$/.test(v) ? 'Gunakan angka saja, boleh diawali + atau memakai spasi dan tanda -.'
            : v.replace(/\D/g, '').length < 9 ? 'Nomor WhatsApp terlalu pendek.' : '',
        email: (v) => !v ? 'Email wajib diisi.' : !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? 'Format email belum benar, contoh: nama@email.com.' : '',
        jenjang: (v) => !v ? 'Pilih salah satu jenjang.' : '',
    };

    function show(field, message) {
        const err = document.getElementById('err-' + field);
        const hint = document.getElementById('hint-' + field);
        const input = document.getElementById(field);

        err.querySelector('[data-msg]').textContent = message;
        err.classList.toggle('hidden', !message);
        if (hint) hint.classList.toggle('hidden', !!message);

        if (input) {
            input.setAttribute('aria-invalid', message ? 'true' : 'false');
            if (message) input.setAttribute('aria-describedby', 'err-' + field);
            else if (hint) input.setAttribute('aria-describedby', 'hint-' + field);
            else input.removeAttribute('aria-describedby');
        }
    }

    function validate(field) {
        const message = rules[field](value(field));
        show(field, message);
        return !message;
    }

    const isShowingError = (f) => !document.getElementById('err-' + f).classList.contains('hidden');

    fields.forEach((field) => {
        const targets = field === 'jenjang'
            ? form.querySelectorAll('input[name="jenjang"]')
            : field === 'tempat_lahir'
                ? form.querySelectorAll('[data-kabupaten-value]')
            : [document.getElementById(field)];

        targets.forEach((el) => {
            el.addEventListener('input', () => { if (isShowingError(field)) validate(field); });
            el.addEventListener('change', () => { if (isShowingError(field)) validate(field); });
            if (field !== 'jenjang') {
                el.addEventListener('blur', () => { if (el.value.trim() !== '') validate(field); });
            }
        });
    });

    // NISN: hanya angka, maksimal 10 digit
    const nisn = document.getElementById('nisn');
    nisn.addEventListener('input', () => { nisn.value = nisn.value.replace(/\D/g, '').slice(0, 10); });

    function setLoading(on) {
        btn.disabled = on;
        btn.querySelector('[data-spinner]').classList.toggle('hidden', !on);
        btn.querySelector('[data-label]').textContent = on ? 'Memproses…' : 'Buat akun';
    }

    form.addEventListener('submit', (event) => {
        const results = fields.map((f) => [f, validate(f)]);
        const firstInvalid = results.find((r) => !r[1]);

        if (firstInvalid) {
            event.preventDefault();
            const f = firstInvalid[0];
            const target = f === 'jenjang' ? form.querySelector('input[name="jenjang"]') : document.getElementById(f);
            target.focus({ preventScroll: true });
            target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
            return;
        }
        setLoading(true);
    });

    // Tombol kembali ke normal bila halaman dipulihkan dari cache browser
    window.addEventListener('pageshow', (e) => { if (e.persisted) setLoading(false); });
})();
</script>
</body>
</html>
