<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$type = isset($flash_type) ? $flash_type : 'success';
$message = isset($flash_message) ? trim((string) $flash_message) : '';
$actionUrl = isset($flash_action_url) ? $flash_action_url : '';
$actionLabel = isset($flash_action_label) ? $flash_action_label : '';
$id = isset($flash_id) ? $flash_id : '';
$placement = isset($flash_placement) ? $flash_placement : 'page';

if ($message === '') {
    return;
}

$styles = [
    'success' => ['border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-400/20 dark:bg-emerald-500/10 dark:text-emerald-200', 'icon-[ph--check-circle-fill] text-emerald-600 dark:text-emerald-400', 'status'],
    'error'   => ['border-rose-200 bg-rose-50 text-rose-900 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-200', 'icon-[ph--warning-circle-fill] text-rose-600 dark:text-rose-400', 'alert'],
    'warning' => ['border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-400/20 dark:bg-amber-500/10 dark:text-amber-200', 'icon-[ph--warning-circle-fill] text-amber-600 dark:text-amber-400', 'status'],
    'info'    => ['border-sky-200 bg-sky-50 text-sky-900 dark:border-sky-400/20 dark:bg-sky-500/10 dark:text-sky-200', 'icon-[ph--info-fill] text-sky-600 dark:text-sky-400', 'status'],
];
[$colors, $icon, $role] = $styles[$type] ?? $styles['success'];

// Di ponsel alert tetap mengikuti scroll utama. Pada desktop alert tetap di alur halaman.
if ($placement === 'form-panel') {
    $position = 'sticky top-2 z-30 -mx-4 -mt-4 mb-5 bg-white/95 px-4 pt-2 backdrop-blur sm:-mx-6 sm:px-6 lg:static lg:z-auto lg:mx-0 lg:mt-0 lg:bg-transparent lg:px-0 lg:pt-0 lg:backdrop-blur-none';
} elseif ($placement === 'inline') {
    $position = 'mb-0';
} else {
    $position = 'sticky top-0 z-30 -mx-4 bg-slate-50/95 px-4 py-2 backdrop-blur sm:-mx-6 sm:px-6 lg:static lg:z-auto lg:mx-0 lg:bg-transparent lg:px-0 lg:py-0 lg:backdrop-blur-none';
}
?>
<div<?= $id !== '' ? ' id="' . html_escape($id) . '"' : ''; ?> class="<?= $position; ?>">
    <div class="flex items-center gap-2.5 rounded-lg border px-3.5 py-2 text-sm <?= $colors; ?>" role="<?= $role; ?>">
        <span class="<?= $icon; ?> size-5 shrink-0" aria-hidden="true"></span>
        <div class="flex min-w-0 flex-1 flex-wrap items-center gap-x-3 gap-y-1">
            <p class="min-w-0 flex-1 whitespace-pre-line"><?= html_escape($message); ?></p>
            <?php if ($actionUrl !== '' && $actionLabel !== ''): ?>
                <a href="<?= html_escape($actionUrl); ?>" class="inline-flex shrink-0 items-center gap-1 font-semibold underline underline-offset-2">
                    <?= html_escape($actionLabel); ?> <span class="icon-[ph--arrow-right-bold]" aria-hidden="true"></span>
                </a>
            <?php endif; ?>
        </div>
        <button type="button" data-dismiss-flash class="ml-1 inline-flex size-7 shrink-0 items-center justify-center rounded-full text-current/70 transition hover:bg-black/5 hover:text-current focus:outline-none focus-visible:ring-2 focus-visible:ring-current dark:hover:bg-white/10" aria-label="Tutup alert">
            <span class="icon-[ph--x-bold] size-3.5" aria-hidden="true"></span>
        </button>
    </div>
</div>
