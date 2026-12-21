<?php
/* =========================================================
   Data admin (nama, role, inisial) dengan fallback ke session
   ========================================================= */
$CI = function_exists('get_instance') ? get_instance() : null;

$sessionGet = function (array $keys) use ($CI) {
    if (!$CI || !isset($CI->session)) {
        return '';
    }
    foreach ($keys as $key) {
        $value = $CI->session->userdata($key);
        if (is_string($value) && trim($value) !== '') {
            return trim($value);
        }
    }
    return '';
};

$toTitle = function ($text) {
    $text = trim((string) preg_replace('/\s+/', ' ', (string) $text));
    return function_exists('mb_convert_case')
        ? mb_convert_case($text, MB_CASE_TITLE, 'UTF-8')
        : ucwords(strtolower($text));
};

$firstChar = function ($word) {
    return function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($word, 0, 1, 'UTF-8'), 'UTF-8')
        : strtoupper(substr($word, 0, 1));
};

$activeMenu  = $active_menu ?? 'dashboard';
$activeGroup = $active_group ?? '';

// Nama
$adminName = trim((string) ($admin_name ?? ''));

if ($adminName === '') {
    $adminName = $sessionGet([
        'nama_lengkap',
        'admin_name',
        'nama',
        'name',
        'username',
    ]);
}

if ($adminName === '') {
    $adminName = 'Admin';
}

$adminLabel = $toTitle($adminName);

// Inisial: huruf pertama dari maksimal dua kata pertama
$nameParts = preg_split('/\s+/', $adminLabel, -1, PREG_SPLIT_NO_EMPTY);
$adminInit = '';
foreach (array_slice($nameParts, 0, 2) as $part) {
    $adminInit .= $firstChar($part);
}
if ($adminInit === '') {
    $adminInit = 'A';
}

// Role
$adminRoleRaw = trim((string) ($admin_role ?? ''));
if ($adminRoleRaw === '') {
    $adminRoleRaw = $sessionGet(['admin_role', 'role', 'level', 'hak_akses']);
}
$roleKey = strtolower(str_replace(['-', ' '], '_', $adminRoleRaw));
$roleMap = [
    ''            => 'Administrator',
    'admin'       => 'Administrator',
    'administrator' => 'Administrator',
    'superadmin'  => 'Super Admin',
    'super_admin' => 'Super Admin',
    'panitia'     => 'Panitia PSB',
    'operator'    => 'Operator',
    'staff'       => 'Staf',
    'staf'        => 'Staf',
];
$adminRole = $roleMap[$roleKey] ?? $toTitle(str_replace('_', ' ', $roleKey));

$namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$namaBulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April',
    'Mei', 'Juni', 'Juli', 'Agustus',
    'September', 'Oktober', 'November', 'Desember'
];
$tanggalHariIni = $namaHari[(int) date('w')] . ', ' .
    date('j') . ' ' .
    $namaBulan[(int) date('n')] . ' ' .
    date('Y');

/* =========================================================
   Token class (semua statis agar aman untuk Tailwind JIT)
   ========================================================= */
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

// Menu level atas
$menuBase = 'group/item relative flex w-full items-center gap-3 rounded-full px-3 py-2.5 text-sm font-medium transition-colors duration-150 ' . $focusRing;

$menuIdle = 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-100';

$menuActive = 'bg-emerald-50 text-emerald-900 ring-1 ring-inset ring-emerald-800/10 hover:bg-emerald-100/70 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20 dark:hover:bg-emerald-400/15';

// Grup yang berisi halaman aktif
$groupActive = 'bg-emerald-50/70 text-emerald-900 hover:bg-emerald-50 dark:bg-emerald-400/[0.07] dark:text-emerald-300 dark:hover:bg-emerald-400/10';

// Submenu
$subBase = 'group/sub flex items-center gap-3 rounded-full px-3 py-2 text-[13px] font-medium transition-colors duration-150 ' . $focusRing;

