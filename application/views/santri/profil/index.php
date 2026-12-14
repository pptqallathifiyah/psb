<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Profil santri: ringkasan akun, ubah informasi akun, ubah password.
 *
 * Variabel dari controller:
 *   $user, $calon (opsional), $errors (opsional), $old (opsional)
 */

/* ------------------------------------------------------------------
 * Data & helper
 * ------------------------------------------------------------------ */
$csrf   = $this->security->get_csrf_token_name();
$token  = $this->security->get_csrf_hash();
$errors = (isset($errors) && is_array($errors)) ? $errors : [];
$old    = (isset($old) && is_array($old)) ? $old : [];
$calon  = $calon ?? null;

$bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tgl = function ($s, $jam = false) use ($bulan) {
    $t = $s ? strtotime($s) : false;
    if (!$t) {
        return 'Belum ada';
    }
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) . ($jam ? ', ' . date('H:i', $t) : '');
};

// Inisial untuk avatar
$kata    = preg_split('/\s+/', trim((string) $user->nama_lengkap)) ?: [];
$inisial = '';
foreach (array_slice($kata, 0, 2) as $k) {
    $inisial .= mb_strtoupper(mb_substr($k, 0, 1));
}
$inisial = $inisial !== '' ? $inisial : mb_strtoupper(mb_substr((string) $user->username, 0, 1));

// Badge status akun (palet sama dengan dashboard)
$statusCls = [
    'aktif'    => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
    'nonaktif' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
    'terkunci' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
];

// Umur password (untuk saran ganti berkala)
$umurPass = null;
if (!empty($user->password_changed_at)) {
    $umurPass = (int) floor((time() - strtotime($user->password_changed_at)) / 86400);
}

$inputCls = 'block w-full rounded-xl border bg-white px-3.5 py-3 text-base text-slate-900 shadow-sm outline-none transition '
    . 'placeholder:text-slate-400 focus:ring-4 sm:text-sm '
    . 'disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500';
$okBorder  = ' border-slate-200 focus:border-emerald-600 focus:ring-emerald-600/10';
$errBorder = ' border-rose-400 focus:border-rose-500 focus:ring-rose-500/15';

$btnUtama = 'inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition '
    . 'hover:bg-emerald-800 active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/25 '
    . 'disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none disabled:active:scale-100 sm:w-auto';

/** Kepala kartu (sama dengan dashboard): ikon + judul + deskripsi. */
$kepala = function ($judul, $desc, $icon, $iconCls) {
    return '<div class="flex items-start gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">'
        . '<span class="flex size-10 shrink-0 items-center justify-center rounded-xl ' . $iconCls . '">'
        . '<span class="icon-[' . $icon . '] text-xl" aria-hidden="true"></span></span>'
        . '<div class="min-w-0"><h2 class="text-base font-bold text-slate-900">' . $judul
        . '</h2><p class="mt-0.5 text-sm text-slate-500">' . $desc . '</p></div></div>';
};

/** Pesan error di bawah field. */
$pesanError = function ($id, $err) {
    return '<p id="' . $id . '-msg" class="mt-1.5 flex items-start gap-1 text-xs font-medium text-rose-600">'
        . '<span class="icon-[ph--warning-circle] mt-px shrink-0 text-sm" aria-hidden="true"></span>' . html_escape($err) . '</p>';
};

/** Field teks akun. */
$field = function ($name, $label, $value, array $cfg = []) use ($errors, $inputCls, $okBorder, $errBorder, $pesanError) {
    $err  = $errors[$name] ?? '';
    $id   = 'f-' . $name;
    $type = $cfg['type'] ?? 'text';
    $span = !empty($cfg['full']) ? 'sm:col-span-2' : '';
    echo '<div class="' . $span . '">';
    echo '<label for="' . $id . '" class="mb-1.5 block text-sm font-semibold text-slate-700">' . html_escape($label)
        . (!empty($cfg['required']) ? ' <span class="text-rose-600" aria-hidden="true">*</span>' : '') . '</label>';
    echo '<input id="' . $id . '" type="' . $type . '" name="' . $name . '" value="' . html_escape($value) . '"'
        . ' class="' . $inputCls . ($err ? $errBorder : $okBorder) . '"'
        . ($err ? ' aria-invalid="true" aria-describedby="' . $id . '-msg"' : '')
        . (!empty($cfg['required']) ? ' required' : '')
        . ' ' . ($cfg['attrs'] ?? '') . '>';
    if ($err) {
        echo $pesanError($id, $err);
    } elseif (!empty($cfg['hint'])) {
        echo '<p class="mt-1.5 text-xs text-slate-500">' . html_escape($cfg['hint']) . '</p>';
    }
    echo '</div>';
};

