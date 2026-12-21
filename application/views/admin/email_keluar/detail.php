<?php defined('BASEPATH') OR exit('No direct script access allowed');
$esc = static function ($value) { return html_escape((string) ($value ?? '')); };
$statusLabel = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'terkirim' => 'Terkirim', 'gagal' => 'Gagal'];
$statusClass = [
    'pending' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
    'processing' => 'bg-sky-50 text-sky-700 dark:bg-sky-500/10 dark:text-sky-300',
    'terkirim' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
    'gagal' => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300',
];
$status = (string) $row->status;
$card = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
?>
<div class="space-y-6">
  <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <a href="<?= site_url('admin/email-keluar'); ?>" class="hover:text-emerald-700 dark:hover:text-emerald-300">Riwayat Email</a>
        <span class="icon-[ph--caret-right-bold] size-3" aria-hidden="true"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Detail #<?= (int) $row->id; ?></span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Detail email</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Rincian email antrean dan isi pesan yang disimpan.</p>
    </div>
    <div class="flex gap-2">
      <a href="<?= site_url('admin/email-keluar'); ?>" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-white/[0.04]"><span class="icon-[ph--arrow-left-bold] size-4" aria-hidden="true"></span>Kembali</a>
      <?php if (in_array($status, ['pending', 'gagal', 'terkirim'], true)): ?>
      <?php $aksiEmail = $status === 'pending' ? 'Kirim sekarang' : 'Kirim ulang'; ?>
      <form method="post" action="<?= site_url('admin/email-keluar/kirim-ulang/' . (int) $row->id); ?>" data-confirm data-confirm-title="<?= $status === 'pending' ? 'Kirim email sekarang?' : 'Kirim ulang email?'; ?>" data-confirm-text="Email akan dikirim ke <?= $esc($row->email_tujuan); ?><?= $status === 'terkirim' ? ' meskipun status sebelumnya sudah terkirim.' : '.'; ?>" data-confirm-button="<?= $aksiEmail; ?>" data-confirm-tone="emerald" data-confirm-icon="sync">
        <input type="hidden" name="<?= $esc($this->security->get_csrf_token_name()); ?>" value="<?= $esc($this->security->get_csrf_hash()); ?>">
        <button class="inline-flex items-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950"><span class="<?= $status === 'pending' ? 'icon-[ph--paper-plane-tilt-bold]' : 'icon-[ph--arrow-clockwise-bold]'; ?> size-4" aria-hidden="true"></span><?= $aksiEmail; ?></button>
      </form>
      <?php endif; ?>
    </div>
  </section>

  <section class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_18rem]">
    <article class="<?= $card; ?> overflow-hidden">
      <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800 sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Subjek</p>
        <h3 class="mt-1 text-lg font-semibold text-slate-900 dark:text-white"><?= $esc($row->subjek); ?></h3>
      </div>
      <div class="px-5 py-5 sm:px-6">
        <p class="mb-4 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Isi email</p>
        <div class="isi-konten rounded-xl border border-slate-100 bg-slate-50 px-5 py-4 dark:border-slate-800 dark:bg-white/[0.02]">
          <?= psb_isi_html((string) $row->pesan); ?>
        </div>
      </div>
    </article>

    <aside class="<?= $card; ?> h-fit divide-y divide-slate-100 dark:divide-slate-800">
      <div class="p-5">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Status</p>
        <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= $statusClass[$status] ?? $statusClass['pending']; ?>"><?= $esc($statusLabel[$status] ?? $status); ?></span>
      </div>
      <dl class="space-y-4 p-5 text-sm">
        <div><dt class="text-xs text-slate-500 dark:text-slate-400">Penerima</dt><dd class="mt-1 break-all font-medium text-slate-800 dark:text-slate-100"><?= $esc($row->nama_lengkap ?: 'Akun #' . $row->user_id); ?><br><?= $esc($row->email_tujuan); ?></dd></div>
        <div><dt class="text-xs text-slate-500 dark:text-slate-400">Percobaan kirim</dt><dd class="mt-1 font-medium text-slate-800 dark:text-slate-100"><?= (int) $row->percobaan; ?></dd></div>
        <div><dt class="text-xs text-slate-500 dark:text-slate-400">Dibuat</dt><dd class="mt-1 text-slate-700 dark:text-slate-200"><?= $esc($row->created_at); ?></dd></div>
        <div><dt class="text-xs text-slate-500 dark:text-slate-400">Terakhir diperbarui</dt><dd class="mt-1 text-slate-700 dark:text-slate-200"><?= $esc($row->updated_at ?: '—'); ?></dd></div>
        <div><dt class="text-xs text-slate-500 dark:text-slate-400">Waktu terkirim</dt><dd class="mt-1 text-slate-700 dark:text-slate-200"><?= $esc($row->dikirim_pada ?: '—'); ?></dd></div>
      </dl>
      <?php if ($row->pesan_error): ?><div class="p-5"><p class="text-xs font-semibold uppercase tracking-wide text-rose-700 dark:text-rose-300">Pesan error</p><p class="mt-2 break-words text-sm leading-6 text-rose-700 dark:text-rose-300"><?= $esc($row->pesan_error); ?></p></div><?php endif; ?>
    </aside>
  </section>
</div>
