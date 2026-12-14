<?php
    // Menu & data pengguna dibagikan dari header.php lewat $CI->load->vars().
    $currentUrl = uri_string();
    $menu       = $santri_menu ?? [];
    $notifCount = (int) ($santri_jumlah_notif ?? 0);
    $namaSidebar    = $santri_nama_tampil ?? 'Santri';
    $inisialSidebar = $santri_inisial ?? 'S';
    $fokus = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2';
?>

<!--
    Sidebar desktop. Keadaan ciut/lebar dikendalikan lewat atribut data-collapsed,
    sehingga seluruh tampilannya murni utilitas Tailwind (group/sb + data-variant).
-->
<aside
    id="santriSidebar"
    data-collapsed="false"
    class="group/sb hidden h-full w-64 shrink-0 flex-col overflow-hidden border-r border-slate-200 bg-white transition-[width] duration-200 motion-reduce:transition-none data-[collapsed=true]:w-20 lg:flex"
>
    <!-- Kartu pengguna -->
    <div class="shrink-0 px-3 pt-4">
        <a
            href="<?= site_url('santri/profil') ?>"
            title="<?= html_escape($namaSidebar) ?>"
            class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50/70 p-2.5 transition hover:border-emerald-200 hover:bg-emerald-50/60 group-data-[collapsed=true]/sb:justify-center group-data-[collapsed=true]/sb:border-transparent group-data-[collapsed=true]/sb:bg-transparent group-data-[collapsed=true]/sb:p-1 <?= $fokus ?>"
        >
            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-base font-bold text-emerald-800">
                <?= html_escape($inisialSidebar) ?>
            </span>
            <span class="min-w-0 leading-tight group-data-[collapsed=true]/sb:hidden">
                <span class="block truncate text-sm font-semibold text-slate-900"><?= html_escape($namaSidebar) ?></span>
                <span class="block text-xs text-slate-500">Calon Santri</span>
            </span>
        </a>
    </div>

    <nav aria-label="Menu santri" class="min-h-0 flex-1 overflow-y-auto overflow-x-hidden px-3 pb-3 pt-5">
        <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 group-data-[collapsed=true]/sb:hidden">Menu</p>

        <div class="space-y-1">
            <?php foreach ($menu as $item): ?>
                <?php
                    $active = ($currentUrl === $item['url'])
                        || (strpos($currentUrl, $item['url'] . '/') === 0);
                ?>

                <a
                    href="<?= site_url($item['url']) ?>"
                    title="<?= html_escape($item['label']) ?>"
                    <?= $active ? 'aria-current="page"' : '' ?>
                    class="relative flex min-h-11 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition group-data-[collapsed=true]/sb:justify-center group-data-[collapsed=true]/sb:px-0 <?= $fokus ?>
                    <?= $active
                        ? 'bg-emerald-50 text-emerald-800 before:absolute before:left-0 before:top-1/2 before:h-5 before:w-1 before:-translate-y-1/2 before:rounded-r-full before:bg-emerald-600'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' ?>"
                >
                    <span class="<?= $active ? $item['icon_aktif'] : $item['icon'] ?> shrink-0 text-[22px]"></span>
                    <span class="flex-1 truncate group-data-[collapsed=true]/sb:hidden"><?= html_escape($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>

    <div class="shrink-0 space-y-1 border-t border-slate-100 p-3">
        <a
            href="<?= site_url('logout') ?>"
            title="Keluar"
            data-confirm-logout
            class="flex min-h-11 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 group-data-[collapsed=true]/sb:justify-center group-data-[collapsed=true]/sb:px-0 <?= $fokus ?>"
        >
            <span class="icon-[ph--sign-out] shrink-0 text-[22px]"></span>
            <span class="group-data-[collapsed=true]/sb:hidden">Keluar</span>
        </a>
    </div>
</aside>

<!-- Terapkan pilihan pengguna sebelum render berikutnya agar sidebar tidak berkedip -->
<script>
try {
    if (localStorage.getItem('santriSidebarCollapsed') === '1') {
        document.getElementById('santriSidebar').dataset.collapsed = 'true';
    }
} catch (e) {}
</script>

<!-- Konten menjadi satu-satunya area scroll utama -->
<div id="santriContent" class="flex min-h-0 min-w-0 flex-1 flex-col overflow-y-auto overflow-x-hidden overscroll-contain scroll-smooth">
    <main id="konten-utama" tabindex="-1" class="mx-auto w-full max-w-7xl flex-1 px-4 pb-[calc(5rem+env(safe-area-inset-bottom))] pt-5 focus:outline-none sm:px-6 sm:pt-6 lg:px-8 lg:pb-8 lg:pt-8">
