<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman pemeliharaan (503) - berdiri sendiri, 100% Tailwind (assets/css/app.min.css).
 * Dipanggil oleh Maintenance_hook:
 *   $CI->load->view('maintenance_page', ['info' => $info, ...]);
 *
 * Variabel:
 *   $info['sampai_ts']  (timestamp estimasi selesai, boleh kosong)
 *   $info['mulai_ts']   (OPSIONAL: timestamp mulai; bila ada, bar progres menampilkan persen)
 *   $info['setelan']    (tabel pengaturan)
 *
 * Logo: bila ada assets/img/brand-dark.png dipakai langsung di latar putih.
 * Bila hanya ada brand-white.png, logo dipasang di dalam chip hijau tua agar tetap terbaca.
 *
 * Tata letak: desktop (lg ke atas) dikunci pas 1 layar tanpa scroll; mobile mengalir normal.
 *
 * PENTING: Tailwind hanya meng-generate class yang tertulis UTUH di file ini (termasuk di dalam JS/SVG).
 * Setelah mengganti file ini, build ulang Tailwind agar app.min.css ikut diperbarui.
 */

$st = $info['setelan'] ?? [];
$namaWebsite   = !empty($st['nama_website']) ? $st['nama_website'] : 'Sistem Penerimaan Santri Baru';
$namaPesantren = !empty($st['nama_pesantren']) ? $st['nama_pesantren'] : $namaWebsite;

$favicon = (!empty($st['favicon']) && file_exists(FCPATH . $st['favicon'])) ? base_url($st['favicon']) : '';

// Logo: versi gelap (langsung) > versi putih (dalam chip) > logo pengaturan
$logo = '';
$logoPutih = false;
if (file_exists(FCPATH . 'assets/img/brand-dark.png')) {
    $logo = base_url('assets/img/brand-dark.png');
} elseif (file_exists(FCPATH . 'assets/img/brand-white.png')) {
    $logo = base_url('assets/img/brand-white.png');
    $logoPutih = true;
} elseif (!empty($st['logo']) && file_exists(FCPATH . $st['logo'])) {
    $logo = base_url($st['logo']);
}

// Alamat: "Jl. KH Marzuqi, Bojonegoro ID, 62154" (awalan Kabupaten/Kab./Kota dibuang)
$kab = trim(preg_replace('/^\s*(kabupaten|kab\.?|kota)\s+/iu', '', (string) ($st['kabupaten'] ?? '')));
$alamat = array_filter([
    $st['alamat_jalan'] ?? '',
    $kab !== '' ? $kab . ' ID' : '',
    $st['kode_pos'] ?? '',
], function ($v) { return trim((string) $v) !== ''; });
$alamatLengkap = $alamat ? implode(', ', $alamat) : trim((string) ($st['alamat'] ?? ''));

$noWa  = trim((string) ($st['no_wa'] ?? ''));
$waNum = preg_replace('/\D+/', '', $noWa);
$email = trim((string) ($st['email'] ?? ''));

// Kontak: [class ikon, label, nilai, href]
$kontak = [];
if ($noWa !== '')          $kontak[] = ['icon-[ph--whatsapp-logo]',   'WhatsApp', $noWa,          'https://wa.me/' . $waNum];
if ($email !== '')         $kontak[] = ['icon-[ph--envelope-simple]', 'Email',    $email,         'mailto:' . $email];
if ($alamatLengkap !== '') $kontak[] = ['icon-[ph--map-pin]',         'Alamat',   $alamatLengkap, ''];
$waLink = $noWa !== '' ? 'https://wa.me/' . $waNum : '';