/** Field password dengan tombol tampil/sembunyi. */
$passField = function ($name, $label, $autocomplete, $hint = '') use ($errors, $inputCls, $okBorder, $errBorder, $pesanError) {
    $err = $errors[$name] ?? '';
    $id  = 'f-' . $name;
    echo '<div>';
    echo '<label for="' . $id . '" class="mb-1.5 block text-sm font-semibold text-slate-700">' . html_escape($label) . '</label>';
    echo '<div class="relative">';
    echo '<input id="' . $id . '" type="password" name="' . $name . '" autocomplete="' . $autocomplete . '" required'
        . ' class="' . $inputCls . ' pr-12' . ($err ? $errBorder : $okBorder) . '"'
        . ($err ? ' aria-invalid="true" aria-describedby="' . $id . '-msg"' : '') . '>';
    echo '<button type="button" data-toggle-pass="' . $id . '" aria-label="Tampilkan password ' . html_escape(strtolower($label)) . '" aria-pressed="false"'
        . ' class="absolute inset-y-0 right-0 flex w-12 cursor-pointer items-center justify-center rounded-r-xl text-slate-400 transition hover:text-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">'
        . '<span class="icon-[ph--eye] text-xl" aria-hidden="true"></span></button>';
    echo '</div>';
    if ($err) {
        echo $pesanError($id, $err);
    } elseif ($hint !== '') {
        echo '<p class="mt-1.5 text-xs text-slate-500">' . html_escape($hint) . '</p>';
    }
    echo '</div>';
};

$nilai = function ($k) use ($old, $user) {
    return array_key_exists($k, $old) ? $old[$k] : (string) ($user->$k ?? '');
};

$namaTampil = ucwords(strtolower($user->nama_lengkap ?: $user->username));
?>

