<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$noPendaftaran = isset($no_pendaftaran_query) ? (string) $no_pendaftaran_query : '';
?>
<form method="get" action="<?= html_escape(site_url('cek-status')); ?>" class="flex flex-col gap-3 sm:flex-row sm:items-end">
    <label for="no-pendaftaran" class="min-w-0 flex-1">
        <span class="mb-1.5 block text-sm font-semibold text-emerald-950">Nomor pendaftaran</span>
        <input
            id="no-pendaftaran"
            type="text"
            name="no_pendaftaran"
            value="<?= html_escape($noPendaftaran); ?>"
            required
            minlength="3"
            maxlength="50"
            pattern="[A-Za-z0-9-]{3,50}"
            autocomplete="off"
            placeholder="Contoh: PSB-2026-A1B2C3D4"
            class="w-full rounded-md border border-stone-300 bg-white px-4 py-3 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-emerald-700 focus:ring-4 focus:ring-emerald-700/10"
        >
    </label>
    <button type="submit" class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-md bg-emerald-800 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-700/20">
        <span class="icon-[ph--magnifying-glass-bold] text-lg" aria-hidden="true"></span>
        Cari Status
    </button>
</form>