// Estimasi selesai (nilai awal dihitung di server, JS yang menjalankan detiknya)
$sampaiTs  = $info['sampai_ts'] ?? null;
$mulaiTs   = $info['mulai_ts'] ?? null;
$hari      = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan     = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$sampaiTgl = $sampaiTs ? $hari[(int) date('w', $sampaiTs)] . ', ' . date('j', $sampaiTs) . ' ' . $bulan[(int) date('n', $sampaiTs)] . ' ' . date('Y', $sampaiTs) : '';
$sampaiJam = $sampaiTs ? date('H.i', $sampaiTs) . ' WIB' : '';
$sisa      = $sampaiTs ? max(0, (int) $sampaiTs - time()) : 0;
$awal      = [
    'd' => sprintf('%02d', (int) floor($sisa / 86400)),
    'h' => sprintf('%02d', (int) floor($sisa % 86400 / 3600)),
    'm' => sprintf('%02d', (int) floor($sisa % 3600 / 60)),
    's' => sprintf('%02d', $sisa % 60),
];

$adaProgress = $sampaiTs && $mulaiTs && (int) $sampaiTs > (int) $mulaiTs;
$pct = $adaProgress ? max(0, min(100, (int) round((time() - (int) $mulaiTs) / ((int) $sampaiTs - (int) $mulaiTs) * 100))) : 0;

// Kotak hitung mundur: [kunci, label, class kotak, class angka, class label]
$tiles = [
    ['d', 'Hari',  'border-gray-200 bg-white',    'text-gray-900', 'text-gray-500'],
    ['h', 'Jam',   'border-gray-200 bg-white',    'text-gray-900', 'text-gray-500'],
    ['m', 'Menit', 'border-gray-200 bg-white',    'text-gray-900', 'text-gray-500'],
    ['s', 'Detik', 'border-emerald-600 bg-emerald-600 shadow-lg shadow-emerald-600/25', 'text-white', 'text-emerald-50'],
];

$fx = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#ffffff">
    <title>Pemeliharaan Sistem | <?= html_escape($namaWebsite); ?></title>
    <?php if ($favicon): ?><link rel="icon" href="<?= html_escape($favicon); ?>"><?php endif; ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css'); ?>">
    <style>
        @keyframes slide   { 0% { transform: translateX(-100%); } 100% { transform: translateX(300%); } }
        @keyframes rise    { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
        @keyframes wrench  { 0%, 100% { transform: rotate(-7deg); } 50% { transform: rotate(7deg); } }
        @keyframes bob     { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
        @keyframes tap     { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-2.5px); } }
        @keyframes blink   { 0%, 49% { opacity: 1; } 50%, 100% { opacity: 0; } }
        @keyframes twinkle { 0%, 100% { opacity: .2; } 50% { opacity: 1; } }
    </style>
</head>
<body class="bg-white text-gray-600 antialiased selection:bg-emerald-200/60">

