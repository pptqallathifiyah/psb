<?php defined('BASEPATH') OR exit('No direct script access allowed');

/* ---------- Helper & data dasar ---------- */
$e   = function ($v) { return html_escape((string) ($v ?? '')); };
$st  = $settings ?? [];
$cfg = function ($key, $default) use ($st) { return !empty($st[$key]) ? $st[$key] : $default; };

$brand    = $cfg('nama_website', 'Penerimaan Santri Baru');
$pondok   = $cfg('nama_pesantren', 'Pondok Pesantren');
$logo     = $cfg('logo', null);
$favicon  = $cfg('favicon', 'assets/img/favicon.png');

$hasError = !empty($error);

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

/* ---------- Kelas bersama (dipakai ulang di halaman register) ----------
   Ditulis utuh agar tidak terhapus oleh Tailwind. */
$card      = 'rounded-3xl bg-white shadow-2xl shadow-black/20 ring-1 ring-white/10';
$lbl       = 'mb-2 block text-xs font-bold text-slate-600';
$input_cls = 'h-12 w-full rounded-xl border-0 bg-slate-100 pl-11 text-base font-semibold text-slate-800 outline-none ring-1 ring-transparent transition placeholder:font-medium placeholder:text-slate-400 hover:bg-slate-200/70 focus:bg-white focus:ring-2 focus:ring-emerald-500 sm:text-sm aria-invalid:bg-rose-50 aria-invalid:ring-rose-300 aria-invalid:hover:bg-rose-50 aria-invalid:focus:bg-white aria-invalid:focus:ring-rose-500';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#022c22">
    <title><?= $e($title ?? 'Masuk'); ?> | PSB Al Lathifiyah Marzuqi</title>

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

<div id="page" class="relative isolate flex min-h-dvh flex-col items-center justify-center overflow-hidden px-4 pb-28 pt-10 sm:px-6">

    <!-- Latar -->
    <div class="pointer-events-none absolute -right-24 -top-24 -z-10 size-96 rounded-full bg-lime-400/25 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-40 -left-24 -z-10 size-96 rounded-full bg-teal-500/25 blur-3xl" aria-hidden="true"></div>
    <div class="pola-bintang pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

    <div class="w-full max-w-md">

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

        <!-- Kartu login -->
        <div class="<?= $card; ?> p-6 sm:p-8">

            <header class="mb-6">
                <h1 class="text-2xl font-black tracking-tighter text-slate-900">Masuk ke akun</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan NISN-mu. Admin masuk dengan username akun admin.</p>
            </header>

            <?php if (!empty($success)): ?>
                <div role="status" class="mb-5 flex gap-3 rounded-2xl bg-lime-100 p-4 text-sm font-medium text-emerald-900 ring-1 ring-lime-300">
                    <span class="icon-[ph--check-circle-bold] mt-0.5 size-5 shrink-0 text-emerald-700"></span>
                    <p><?= $e($success); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($hasError): ?>
                <div id="login-error" role="alert" class="mb-5 flex gap-3 rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700 ring-1 ring-rose-200">
                    <span class="icon-[ph--warning-circle-bold] mt-0.5 size-5 shrink-0"></span>
                    <p><?= $e($error); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($maintenance['active'])): ?>
                <div role="status" class="mb-5 flex gap-3 rounded-2xl bg-amber-50 p-4 text-sm font-medium leading-6 text-amber-900 ring-1 ring-amber-200">
                    <span class="icon-[ph--wrench-bold] mt-0.5 size-5 shrink-0 text-amber-600"></span>
                    <p>
                        Mode maintenance aktif<?= !empty($maintenance['sampai_ts']) ? ' sampai ' . date('d-m-Y H:i', $maintenance['sampai_ts']) . ' WIB' : ''; ?>.
                        Hanya administrator yang dapat masuk.
                    </p>
                </div>
            <?php endif; ?>

            <?= form_open('login/proses', ['class' => 'space-y-5', 'autocomplete' => 'on', 'id' => 'form-login']); ?>

                <div>
                    <label for="nisn" class="<?= $lbl; ?>">NISN / Username</label>
                    <div class="relative">
                        <span class="icon-[ph--user-bold] pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"></span>
                        <input id="nisn" name="nisn" type="text" maxlength="100" required
                               autocomplete="username" autocapitalize="none" spellcheck="false" enterkeyhint="next"
                               value="<?= $e($old_username ?? ''); ?>" placeholder="Masukkan NISN atau username"
                               class="<?= $input_cls; ?> pr-4"
                               aria-invalid="<?= $hasError ? 'true' : 'false'; ?>"<?= $hasError ? ' aria-describedby="login-error"' : ''; ?>>
                    </div>
                </div>

                <div>
                    <label for="password" class="<?= $lbl; ?>">Password</label>
                    <div class="relative">
                        <span class="icon-[ph--lock-key-bold] pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"></span>
                        <input id="password" name="password" type="password" required
                               autocomplete="current-password" enterkeyhint="go" placeholder="Masukkan password"
                               class="<?= $input_cls; ?> pr-12"
                               aria-invalid="<?= $hasError ? 'true' : 'false'; ?>"<?= $hasError ? ' aria-describedby="login-error"' : ''; ?>>
                        <button type="button" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false"
                                class="absolute right-2 top-1/2 flex size-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:text-emerald-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-lime-300/50">
                            <span class="icon-[ph--eye-bold] size-5" data-eye="show"></span>
                            <span class="icon-[ph--eye-slash-bold] hidden size-5" data-eye="hide"></span>
                        </button>
                    </div>
                    <p id="caps-warning" role="status" class="mt-2 hidden items-center gap-1.5 text-xs font-bold text-amber-700">
                        <span class="icon-[ph--warning-bold] size-4"></span> Caps Lock sedang aktif
                    </p>
                </div>

                <button type="submit" id="btn-login"
                        class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-emerald-950 px-5 text-sm font-bold text-lime-300 shadow-lg shadow-emerald-950/25 transition hover:bg-emerald-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/30 active:scale-[.99] disabled:cursor-not-allowed disabled:opacity-70">
                    <span id="login-spinner" class="icon-[ph--circle-notch-bold] hidden size-5 animate-spin"></span>
                    <span id="login-label">Masuk</span>
                </button>

            <?= form_close(); ?>

            <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="<?= site_url('register'); ?>" class="font-bold text-emerald-700 underline-offset-4 transition hover:text-emerald-900 hover:underline">Daftar sekarang</a>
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

