<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$e = static function ($value) { return html_escape((string) $value); };
$backUrl = site_url('admin/profil');

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   Ditulis utuh agar terbaca scanner Tailwind.
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$inp    = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-11 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$lbl    = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';
$hint   = 'mt-1.5 block text-xs leading-5 text-slate-500 dark:text-slate-400';
$eyeBtn = 'absolute inset-y-0 right-0 inline-flex items-center rounded-r-lg px-3.5 text-slate-400 transition-colors hover:text-emerald-800 dark:hover:text-emerald-300 focus-visible:outline-none focus-visible:text-emerald-800 dark:focus-visible:text-emerald-300';
$iconBox = 'flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';

$fields = [
    ['password_lama',       'Password saat ini',        'current-password', false, null],
    ['password_baru',       'Password baru',            'new-password',     true,  'Minimal 8 karakter dan harus berbeda dari password lama.'],
    ['konfirmasi_password', 'Konfirmasi password baru', 'new-password',     true,  null],
];
$rules = [
    ['len',  'Minimal 8 karakter', true],
    ['diff', 'Berbeda dari password lama', true],
    ['case', 'Kombinasi huruf besar dan kecil', false],
    ['num',  'Mengandung angka', false],
    ['sym',  'Mengandung simbol', false],
];
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Preferensi</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <a href="<?= $backUrl; ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Akun</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Ganti Password</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Ganti password</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pastikan password baru hanya diketahui oleh Anda.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">
        <span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke profil
      </a>
    </div>
  </section>

  <?= form_open('admin/profil/simpan-password', ['class' => 'min-w-0', 'id' => 'form-ganti-password', 'autocomplete' => 'off']); ?>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">

      <!-- Form -->
      <section class="<?= $card; ?> min-w-0 overflow-hidden">
        <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
          <span class="<?= $iconBox; ?>"><span class="icon-[ph--lock-key-bold] size-5"></span></span>
          <div>
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Perbarui password</h3>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Akun: <span class="font-semibold text-emerald-800 dark:text-emerald-400"><?= $e($user->username); ?></span></p>
          </div>
        </div>

        <div class="space-y-4 p-5 sm:p-6">
          <?php foreach ($fields as $f): ?>
            <div>
              <label for="<?= $f[0]; ?>" class="<?= $lbl; ?>"><?= $f[1]; ?> <span class="text-rose-500" aria-hidden="true">*</span></label>
              <div class="relative">
                <input id="<?= $f[0]; ?>" name="<?= $f[0]; ?>" type="password" required <?= $f[3] ? 'minlength="8"' : ''; ?> autocomplete="<?= $f[2]; ?>" class="<?= $inp; ?>">
                <button type="button" data-toggle-password="<?= $f[0]; ?>" class="<?= $eyeBtn; ?>" aria-label="Tampilkan password" aria-pressed="false">
                  <span class="icon-[ph--eye-bold] size-5" data-eye="show"></span>
                  <span class="icon-[ph--eye-slash-bold] hidden size-5" data-eye="hide"></span>
                </button>
              </div>

              <?php if ($f[0] === 'password_baru'): ?>
                <!-- Indikator kekuatan -->
                <div class="mt-3 flex items-center gap-3" aria-live="polite">
                  <div class="grid flex-1 grid-cols-4 gap-1.5" id="strength-bars">
                    <span class="h-1.5 rounded-full bg-slate-200 transition-colors duration-300 dark:bg-slate-700"></span>
                    <span class="h-1.5 rounded-full bg-slate-200 transition-colors duration-300 dark:bg-slate-700"></span>
                    <span class="h-1.5 rounded-full bg-slate-200 transition-colors duration-300 dark:bg-slate-700"></span>
                    <span class="h-1.5 rounded-full bg-slate-200 transition-colors duration-300 dark:bg-slate-700"></span>
                  </div>
                  <span id="strength-label" class="w-14 text-right text-xs font-semibold text-slate-400 dark:text-slate-500">-</span>
                </div>
              <?php endif; ?>

              <?php if ($f[4]): ?><span class="<?= $hint; ?>"><?= $f[4]; ?></span><?php endif; ?>
            </div>
          <?php endforeach; ?>

          <div id="password-match-message" class="hidden items-center gap-2 rounded-lg px-3.5 py-2.5 text-sm font-medium" role="status"></div>
        </div>
      </section>

      <!-- Persyaratan -->
      <aside class="<?= $card; ?> overflow-hidden lg:sticky lg:top-24">
        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
          <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20"><span class="icon-[ph--shield-check-bold] size-4"></span></span>
          <h3 class="text-base font-semibold text-slate-900 dark:text-white">Persyaratan password</h3>
        </div>
        <ul class="space-y-3 p-5 text-sm" id="rule-list">
          <?php foreach ($rules as $r): ?>
            <li class="flex items-start gap-2.5 font-medium text-slate-600 transition-colors dark:text-slate-400" data-rule="<?= $r[0]; ?>">
              <span class="relative mt-0.5 size-4 shrink-0">
                <span class="icon-[ph--circle-bold] absolute inset-0 size-4 text-slate-300 dark:text-slate-600" data-state="off"></span>
                <span class="icon-[ph--check-circle-fill] absolute inset-0 hidden size-4 text-emerald-600 dark:text-emerald-400" data-state="on"></span>
              </span>
              <span><?= $r[1]; ?><?= $r[2] ? '' : ' <span class="text-xs font-normal text-slate-400 dark:text-slate-500">(disarankan)</span>'; ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <p class="border-t border-slate-100 px-5 py-4 text-xs leading-5 text-slate-500 dark:border-slate-800 dark:text-slate-400">Jangan memakai password yang sama dengan akun lain dan jangan bagikan kepada siapa pun.</p>
      </aside>
    </div>

    <!-- Bilah simpan -->
    <div class="sticky bottom-4 z-20 mt-6 flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 sm:flex-row sm:items-center sm:justify-end">
      <a href="<?= $backUrl; ?>" class="<?= $btnSecondary; ?>">Batal</a>
      <button type="submit" class="<?= $btnPrimary; ?>">
        <span class="icon-[ph--key-bold] size-4"></span> Simpan password baru
      </button>
    </div>
  <?= form_close(); ?>