<div class="space-y-5 sm:space-y-6">

    <!-- ===================================================================
         HERO
         =================================================================== -->
    <section class="relative overflow-hidden rounded-3xl bg-emerald-700 px-5 py-6 text-white shadow-sm sm:px-8 sm:py-8">
        <span class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-white/5" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-24 right-24 hidden size-64 rounded-full bg-white/5 sm:block" aria-hidden="true"></span>
        <span class="icon-[ph--user-circle] pointer-events-none absolute -bottom-8 -right-3 hidden text-[190px] text-white/10 sm:block" aria-hidden="true"></span>

        <div class="relative z-10 flex items-center gap-4 sm:gap-5">
            <span class="flex size-16 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-2xl font-extrabold ring-1 ring-inset ring-white/30 sm:size-20 sm:text-3xl" aria-hidden="true"><?= html_escape($inisial); ?></span>
            <div class="min-w-0">
                <p class="text-sm font-medium text-emerald-100">Profil Saya</p>
                <h1 class="mt-1 truncate text-2xl font-extrabold tracking-tight sm:text-3xl"><?= html_escape($namaTampil); ?></h1>
                <p class="mt-1 truncate text-sm text-emerald-50/90">@<?= html_escape($user->username); ?><?= $user->email ? ' · ' . html_escape($user->email) : ''; ?></p>
                <p class="mt-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25">
                    <span class="icon-[ph--seal-check] shrink-0 text-base" aria-hidden="true"></span>
                    Akun <?= html_escape($user->status_akun); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         PESAN
         =================================================================== -->
    <?php
    $profileFlashes = [];
    foreach ([
        ['success', 'success'],
        ['info', 'info'],
        ['error', 'error'],
    ] as [$flashKey, $flashType]) {
        $flashMessage = $this->session->flashdata($flashKey);
        if ($flashMessage) {
            $profileFlashes[] = [$flashType, $flashMessage];
        }
    }
    if ($profileFlashes) {
        echo '<div data-flash-stack class="sticky top-0 z-30 -mx-4 space-y-2 bg-slate-50/95 px-4 py-2 backdrop-blur sm:-mx-6 sm:px-6 lg:static lg:z-auto lg:mx-0 lg:bg-transparent lg:px-0 lg:py-0 lg:backdrop-blur-none">';
        foreach ($profileFlashes as [$flashType, $flashMessage]) {
            $this->load->view('santri/shared/flash_alert', [
                'flash_type' => $flashType,
                'flash_message' => $flashMessage,
                'flash_placement' => 'inline',
            ]);
        }
        echo '</div>';
    }
    ?>

    <div class="space-y-5 lg:grid lg:grid-cols-[20rem_minmax(0,1fr)] lg:items-start lg:gap-6 lg:space-y-0">

        <!-- ===============================================================
             RINGKASAN AKUN
             =============================================================== -->
        <aside class="space-y-5 lg:sticky lg:top-0">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?= $kepala('Ringkasan akun', 'Data singkat akunmu.', 'ph--user-list', 'bg-emerald-50 text-emerald-700'); ?>

                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between gap-3 px-4 py-3.5 sm:px-6">
                        <dt class="text-slate-500">Status akun</dt>
                        <dd><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?= $statusCls[$user->status_akun] ?? $statusCls['nonaktif']; ?>"><?= html_escape(ucfirst($user->status_akun)); ?></span></dd>
                    </div>
                    <?php if ($calon): ?>
                        <div class="flex items-center justify-between gap-3 px-4 py-3.5 sm:px-6">
                            <dt class="text-slate-500">NISN</dt>
                            <dd class="font-semibold text-slate-800"><?= html_escape($calon->nisn); ?></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-4 py-3.5 sm:px-6">
                            <dt class="text-slate-500">Jenjang</dt>
                            <dd class="font-semibold text-slate-800"><?= html_escape($calon->jenjang); ?></dd>
                        </div>
                    <?php endif; ?>
                    <div class="flex items-center justify-between gap-3 px-4 py-3.5 sm:px-6">
                        <dt class="text-slate-500">Bergabung</dt>
                        <dd class="font-semibold text-slate-800"><?= $tgl($user->created_at); ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 px-4 py-3.5 sm:px-6">
                        <dt class="text-slate-500">Login terakhir</dt>
                        <dd class="text-right font-semibold text-slate-800"><?= $tgl($user->last_login_at, true); ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 px-4 py-3.5 sm:px-6">
                        <dt class="text-slate-500">Password diubah</dt>
                        <dd class="text-right font-semibold text-slate-800"><?= $user->password_changed_at ? $tgl($user->password_changed_at) : 'Belum pernah'; ?></dd>
                    </div>
                </dl>

                <?php if ($umurPass === null || $umurPass > 180): ?>
                    <div class="border-t border-slate-100 p-3 sm:p-4">
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-amber-800">
                            <p class="flex items-center gap-2 text-sm font-semibold">
                                <span class="icon-[ph--shield-warning-fill] shrink-0 text-base" aria-hidden="true"></span>
                                Saatnya perbarui password
                            </p>
                            <p class="mt-1 text-xs leading-5">
                                <?= $umurPass === null ? 'Passwordmu belum pernah diubah.' : 'Password terakhir diubah lebih dari 6 bulan lalu.'; ?>
                                Sebaiknya ganti secara berkala.
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Navigasi bagian -->
            <nav aria-label="Bagian profil" class="grid grid-cols-2 gap-3 lg:block lg:space-y-1 lg:rounded-2xl lg:border lg:border-slate-200 lg:bg-white lg:p-2 lg:shadow-sm">
                <a href="#akun" class="flex min-h-12 items-center gap-2.5 rounded-2xl border border-slate-200 bg-white px-3.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:text-emerald-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/20 lg:rounded-xl lg:border-0 lg:shadow-none lg:hover:bg-emerald-50">
                    <span class="icon-[ph--identification-card] text-xl text-emerald-700" aria-hidden="true"></span>Informasi akun
                </a>
                <a href="#password" class="flex min-h-12 items-center gap-2.5 rounded-2xl border border-slate-200 bg-white px-3.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:text-emerald-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/20 lg:rounded-xl lg:border-0 lg:shadow-none lg:hover:bg-emerald-50">
                    <span class="icon-[ph--lock-key] text-xl text-emerald-700" aria-hidden="true"></span>Ubah password
                </a>
            </nav>
        </aside>

        <div class="min-w-0 space-y-5 sm:space-y-6">

            <!-- ===========================================================
                 INFORMASI AKUN
                 =========================================================== -->
            <section id="akun" class="scroll-mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?= $kepala('Informasi Kontak', 'Hanya email dan nomor WhatsApp yang dapat diubah dari halaman profil.', 'ph--identification-card', 'bg-emerald-50 text-emerald-700'); ?>

                <form method="post" novalidate action="<?= site_url('santri/profil/simpan'); ?>" id="form-akun" class="space-y-6 p-4 sm:p-6">
                    <?= form_hidden($csrf, $token); ?>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <?php
                        $field('email', 'Email', $nilai('email'), ['type' => 'email', 'required' => true, 'attrs' => 'autocomplete="email" maxlength="190"']);
                        $field('no_hp', 'Nomor WhatsApp', $nilai('no_hp'), ['type' => 'tel', 'required' => true, 'attrs' => 'inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" maxlength="20"', 'hint' => 'Panitia memakai nomor ini untuk menghubungimu.']);
                        ?>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <p class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                            <span class="icon-[ph--lock-simple] text-base text-slate-400" aria-hidden="true"></span>Identitas akun dikunci
                        </p>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Nama, username, NISN, dan jenjang tidak dapat diubah sendiri. Username tetap menggunakan NISN. Hubungi panitia jika ada data yang perlu dikoreksi.</p>
                        <dl class="mt-3 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                            <div class="rounded-lg bg-white p-3 ring-1 ring-inset ring-slate-200">
                                <dt class="text-xs font-medium text-slate-500">Nama lengkap</dt>
                                <dd class="mt-1 font-semibold text-slate-800"><?= html_escape($user->nama_lengkap); ?></dd>
                            </div>
                            <div class="rounded-lg bg-white p-3 ring-1 ring-inset ring-slate-200">
                                <dt class="text-xs font-medium text-slate-500">Username (NISN)</dt>
                                <dd class="mt-1 font-semibold text-slate-800"><?= html_escape($user->username); ?></dd>
                            </div>
                            <?php if ($calon): ?>
                                <div class="rounded-lg bg-white p-3 ring-1 ring-inset ring-slate-200">
                                    <dt class="text-xs font-medium text-slate-500">NISN</dt>
                                    <dd class="mt-1 font-semibold text-slate-800"><?= html_escape($calon->nisn); ?></dd>
                                </div>
                                <div class="rounded-lg bg-white p-3 ring-1 ring-inset ring-slate-200">
                                    <dt class="text-xs font-medium text-slate-500">Jenjang</dt>
                                    <dd class="mt-1 font-semibold text-slate-800"><?= html_escape($calon->jenjang); ?></dd>
                                </div>
                            <?php endif; ?>
                        </dl>
                    </div>

                    <div class="flex flex-col-reverse items-stretch justify-between gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center">
                        <p id="akun-status" class="text-xs text-slate-500">Belum ada perubahan.</p>
                        <button type="submit" id="btn-akun" disabled class="<?= $btnUtama; ?>">
                            <span class="icon-[ph--floppy-disk-bold] text-lg" aria-hidden="true"></span>Simpan perubahan
                        </button>
                    </div>
                </form>
            </section>

            <!-- ===========================================================
                 UBAH PASSWORD
                 =========================================================== -->
            <section id="password" class="scroll-mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <?= $kepala('Ubah Password', 'Gunakan password yang belum pernah kamu pakai di tempat lain.', 'ph--lock-key', 'bg-violet-50 text-violet-600'); ?>

                <form method="post" novalidate action="<?= site_url('santri/profil/password'); ?>" id="form-password" class="space-y-5 p-4 sm:p-6">
                    <?= form_hidden($csrf, $token); ?>

                    <div class="max-w-md space-y-5">
                        <?php
                        $passField('password_lama', 'Password saat ini', 'current-password');
                        $passField('password_baru', 'Password baru', 'new-password');
                        ?>

                        <div aria-live="polite">
                            <div class="flex gap-1.5" aria-hidden="true">
                                <span data-meter class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors motion-reduce:transition-none"></span>
                                <span data-meter class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors motion-reduce:transition-none"></span>
                                <span data-meter class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors motion-reduce:transition-none"></span>
                                <span data-meter class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors motion-reduce:transition-none"></span>
                            </div>
                            <p id="meter-label" class="mt-1.5 text-xs text-slate-500">Kekuatan password: belum diisi</p>
                        </div>

                        <?php $passField('password_konfirmasi', 'Ulangi password baru', 'new-password'); ?>
                    </div>

                    <ul class="max-w-md space-y-2 rounded-xl border border-slate-200 bg-slate-50/70 p-4 text-sm" aria-label="Syarat password">
                        <li data-rule="len"   class="flex items-center gap-2 text-slate-500"><span class="icon-[ph--circle] text-base" aria-hidden="true"></span>Minimal 8 karakter</li>
                        <li data-rule="alpha" class="flex items-center gap-2 text-slate-500"><span class="icon-[ph--circle] text-base" aria-hidden="true"></span>Mengandung huruf</li>
                        <li data-rule="digit" class="flex items-center gap-2 text-slate-500"><span class="icon-[ph--circle] text-base" aria-hidden="true"></span>Mengandung angka</li>
                        <li data-rule="match" class="flex items-center gap-2 text-slate-500"><span class="icon-[ph--circle] text-base" aria-hidden="true"></span>Konfirmasi cocok</li>
                    </ul>

                    <div class="flex flex-col-reverse items-stretch justify-between gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center">
                        <p class="text-xs text-slate-500">Setelah password diubah, kamu tetap masuk di perangkat ini.</p>
                        <button type="submit" id="btn-password" disabled class="<?= $btnUtama; ?>">
                            <span class="icon-[ph--key-bold] text-lg" aria-hidden="true"></span>Ubah password
                        </button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    // ---- Form akun: tombol simpan aktif hanya jika ada perubahan ----
    var fa = document.getElementById('form-akun');
    if (fa) {
        var btnA = document.getElementById('btn-akun');
        var stA  = document.getElementById('akun-status');
        var kolom = ['email', 'no_hp'];
        var initial = <?= json_encode([
            'email'        => (string) $user->email,
            'no_hp'        => (string) $user->no_hp,
        ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var dirty = false;

        function checkAkun() {
            dirty = kolom.some(function (n) { return fa.elements[n].value.trim() !== (initial[n] || ''); });
            btnA.disabled = !dirty;
            stA.textContent = dirty ? 'Ada perubahan yang belum disimpan.' : 'Belum ada perubahan.';
            stA.className = 'text-xs ' + (dirty ? 'font-semibold text-amber-700' : 'text-slate-500');
        }
        fa.addEventListener('input', checkAkun);
        fa.addEventListener('submit', function () { dirty = false; });
        window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
        checkAkun();
    }

    // ---- Tampil/sembunyi password ----
    document.querySelectorAll('[data-toggle-pass]').forEach(function (b) {
        b.addEventListener('click', function () {
            var inp = document.getElementById(b.dataset.togglePass);
            var show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            b.setAttribute('aria-pressed', show ? 'true' : 'false');
            var ic = b.querySelector('span');
            ic.className = (show ? 'icon-[ph--eye-slash]' : 'icon-[ph--eye]') + ' text-xl';
        });
    });

    // ---- Kekuatan & syarat password ----
    var fp = document.getElementById('form-password');
    if (fp) {
        var nw = fp.elements['password_baru'], cf = fp.elements['password_konfirmasi'], cur = fp.elements['password_lama'];
        var btnP = document.getElementById('btn-password');
        var bars = fp.querySelectorAll('[data-meter]');
        var label = document.getElementById('meter-label');
        var rules = {};
        fp.querySelectorAll('[data-rule]').forEach(function (li) { rules[li.dataset.rule] = li; });
        var colors = ['bg-rose-500', 'bg-orange-500', 'bg-amber-500', 'bg-emerald-500'];
        var kekuatan = ['Lemah', 'Cukup', 'Baik', 'Kuat'];

        function setRule(key, ok) {
            var li = rules[key], ic = li.querySelector('span');
            li.className = 'flex items-center gap-2 ' + (ok ? 'font-medium text-emerald-700' : 'text-slate-500');
            ic.className = (ok ? 'icon-[ph--check-circle-fill]' : 'icon-[ph--circle]') + ' text-base';
        }
        function update() {
            var v = nw.value;
            var ok = { len: v.length >= 8, alpha: /[A-Za-z]/.test(v), digit: /\d/.test(v), match: v !== '' && v === cf.value };
            Object.keys(ok).forEach(function (k) { setRule(k, ok[k]); });

            var score = 0;
            if (v.length >= 8) score++;
            if (v.length >= 12) score++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
            if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) score++;
            if (!(ok.alpha && ok.digit)) score = Math.min(score, 1);
            if (v === '') score = 0;

            bars.forEach(function (b, i) {
                colors.forEach(function (c) { b.classList.remove(c); });
                b.classList.toggle('bg-slate-200', i >= score);
                if (i < score) b.classList.add(colors[score - 1]);
            });
            label.textContent = 'Kekuatan password: ' + (v === '' ? 'belum diisi' : kekuatan[Math.max(score, 1) - 1]);

            btnP.disabled = !(cur.value !== '' && ok.len && ok.alpha && ok.digit && ok.match);
        }
        [nw, cf, cur].forEach(function (el) { el.addEventListener('input', update); });
        update();
    }

    // ---- Fokus ke bagian yang punya error ----
    var firstErr = document.querySelector('[aria-invalid="true"]');
    if (firstErr) { firstErr.focus({ preventScroll: false }); }
})();
</script>