<div class="flex min-h-screen flex-col lg:h-screen lg:overflow-hidden">

    <!-- ============ NAV ============ -->
    <header class="mx-auto flex w-full max-w-6xl shrink-0 items-center justify-between gap-4 px-5 pb-2 pt-[max(1.25rem,env(safe-area-inset-top))] sm:px-8 sm:pt-6 lg:pt-5">
        <?php if ($logo && $logoPutih): ?>
            <span class="inline-flex items-center rounded-xl bg-emerald-900 px-3 py-2">
                <img src="<?= html_escape($logo); ?>" alt="<?= html_escape($namaPesantren); ?>" class="h-6 w-auto max-w-[8rem] object-contain sm:h-7 sm:max-w-[12rem]">
            </span>
        <?php elseif ($logo): ?>
            <img src="<?= html_escape($logo); ?>" alt="<?= html_escape($namaPesantren); ?>" class="h-8 w-auto max-w-[9.5rem] object-contain sm:h-9 sm:max-w-[14rem]">
        <?php else: ?>
            <span class="truncate text-sm font-semibold text-gray-900"><?= html_escape($namaPesantren); ?></span>
        <?php endif; ?>

        <span class="inline-flex shrink-0 items-center gap-1.5 text-xs text-gray-500">
            <span class="icon-[ph--clock] text-sm"></span>
            <span id="jam" class="tabular-nums">--.--.--</span> WIB
        </span>
    </header>

    <!-- ============ HERO ============ -->
    <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col justify-center px-5 py-6 sm:px-8 sm:py-8 lg:min-h-0 lg:py-2">
        <div class="grid items-center gap-6 lg:grid-cols-2 lg:gap-12">

            <!-- Teks + hitung mundur -->
            <section class="animate-[rise_.6s_ease-out_both] motion-reduce:animate-none">

                <h1 class="mt-4 text-4xl font-bold leading-tight tracking-tight text-gray-900 sm:text-5xl">
                    Sistem sedang dalam <span class="text-emerald-600">perbaikan</span>.
                </h1>
                <p class="mt-4 max-w-lg text-base leading-7 text-gray-600 sm:text-lg">
                    Kami sedang memperbarui sistem supaya pendaftaran berjalan lebih cepat dan aman. Mohon bersabar ya, silakan kembali beberapa saat lagi.
                </p>

                <?php if ($sampaiTs): ?>
                    <p id="cd-judul" class="mt-6 text-sm font-medium text-gray-700 lg:mt-7">Perkiraan selesai dalam</p>

                    <div
                        id="cd"
                        class="mt-3 grid max-w-md grid-cols-4 gap-2.5 sm:gap-3"
                        data-end="<?= (int) $sampaiTs; ?>"
                        data-now="<?= (int) time(); ?>"
                        <?php if ($adaProgress): ?>data-start="<?= (int) $mulaiTs; ?>"<?php endif; ?>
                        role="timer"
                        aria-label="Hitung mundur pemeliharaan"
                    >
                        <?php foreach ($tiles as $t): ?>
                            <div class="min-w-0 rounded-xl border py-3 text-center <?= $t[2]; ?>">
                                <span data-u="<?= $t[0]; ?>" class="block text-3xl font-bold leading-none tabular-nums transition duration-150 motion-reduce:transition-none sm:text-4xl <?= $t[3]; ?>"><?= $awal[$t[0]]; ?></span>
                                <span class="mt-1.5 block text-xs font-medium <?= $t[4]; ?>"><?= $t[1]; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-5 max-w-md">
                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100" <?= $adaProgress ? 'role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . (int) $pct . '"' : 'aria-hidden="true"'; ?>>
                            <?php if ($adaProgress): ?>
                                <div id="bar" class="h-full rounded-full bg-emerald-500 transition-[width] duration-1000 ease-linear motion-reduce:transition-none" style="width: <?= (int) $pct; ?>%"></div>
                            <?php else: ?>
                                <div class="h-full w-1/3 animate-[slide_1.8s_ease-in-out_infinite] rounded-full bg-emerald-500 motion-reduce:animate-none"></div>
                            <?php endif; ?>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between gap-3 text-sm text-gray-500">
                            <span class="inline-flex items-center gap-1.5"><span class="icon-[ph--calendar-check] text-base text-emerald-600"></span><?= html_escape($sampaiTgl); ?>, <?= html_escape($sampaiJam); ?></span>
                            <?php if ($adaProgress): ?><span id="pct" class="font-semibold tabular-nums text-emerald-700"><?= (int) $pct; ?>%</span><?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="mt-6 flex max-w-md items-center gap-4 rounded-2xl border border-gray-200 bg-white p-4 lg:mt-7">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <span class="icon-[ph--hourglass-medium] animate-pulse text-2xl motion-reduce:animate-none"></span>
                        </span>
                        <div>
                            <p class="font-semibold text-gray-900">Estimasi belum ditentukan</p>
                            <p class="mt-0.5 text-sm text-gray-500">Silakan kembali lagi nanti atau hubungi panitia.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Ilustrasi -->
            <div class="order-first mx-auto w-full max-w-[16rem] animate-[rise_.6s_.1s_ease-out_both] motion-reduce:animate-none sm:max-w-sm lg:order-last lg:flex lg:max-w-none lg:justify-center">
                <svg viewBox="0 0 520 430" class="h-auto w-full lg:h-[min(56vh,27rem)] lg:w-auto" role="img" aria-labelledby="ill-t">
                    <title id="ill-t">Dua teknisi sedang memperbaiki layar situs: satu di atas tangga memutar roda gigi dengan kunci, satu duduk mengetik di laptop</title>

                    <!-- latar -->
                    <ellipse cx="260" cy="214" rx="244" ry="196" fill="#ecfdf5"/>
                    <ellipse cx="262" cy="410" rx="226" ry="10" fill="#a7f3d0" opacity=".7"/>

                    <!-- bintang kecil -->
                    <g class="animate-[twinkle_2.4s_ease-in-out_infinite] motion-reduce:animate-none" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"><path d="M70 120v14M63 127h14"/></g>
                    <g class="animate-[twinkle_2.4s_ease-in-out_infinite] motion-reduce:animate-none" style="animation-delay:.9s" stroke="#10b981" stroke-width="3" stroke-linecap="round"><path d="M440 48v14M433 55h14"/></g>
                    <g class="animate-[twinkle_2.4s_ease-in-out_infinite] motion-reduce:animate-none" style="animation-delay:1.6s" fill="#f59e0b"><circle cx="34" cy="300" r="3.5"/><circle cx="500" cy="96" r="4"/></g>

                    <!-- layar besar (bayangan, bingkai, bilah judul) -->
                    <rect x="118" y="88" width="320" height="220" rx="18" fill="#a7f3d0" opacity=".6"/>
                    <rect x="270" y="298" width="20" height="94" fill="#cbd5e1"/>
                    <rect x="236" y="388" width="88" height="12" rx="6" fill="#94a3b8"/>
                    <rect x="110" y="80" width="320" height="220" rx="16" fill="#fff" stroke="#cbd5e1" stroke-width="2"/>
                    <path d="M110 96a16 16 0 0 1 16-16h288a16 16 0 0 1 16 16v18H110z" fill="#f1f5f9"/>
                    <path d="M110 114h320" stroke="#e2e8f0" stroke-width="2"/>
                    <circle cx="130" cy="97" r="4.5" fill="#fca5a5"/><circle cx="146" cy="97" r="4.5" fill="#fcd34d"/><circle cx="162" cy="97" r="4.5" fill="#86efac"/>
                    <rect x="184" y="89" width="200" height="16" rx="8" fill="#fff" stroke="#e2e8f0"/>

                    <!-- isi layar -->
                    <rect x="130" y="134" width="88" height="10" rx="5" fill="#e2e8f0"/>
                    <rect x="130" y="154" width="70" height="7" rx="3.5" fill="#f1f5f9"/>
                    <rect x="130" y="168" width="84" height="7" rx="3.5" fill="#f1f5f9"/>
                    <rect x="130" y="232" width="104" height="22" rx="11" fill="#fef3c7"/>
                    <text x="182" y="247" text-anchor="middle" font-size="10.5" font-weight="600" fill="#b45309" font-family="ui-sans-serif, system-ui, sans-serif">Sedang diperbaiki</text>
                    <rect x="130" y="276" width="280" height="8" rx="4" fill="#e2e8f0"/>
                    <rect x="130" y="276" width="172" height="8" rx="4" fill="#10b981" class="animate-pulse motion-reduce:animate-none"/>

                    <!-- roda gigi kecil (berputar balik) -->
                    <g transform="translate(272 196)">
                        <g class="animate-[spin_12s_linear_infinite_reverse] [transform-box:fill-box] origin-center motion-reduce:animate-none">
                            <g fill="#f59e0b">
                                <rect x="-6" y="-36" width="12" height="14" rx="2.5"/>
                                <rect x="-6" y="-36" width="12" height="14" rx="2.5" transform="rotate(60)"/>
                                <rect x="-6" y="-36" width="12" height="14" rx="2.5" transform="rotate(120)"/>
                                <rect x="-6" y="-36" width="12" height="14" rx="2.5" transform="rotate(180)"/>
                                <rect x="-6" y="-36" width="12" height="14" rx="2.5" transform="rotate(240)"/>
                                <rect x="-6" y="-36" width="12" height="14" rx="2.5" transform="rotate(300)"/>
                            </g>
                            <circle r="25" fill="#f59e0b"/>
                            <circle r="11" fill="#fef3c7"/>
                            <circle r="4.5" fill="#f59e0b"/>
                        </g>
                    </g>

                    <!-- roda gigi besar -->
                    <g transform="translate(350 196)">
                        <g class="animate-[spin_16s_linear_infinite] [transform-box:fill-box] origin-center motion-reduce:animate-none">
                            <g fill="#10b981">
                                <rect x="-8" y="-52" width="16" height="20" rx="3"/>
                                <rect x="-8" y="-52" width="16" height="20" rx="3" transform="rotate(45)"/>
                                <rect x="-8" y="-52" width="16" height="20" rx="3" transform="rotate(90)"/>
                                <rect x="-8" y="-52" width="16" height="20" rx="3" transform="rotate(135)"/>
                                <rect x="-8" y="-52" width="16" height="20" rx="3" transform="rotate(180)"/>
                                <rect x="-8" y="-52" width="16" height="20" rx="3" transform="rotate(225)"/>
                                <rect x="-8" y="-52" width="16" height="20" rx="3" transform="rotate(270)"/>
                                <rect x="-8" y="-52" width="16" height="20" rx="3" transform="rotate(315)"/>
                            </g>
                            <circle r="41" fill="#10b981"/>
                            <circle r="19" fill="#d1fae5"/>
                            <circle r="7" fill="#10b981"/>
                        </g>
                    </g>

                    <!-- tangga -->
                    <ellipse cx="471" cy="408" rx="30" ry="5" fill="#a7f3d0" opacity=".8"/>
                    <g stroke="#94a3b8" stroke-width="6" stroke-linecap="round"><path d="M452 118V404"/><path d="M490 118V404"/></g>
                    <g stroke="#cbd5e1" stroke-width="5" stroke-linecap="round">
                        <path d="M452 150h38"/><path d="M452 186h38"/><path d="M452 222h38"/><path d="M452 258h38"/><path d="M452 294h38"/><path d="M452 330h38"/><path d="M452 366h38"/>
                    </g>

                    <!-- teknisi di tangga -->
                    <rect x="456" y="214" width="14" height="46" rx="6" fill="#334155"/>
                    <rect x="474" y="214" width="14" height="46" rx="6" fill="#334155"/>
                    <rect x="450" y="254" width="24" height="9" rx="4.5" fill="#1e293b"/>
                    <rect x="472" y="254" width="24" height="9" rx="4.5" fill="#1e293b"/>
                    <path d="M486 176L490 154" stroke="#0f766e" stroke-width="10" stroke-linecap="round"/>
                    <circle cx="490" cy="151" r="6" fill="#e8b98a"/>
                    <rect x="454" y="166" width="36" height="54" rx="14" fill="#0f766e"/>
                    <path d="M458 170h28l2 44a4 4 0 0 1-4 4h-24a4 4 0 0 1-4-4z" fill="#f97316"/>
                    <rect x="456" y="190" width="32" height="4" fill="#fff" opacity=".9"/>
                    <rect x="456" y="202" width="32" height="4" fill="#fff" opacity=".9"/>
                    <circle cx="470" cy="148" r="15" fill="#e8b98a"/>
                    <circle cx="462" cy="151" r="1.8" fill="#1f2937"/>
                    <path d="M459 157q4 3 8 0" stroke="#1f2937" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                    <path d="M453 146a17 15 0 0 1 34 0z" fill="#fbbf24"/>
                    <rect x="447" y="144" width="32" height="5" rx="2.5" fill="#f59e0b"/>
                    <path d="M460 178L436 187" stroke="#0f766e" stroke-width="11" stroke-linecap="round"/>
                    <g class="animate-[wrench_1.6s_ease-in-out_infinite] motion-reduce:animate-none" style="transform-origin:402px 190px">
                        <rect x="402" y="187" width="46" height="7" rx="3.5" fill="#94a3b8"/>
                        <circle cx="402" cy="190" r="8" fill="none" stroke="#94a3b8" stroke-width="5"/>
                    </g>
                    <circle cx="436" cy="187" r="6.5" fill="#e8b98a"/>
                    <g class="animate-[blink_1.2s_linear_infinite] motion-reduce:animate-none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round">
                        <path d="M394 176l-6-6"/><path d="M401 172l-1-9"/><path d="M408 176l7-5"/>
                    </g>

                    <!-- teknisi duduk dengan laptop -->
                    <rect x="62" y="346" width="76" height="56" rx="6" fill="#e0b27a"/>
                    <path d="M62 364h76M62 383h76" stroke="#c48f55" stroke-width="2"/>
                    <rect x="152" y="336" width="15" height="64" rx="7" fill="#334155"/>
                    <path d="M150 396h26a6 6 0 0 1 0 12h-26z" fill="#1e293b"/>
                    <rect x="96" y="330" width="70" height="16" rx="8" fill="#334155"/>
                    <rect x="80" y="282" width="38" height="62" rx="15" fill="#0ea5e9"/>
                    <circle cx="99" cy="262" r="16" fill="#e8b98a"/>
                    <circle cx="92" cy="266" r="3.5" fill="#d9a577"/>
                    <circle cx="108" cy="266" r="5.5" fill="none" stroke="#1f2937" stroke-width="1.6"/>
                    <path d="M102.5 265l-8-2" stroke="#1f2937" stroke-width="1.6" stroke-linecap="round"/>
                    <circle cx="108" cy="266" r="1.6" fill="#1f2937"/>
                    <path d="M104 274q4 3 8 0" stroke="#1f2937" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                    <path d="M83 258a16 15 0 0 1 32 0z" fill="#1f2937"/>
                    <rect x="83" y="256" width="32" height="5" rx="2" fill="#111827"/>
                    <rect x="122" y="322" width="44" height="7" rx="3.5" fill="#94a3b8"/>
                    <path d="M162 324L176 282l8 3-13 41z" fill="#cbd5e1" stroke="#94a3b8" stroke-width="1.5" stroke-linejoin="round"/>
                    <circle cx="172" cy="302" r="4" fill="#10b981"/>
                    <path d="M104 296L138 320" stroke="#0ea5e9" stroke-width="12" stroke-linecap="round"/>
                    <g class="animate-[tap_.5s_ease-in-out_infinite] motion-reduce:animate-none"><circle cx="140" cy="321" r="6.5" fill="#e8b98a"/></g>
                    <text x="184" y="334" font-size="15" font-weight="700" fill="#10b981" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" class="animate-[bob_3s_ease-in-out_infinite] motion-reduce:animate-none">&lt;/&gt;</text>

                    <!-- gelembung ucapan -->
                    <g class="animate-[bob_4s_ease-in-out_infinite] motion-reduce:animate-none">
                        <rect x="8" y="194" width="98" height="32" rx="16" fill="#fff" stroke="#a7f3d0" stroke-width="2"/>
                        <path d="M58 225l9 15 7-15z" fill="#fff"/>
                        <path d="M58 226l9 14 7-14" fill="none" stroke="#a7f3d0" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M60 225h13" stroke="#fff" stroke-width="3"/>
                        <text x="57" y="214.5" text-anchor="middle" font-size="12" font-weight="600" fill="#065f46" font-family="ui-sans-serif, system-ui, sans-serif">Hampir beres!</text>
                    </g>

                    <!-- kerucut & rambu -->
                    <path d="M196 398L204 366h8l8 32z" fill="#f97316"/>
                    <path d="M199 388h18l-2.4-10h-13.2z" fill="#fff"/>
                    <rect x="192" y="397" width="32" height="6" rx="2" fill="#ea580c"/>
                    <rect x="393" y="376" width="4" height="28" fill="#64748b"/>
                    <path d="M395 336l25 44h-50z" fill="#fbbf24" stroke="#f59e0b" stroke-width="3" stroke-linejoin="round"/>
                    <text x="395" y="374" text-anchor="middle" font-size="22" font-weight="800" fill="#78350f" font-family="ui-sans-serif, system-ui, sans-serif">!</text>
                </svg>
            </div>
        </div>
    </main>

    <!-- ============ KONTAK + FOOTER ============ -->
    <footer class="mx-auto w-full max-w-6xl shrink-0 px-5 pb-[max(1.25rem,env(safe-area-inset-bottom))] pt-4 sm:px-8 lg:pb-5 lg:pt-2">
        <?php if (!empty($kontak)): ?>
            <ul class="flex flex-col gap-2.5 border-t border-gray-200 pt-4 sm:flex-row sm:flex-wrap sm:items-center sm:justify-center sm:gap-x-8 sm:gap-y-2">
                <?php foreach ($kontak as $k): ?>
                    <li class="flex items-start gap-2 text-sm sm:items-center">
                        <span class="<?= $k[0]; ?> mt-0.5 shrink-0 text-lg text-emerald-600 sm:mt-0"></span>
                        <?php if ($k[3] !== ''): ?>
                            <a
                                href="<?= html_escape($k[3]); ?>"
                                <?= strpos($k[3], 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                                class="break-words font-medium text-gray-800 transition hover:text-emerald-700 <?= $fx; ?>"
                            ><?= html_escape($k[2]); ?></a>
                        <?php else: ?>
                            <span class="break-words text-gray-600"><?= html_escape($k[2]); ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <p class="mt-3 text-center text-xs text-gray-400">&copy; <?= date('Y'); ?> <?= html_escape($namaPesantren); ?></p>
    </footer>
</div>

<script>
(function () {
    'use strict';

    var box   = document.getElementById('cd');
    var judul = document.getElementById('cd-judul');
    var jam   = document.getElementById('jam');
    var bar   = document.getElementById('bar');
    var pct   = document.getElementById('pct');

    var end   = box ? parseInt(box.dataset.end, 10) * 1000 : 0;
    var start = box && box.dataset.start ? parseInt(box.dataset.start, 10) * 1000 : 0;
    var skew  = box ? parseInt(box.dataset.now, 10) * 1000 - Date.now() : 0; // jam server, bukan jam perangkat
    var el = {}, last = {}, expired = false;
    if (box) {
        box.querySelectorAll('[data-u]').forEach(function (n) { el[n.dataset.u] = n; last[n.dataset.u] = n.textContent; });
    }

    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    function wib(ms) {
        try {
            return new Date(ms).toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false }).replace(/:/g, '.');
        } catch (e) { return ''; }
    }

    function set(k, v) {
        if (last[k] === v) return;
        last[k] = v;
        var n = el[k];
        if (k === 's') {                     // detik: turun-naik halus
            n.classList.add('opacity-0', 'translate-y-1');
            setTimeout(function () {
                n.textContent = v;
                n.classList.remove('opacity-0', 'translate-y-1');
            }, 110);
        } else {
            n.textContent = v;
        }
    }

    function tick() {
        var now = Date.now() + skew;
        if (jam) jam.textContent = wib(now);

        if (box) {
            var left = end - now;
            if (left <= 0) {
                set('d', '00'); set('h', '00'); set('m', '00'); set('s', '00');
                if (bar) { bar.style.width = '100%'; if (pct) pct.textContent = '100%'; }
                if (!expired) {
                    expired = true;
                    if (judul) judul.textContent = 'Hampir selesai, mohon tunggu sebentar';
                }
            } else {
                var s = Math.floor(left / 1000);
                set('d', pad(Math.floor(s / 86400)));
                set('h', pad(Math.floor(s % 86400 / 3600)));
                set('m', pad(Math.floor(s % 3600 / 60)));
                set('s', pad(s % 60));
                if (bar && start && end > start) {
                    var p = Math.max(0, Math.min(100, Math.round((now - start) / (end - start) * 100)));
                    bar.style.width = p + '%';
                    if (pct) pct.textContent = p + '%';
                }
            }
        }

        setTimeout(tick, 1000 - (Date.now() + skew) % 1000 + 5); // sinkron ke pergantian detik
    }
    tick();
})();
</script>
</body>
</html>