$subIdle = 'text-slate-500 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-100';

$subActive = 'bg-emerald-50 font-semibold text-emerald-900 hover:bg-emerald-100/70 dark:bg-emerald-400/10 dark:text-emerald-300 dark:hover:bg-emerald-400/15';

// Tombol ikon topbar
$iconBtn = 'inline-flex size-10 shrink-0 items-center justify-center border border-slate-200 bg-white text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-800 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 ' . $focusRing;

$dropdownPanel = 'hidden absolute right-0 top-full z-50 mt-2 origin-top-right rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/30';

$themeOption = 'group/opt flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 aria-checked:bg-emerald-50 aria-checked:text-emerald-900 dark:text-slate-300 dark:hover:bg-white/5 dark:aria-checked:bg-emerald-400/10 dark:aria-checked:text-emerald-300 ' . $focusRing;

$dropItem = 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white ' . $focusRing;

$roleBadge = 'inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';

$avatar = 'flex shrink-0 items-center justify-center rounded-full bg-emerald-800 font-semibold tracking-wide text-white ring-2 ring-emerald-100 dark:bg-emerald-500 dark:text-emerald-950 dark:ring-emerald-400/20';

/* =========================================================
   Struktur menu
   ========================================================= */
$sections = [
    [
        'label' => 'MENU UTAMA',
        'items' => [
            ['type' => 'link', 'key' => 'dashboard', 'url' => 'admin/dashboard', 'label' => 'Dashboard', 'icon' => 'icon-[ph--squares-four-bold]'],
        ],
    ],

    [
        'label' => 'PENERIMAAN SANTRI',
        'items' => [
            ['type' => 'link', 'key' => 'data-pendaftar', 'url' => 'admin/data-pendaftar', 'label' => 'Data Pendaftar', 'icon' => 'icon-[ph--users-three-bold]'],
            ['type' => 'link', 'key' => 'kelola-pendaftar', 'url' => 'admin/kelola-pendaftar', 'label' => 'Kelola Pendaftar', 'icon' => 'icon-[ph--user-focus-bold]'],
            [
                'type' => 'group',
                'key' => 'seleksi',
                'label' => 'Proses Seleksi',
                'icon' => 'icon-[ph--clipboard-text-bold]',
                'children' => [
                    ['key' => 'seleksi-verifikasi', 'url' => 'admin/seleksi/verifikasi', 'label' => 'Verifikasi Pendaftaran'],
                    ['key' => 'seleksi-administrasi', 'url' => 'admin/seleksi/administrasi', 'label' => 'Seleksi Berkas'],
                    ['key' => 'tes-seleksi', 'url' => 'admin/seleksi/tes', 'label' => 'Tes Seleksi'],
                    ['key' => 'daftar-ulang', 'url' => 'admin/seleksi/daftar-ulang', 'label' => 'Berkas Daftar Ulang'],
                ],
            ],
        ],
    ],

    [
        'label' => 'INFORMASI WEBSITE',
        'items' => [
            ['type' => 'link', 'key' => 'pengumuman', 'url' => 'admin/pengumuman', 'label' => 'Pengumuman', 'icon' => 'icon-[ph--megaphone-bold]'],
            [
                'type' => 'group',
                'key' => 'blog',
                'label' => 'Blog',
                'icon' => 'icon-[ph--article-bold]',
                'children' => [
                    ['key' => 'blog-tulisan', 'url' => 'admin/blog/tulisan', 'label' => 'Tulisan'],
                    ['key' => 'blog-kategori', 'url' => 'admin/blog/kategori', 'label' => 'Kategori'],
                    ['key' => 'blog-tag', 'url' => 'admin/blog/tag', 'label' => 'Tag'],
                ],
            ],
            [
                'type' => 'group',
                'key' => 'konten',
                'label' => 'Tautan & Sosial Media',
                'icon' => 'icon-[ph--share-network-bold]',
                'children' => [
                    ['key' => 'sosial-media', 'url' => 'admin/konten/sosial-media', 'label' => 'Akun Sosial Media'],
                    ['key' => 'tautan-aplikasi', 'url' => 'admin/konten/tautan', 'label' => 'Tautan Aplikasi'],
                ],
            ],
        ],
    ],

    [
        'label' => 'LAYANAN AI',
        'items' => [
            [
                'type' => 'group',
                'key' => 'ai-chat',
                'label' => 'Chatbot AI',
                'icon' => 'icon-[ph--robot-bold]',
                'children' => [
                    ['key' => 'ai-chat-dashboard', 'url' => 'admin/ai-chat', 'label' => 'Ringkasan'],
                    ['key' => 'ai-chat-knowledge', 'url' => 'admin/ai-chat/knowledge', 'label' => 'Basis Pengetahuan'],
                    ['key' => 'ai-chat-categories', 'url' => 'admin/ai-chat/categories', 'label' => 'Kategori Pengetahuan'],
                    ['key' => 'ai-chat-conversations', 'url' => 'admin/ai-chat/conversations', 'label' => 'Percakapan'],
                    ['key' => 'ai-chat-feedback', 'url' => 'admin/ai-chat/feedback', 'label' => 'Masukan Pengunjung'],
                    ['key' => 'ai-chat-usage', 'url' => 'admin/ai-chat/usage', 'label' => 'Pemakaian AI'],
                    ['key' => 'ai-chat-settings', 'url' => 'admin/ai-chat/settings', 'label' => 'Setelan Chatbot'],
                ],
            ],
        ],
    ],

    [
        'label' => 'PENGATURAN',
        'items' => [
            [
                'type' => 'group',
                'key' => 'setelan',
                'label' => 'Setelan',
                'icon' => 'icon-[ph--sliders-horizontal-bold]',
                'children' => [
                    ['key' => 'periode-pendaftaran', 'url' => 'admin/setelan/periode', 'label' => 'Periode Pendaftaran'],
                    ['key' => 'konfigurasi-seleksi', 'url' => 'admin/seleksi/konfigurasi', 'label' => 'Pengaturan Tes Seleksi'],
                    ['key' => 'setelan-website', 'url' => 'admin/setelan/website', 'label' => 'Identitas Website'],
                    ['key' => 'integrasi-api', 'url' => 'admin/integrasi-api', 'label' => 'Integrasi API'],
                ],
            ],
            ['type' => 'link', 'key' => 'log-aktivitas', 'url' => 'admin/log-aktivitas', 'label' => 'Riwayat Aktivitas', 'icon' => 'icon-[ph--clock-counter-clockwise-bold]'],
            ['type' => 'link', 'key' => 'email-keluar', 'url' => 'admin/email-keluar', 'label' => 'Riwayat Email', 'icon' => 'icon-[ph--envelope-simple-open-bold]'],
        ],
    ],

    [
        'label' => 'AKUN SAYA',
        'items' => [
            [
                'type' => 'group',
                'key' => 'profil',
                'label' => 'Akun',
                'icon' => 'icon-[ph--user-circle-bold]',
                'children' => [
                    ['key' => 'profil-admin', 'url' => 'admin/profil', 'label' => 'Profil Saya'],
                    ['key' => 'ganti-password', 'url' => 'admin/profil/ganti-password', 'label' => 'Ganti Password'],
                ],
            ],
        ],
    ],
];
?>

