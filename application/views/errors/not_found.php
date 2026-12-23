<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$info = (isset($info) && is_array($info)) ? $info : ['setelan' => []];
$st   = isset($info['setelan']) && is_array($info['setelan']) ? $info['setelan'] : [];

$namaWebsite   = !empty($st['nama_website']) ? $st['nama_website'] : 'Sistem Penerimaan Santri Baru';
$namaPesantren = !empty($st['nama_pesantren']) ? $st['nama_pesantren'] : $namaWebsite;
$favicon = (!empty($st['favicon']) && file_exists(FCPATH . $st['favicon'])) ? base_url($st['favicon']) : '';

// Path yang diminta pengguna (tanpa query string)
$requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

// Deteksi area admin supaya tujuan "beranda" masuk akal
$CI         = function_exists('get_instance') ? get_instance() : null;
$segment1   = ($CI && isset($CI->uri)) ? $CI->uri->segment(1) : '';
$isAdmin    = ($segment1 === 'admin');
$homeUrl    = $isAdmin ? site_url('admin/dashboard') : base_url();
$homeLabel  = $isAdmin ? 'Ke Dashboard' : 'Ke Beranda';
$homeIcon   = $isAdmin ? 'icon-[ph--squares-four-bold]' : 'icon-[ph--house-bold]';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>404 - Halaman Tidak Ditemukan | <?= html_escape($namaWebsite); ?></title>
    <?php if ($favicon): ?><link rel="icon" href="<?= html_escape($favicon); ?>"><?php endif; ?>

    <!-- Sesuaikan dengan file CSS Tailwind hasil build yang dipakai layout dashboard -->
    <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css'); ?>">

    <script>
    // Terapkan tema sebelum render. Sesuaikan key 'theme' dengan yang dipakai dashboard.
    (function () {
        try {
            var t = localStorage.getItem('theme');
            var dark = t === 'dark' || ((!t || t === 'system') && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
        } catch (e) {}
    })();
    </script>

    <style>
        button {
            cursor: pointer;
        }
        @keyframes nf-float   { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-12px) } }
        @keyframes nf-sway    { 0%,100% { transform: rotate(-12deg) } 50% { transform: rotate(12deg) } }
        @keyframes nf-blob    { 0%,100% { transform: translate(0,0) scale(1) } 50% { transform: translate(24px,-20px) scale(1.08) } }
        @keyframes nf-rise    { from { opacity: 0; transform: translateY(18px) } to { opacity: 1; transform: none } }
        @keyframes nf-pulse   { 0% { transform: scale(.9); opacity: .6 } 100% { transform: scale(1.6); opacity: 0 } }
        @keyframes nf-shimmer { to { background-position: 200% center } }

        .nf-float  { animation: nf-float 4s ease-in-out infinite }
        .nf-sway   { animation: nf-sway 3.2s ease-in-out infinite; transform-origin: 60% 60% }
        .nf-blob   { animation: nf-blob 9s ease-in-out infinite }
        .nf-blob-2 { animation-delay: -4s; animation-duration: 12s }
        .nf-pulse  { animation: nf-pulse 2.4s ease-out infinite }
        .nf-rise   { opacity: 0; animation: nf-rise .6s cubic-bezier(.2,.7,.2,1) forwards }
        .nf-d1 { animation-delay: .05s } .nf-d2 { animation-delay: .15s }
        .nf-d3 { animation-delay: .25s } .nf-d4 { animation-delay: .35s }
        .nf-d5 { animation-delay: .45s }

        .nf-digits {
            background-image: linear-gradient(90deg, #059669, #14b8a6, #34d399, #059669);
            background-size: 200% auto;
            -webkit-background-clip: text; background-clip: text;
            color: transparent; -webkit-text-fill-color: transparent;
            animation: nf-shimmer 5s linear infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .nf-float, .nf-sway, .nf-blob, .nf-pulse, .nf-digits { animation: none }
            .nf-rise { animation: none; opacity: 1 }
        }
    </style>
</head>
<body class="relative flex min-h-screen flex-col overflow-x-hidden bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">

<!-- Latar dekoratif -->
<div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="nf-blob absolute -left-24 -top-24 h-80 w-80 rounded-full bg-emerald-200/60 blur-3xl dark:bg-emerald-500/10"></div>
    <div class="nf-blob nf-blob-2 absolute -bottom-28 -right-20 h-96 w-96 rounded-full bg-teal-200/60 blur-3xl dark:bg-teal-500/10"></div>
</div>

<main class="relative z-10 flex flex-1 items-center justify-center px-4 py-10">
    <div class="w-full max-w-xl text-center">

        <!-- Ilustrasi: 404 dengan kaca pembesar di tengah -->
        <div class="nf-rise relative mx-auto flex items-center justify-center">
            <span class="nf-digits select-none text-[7rem] font-black leading-none tracking-tighter sm:text-[9rem]">4</span>

            <div class="nf-float relative mx-1 flex h-24 w-24 shrink-0 items-center justify-center sm:mx-2 sm:h-32 sm:w-32">
                <span class="nf-pulse absolute inset-0 rounded-full bg-emerald-400/30"></span>
                <span class="relative flex h-full w-full items-center justify-center rounded-full bg-white shadow-xl shadow-emerald-900/10 ring-1 ring-emerald-100 dark:bg-slate-900 dark:ring-emerald-400/20">
                    <span class="nf-sway icon-[ph--magnifying-glass-bold] text-5xl text-emerald-600 dark:text-emerald-400 sm:text-6xl"></span>
                </span>
            </div>

            <span class="nf-digits select-none text-[7rem] font-black leading-none tracking-tighter sm:text-[9rem]">4</span>
        </div>

        <!-- Judul -->
        <span class="nf-rise nf-d1 mt-6 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20">
            <span class="icon-[ph--compass-bold] text-sm"></span>
            Error 404
        </span>

        <h1 class="nf-rise nf-d2 mt-4 text-2xl font-bold tracking-tight sm:text-3xl">
            Waduh, kamu tersesat!
        </h1>

        <p class="nf-rise nf-d2 mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500 dark:text-slate-400">
            Halaman yang kamu cari tidak ada atau sudah dipindahkan.
            Cek lagi alamatnya, atau pilih jalan pulang di bawah ini.
        </p>

        <!-- URL yang diminta -->
        <div class="nf-rise nf-d3 mx-auto mt-5 flex max-w-md items-center gap-2 rounded-xl border border-slate-200 bg-white/80 py-1.5 pl-3 pr-1.5 text-left backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
            <span class="icon-[ph--link-simple-bold] shrink-0 text-base text-slate-400"></span>
            <code id="nf-path" class="min-w-0 flex-1 truncate text-xs text-slate-600 dark:text-slate-300"><?= html_escape($requestPath); ?></code>
            <button type="button" id="btn-copy"
                    class="inline-flex shrink-0 items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/40 dark:text-slate-300 dark:hover:bg-white/5">
                <span id="btn-copy-icon" class="icon-[ph--copy-bold] text-sm"></span>
                <span id="btn-copy-text">Salin</span>
            </button>
        </div>

        <!-- Tombol aksi -->
        <div class="nf-rise nf-d4 mt-6 flex flex-col justify-center gap-3 sm:flex-row">

            <!-- Muncul hanya jika memang ada halaman sebelumnya di situs ini -->
            <button type="button" id="btn-back" hidden
                    class="group inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-900/20 transition hover:bg-emerald-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/40 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-950">
                <span class="icon-[ph--arrow-left-bold] text-lg transition-transform group-hover:-translate-x-1"></span>
                Kembali ke Halaman Sebelumnya
            </button>

            <a href="<?= html_escape($homeUrl); ?>" id="btn-home"
               class="group inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-emerald-700/30 hover:bg-emerald-50 hover:text-emerald-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/40 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300">
                <span class="<?= $homeIcon; ?> text-lg transition-transform group-hover:scale-110"></span>
                <?= html_escape($homeLabel); ?>
            </a>

            <button type="button" id="btn-reload"
                    class="group inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/40 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-white/5">
                <span class="icon-[ph--arrow-clockwise-bold] text-lg transition-transform duration-500 group-hover:rotate-180"></span>
                Muat Ulang
            </button>
        </div>

        <!-- Kartu bantuan -->
        <div class="nf-rise nf-d5 mt-8 rounded-2xl border border-slate-200 bg-white/80 p-5 text-left shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
            <p class="text-center text-sm font-semibold text-slate-700 dark:text-slate-200">Mungkin kamu mencari:</p>

            <div class="mt-3 flex flex-wrap justify-center gap-2">
                <a href="<?= html_escape(base_url()); ?>"
                   class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:-translate-y-0.5 hover:bg-emerald-50 hover:text-emerald-800 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300">
                    <span class="icon-[ph--house-bold] text-base"></span>
                    Beranda
                </a>
                <a href="<?= site_url('login'); ?>"
                   class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:-translate-y-0.5 hover:bg-emerald-50 hover:text-emerald-800 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300">
                    <span class="icon-[ph--sign-in-bold] text-base"></span>
                    Login
                </a>
            </div>
        </div>

    </div>
</main>

<footer class="relative z-10 px-4 py-5 text-center text-xs text-slate-400 dark:text-slate-500">
    &copy; <?= date('Y'); ?> <?= html_escape($namaPesantren); ?>
</footer>

<script>
(function () {
    'use strict';

    var backBtn   = document.getElementById('btn-back');
    var reloadBtn = document.getElementById('btn-reload');
    var copyBtn   = document.getElementById('btn-copy');

    // Tombol kembali hanya tampil jika referrer berasal dari situs yang sama
    // dan ada riwayat untuk dimundurkan. Jadi pengguna tidak terlempar ke situs lain.
    var canGoBack = false;
    try {
        canGoBack = window.history.length > 1 &&
                    document.referrer !== '' &&
                    new URL(document.referrer).origin === window.location.origin;
    } catch (e) {}

    if (canGoBack) {
        backBtn.hidden = false;
        backBtn.addEventListener('click', function () {
            window.history.back();
        });
    }

    reloadBtn.addEventListener('click', function () {
        window.location.reload();
    });

    // Salin alamat halaman lengkap
    copyBtn.addEventListener('click', function () {
        var text = window.location.href;
        var done = function () {
            document.getElementById('btn-copy-text').textContent = 'Tersalin';
            document.getElementById('btn-copy-icon').className = 'icon-[ph--check-bold] text-sm text-emerald-600';
            setTimeout(function () {
                document.getElementById('btn-copy-text').textContent = 'Salin';
                document.getElementById('btn-copy-icon').className = 'icon-[ph--copy-bold] text-sm';
            }, 1800);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done);
        } else {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); done(); } catch (e) {}
            document.body.removeChild(ta);
        }
    });
})();
</script>
</body>
</html>
