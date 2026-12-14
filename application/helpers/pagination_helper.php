<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper pagination: konfigurasi, kontrol atas (jumlah data + pencarian),
 * dan footer bawah (informasi + navigasi halaman).
 *
 * Pilihan per halaman: 10, 25, 50, 100, all.
 *
 * Seluruh kelas Tailwind ditulis lengkap di file ini supaya terdeteksi
 * oleh Tailwind. Pastikan folder helpers masuk ke konfigurasi "content"
 * (atau @source) Tailwind. Token warna/radius/focus mengikuti layout admin.
 */

/**
 * Membuat konfigurasi dan navigasi pagination.
 */
if (!function_exists('build_pagination')) {
    function build_pagination(
        $total,
        $perPage = 10,
        $currentPage = 1,
        $baseUrl = '',
        $params = []
    ) {
        $total = max(0, (int) $total);

        // Normalisasi pilihan jumlah data.
        $perPage = (string) $perPage;

        $allowed = ['10', '25', '50', '100', 'all'];

        if (!in_array($perPage, $allowed, true)) {
            $perPage = '10';
        }

        $limit = $perPage === 'all'
            ? null
            : (int) $perPage;

        $totalPages = ($limit !== null && $total > 0)
            ? (int) ceil($total / $limit)
            : 1;

        $currentPage = max(1, (int) $currentPage);
        $currentPage = min($currentPage, $totalPages);

        $offset = $limit !== null
            ? ($currentPage - 1) * $limit
            : 0;

        $from = $total > 0 ? $offset + 1 : 0;

        $to = $total > 0
            ? ($limit === null ? $total : min($offset + $limit, $total))
            : 0;

        // Membuat URL halaman dengan mempertahankan filter.
        $url = function ($page) use ($baseUrl, $params, $perPage) {
            $query = array_merge($params, [
                'per_page' => $perPage,
                'page'     => $page,
            ]);

            return $baseUrl . '?' . http_build_query($query);
        };

        $html = '';

        if ($total > 0 && $limit !== null && $totalPages > 1) {
            $focus = 'focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

            // Tombol nomor halaman.
            $pageBase = 'inline-flex size-8 min-w-8 items-center justify-center rounded-full px-2 text-sm font-semibold tabular-nums transition-colors duration-150 ' . $focus;

            $button = $pageBase . ' bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-900 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300';

            $active = $pageBase . ' bg-emerald-800 text-white shadow-sm dark:bg-emerald-500 dark:text-emerald-950';

            // Tombol navigasi (pertama, sebelumnya, berikutnya, terakhir).
            $navButton = 'inline-flex size-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition-colors duration-150 hover:bg-emerald-50 hover:text-emerald-900 dark:bg-white/5 dark:text-slate-400 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focus;

            $navDisabled = 'inline-flex size-8 cursor-not-allowed items-center justify-center rounded-full bg-slate-50 text-slate-300 dark:bg-white/[0.03] dark:text-slate-600';

            $nav = function ($page, $enabled, $icon, $label) use ($url, $navButton, $navDisabled) {
                if (!$enabled) {
                    return '<span class="' . $navDisabled . '" aria-disabled="true" aria-label="' . $label . '" title="' . $label . '">' . $icon . '</span>';
                }

                return '<a href="' . html_escape($url($page)) . '" class="' . $navButton . '" aria-label="' . $label . '" title="' . $label . '">' . $icon . '</a>';
            };

            $iconFirst = '<span class="icon-[ph--caret-double-left-bold] size-4"></span>';
            $iconPrev  = '<span class="icon-[ph--caret-left-bold] size-4"></span>';
            $iconNext  = '<span class="icon-[ph--caret-right-bold] size-4"></span>';
            $iconLast  = '<span class="icon-[ph--caret-double-right-bold] size-4"></span>';

            $html .= '<div class="flex flex-wrap items-center gap-1.5">';

            $html .= $nav(1, $currentPage > 1, $iconFirst, 'Halaman pertama');
            $html .= $nav($currentPage - 1, $currentPage > 1, $iconPrev, 'Sebelumnya');

            // Rentang nomor halaman dinamis.
            if ($totalPages <= 3) {
                $start = 1;
                $end   = $totalPages;
            } elseif ($currentPage <= 2) {
                $start = 1;
                $end   = 3;
            } elseif ($currentPage >= $totalPages - 1) {
                $start = $totalPages - 2;
                $end   = $totalPages;
            } else {
                $start = $currentPage - 2;
                $end   = $currentPage + 2;
            }

            for ($i = $start; $i <= $end; $i++) {
                if ($i === $currentPage) {
                    $html .= '<span class="' . $active . '" aria-current="page">' . $i . '</span>';
                } else {
                    $html .= '<a href="' . html_escape($url($i)) . '" class="' . $button . '" aria-label="Halaman ' . $i . '">' . $i . '</a>';
                }
            }

            $html .= $nav($currentPage + 1, $currentPage < $totalPages, $iconNext, 'Berikutnya');
            $html .= $nav($totalPages, $currentPage < $totalPages, $iconLast, 'Halaman terakhir');

            $html .= '</div>';
        }

        return [
            'per_page'    => $perPage,
            'limit'       => $limit,
            'offset'      => $offset,
            'page'        => $currentPage,
            'total'       => $total,
            'total_pages' => $totalPages,
            'from'        => $from,
            'to'          => $to,
            'links'       => $html,
        ];
    }
}