<!-- Mobile backdrop -->
<div id="admin-sidebar-backdrop"
     class="fixed inset-0 z-40 hidden bg-slate-900/50 lg:hidden">
</div>

<!-- Sidebar -->
<aside
    id="admin-sidebar"
    aria-label="Navigasi utama"
    class="fixed inset-y-0 left-0 z-50 flex w-[290px] -translate-x-full flex-col border-r border-slate-200 bg-white shadow-xl transition-[width,transform] duration-300 ease-in-out motion-reduce:transition-none dark:border-slate-800 dark:bg-slate-900 [html.no-anim_&]:transition-none lg:translate-x-0 lg:shadow-none">

    <!-- Brand -->
    <div data-collapse-center
         class="flex h-[72px] shrink-0 items-center gap-3 border-b border-slate-100 px-5 dark:border-slate-800/70">

        <div class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-emerald-50 ring-1 ring-emerald-100 dark:bg-emerald-400/10 dark:ring-emerald-400/20">
            <?php if (!empty($settings['logo'])): ?>
                <img
                    src="<?= base_url($settings['logo']); ?>"
                    alt="Logo"
                    class="size-full object-contain p-1.5">
            <?php else: ?>
                <span class="icon-[ph--graduation-cap-bold] size-6 text-emerald-800 dark:text-emerald-300"></span>
            <?php endif; ?>
        </div>

        <div class="sidebar-label min-w-0 flex-1">
            <p class="truncate text-base font-semibold tracking-tight text-slate-900 dark:text-white">
                PSB Administrator
            </p>
            <p class="mt-0.5 truncate text-xs font-medium text-slate-500 dark:text-slate-400">
                <?= html_escape($settings['nama_pesantren'] ?? 'Penerimaan Santri Baru'); ?>
            </p>
        </div>

        <button
            id="admin-sidebar-close"
            type="button"
            aria-label="Tutup menu"
            class="ml-auto inline-flex size-8 items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-white/5 dark:hover:text-slate-200 lg:hidden">
            <span class="icon-[ph--x-bold] size-5"></span>
        </button>
    </div>

    <!-- Navigasi -->
    <div class="min-h-0 flex-1 overflow-y-auto overflow-x-hidden px-4 pb-5 pt-5
                [scrollbar-width:thin]
                [scrollbar-color:#cbd5e1_transparent]
                dark:[scrollbar-color:#334155_transparent]
                [&::-webkit-scrollbar]:w-1
                [&::-webkit-scrollbar-thumb]:rounded-full
                [&::-webkit-scrollbar-thumb]:bg-slate-300
                dark:[&::-webkit-scrollbar-thumb]:bg-slate-700">

        <nav class="space-y-6">

            <?php foreach ($sections as $section): ?>
                <div class="sidebar-section space-y-1">

                    <p class="sidebar-section-label mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400 dark:text-slate-500">
                        <?= html_escape($section['label']); ?>
                    </p>
                    <span class="sidebar-divider" aria-hidden="true"></span>

                    <?php foreach ($section['items'] as $item): ?>

                        <?php if (($item['type'] ?? 'link') === 'link'): ?>

                            <?php $isActive = $activeMenu === $item['key']; ?>

                            <a
                                href="<?= site_url($item['url']); ?>"
                                title="<?= html_escape($item['label']); ?>"
                                data-nav-link
                                data-top-item
                                data-active-class="<?= $menuActive; ?>"
                                data-idle-class="<?= $menuIdle; ?>"
                                class="<?= $menuBase . ' ' . ($isActive ? $menuActive : $menuIdle); ?>"
                                <?= $isActive ? 'aria-current="page"' : ''; ?>>

                                <span class="nav-bar bg-emerald-700 dark:bg-emerald-400" aria-hidden="true"></span>

                                <span class="<?= $item['icon']; ?> size-5 shrink-0 transition-transform duration-150 group-hover/item:scale-110"></span>

                                <span class="sidebar-label flex-1 truncate">
                                    <?= html_escape($item['label']); ?>
                                </span>

                                <span class="nav-dot sidebar-label size-1.5 shrink-0 rounded-full bg-emerald-600 dark:bg-emerald-400" aria-hidden="true"></span>
                            </a>

                        <?php else: ?>

                            <?php
                            $children  = $item['children'] ?? [];
                            $childKeys = array_column($children, 'key');

                            $isGroupOpen = (
                                $activeGroup === $item['key'] ||
                                in_array($activeMenu, $childKeys, true)
                            );
                            ?>

                            <details
                                class="sidebar-group group/details"
                                data-group="<?= html_escape($item['key']); ?>"
                                data-group-active="<?= $isGroupOpen ? '1' : '0'; ?>"
                                <?= $isGroupOpen ? 'open' : ''; ?>>

                                <summary
                                    title="<?= html_escape($item['label']); ?>"
                                    data-top-item
                                    data-active-class="<?= $groupActive; ?>"
                                    data-idle-class="<?= $menuIdle; ?>"
                                    class="<?= $menuBase . ' cursor-pointer select-none ' . ($isGroupOpen ? $groupActive : $menuIdle); ?>">

                                    <span class="nav-bar bg-emerald-700 dark:bg-emerald-400" aria-hidden="true"></span>

                                    <span class="<?= $item['icon']; ?> size-5 shrink-0 transition-transform duration-150 group-hover/item:scale-110"></span>

                                    <span class="sidebar-label flex-1 truncate">
                                        <?= html_escape($item['label']); ?>
                                    </span>

                                    <span class="nav-caret sidebar-label icon-[ph--caret-down-bold] size-3.5 shrink-0 opacity-60 transition-transform duration-200"></span>
                                </summary>

                                <div class="sidebar-submenu ml-[1.4rem] mt-1 space-y-0.5 border-l border-slate-200 pl-3 dark:border-slate-800">

                                    <?php foreach ($children as $child): ?>
                                        <?php $isChildActive = $activeMenu === $child['key']; ?>

                                        <a
                                            href="<?= site_url($child['url']); ?>"
                                            title="<?= html_escape($child['label']); ?>"
                                            data-nav-link
                                            data-active-class="<?= $subActive; ?>"
                                            data-idle-class="<?= $subIdle; ?>"
                                            class="<?= $subBase . ' ' . ($isChildActive ? $subActive : $subIdle); ?>"
                                            <?= $isChildActive ? 'aria-current="page"' : ''; ?>>

                                            <span class="sub-dot size-1.5 shrink-0 rounded-full bg-slate-300 dark:bg-slate-600" aria-hidden="true"></span>

                                            <span class="sidebar-label truncate">
                                                <?= html_escape($child['label']); ?>
                                            </span>
                                        </a>
                                    <?php endforeach; ?>

                                </div>
                            </details>

                        <?php endif; ?>

                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

        </nav>
    </div>

    <!-- Profil admin -->
    <div class="shrink-0 border-t border-slate-200 p-3 dark:border-slate-800">

        <div data-collapse-center
             title="<?= html_escape($adminLabel . ' · ' . $adminRole); ?>"
             class="mb-2 flex items-center gap-3 rounded-xl bg-slate-50 p-3 ring-1 ring-inset ring-slate-200/70 dark:bg-white/[0.03] dark:ring-white/5">

            <div class="relative shrink-0">
                <div class="<?= $avatar; ?> size-10 text-sm">
                    <?= html_escape($adminInit); ?>
                </div>
                <span class="absolute -bottom-0.5 -right-0.5 size-3 rounded-full bg-emerald-500 ring-2 ring-slate-50 dark:ring-slate-900" title="Online"></span>
            </div>

            <div class="sidebar-label min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">
                    <?= html_escape($adminLabel); ?>
                </p>
                <p class="mt-0.5 flex items-center gap-1 truncate text-xs font-medium text-slate-500 dark:text-slate-400">
                    <span class="icon-[ph--shield-check-bold] size-3.5 shrink-0 text-emerald-700 dark:text-emerald-400"></span>
                    <span class="truncate"><?= html_escape($adminRole); ?></span>
                </p>
            </div>
        </div>

        <a
            href="<?= site_url('logout'); ?>"
            title="Keluar dari akun"
            data-confirm-logout
            data-collapse-center
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition-colors hover:bg-rose-50 hover:text-rose-600 dark:text-slate-400 dark:hover:bg-rose-500/10 dark:hover:text-rose-400 <?= $focusRing; ?>">

            <span class="icon-[ph--sign-out-bold] size-5 shrink-0"></span>
            <span class="sidebar-label">Keluar</span>
        </a>

    </div>
</aside>

<!-- Main shell -->
<div id="admin-main-shell"
     class="flex min-h-screen flex-col transition-[padding] duration-300 motion-reduce:transition-none [html.no-anim_&]:transition-none lg:pl-[290px]">

    <!-- Topbar -->
    <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between gap-3 border-b border-slate-200 bg-white/85 px-4 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-900/85 sm:px-6 xl:px-8">

        <div class="flex min-w-0 items-center gap-3">

            <!-- Menu mobile -->
            <button
                id="admin-sidebar-open"
                type="button"
                aria-label="Buka menu"
                aria-controls="admin-sidebar"
                class="<?= $iconBtn; ?> rounded-lg lg:hidden">
                <span class="icon-[ph--list-bold] size-5"></span>
            </button>

            <!-- Ciutkan sidebar (desktop) -->
            <button
                id="admin-sidebar-collapse"
                type="button"
                aria-label="Ciutkan sidebar"
                title="Ciutkan sidebar"
                aria-controls="admin-sidebar"
                class="hidden items-center justify-center rounded-lg border border-slate-200 bg-white p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white lg:inline-flex">

                <span
                    id="admin-sidebar-collapse-icon"
                    class="icon-[ph--sidebar-simple-bold] size-5 transition-transform duration-300">
                </span>
            </button>

            <div class="min-w-0">
                <h1 class="truncate text-base font-semibold tracking-tight text-slate-900 dark:text-white sm:text-lg">
                    <?= html_escape($title ?? 'Dashboard'); ?>
                </h1>

                <p class="mt-0.5 hidden text-xs text-slate-500 dark:text-slate-400 sm:block">
                    Panel administrasi penerimaan santri baru
                </p>
            </div>
        </div>

        <!-- Navigasi kanan -->
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">

            <!-- Tanggal -->
            <div class="hidden h-8 shrink-0 items-center gap-2 rounded-full bg-emerald-50 px-3 text-xs font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20 xl:flex">
                <span class="icon-[ph--calendar-blank-bold] size-3.5 text-emerald-700 dark:text-emerald-300"></span>
                <?= html_escape($tanggalHariIni); ?>
            </div>

            <!-- Lihat website -->
            <a
                href="<?= html_escape(rtrim(base_url(), '/')); ?>"
                target="_blank"
                rel="noopener noreferrer"
                title="Lihat website"
                class="hidden h-8 shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-white px-3 text-xs font-medium text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 sm:inline-flex <?= $focusRing; ?>">

                <span class="icon-[ph--arrow-square-out-bold] size-4"></span>
                <span class="hidden md:inline">Lihat Website</span>
            </a>

            <div class="hidden h-8 w-px bg-slate-200 dark:bg-slate-800 sm:block"></div>

            <!-- Dropdown admin -->
            <div class="relative">
                <button
                    type="button"
                    data-dropdown-toggle="user-menu"
                    aria-haspopup="menu"
                    aria-expanded="false"
                    aria-label="Menu akun <?= html_escape($adminLabel); ?>"
                    class="flex items-center gap-2.5 rounded-full py-0.5 pl-0.5 pr-0.5 transition-colors sm:rounded-xl sm:pl-1 sm:pr-3 <?= $focusRing; ?>">

                    <span class="<?= $avatar; ?> size-10 text-sm" title="<?= html_escape($adminLabel); ?>">
                        <?= html_escape($adminInit); ?>
                    </span>

                    <span class="hidden text-left sm:block">
                        <span class="block max-w-36 truncate text-sm font-semibold leading-tight text-slate-900 dark:text-white">
                            <?= html_escape($adminLabel); ?>
                        </span>
                        <span class="mt-0.5 block max-w-36 truncate text-xs leading-tight text-slate-500 dark:text-slate-400">
                            <?= html_escape($adminRole); ?>
                        </span>
                    </span>

                    <span class="icon-[ph--caret-down-bold] hidden size-3.5 text-slate-400 sm:block"></span>
                </button>

                <div id="user-menu" data-dropdown-menu role="menu" class="<?= $dropdownPanel; ?> w-72">

                    <!-- Info admin -->
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3 ring-1 ring-inset ring-slate-200/70 dark:bg-white/[0.03] dark:ring-white/5">
                        <span class="<?= $avatar; ?> size-11 text-base"><?= html_escape($adminInit); ?></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">
                                <?= html_escape($adminLabel); ?>
                            </p>
                            <span class="<?= $roleBadge; ?> mt-1">
                                <span class="icon-[ph--shield-check-bold] size-3"></span>
                                <?= html_escape($adminRole); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Menu akun -->
                    <div class="mt-2 space-y-0.5">
                        <a href="<?= site_url('admin/profil'); ?>" role="menuitem" class="<?= $dropItem; ?>">
                            <span class="icon-[ph--user-circle-bold] size-[18px]"></span>
                            Profil Admin
                        </a>
                        <a href="<?= site_url('admin/profil/ganti-password'); ?>" role="menuitem" class="<?= $dropItem; ?>">
                            <span class="icon-[ph--key-bold] size-[18px]"></span>
                            Ganti Password
                        </a>
                    </div>

                    <!-- Tema tampilan -->
                    <div class="mt-2 border-t border-slate-200 pt-2 dark:border-slate-800" role="group" aria-label="Tema tampilan">
                        <p class="px-3 pb-1.5 pt-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400 dark:text-slate-500">
                            Tema
                        </p>

                        <div class="space-y-0.5">
                            <button type="button" role="menuitemradio" aria-checked="false" data-theme-value="light" class="<?= $themeOption; ?>">
                                <span class="icon-[ph--sun-bold] size-[18px]"></span>
                                <span class="flex-1">Terang</span>
                                <span class="icon-[ph--check-bold] size-4 opacity-0 group-aria-checked/opt:opacity-100"></span>
                            </button>

                            <button type="button" role="menuitemradio" aria-checked="false" data-theme-value="dark" class="<?= $themeOption; ?>">
                                <span class="icon-[ph--moon-bold] size-[18px]"></span>
                                <span class="flex-1">Gelap</span>
                                <span class="icon-[ph--check-bold] size-4 opacity-0 group-aria-checked/opt:opacity-100"></span>
                            </button>

                            <button type="button" role="menuitemradio" aria-checked="false" data-theme-value="system" class="<?= $themeOption; ?>">
                                <span class="icon-[ph--desktop-bold] size-[18px]"></span>
                                <span class="flex-1">Sistem</span>
                                <span class="icon-[ph--check-bold] size-4 opacity-0 group-aria-checked/opt:opacity-100"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Keluar -->
                    <div class="mt-2 border-t border-slate-200 pt-2 dark:border-slate-800">
                        <a href="<?= site_url('logout'); ?>" role="menuitem" data-confirm-logout
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-rose-50 hover:text-rose-600 dark:text-slate-300 dark:hover:bg-rose-500/10 dark:hover:text-rose-400 <?= $focusRing; ?>">
                            <span class="icon-[ph--sign-out-bold] size-[18px]"></span>
                            Keluar
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <!-- Konten utama -->
    <main
        id="main-content"
        class="mx-auto w-full max-w-screen-2xl flex-1 px-4 py-6 transition duration-300 motion-reduce:transition-none sm:px-6 sm:py-7 xl:px-8 [html[aria-busy=true]_&]:opacity-60">
