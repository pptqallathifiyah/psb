<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Header untuk semua halaman publik.
 * Variabel dari Public_layout: $site, $url, $judul_halaman, $meta_deskripsi,
 * $meta_gambar, $og_type, $menu_aktif, $extra_head
 *
 * Setiap menu publik membuka halaman tersendiri.
 */

$title = !empty($judul_halaman)
    ? $judul_halaman . ' | ' . $site['nama_website']
    : $site['nama_website'] . (!empty($site['tagline']) ? ' - ' . $site['tagline'] : '');

// kunci => [label, URL]
$menu = [
    'beranda'     => ['Beranda',     site_url('beranda')],
    'cek-status'  => ['Cek Status',  site_url('cek-status')],
    'alur'        => ['Alur',        site_url('alur')],
    'persyaratan' => ['Persyaratan', site_url('persyaratan')],
    'jadwal'      => ['Jadwal',      site_url('jadwal')],
    'pengumuman'  => ['Pengumuman',  site_url('pengumuman')],
    'blog'        => ['Blog',        site_url('blog')],
    'tentang'     => ['Tentang Pesantren', site_url('tentang')],
    'kebijakan-privasi' => ['Kebijakan Privasi', site_url('kebijakan-privasi')],
    'syarat-ketentuan' => ['Syarat dan Ketentuan', site_url('syarat-ketentuan')],
    'kontak'      => ['Kontak',      site_url('kontak')],
];
$menuGrup = [
    'Pendaftaran' => ['cek-status', 'alur', 'persyaratan', 'jadwal'],
    'Informasi' => ['pengumuman', 'blog', 'tentang', 'kebijakan-privasi', 'syarat-ketentuan'],
];
$menuBeranda = $menu['beranda'];
$menuKontak = $menu['kontak'];
$userId = $this->session->userdata('user_id');
$role = (string) $this->session->userdata('role');
$sudahLogin = !empty($userId);
$urlDashboard = in_array($role, ['admin', 'superadmin'], true)
    ? site_url('admin/dashboard')
    : site_url('santri/dashboard');

