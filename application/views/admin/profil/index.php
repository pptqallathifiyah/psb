<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$e = static function ($value) { return html_escape((string) $value); };

$nama    = trim((string) ($user->nama_lengkap ?? ''));
$tampil  = $nama !== '' ? $nama : (string) $user->username;
$parts   = preg_split('/\s+/', $tampil, -1, PREG_SPLIT_NO_EMPTY);
$inisial = '';
foreach (array_slice($parts, 0, 2) as $part) {
    $inisial .= function_exists('mb_substr') ? mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr($part, 0, 1));
}
$inisial = $inisial !== '' ? $inisial : '?';
$aktif   = strtolower((string) ($user->status_akun ?? '')) === 'aktif';

$bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tgl = function ($d, $withTime = false) use ($bulan) {
    $t = $d ? strtotime($d) : false;
    if (!$t) return null;
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) . ($withTime ? ', ' . date('H:i', $t) : '');
};

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   Ditulis utuh agar terbaca scanner Tailwind.
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$inpPlain = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$inpIcon  = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$lbl      = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';
$hint     = 'mt-1.5 block text-xs leading-5 text-slate-500 dark:text-slate-400';
$iconLead = 'pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400';
$sec      = 'grid gap-5 p-5 sm:p-6 xl:grid-cols-[13rem_minmax(0,1fr)] xl:gap-10';
$iconBox  = 'mb-3 flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$avatar   = 'flex size-14 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-lg font-semibold tracking-wide text-white ring-2 ring-emerald-100 dark:bg-emerald-500 dark:text-emerald-950 dark:ring-emerald-400/20';
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Preferensi</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span>Akun</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Profil</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Profil admin</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola informasi dasar akun administrator.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <a href="<?= site_url('admin/profil/ganti-password'); ?>" class="<?= $btnPrimary; ?>">
        <span class="icon-[ph--key-bold] size-4"></span> Ganti password
      </a>
    </div>
  </section>

  <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">

    <!-- ===== FORM ===== -->
    <?= form_open('admin/profil/simpan', ['class' => 'min-w-0', 'autocomplete' => 'off']); ?>
      <div class="<?= $card; ?> divide-y divide-slate-100 overflow-hidden dark:divide-slate-800">

        <section class="<?= $sec; ?>">
          <div>
            <span class="<?= $iconBox; ?>"><span class="icon-[ph--user-bold] size-5"></span></span>
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Informasi dasar</h3>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Nama dan username untuk masuk ke panel admin.</p>
          </div>
          <div class="space-y-4">
            <div>
              <label for="nama_lengkap" class="<?= $lbl; ?>">Nama lengkap <span class="text-rose-500" aria-hidden="true">*</span></label>
              <input id="nama_lengkap" name="nama_lengkap" type="text" required minlength="3" maxlength="150" autocomplete="name" value="<?= $e(set_value('nama_lengkap', $user->nama_lengkap ?? '')); ?>" placeholder="Nama lengkap administrator" class="<?= $inpPlain; ?>">
            </div>
            <div>
              <label for="username" class="<?= $lbl; ?>">Username <span class="text-rose-500" aria-hidden="true">*</span></label>
              <div class="relative">
                <span class="icon-[ph--at-bold] <?= $iconLead; ?>" aria-hidden="true"></span>
                <input id="username" name="username" type="text" required minlength="3" maxlength="100" autocomplete="username" value="<?= $e(set_value('username', $user->username)); ?>" class="<?= $inpIcon; ?>">
              </div>
              <span class="<?= $hint; ?>">Minimal 3 karakter. Username harus unik.</span>
            </div>
          </div>
        </section>

        <section class="<?= $sec; ?>">
          <div>
            <span class="<?= $iconBox; ?>"><span class="icon-[ph--envelope-simple-bold] size-5"></span></span>
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">Kontak</h3>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Opsional, dipakai untuk komunikasi dan pemulihan akun.</p>
          </div>
          <div class="space-y-4">
            <div>
              <label for="email" class="<?= $lbl; ?>">Email</label>
              <div class="relative">
                <span class="icon-[ph--envelope-simple-bold] <?= $iconLead; ?>" aria-hidden="true"></span>
                <input id="email" name="email" type="email" maxlength="190" autocomplete="email" value="<?= $e(set_value('email', $user->email ?? '')); ?>" placeholder="nama@contoh.com" class="<?= $inpIcon; ?>">
              </div>
              <span class="<?= $hint; ?>">Boleh dikosongkan. Jika diisi, email harus unik.</span>
            </div>
            <div>
              <label for="no_hp" class="<?= $lbl; ?>">Nomor HP / WhatsApp</label>
              <div class="relative">
                <span class="icon-[ph--phone-bold] <?= $iconLead; ?>" aria-hidden="true"></span>
                <input id="no_hp" name="no_hp" type="tel" maxlength="25" autocomplete="tel" value="<?= $e(set_value('no_hp', $user->no_hp ?? '')); ?>" placeholder="Contoh: 081234567890" class="<?= $inpIcon; ?>">
              </div>
              <span class="<?= $hint; ?>">Bisa memakai angka, +, tanda kurung, spasi, atau tanda hubung.</span>
            </div>
          </div>
        </section>
      </div>

      <!-- Bilah simpan -->
      <div class="sticky bottom-4 z-20 mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 sm:flex-row sm:items-center sm:justify-between">
        <p class="hidden items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400 sm:flex">
          <span class="icon-[ph--info-bold] size-4"></span> Perubahan username berlaku untuk login berikutnya.
        </p>
        <button type="submit" class="<?= $btnPrimary; ?>">
          <span class="icon-[ph--floppy-disk-bold] size-4"></span> Simpan perubahan
        </button>
      </div>
    <?= form_close(); ?>

    <!-- ===== PANEL SAMPING ===== -->
    <aside class="space-y-6 lg:sticky lg:top-24">
      <section class="<?= $card; ?> overflow-hidden">
        <div class="flex items-center gap-4 px-5 py-5">
          <span class="<?= $avatar; ?>" aria-hidden="true"><?= $e($inisial); ?></span>
          <div class="min-w-0">
            <p class="truncate text-base font-semibold text-slate-900 dark:text-white"><?= $e($tampil); ?></p>
            <p class="mt-0.5 truncate text-sm text-slate-500 dark:text-slate-400">@<?= $e($user->username); ?></p>
          </div>
        </div>

        <div class="flex flex-wrap gap-2 px-5 pb-5">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-2.5 py-0.5 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20">
            <span class="icon-[ph--shield-check-bold] size-3.5"></span><?= $e(ucfirst($user->role)); ?>
          </span>
          <?php if ($aktif): ?>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800 ring-1 ring-inset ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20">
              <span class="size-1.5 rounded-full bg-emerald-600 dark:bg-emerald-400"></span><?= $e(ucfirst($user->status_akun)); ?>
            </span>
          <?php else: ?>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10">
              <span class="size-1.5 rounded-full bg-slate-400 dark:bg-slate-500"></span><?= $e(ucfirst($user->status_akun)); ?>
            </span>
          <?php endif; ?>
        </div>

        <dl class="space-y-3 border-t border-slate-100 px-5 py-5 text-sm dark:border-slate-800">
          <div class="flex items-center justify-between gap-4">
            <dt class="text-xs text-slate-400 dark:text-slate-500">ID akun</dt>
            <dd class="font-medium tabular-nums text-slate-800 dark:text-slate-200">#<?= (int) $user->id; ?></dd>
          </div>
          <div class="flex items-center justify-between gap-4">
            <dt class="text-xs text-slate-400 dark:text-slate-500">Login terakhir</dt>
            <dd class="text-right font-medium text-slate-800 dark:text-slate-200"><?= $e($tgl($user->last_login_at ?? null, true) ?: 'Belum tersedia'); ?></dd>
          </div>
          <div class="flex items-center justify-between gap-4">
            <dt class="text-xs text-slate-400 dark:text-slate-500">Akun dibuat</dt>
            <dd class="font-medium text-slate-800 dark:text-slate-200"><?= $e($tgl($user->created_at ?? null) ?: '-'); ?></dd>
          </div>
        </dl>
      </section>

      <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-500/20 dark:bg-amber-500/10">
        <div class="flex items-start gap-3">
          <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300"><span class="icon-[ph--lock-key-bold] size-4"></span></span>
          <div>
            <h3 class="text-sm font-semibold text-amber-900 dark:text-amber-200">Jaga keamanan akun</h3>
            <p class="mt-1 text-sm leading-6 text-amber-800 dark:text-amber-300/90">Gunakan password yang kuat dan jangan membagikan akses administrator kepada orang lain.</p>
            <a href="<?= site_url('admin/profil/ganti-password'); ?>" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-amber-900 underline underline-offset-4 hover:text-amber-950 dark:text-amber-200 dark:hover:text-amber-100">
              Ubah password <span class="icon-[ph--arrow-right-bold] size-3.5"></span>
            </a>
          </div>
        </div>
      </section>
    </aside>
  </div>
</div>