</div>

<script>
(function () {
    'use strict';
    var $ = function (id) { return document.getElementById(id); };

    var form = $('form-ganti-password');
    if (!form) return;

    // Tampilkan / sembunyikan password
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = $(button.getAttribute('data-toggle-password'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(show));
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            button.querySelector('[data-eye="show"]').classList.toggle('hidden', show);
            button.querySelector('[data-eye="hide"]').classList.toggle('hidden', !show);
        });
    });

    var oldPass = $('password_lama');
    var pass = $('password_baru');
    var confirmPass = $('konfirmasi_password');
    var message = $('password-match-message');
    var bars = $('strength-bars').children;
    var label = $('strength-label');

    // Kelas ditulis utuh agar terbaca Tailwind (tanpa warna inline, aman untuk dark mode)
    var barBase = 'h-1.5 rounded-full transition-colors duration-300 ';
    var levels = [
        { text: '-',     bar: 'bg-slate-200 dark:bg-slate-700', label: 'text-slate-400 dark:text-slate-500' },
        { text: 'Lemah', bar: 'bg-rose-500 dark:bg-rose-400',       label: 'text-rose-600 dark:text-rose-300' },
        { text: 'Cukup', bar: 'bg-amber-500 dark:bg-amber-400',     label: 'text-amber-700 dark:text-amber-300' },
        { text: 'Baik',  bar: 'bg-emerald-500 dark:bg-emerald-400', label: 'text-emerald-700 dark:text-emerald-300' },
        { text: 'Kuat',  bar: 'bg-emerald-700 dark:bg-emerald-300', label: 'text-emerald-800 dark:text-emerald-300' }
    ];
    var labelBase = 'w-14 text-right text-xs font-semibold ';

    function checks() {
        var v = pass.value;
        return {
            len:  v.length >= 8,
            diff: v.length > 0 && v !== oldPass.value,
            'case': /[a-z]/.test(v) && /[A-Z]/.test(v),
            num:  /\d/.test(v),
            sym:  /[^A-Za-z0-9]/.test(v)
        };
    }

    function updateRules() {
        var c = checks();
        document.querySelectorAll('#rule-list [data-rule]').forEach(function (li) {
            var ok = !!c[li.dataset.rule];
            li.querySelector('[data-state="on"]').classList.toggle('hidden', !ok);
            li.querySelector('[data-state="off"]').classList.toggle('hidden', ok);
            li.classList.toggle('text-slate-600', !ok);
            li.classList.toggle('dark:text-slate-400', !ok);
            li.classList.toggle('text-slate-900', ok);
            li.classList.toggle('dark:text-white', ok);
        });

        var score = 0;
        if (pass.value.length) {
            if (c.len) score++;
            if (c['case']) score++;
            if (c.num) score++;
            if (c.sym || pass.value.length >= 12) score++;
            if (score === 0) score = 1;
        }
        for (var i = 0; i < bars.length; i++) {
            bars[i].className = barBase + (i < score ? levels[score].bar : levels[0].bar);
        }
        label.textContent = levels[score].text;
        label.className = labelBase + levels[score].label;
    }

    function validateMatch() {
        var base = 'items-center gap-2 rounded-lg px-3.5 py-2.5 text-sm font-medium ring-1 ring-inset';
        if (!pass.value || !confirmPass.value) {
            message.className = 'hidden ' + base;
            message.textContent = '';
            return;
        }
        var ok = pass.value === confirmPass.value;
        message.className = 'flex ' + base + ' ' + (ok
            ? 'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20'
            : 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20');
        message.textContent = ok ? 'Konfirmasi password cocok.' : 'Konfirmasi password belum cocok.';
    }

    pass.addEventListener('input', function () { updateRules(); validateMatch(); });
    oldPass.addEventListener('input', updateRules);
    confirmPass.addEventListener('input', validateMatch);

    form.addEventListener('submit', function (event) {
        if (pass.value !== confirmPass.value) {
            event.preventDefault();
            validateMatch();
            confirmPass.focus();
        }
    });

    updateRules();
})();
</script>