$inisial = strtoupper(mb_substr($site['nama_pesantren'], 0, 1));
$canonical = !empty($canonical_url) ? $canonical_url : current_url();
$orgId = base_url('#organization');
$siteId = base_url('#website');
$sameAs = [];
foreach (($sosial_media ?? []) as $media) {
    $mediaUrl = isset($media->url) ? url_aman($media->url) : '';
    if (preg_match('#^https?://#i', $mediaUrl)) $sameAs[] = $mediaUrl;
}
$contactPoint = [];
if ($site['email'] !== '') $contactPoint['email'] = $site['email'];
if ($site['wa_num'] !== '') $contactPoint['telephone'] = '+' . ltrim(preg_replace('/\D+/', '', (string) $site['wa_num']), '+');
$organization = [
    '@type' => ['Organization', 'EducationalOrganization'],
    '@id' => $orgId,
    'name' => $site['nama_pesantren'],
    'url' => base_url(),
    'description' => $site['deskripsi'] !== '' ? $site['deskripsi'] : $site['meta_deskripsi'],
];
if ($site['email'] !== '') $organization['email'] = $site['email'];
if (!empty($contactPoint['telephone'])) $organization['telephone'] = $contactPoint['telephone'];
if ($site['logo_url'] !== '') $organization['logo'] = $site['logo_url'];
if ($sameAs) $organization['sameAs'] = array_values(array_unique($sameAs));
if ($contactPoint) {
    $organization['contactPoint'] = [[
        '@type' => 'ContactPoint',
        'contactType' => 'informasi penerimaan santri baru',
        'availableLanguage' => ['Indonesian'],
    ] + $contactPoint];
}
if ($site['alamat'] !== '') {
    $address = [
        '@type' => 'PostalAddress',
        'streetAddress' => $site['alamat_jalan'],
        'addressLocality' => $site['kabupaten'],
        'addressRegion' => $site['provinsi'],
        'postalCode' => $site['kode_pos'],
        'addressCountry' => 'ID',
    ];
    $organization['address'] = array_filter($address, function ($value) {
        return $value !== '' && $value !== null;
    });
}
$schemaGraph = [
    $organization,
    [
        '@type' => 'WebSite',
        '@id' => $siteId,
        'url' => base_url(),
        'name' => $site['nama_website'],
        'publisher' => ['@id' => $orgId],
        'inLanguage' => 'id-ID',
    ],
    [
        '@type' => 'WebPage',
        '@id' => $canonical . '#webpage',
        'url' => $canonical,
        'name' => $title,
        'description' => $meta_deskripsi,
        'isPartOf' => ['@id' => $siteId],
        'about' => ['@id' => $orgId],
        'inLanguage' => 'id-ID',
    ],
];
$articleData = $tulisan ?? $item ?? null;
if ($articleData && !empty($og_type) && $og_type === 'article') {
    $article = [
        '@type' => 'Article',
        'headline' => $title,
        'description' => $meta_deskripsi,
        'mainEntityOfPage' => ['@id' => $canonical . '#webpage'],
        'publisher' => ['@id' => $orgId],
        'inLanguage' => 'id-ID',
    ];
    $published = $articleData->diterbitkan_pada ?? $articleData->tanggal_pengumuman ?? $articleData->created_at ?? null;
    if ($published && strtotime((string) $published)) $article['datePublished'] = date(DATE_ATOM, strtotime((string) $published));
    if (!empty($articleData->gambar_sampul)) $article['image'] = url_media($articleData->gambar_sampul);
    $schemaGraph[] = $article;
}
$jsonLd = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => $schemaGraph,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?= $this->security->get_csrf_hash(); ?>">
    <title><?= html_escape($title); ?></title>
    <meta name="description" content="<?= html_escape($meta_deskripsi); ?>">
    <meta name="theme-color" content="#064e3b">
    <link rel="canonical" href="<?= html_escape($canonical); ?>">
    <?php if ($site['favicon_url']): ?><link rel="icon" href="<?= html_escape($site['favicon_url']); ?>"><?php endif; ?>
    <script type="application/ld+json"><?= $jsonLd ?: '{}'; ?></script>

    <meta property="og:type" content="<?= html_escape($og_type); ?>">
    <meta property="og:site_name" content="<?= html_escape($site['nama_website']); ?>">
    <meta property="og:title" content="<?= html_escape($title); ?>">
    <meta property="og:description" content="<?= html_escape($meta_deskripsi); ?>">
    <meta property="og:url" content="<?= html_escape($canonical); ?>">
    <?php if (!empty($meta_gambar)): ?><meta property="og:image" content="<?= html_escape($meta_gambar); ?>"><?php endif; ?>

    <!-- CSS Tailwind hasil build -->
    <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css'); ?>?v=<?= filemtime(FCPATH . 'assets/css/app.min.css'); ?>">

    <style>
        html{-webkit-text-size-adjust:100%;text-size-adjust:100%}
        body{overflow-x:hidden}

        /* Pola geometris halus untuk latar gelap */
        .pola{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 56 56'%3E%3Cpath d='M28 4l24 24-24 24L4 28z' fill='none' stroke='%23ffffff' stroke-opacity='.07'/%3E%3Ccircle cx='28' cy='28' r='4' fill='none' stroke='%23fbbf24' stroke-opacity='.12'/%3E%3C/svg%3E")}

        /* Menu utama (desktop) */
        .nav-link{position:relative;display:flex;align-items:center;padding:0 .8rem;font-size:.875rem;font-weight:600;color:#44403c;transition:color .2s}
        .nav-link::after{content:"";position:absolute;left:.8rem;right:.8rem;bottom:-1px;height:3px;background:#d97706;transform:scaleX(0);transition:transform .2s}
        .nav-link:hover,.nav-link.is-active{color:#065f46}
        .nav-link.is-active::after{transform:scaleX(1)}
        .nav-dropdown{position:relative;display:flex;align-items:stretch}
        .nav-dropdown-trigger{border:0;background:transparent;font-family:inherit}
        .nav-dropdown-caret{margin-left:.35rem;transform:rotate(90deg);transition:transform .18s}
        .nav-dropdown-menu{position:absolute;top:calc(100% - 1px);left:0;z-index:60;display:none;min-width:14rem;padding:.5rem;border:1px solid #e7e5e4;border-radius:.35rem;background:#fff;box-shadow:0 10px 24px rgba(28,25,23,.12)}
        .nav-dropdown:hover>.nav-dropdown-menu,.nav-dropdown:focus-within>.nav-dropdown-menu{display:block}
        .nav-dropdown-item{display:flex;align-items:center;min-height:2.6rem;padding:.55rem .75rem;border-radius:.2rem;color:#44403c;font-size:.875rem;font-weight:600;transition:background .15s,color .15s}
        .nav-dropdown-item:hover,.nav-dropdown-item:focus-visible{background:#ecfdf5;color:#065f46;outline:none}
        .nav-dropdown-item.is-active{background:#ecfdf5;color:#065f46}

        /* Menu seluler */
        .mnav-link{display:flex;align-items:center;justify-content:space-between;padding:.85rem 1rem;font-weight:600;color:#292524;border-left:3px solid transparent}
        .mnav-link:hover{background:#f5f5f4}
        .mnav-link.is-active{color:#065f46;background:#ecfdf5;border-left-color:#d97706}
        .mnav-group>summary{list-style:none;cursor:pointer}
        .mnav-group>summary::-webkit-details-marker{display:none}
        .mnav-caret{transition:transform .18s}
        .mnav-group[open] .mnav-caret{transform:rotate(90deg)}
        .mnav-submenu{padding:.25rem 0 .5rem 1rem;background:#fafaf9}
        .mnav-submenu a{display:block;padding:.65rem 1rem;color:#57534e;font-size:.9rem}
        .mnav-submenu a:hover,.mnav-submenu a.is-active{color:#065f46;background:#ecfdf5}

        /* Timeline jadwal */
        .tl{position:relative;padding-left:3.25rem}
        .tl::before{content:"";position:absolute;left:1.1rem;top:.5rem;bottom:.5rem;width:2px;background:#a7f3d0}
        .tl-dot{position:absolute;left:-3.25rem;top:0;display:flex;align-items:center;justify-content:center;width:2.25rem;height:2.25rem;border-radius:9999px;background:#065f46;color:#fff;box-shadow:0 0 0 4px #fafaf9}

        /* Konten HTML dari editor admin (blog & pengumuman) */
        .isi-konten{color:#44403c;line-height:1.85;font-size:15px;overflow-wrap:anywhere}
        .isi-konten>*+*{margin-top:1em}
        .isi-konten h2,.isi-konten h3,.isi-konten h4{font-family:ui-serif,Georgia,serif;color:#022c22;font-weight:700;line-height:1.3;margin-top:1.6em}
        .isi-konten h2{font-size:1.4em}.isi-konten h3{font-size:1.2em}.isi-konten h4{font-size:1.05em}
        .isi-konten a{color:#047857;text-decoration:underline}
        .isi-konten ul{list-style:disc;padding-left:1.4em}
        .isi-konten ol{list-style:decimal;padding-left:1.4em}
        .isi-konten li+li{margin-top:.3em}
        .isi-konten img{max-width:100%;height:auto;border-radius:8px}
        .isi-konten blockquote{border-left:4px solid #d97706;background:#fffbeb;padding:.75em 1em;border-radius:0 8px 8px 0;color:#57534e}
        .isi-konten table{display:block;max-width:100%;overflow-x:auto;border-collapse:collapse;font-size:14px}
        .isi-konten th,.isi-konten td{border:1px solid #e7e5e4;padding:.5em .75em;text-align:left}
        .isi-konten th{background:#f5f5f4;font-weight:600}
        .isi-konten hr{border:0;border-top:1px solid #e7e5e4}
        .isi-konten iframe,.isi-konten video{max-width:100%}

        /* FAQ (details) */
        .faq>summary{list-style:none;cursor:pointer}
        .faq>summary::-webkit-details-marker{display:none}
        .faq .ic-minus{display:none}
        .faq[open] .ic-minus{display:inline-block}
        .faq[open] .ic-plus{display:none}
        .faq[open]{border-color:#6ee7b7}
    </style>
    <?= $extra_head; ?>
</head>
<body class="flex min-h-screen flex-col bg-stone-50 text-stone-800 antialiased">

<!-- Bilah atas (kontak singkat) -->
<div class="hidden bg-emerald-950 text-xs text-emerald-100 md:block">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-2 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-5">
            <?php if ($site['wa'] !== ''): ?>
                <a href="https://wa.me/<?= html_escape($site['wa_num']); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 transition hover:text-amber-300">
                    <span class="icon-[ph--whatsapp-logo] text-sm"></span><?= html_escape($site['wa']); ?>
                </a>
            <?php endif; ?>
            <?php if ($site['email'] !== ''): ?>
                <a href="mailto:<?= html_escape($site['email']); ?>" class="inline-flex items-center gap-1.5 truncate transition hover:text-amber-300">
                    <span class="icon-[ph--envelope-simple] text-sm"></span><?= html_escape($site['email']); ?>
                </a>
            <?php endif; ?>
            <?php if ($site['wa'] === '' && $site['email'] === ''): ?>
                <span class="inline-flex items-center gap-1.5">
                    <span class="icon-[ph--graduation-cap] text-sm"></span>Penerimaan Santri Baru
                </span>
            <?php endif; ?>
        </div>
        <a href="<?= html_escape($sudahLogin ? $urlDashboard : $url['login']); ?>" class="inline-flex shrink-0 items-center gap-1.5 font-semibold transition hover:text-amber-300">
            <span class="icon-[ph--user-circle] text-sm"></span><?= $sudahLogin ? 'Dashboard' : 'Portal Santri'; ?>
        </a>
    </div>
</div>

<!-- Header utama -->
<header id="header-utama" class="sticky top-0 z-40 border-b border-stone-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-stretch justify-between gap-4 px-4 sm:px-6 lg:px-8">

        <a href="<?= html_escape($url['beranda']); ?>" class="flex min-w-0 items-center gap-3">
                <img src="<?= base_url('assets/img/brand-dark.png'); ?>" alt="" class="h-10 auto shrink-0 object-contain">
        </a>

        <nav class="hidden items-stretch lg:flex" aria-label="Menu utama">
            <a href="<?= html_escape($menuBeranda[1]); ?>" data-menu="beranda" class="nav-link<?= $menu_aktif === 'beranda' ? ' is-active' : ''; ?>">
                <?= html_escape($menuBeranda[0]); ?>
            </a>
            <?php foreach ($menuGrup as $label => $itemKeys): ?>
                <?php $aktifGrup = in_array($menu_aktif, $itemKeys, true); ?>
                <div class="nav-dropdown">
                    <button type="button" class="nav-link nav-dropdown-trigger<?= $aktifGrup ? ' is-active' : ''; ?>" aria-haspopup="true" aria-label="Menu <?= html_escape($label); ?>">
                        <?= html_escape($label); ?><span class="icon-[ph--caret-right] nav-dropdown-caret" aria-hidden="true"></span>
                    </button>
                    <div class="nav-dropdown-menu">
                        <?php foreach ($itemKeys as $kunci): ?>
                            <?php $m = $menu[$kunci]; ?>
                            <a href="<?= html_escape($m[1]); ?>" data-menu="<?= html_escape($kunci); ?>" class="nav-dropdown-item<?= $menu_aktif === $kunci ? ' is-active' : ''; ?>">
                                <?= html_escape($m[0]); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <a href="<?= html_escape($menuKontak[1]); ?>" data-menu="kontak" class="nav-link<?= $menu_aktif === 'kontak' ? ' is-active' : ''; ?>">
                <?= html_escape($menuKontak[0]); ?>
            </a>
        </nav>

        <div class="hidden items-center gap-2 lg:flex">
            <?php if ($sudahLogin): ?>
            <a href="<?= html_escape($urlDashboard); ?>" class="inline-flex items-center gap-2 rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-900">
                <span class="icon-[ph--squares-four]" aria-hidden="true"></span>Dashboard
            </a>
            <?php else: ?>
            <a
                href="<?= html_escape($url['login']); ?>"
                class="rounded-md border border-emerald-800 px-4 py-2 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-50"
            >
                Masuk
            </a>
            <a
                href="<?= html_escape($url['daftar']); ?>"
                class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-900"
            >
                Daftar
            </a>
            <?php endif; ?>
        </div>

        <button
            type="button"
            id="menu-toggle"
            class="my-auto flex h-10 w-10 items-center justify-center rounded-md border border-stone-300 text-emerald-900 lg:hidden"
            aria-expanded="false"
            aria-controls="menu-mobile"
            aria-label="Buka menu"
        >
            <span id="ico-buka" class="icon-[ph--list] text-2xl"></span>
            <span id="ico-tutup" class="icon-[ph--x] hidden text-2xl"></span>
        </button>
    </div>

    <!-- Menu seluler -->
    <div id="menu-mobile" class="hidden overflow-y-auto border-t border-stone-200 bg-white shadow-lg lg:hidden" style="max-height:calc(100vh - 4rem)">
        <nav class="py-2" aria-label="Menu seluler">
            <a href="<?= html_escape($menuBeranda[1]); ?>" data-menu="beranda" class="mnav-link<?= $menu_aktif === 'beranda' ? ' is-active' : ''; ?>">
                <?= html_escape($menuBeranda[0]); ?><span class="icon-[ph--caret-right] text-base text-stone-300"></span>
            </a>
            <?php foreach ($menuGrup as $label => $itemKeys): ?>
                <?php $aktifGrup = in_array($menu_aktif, $itemKeys, true); ?>
                <details class="mnav-group">
                    <summary class="mnav-link<?= $aktifGrup ? ' is-active' : ''; ?>">
                        <?= html_escape($label); ?><span class="icon-[ph--caret-right] mnav-caret text-base text-stone-400"></span>
                    </summary>
                    <div class="mnav-submenu">
                        <?php foreach ($itemKeys as $kunci): ?>
                            <?php $m = $menu[$kunci]; ?>
                            <a href="<?= html_escape($m[1]); ?>" data-menu="<?= html_escape($kunci); ?>" class="<?= $menu_aktif === $kunci ? 'is-active' : ''; ?>">
                                <?= html_escape($m[0]); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </details>
            <?php endforeach; ?>
            <a href="<?= html_escape($menuKontak[1]); ?>" data-menu="kontak" class="mnav-link<?= $menu_aktif === 'kontak' ? ' is-active' : ''; ?>">
                <?= html_escape($menuKontak[0]); ?><span class="icon-[ph--caret-right] text-base text-stone-300"></span>
                </a>
        </nav>

        <div class="<?= $sudahLogin ? 'border-t border-stone-100 p-4' : 'grid grid-cols-2 gap-3 border-t border-stone-100 p-4'; ?>">
            <?php if ($sudahLogin): ?>
            <a href="<?= html_escape($urlDashboard); ?>" class="flex items-center justify-center gap-2 rounded-md bg-emerald-800 px-4 py-3 text-center text-sm font-semibold text-white">
                <span class="icon-[ph--squares-four]" aria-hidden="true"></span>Buka Dashboard
            </a>
            <?php else: ?>
            <a
                href="<?= html_escape($url['login']); ?>"
                class="rounded-md border border-emerald-800 px-4 py-3 text-center text-sm font-semibold text-emerald-800"
            >
                Masuk
            </a>
            <a
                href="<?= html_escape($url['daftar']); ?>"
                class="rounded-md bg-emerald-800 px-4 py-3 text-center text-sm font-semibold text-white"
            >
                Daftar
            </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="flex-1">
