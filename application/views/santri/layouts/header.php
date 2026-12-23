<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#047857">
    <meta name="robots" content="noindex, nofollow">
    <title><?= html_escape($judul_halaman ?? 'Dashboard') ?> - PSB Al Lathifiyah Marzuqi</title>
    <?php
    $favicon = !empty($settings['favicon'])
        ? $settings['favicon']
        : 'assets/img/favicon.png';
    ?>

    <link rel="icon" href="<?= base_url($favicon); ?>" type="image/png">

    <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css') ?>">
    <script src="https://code.iconify.design/3/3.1.1/iconify.min.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="m-0 flex h-dvh min-h-dvh flex-col overflow-hidden bg-slate-100/70 font-['Plus_Jakarta_Sans',ui-sans-serif,system-ui,sans-serif] text-slate-800 antialiased [-webkit-tap-highlight-color:transparent] [-webkit-text-size-adjust:100%] lg:min-h-screen">

    <?php
        $CI = &get_instance();

        $namaSantri    = $CI->session->userdata('nama_lengkap') ?: 'Santri';
        $emailSantri   = $CI->session->userdata('email') ?: '';
        $inisialSantri = strtoupper(substr($namaSantri, 0, 1));
        $namaTampil    = ucwords(strtolower($namaSantri));

        // Selalu ambil dari model sendiri (abaikan $notifikasi dari controller lain).
        $CI->load->model('santri/Notifikasi_model', 'notifikasi_model');
        $idUser      = (int) $CI->session->userdata('user_id');
        $daftarNotif = $CI->notifikasi_model->get_terbaru($idUser, 10);
        $jumlahNotif = (int) $CI->notifikasi_model->hitung_belum_dibaca($idUser);

        // Menu didefinisikan satu kali, dipakai bersama oleh sidebar.php dan bottom_nav.php.
        $santriMenu = [
            [
                'label'      => 'Dashboard',
                'short'      => 'Beranda',
                'url'        => 'santri/dashboard',
                'icon'       => 'icon-[ph--house]',
                'icon_aktif' => 'icon-[ph--house-fill]',
                'badge'      => false,
            ],
            [
                'label'      => 'Pendaftaran',
                'short'      => 'Daftar',
                'url'        => 'santri/pendaftaran',
                'icon'       => 'icon-[ph--clipboard-text]',
                'icon_aktif' => 'icon-[ph--clipboard-text-fill]',
                'badge'      => false,
            ],
            [
                'label'      => 'Formulir',
                'short'      => 'Formulir',
                'url'        => 'santri/formulir',
                'icon'       => 'icon-[ph--file-pdf]',
                'icon_aktif' => 'icon-[ph--file-pdf-fill]',
                'badge'      => false,
            ],
            [
                'label'      => 'Pengumuman',
                'short'      => 'Info',
                'url'        => 'santri/pengumuman',
                'icon'       => 'icon-[ph--megaphone]',
                'icon_aktif' => 'icon-[ph--megaphone-fill]',
                'badge'      => true,
            ],
            [
                'label'      => 'Profil Saya',
                'short'      => 'Profil',
                'url'        => 'santri/profil',
                'icon'       => 'icon-[ph--user-circle]',
                'icon_aktif' => 'icon-[ph--user-circle-fill]',
                'badge'      => false,
            ],
        ];

        // Bagikan ke view berikutnya (sidebar, bottom_nav, footer, index).
        $CI->load->vars([
            'santri_menu'         => $santriMenu,
            'santri_jumlah_notif' => $jumlahNotif,
            'santri_nama_tampil'  => $namaTampil,
            'santri_inisial'      => $inisialSantri,
        ]);

        $tipeNotif = [
            'pendaftaran' => ['icon-[ph--paper-plane-tilt]', 'bg-sky-50 text-sky-600'],
            'jadwal'      => ['icon-[ph--calendar-dots]',    'bg-violet-50 text-violet-600'],
            'pengumuman'  => ['icon-[ph--megaphone-simple]', 'bg-indigo-50 text-indigo-600'],
            'sukses'      => ['icon-[ph--check-circle]',     'bg-emerald-50 text-emerald-600'],
            'peringatan'  => ['icon-[ph--warning]',          'bg-amber-50 text-amber-600'],
            'info'        => ['icon-[ph--info]',             'bg-slate-100 text-slate-600'],
        ];

        $fokus = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2';
    ?>

    <!-- Lompat ke konten (aksesibilitas keyboard & pembaca layar) -->
    <a
        href="#konten-utama"
        class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[10000] focus:rounded-lg focus:bg-emerald-700 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Lewati ke konten utama
    </a>

    <!-- Header: app bar ringkas di mobile, bar penuh di desktop -->
    <header class="relative z-50 shrink-0 border-b border-slate-200 bg-white pt-[env(safe-area-inset-top)] shadow-[0_1px_2px_rgba(15,23,42,0.04)]">
        <div class="flex h-14 items-center justify-between gap-2 px-3 sm:px-5 lg:h-16 lg:px-6">

            <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                <button
                    type="button"
                    id="sidebarToggle"
                    aria-label="Ciutkan atau lebarkan sidebar"
                    aria-controls="santriSidebar"
                    aria-expanded="true"
                    class="hidden size-10 cursor-pointer items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-emerald-700 lg:inline-flex <?= $fokus ?>"
                >
                    <span class="icon-[ph--sidebar-simple] text-2xl"></span>
                </button>
               
                <?php
                $namaPesantren = trim($settings['nama_pesantren'] ?? '');
                $namaPesantren = $namaPesantren !== ''
                    ? $namaPesantren
                    : 'Portal Penerimaan Santri Baru';

                $logoPesantren = trim($settings['logo'] ?? '');
                ?>

                <a
                    href="<?= site_url('santri/dashboard') ?>"
                    class="flex min-w-0 items-center gap-2.5 rounded-xl <?= $fokus ?>"
                    aria-label="Ke dashboard"
                >
                    <!-- Logo Pesantren -->
                    <span class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <?php if ($logoPesantren !== ''): ?>
                            <img
                                src="<?= base_url($logoPesantren) ?>"
                                alt="Logo <?= html_escape($namaPesantren) ?>"
                                class="size-full object-contain p-1"
                            >
                        <?php else: ?>
                            <span class="icon-[ph--graduation-cap-fill] text-2xl text-emerald-700"></span>
                        <?php endif; ?>
                    </span>

                    <!-- Mobile: Judul halaman aktif -->
                    <span class="min-w-0 leading-tight lg:hidden">
                        <span class="block truncate text-[15px] font-bold text-slate-900">
                            <?= html_escape($judul_halaman ?? 'Dashboard') ?>
                        </span>

                        <span class="block truncate text-[11px] font-medium text-slate-500">
                            <?= html_escape($namaPesantren) ?>
                        </span>
                    </span>

                    <!-- Desktop: Identitas portal -->
                    <span class="hidden min-w-0 leading-tight lg:block">
                        <span class="block truncate text-base font-bold tracking-tight text-slate-900">
                            <?= html_escape($namaPesantren) ?>
                        </span>

                        <span class="block text-xs text-slate-500">
                            Portal Calon Santri
                        </span>
                    </span>
                </a>

                <!-- Desktop: penanda halaman aktif -->
                <?php if (!empty($judul_halaman)): ?>
                    <span class="hidden items-center gap-2 border-l border-slate-200 pl-4 text-sm font-semibold text-slate-500 xl:flex">
                        <?= html_escape($judul_halaman) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="flex items-center gap-1 sm:gap-2">

                <!-- Notifikasi -->
                <div class="relative">
                    <button
                        type="button"
                        id="notificationToggle"
                        aria-label="Notifikasi<?= $jumlahNotif > 0 ? ', ' . $jumlahNotif . ' belum dibaca' : '' ?>"
                        aria-expanded="false"
                        aria-controls="notificationDropdown"
                        aria-haspopup="dialog"
                        class="relative flex size-11 cursor-pointer items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-emerald-700 active:bg-slate-200 <?= $fokus ?>"
                    >
                        <span class="icon-[ph--bell] text-[26px]"></span>

                        <?php if ($jumlahNotif > 0): ?>
                            <span class="absolute right-1.5 top-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold leading-none text-white ring-2 ring-white">
                                <?= $jumlahNotif > 9 ? '9+' : $jumlahNotif ?>
                            </span>
                        <?php endif; ?>
                    </button>

                    <!-- Backdrop khusus mobile -->
                    <div id="notificationBackdrop" class="fixed inset-0 z-40 hidden bg-slate-900/40 sm:hidden"></div>

                    <!-- Bottom sheet di mobile, dropdown di layar >= sm -->
                    <div
                        id="notificationDropdown"
                        role="dialog"
                        aria-label="Daftar notifikasi"
                        class="fixed inset-x-0 bottom-0 z-50 hidden max-h-[85dvh] flex-col overflow-hidden rounded-t-3xl bg-white pb-[env(safe-area-inset-bottom)] shadow-2xl sm:absolute sm:inset-x-auto sm:bottom-auto sm:right-0 sm:top-full sm:mt-2 sm:max-h-[32rem] sm:w-96 sm:rounded-2xl sm:border sm:border-slate-200 sm:pb-0 sm:shadow-xl"
                    >
                        <div class="mx-auto mt-2.5 h-1 w-10 shrink-0 rounded-full bg-slate-200 sm:hidden"></div>

                        <div class="flex shrink-0 items-center justify-between gap-3 px-4 pb-3 pt-3 sm:pt-3.5">
                            <div class="flex items-center gap-2">
                                <p class="text-base font-bold text-slate-900">Notifikasi</p>
                                <?php if ($jumlahNotif > 0): ?>
                                    <span class="rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600">
                                        <?= $jumlahNotif ?> baru
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if ($jumlahNotif > 0): ?>
                                <form method="post" action="<?= site_url('santri/notifikasi/baca_semua') ?>">
                                    <input type="hidden" name="<?= html_escape($CI->security->get_csrf_token_name()) ?>" value="<?= html_escape($CI->security->get_csrf_hash()) ?>">
                                    <button type="submit" class="cursor-pointer rounded-lg px-2 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50 <?= $fokus ?>">
                                        Tandai semua dibaca
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="min-h-0 flex-1 divide-y divide-slate-100 overflow-y-auto overscroll-contain border-t border-slate-100">
                            <?php if (!empty($daftarNotif)): ?>
                                <?php foreach ($daftarNotif as $item):
                                    $belumDibaca = empty($item['dibaca_pada']);
                                    $tipe = $tipeNotif[$item['tipe'] ?? 'info'] ?? $tipeNotif['info'];
                                ?>
                                    <a
                                        href="<?= site_url('santri/notifikasi/lihat/' . (int) $item['id']) ?>"
                                        class="flex items-start gap-3 px-4 py-3.5 transition hover:bg-slate-50 active:bg-slate-100 <?= $belumDibaca ? 'bg-emerald-50/50' : '' ?>"
                                    >
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl <?= $tipe[1] ?>">
                                            <span class="<?= $tipe[0] ?> text-xl"></span>
                                        </span>

                                        <span class="min-w-0 flex-1">
                                            <span class="line-clamp-2 block text-sm <?= $belumDibaca ? 'font-bold text-slate-900' : 'font-medium text-slate-600' ?>">
                                                <?= html_escape($item['judul'] ?? 'Informasi') ?>
                                            </span>
                                            <span class="mt-1 block text-xs text-slate-400">
                                                <?= html_escape(psb_format_tanggal($item['created_at'] ?? null)) ?>
                                            </span>
                                        </span>

                                        <?php if ($belumDibaca): ?>
                                            <span class="mt-2 size-2 shrink-0 rounded-full bg-emerald-600" aria-label="Belum dibaca"></span>
                                        <?php endif; ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="px-4 py-12 text-center">
                                    <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <span class="icon-[ph--bell-slash] text-3xl"></span>
                                    </span>
                                    <p class="mt-3 text-sm font-semibold text-slate-800">Belum ada notifikasi</p>
                                    <p class="mt-1 text-xs text-slate-500">Kabar terbaru dari panitia akan muncul di sini.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="shrink-0 border-t border-slate-100 p-2">
                            <a
                                href="<?= site_url('santri/notifikasi') ?>"
                                class="flex min-h-11 items-center justify-center gap-2 rounded-xl text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50"
                            >
                                Lihat semua notifikasi
                                <span class="icon-[ph--arrow-right] text-base"></span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mx-1 hidden h-7 w-px bg-slate-200 sm:block"></div>

                <!-- Profil -->
                <div class="relative">
                    <button
                        type="button"
                        id="profileToggle"
                        aria-label="Menu profil"
                        aria-expanded="false"
                        aria-controls="profileDropdown"
                        aria-haspopup="menu"
                        class="flex cursor-pointer items-center gap-2.5 rounded-full p-1 transition hover:bg-slate-100 sm:rounded-xl sm:py-1 sm:pl-1 sm:pr-2.5 <?= $fokus ?>"
                    >
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800">
                            <?= html_escape($inisialSantri) ?>
                        </span>

                        <span class="hidden min-w-0 text-left leading-tight sm:block">
                            <span class="block max-w-36 truncate text-sm font-semibold text-slate-800">
                                <?= html_escape($namaTampil) ?>
                            </span>
                            <span class="block text-xs text-slate-500">Calon Santri</span>
                        </span>

                        <span class="icon-[ph--caret-down] hidden text-slate-400 sm:inline-block"></span>
                    </button>

                    <div
                        id="profileDropdown"
                        role="menu"
                        class="absolute right-0 top-full mt-2 hidden w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl"
                    >
                        <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-4 py-3.5">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-base font-bold text-emerald-800">
                                <?= html_escape($inisialSantri) ?>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900"><?= html_escape($namaTampil) ?></p>
                                <p class="truncate text-xs text-slate-500"><?= html_escape($emailSantri) ?></p>
                            </div>
                        </div>

                        <div class="p-2">
                            <a role="menuitem" href="<?= site_url('santri/profil') ?>" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-800">
                                <span class="icon-[ph--user-circle] text-xl"></span>
                                Profil saya
                            </a>

                            <a role="menuitem" href="<?= site_url('santri/notifikasi') ?>" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-800">
                                <span class="icon-[ph--bell] text-xl"></span>
                                Notifikasi
                                <?php if ($jumlahNotif > 0): ?>
                                    <span class="ml-auto rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600"><?= $jumlahNotif > 9 ? '9+' : $jumlahNotif ?></span>
                                <?php endif; ?>
                            </a>

                            <div class="my-1 h-px bg-slate-100"></div>

                            <a
                                role="menuitem"
                                href="<?= site_url('logout') ?>"
                                data-confirm-logout
                                class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium text-rose-600 transition hover:bg-rose-50"
                            >
                                <span class="icon-[ph--sign-out] text-xl"></span>
                                Keluar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Area aplikasi: mengisi sisa tinggi layar, hanya #santriContent yang scroll -->
    <div class="flex min-h-0 flex-1 overflow-hidden">
