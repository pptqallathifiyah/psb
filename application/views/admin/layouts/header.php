<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#ffffff">
    <title><?= html_escape($title ?? 'Dashboard'); ?> - PSB Al Lathifiyah Marzuqi</title>
    <?php
    $favicon = !empty($settings['favicon'])
        ? $settings['favicon']
        : 'assets/img/favicon.png';
    ?>

    <link rel="icon" href="<?= base_url($favicon); ?>" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css'); ?>">

    <!--
        CSS inti layout admin.
        Sengaja ditulis manual (bukan class Tailwind) supaya:
        - mode sidebar diciutkan tidak berkedip saat halaman dimuat,
        - indikator menu aktif ikut berubah otomatis setelah navigasi AJAX,
        - tidak bergantung pada class dinamis yang bisa terlewat oleh Tailwind JIT.
    -->
    <style>
        button,
        select {
            cursor: pointer;
        }
        /* ---- Sidebar diciutkan (hanya desktop) ---- */
        @media (min-width: 1024px) {
            html.sb-collapsed #admin-sidebar { width: 90px; }
            html.sb-collapsed #admin-main-shell { padding-left: 90px; }

            html.sb-collapsed #admin-sidebar .sidebar-label,
            html.sb-collapsed #admin-sidebar .sidebar-section-label,
            html.sb-collapsed #admin-sidebar .sidebar-submenu { display: none; }

            html.sb-collapsed #admin-sidebar [data-top-item],
            html.sb-collapsed #admin-sidebar [data-collapse-center] {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }

            html.sb-collapsed #admin-sidebar .sidebar-divider { display: block; }
            html.sb-collapsed #admin-sidebar .sidebar-section { margin-top: 0; }
        }

        .sidebar-divider { display: none; height: 1px; margin: 0.25rem 0.75rem 0.75rem; background: rgb(226 232 240); }
        html.dark .sidebar-divider { background: rgb(30 41 59); }

        /* ---- Indikator menu aktif (diatur lewat atribut, bukan JS) ---- */
        .nav-bar {
            position: absolute;
            left: -1rem;
            top: 50%;
            width: 4px;
            height: 1.5rem;
            border-radius: 0 4px 4px 0;
            opacity: 0;
            transform: translateY(-50%) scaleY(0.3);
            transition: opacity .2s ease, transform .2s ease;
            pointer-events: none;
        }
        a[aria-current="page"] > .nav-bar,
        details[data-group-active="1"] > summary > .nav-bar {
            opacity: 1;
            transform: translateY(-50%) scaleY(1);
        }

        .nav-dot {
            opacity: 0;
            transform: scale(.4);
            transition: opacity .2s ease, transform .2s ease;
        }
        a[aria-current="page"] > .nav-dot { opacity: 1; transform: scale(1); }

        .sub-dot { transition: background-color .15s ease, transform .15s ease; }
        a[aria-current="page"] .sub-dot { background-color: #047857; transform: scale(1.4); }
        html.dark a[aria-current="page"] .sub-dot { background-color: #34d399; }

        .sidebar-group > summary { list-style: none; }
        .sidebar-group > summary::-webkit-details-marker { display: none; }
        .sidebar-group[open] > summary .nav-caret { transform: rotate(180deg); }

        /* ---- Dropdown topbar ---- */
        [data-dropdown-menu]:not(.hidden) { animation: psb-pop .14s ease-out; }
        @keyframes psb-pop {
            from { opacity: 0; transform: translateY(-4px) scale(.98); }
            to   { opacity: 1; transform: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            [data-dropdown-menu]:not(.hidden) { animation: none; }
            .nav-bar, .nav-dot, .sub-dot { transition: none; }
        }
    </style>

    <script>
        // Terapkan tema (terang / gelap / sistem) dan mode sidebar SEBELUM halaman dirender
        // agar tidak berkedip.
        (function () {
            var root = document.documentElement;

            try {
                var mode = localStorage.getItem('psb-admin-theme') || 'system';
                var dark = mode === 'dark' ||
                    (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);

                root.classList.toggle('dark', dark);
                root.style.colorScheme = dark ? 'dark' : 'light';

                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', dark ? '#0f172a' : '#ffffff');
            } catch (e) {}

            try {
                if (localStorage.getItem('psb-admin-sidebar-collapsed') === '1') {
                    root.classList.add('sb-collapsed', 'no-anim');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body class="min-h-screen bg-slate-50 font-['Inter',ui-sans-serif,system-ui,sans-serif] text-slate-800 antialiased selection:bg-emerald-100 selection:text-emerald-950 dark:bg-slate-950 dark:text-slate-200 dark:selection:bg-emerald-400/30 dark:selection:text-white">

<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[110] focus:rounded-lg focus:bg-emerald-800 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
    Lewati ke konten utama
</a>

<!-- Indikator loading saat berpindah halaman (AJAX), dikendalikan oleh script di footer -->
<div
    id="nav-progress"
    aria-hidden="true"
    style="transform:scaleX(0);opacity:0"
    class="pointer-events-none fixed inset-x-0 top-0 z-[100] h-0.5 origin-left bg-emerald-600 dark:bg-emerald-400"
></div>

<div class="min-h-screen">
