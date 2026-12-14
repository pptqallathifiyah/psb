<?php
    // Menu & jumlah notifikasi dibagikan dari header.php lewat $CI->load->vars().
    $currentUrl = uri_string();
    $bottomMenu = $santri_menu ?? [];
    $notifCount = (int) ($santri_jumlah_notif ?? 0);
?>

<!-- Bottom nav mobile: menempel di tepi bawah dan aman untuk home indicator. -->
<nav
    aria-label="Navigasi utama"
    class="pointer-events-none fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-2px_10px_rgba(15,23,42,0.06)] backdrop-blur supports-[backdrop-filter]:bg-white/90 lg:hidden"
>
    <div class="pointer-events-auto mx-auto grid w-full grid-cols-6 px-1 py-1">
        <?php foreach ($bottomMenu as $item): ?>
            <?php
                $active = ($currentUrl === $item['url'])
                    || (strpos($currentUrl, $item['url'] . '/') === 0);
                $labelPendek = $item['short'] ?? $item['label'];
                $adaBadge    = !empty($item['badge']) && $notifCount > 0;
            ?>

            <a
                href="<?= site_url($item['url']) ?>"
                <?= $active ? 'aria-current="page"' : '' ?>
                aria-label="<?= html_escape($item['label']) . ($adaBadge ? ', ' . $notifCount . ' belum dibaca' : '') ?>"
                class="group flex min-h-14 flex-col items-center justify-center gap-0.5 rounded-xl py-1 text-[11px] font-semibold transition active:scale-95 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600"
            >
                <span class="relative flex h-8 w-14 items-center justify-center rounded-full transition-colors
                    <?= $active ? 'bg-emerald-100 text-emerald-700' : 'text-slate-400 group-hover:text-slate-700' ?>">
                    <span class="<?= $active ? $item['icon_aktif'] : $item['icon'] ?> text-[22px]"></span>
                </span>

                <span class="<?= $active ? 'text-emerald-800' : 'text-slate-500' ?>">
                    <?= html_escape($labelPendek) ?>
                </span>
            </a>
        <?php endforeach; ?>

        <a
            href="<?= site_url('logout') ?>"
            aria-label="Keluar dari akun"
            data-confirm-logout
            class="group flex min-h-14 flex-col items-center justify-center gap-0.5 rounded-xl py-1 text-[11px] font-semibold text-rose-600 transition hover:bg-rose-50 active:scale-95 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-600"
        >
            <span class="relative flex h-8 w-14 items-center justify-center rounded-full transition-colors group-hover:bg-rose-100">
                <span class="icon-[ph--sign-out] text-[22px]" aria-hidden="true"></span>
            </span>
            <span>Keluar</span>
        </a>
    </div>
</nav>