/**
 * Menampilkan kontrol jumlah data dan pencarian.
 */
if (!function_exists('pagination_top')) {
    function pagination_top($config = [])
    {
        $action      = $config['action'] ?? current_url();
        $filters     = $config['filters'] ?? [];
        $perPage     = (string) ($config['per_page'] ?? '10');
        $keyword     = (string) ($config['keyword'] ?? 'q');
        $placeholder = $config['placeholder'] ?? 'Cari data...';

        $options = ['10', '25', '50', '100', 'all'];

        $field = 'rounded-full border border-slate-200 bg-white text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';

        // Input tersembunyi: mempertahankan filter aktif.
        $hidden = '';
        foreach ($filters as $key => $value) {
            if ($key === $keyword || $key === 'page' || $key === 'per_page') {
                continue;
            }

            $hidden .= '<input type="hidden" name="' . html_escape($key) . '" value="' . html_escape((string) $value) . '">';
        }

        $keywordValue = html_escape((string) ($filters[$keyword] ?? ''));

        $html = '<div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-4 dark:border-slate-800 sm:px-6">';

        // Form jumlah data.
        $html .= '<form method="get" action="' . html_escape($action) . '" class="flex flex-wrap items-center gap-2">';
        $html .= $hidden;
        $html .= '<input type="hidden" name="' . html_escape($keyword) . '" value="' . $keywordValue . '">';

        $html .= '<label for="pagination_per_page" class="text-sm text-slate-500 dark:text-slate-400">Tampilkan</label>';

        $html .= '<div class="relative">';
        $html .= '<select name="per_page" id="pagination_per_page" onchange="this.form.submit()" class="' . $field . ' appearance-none py-2 pl-3.5 pr-9 font-medium">';

        foreach ($options as $option) {
            $selected = $perPage === $option ? ' selected' : '';
            $label    = $option === 'all' ? 'Semua' : $option;

            $html .= '<option value="' . $option . '"' . $selected . '>' . $label . '</option>';
        }

        $html .= '</select>';
        $html .= '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
        $html .= '</div>';
        $html .= '<span class="text-sm text-slate-500 dark:text-slate-400">data</span></form>';

        // Form pencarian.
        $html .= '<form method="get" action="' . html_escape($action) . '" class="flex w-full items-center gap-2 sm:ml-auto sm:w-auto">';
        $html .= $hidden;
        $html .= '<input type="hidden" name="per_page" value="' . html_escape($perPage) . '">';

        $html .= '<div class="relative w-full sm:w-72">';
        $html .= '<label for="pagination_search" class="sr-only">Pencarian</label>';
        $html .= '<span class="icon-[ph--magnifying-glass-bold] pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
        $html .= '<input id="pagination_search" type="search" name="' . html_escape($keyword) . '" value="' . $keywordValue . '" placeholder="' . html_escape($placeholder) . '" class="' . $field . ' w-full py-2 pl-10 pr-3 placeholder:text-slate-400 dark:placeholder:text-slate-500">';
        $html .= '</div>';

        $html .= '<button type="submit" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 dark:focus-visible:ring-emerald-400/40">';
        $html .= '<span class="icon-[ph--magnifying-glass-bold] size-4"></span>Cari</button>';

        $html .= '</form></div>';

        return $html;
    }
}

/**
 * Menampilkan informasi jumlah data dan navigasi.
 */
if (!function_exists('pagination_bottom')) {
    function pagination_bottom($config = [])
    {
        $from     = (int) ($config['from'] ?? 0);
        $to       = (int) ($config['to'] ?? 0);
        $total    = (int) ($config['total'] ?? 0);
        $links    = $config['links'] ?? '';
        $showInfo = $config['show_info'] ?? true;

        // Tidak ada data: footer tidak perlu ditampilkan.
        if ($total === 0 && $links === '') {
            return '';
        }

        $html = '<div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/60 px-5 py-4 dark:border-slate-800 dark:bg-white/[0.02] sm:px-6">';

        if ($showInfo) {
            $html .= '<p class="text-sm text-slate-500 dark:text-slate-400">Menampilkan ';
            $html .= '<span class="rounded-md px-2 py-0.5 font-semibold tabular-nums text-emerald-800 dark:text-emerald-300">' . number_format($from, 0, ',', '.') . '–' . number_format($to, 0, ',', '.') . '</span>';
            $html .= ' dari ';
            $html .= '<span class="font-semibold tabular-nums text-slate-800 dark:text-slate-100">' . number_format($total, 0, ',', '.') . '</span>';
            $html .= ' data</p>';
        }

        if ($links !== '') {
            $html .= '<nav aria-label="Halaman data" class="sm:ml-auto">' . $links . '</nav>';
        }

        $html .= '</div>';

        return $html;
    }
}