<script>
(function () {
    'use strict';
    var $ = function (id) { return document.getElementById(id); };

    /* ---------- Tampilkan / sembunyikan password ---------- */
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = $(button.dataset.togglePassword);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(show));
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            button.querySelector('[data-eye="show"]').classList.toggle('hidden', show);
            button.querySelector('[data-eye="hide"]').classList.toggle('hidden', !show);
            input.focus();
        });
    });

    /* ---------- Peringatan Caps Lock ---------- */
    var nisn = $('nisn'), pass = $('password'), caps = $('caps-warning');
    if (pass && caps) {
        var checkCaps = function (e) {
            var on = !!(e.getModifierState && e.getModifierState('CapsLock'));
            caps.classList.toggle('hidden', !on);
            caps.classList.toggle('flex', on);
        };
        pass.addEventListener('keydown', checkCaps);
        pass.addEventListener('keyup', checkCaps);
        pass.addEventListener('blur', function () { caps.classList.add('hidden'); caps.classList.remove('flex'); });
    }

    /* ---------- Hapus tanda error saat mengetik ---------- */
    [nisn, pass].forEach(function (input) {
        if (!input) return;
        input.addEventListener('input', function () {
            if (nisn) nisn.setAttribute('aria-invalid', 'false');
            if (pass) pass.setAttribute('aria-invalid', 'false');
        });
    });

    /* ---------- Status "memproses" saat submit ---------- */
    var form = $('form-login'), btn = $('btn-login');
    function setLoading(on) {
        if (!btn) return;
        btn.disabled = on;
        $('login-spinner').classList.toggle('hidden', !on);
        $('login-label').textContent = on ? 'Memproses…' : 'Masuk';
    }
    if (form && btn) {
        form.addEventListener('submit', function () { setLoading(true); });
        window.addEventListener('pageshow', function () { setLoading(false); }); // tombol kembali di browser
    }

    /* ---------- Fokus awal ----------
       Kolom password jika username sudah terisi (mis. setelah gagal login).
       Di layar sentuh keyboard tidak dimunculkan otomatis, kecuali setelah gagal login. */
    function focusForm() {
        if (!nisn) return;
        if (!window.matchMedia('(hover: hover)').matches && !nisn.value) return;
        (nisn.value && pass ? pass : nisn).focus();
    }

    focusForm();
})();
</script>
</body>
</html>
