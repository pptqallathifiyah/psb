<?php defined('BASEPATH') OR exit('No direct script access allowed');
$esc = static function ($value) { return html_escape((string) ($value ?? '')); };
$statusLabel = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'terkirim' => 'Terkirim', 'gagal' => 'Gagal'];
$statusClass = [
    'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
    'processing' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'terkirim' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20',
    'gagal' => 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
];
$card = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$filterUrl = site_url('admin/email-keluar');
$csrfName = $this->security->get_csrf_token_name();
$csrfHash = $this->security->get_csrf_hash();
?>
<div class="space-y-6">
  <section>
    <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
      <span>Manajemen Sistem</span><span class="icon-[ph--caret-right-bold] size-3" aria-hidden="true"></span>
      <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Riwayat Email</span>
    </nav>
    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Riwayat email</h2>
    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pantau notifikasi email PSB dan kirim ulang pesan yang gagal.</p>
  </section>

  <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan email">
    <?php foreach ([['pending', 'Menunggu', 'icon-[ph--clock-bold]', 'text-amber-600 dark:text-amber-300'], ['processing', 'Diproses', 'icon-[ph--arrows-clockwise-bold]', 'text-sky-600 dark:text-sky-300'], ['terkirim', 'Terkirim', 'icon-[ph--check-circle-bold]', 'text-emerald-700 dark:text-emerald-300'], ['gagal', 'Gagal', 'icon-[ph--warning-circle-bold]', 'text-rose-600 dark:text-rose-300']] as [$key, $label, $icon, $color]): ?>
      <article class="<?= $card; ?> flex items-center gap-4 p-4">
        <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-slate-50 <?= $color; ?> dark:bg-white/[0.04]"><span class="<?= $icon; ?> size-5" aria-hidden="true"></span></span>
        <div><p class="text-sm text-slate-500 dark:text-slate-400"><?= $label; ?></p><p class="mt-0.5 text-2xl font-semibold text-slate-900 dark:text-white"><?= number_format((int) ($stats[$key] ?? 0)); ?></p></div>
      </article>
    <?php endforeach; ?>
  </section>

  <section class="<?= $card; ?> overflow-hidden">
    <div class="flex flex-col gap-4 px-5 py-5 sm:px-6 xl:flex-row xl:items-center xl:justify-between">
      <div><h3 class="font-semibold text-slate-900 dark:text-white">Antrean dan riwayat</h3><p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Email gagal dapat dikirim ulang langsung dari daftar ini.</p></div>
      <form method="get" action="<?= $filterUrl; ?>" class="flex flex-col gap-2 sm:flex-row">
        <input type="hidden" name="q" value="<?= $esc($filters['q'] ?? ''); ?>">
        <input type="hidden" name="per_page" value="<?= $esc($per_page); ?>">
        <label class="sr-only" for="email-status">Filter status</label>
        <select id="email-status" name="status" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 outline-none focus:border-emerald-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
          <option value="">Semua status</option>
          <?php foreach ($statusLabel as $value => $label): ?><option value="<?= $value; ?>" <?= ($filters['status'] ?? '') === $value ? 'selected' : ''; ?>><?= $label; ?></option><?php endforeach; ?>
        </select>
        <button class="rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950">Terapkan</button>
      </form>
    </div>

    <?= pagination_top([
      'action' => $filterUrl,
      'base_url' => $filterUrl,
      'filters' => $filters,
      'per_page' => $per_page,
      'keyword' => 'q',
      'placeholder' => 'Cari nama, alamat email, atau subjek',
    ]); ?>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[920px] text-left text-sm">
        <thead class="border-y border-slate-100 bg-slate-50 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
          <tr><th class="px-5 py-3">Email</th><th class="px-5 py-3">Penerima</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Percobaan</th><th class="px-5 py-3">Dibuat / dikirim</th><th class="px-5 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500 dark:text-slate-400">Tidak ada email yang cocok dengan filter.</td></tr>
        <?php else: foreach ($rows as $row): $status = (string) $row->status; ?>
          <tr class="align-top hover:bg-slate-50/70 dark:hover:bg-white/[0.02]">
            <td class="max-w-md px-5 py-4"><p class="font-semibold text-slate-800 dark:text-slate-100"><?= $esc($row->subjek); ?></p><p class="mt-1 break-all text-xs text-slate-500 dark:text-slate-400"><?= $esc($row->email_tujuan); ?></p><?php if ($status === 'gagal' && $row->pesan_error): ?><p class="mt-2 max-w-lg text-xs leading-5 text-rose-700 dark:text-rose-300"><?= $esc($row->pesan_error); ?></p><?php endif; ?></td>
            <td class="px-5 py-4"><p class="font-medium text-slate-700 dark:text-slate-200"><?= $esc($row->nama_lengkap ?: 'Akun #' . $row->user_id); ?></p><p class="mt-1 text-xs text-slate-400">ID email <?= (int) $row->id; ?></p></td>
            <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset <?= $statusClass[$status] ?? $statusClass['pending']; ?>"><?= $esc($statusLabel[$status] ?? $status); ?></span></td>
            <td class="px-5 py-4 text-slate-600 dark:text-slate-300"><?= (int) $row->percobaan; ?></td>
            <td class="whitespace-nowrap px-5 py-4 text-xs leading-5 text-slate-500 dark:text-slate-400"><div>Dibuat: <?= $esc($row->created_at); ?></div><div>Dikirim: <?= $esc($row->dikirim_pada ?: '—'); ?></div></td>
            <td class="px-5 py-4 text-right"><div class="flex justify-end gap-2">
              <a href="<?= site_url('admin/email-keluar/detail/' . (int) $row->id); ?>" class="inline-flex size-8 items-center justify-center rounded-full border border-slate-200 text-slate-600 transition hover:bg-slate-50 hover:text-emerald-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-white/[0.04] dark:hover:text-emerald-300" title="Lihat detail email" aria-label="Lihat detail email untuk <?= $esc($row->email_tujuan); ?>"><span class="icon-[ph--eye-bold] size-4" aria-hidden="true"></span></a>
              <?php if (in_array($status, ['pending', 'gagal', 'terkirim'], true)): ?>
                <?php $aksiEmail = $status === 'pending' ? 'Kirim sekarang' : 'Kirim ulang'; ?>
                <form method="post" action="<?= site_url('admin/email-keluar/kirim-ulang/' . (int) $row->id); ?>" data-confirm data-confirm-title="<?= $status === 'pending' ? 'Kirim email sekarang?' : 'Kirim ulang email?'; ?>" data-confirm-text="Email akan dikirim ke <?= $esc($row->email_tujuan); ?><?= $status === 'terkirim' ? ' meskipun status sebelumnya sudah terkirim.' : '.'; ?>" data-confirm-button="<?= $aksiEmail; ?>" data-confirm-tone="emerald" data-confirm-icon="sync">
                  <input type="hidden" name="<?= $esc($csrfName); ?>" value="<?= $esc($csrfHash); ?>">
                  <button type="submit" class="inline-flex size-8 items-center justify-center rounded-full border border-emerald-200 text-emerald-700 transition hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:border-emerald-400/30 dark:text-emerald-300 dark:hover:bg-emerald-400/10" title="<?= $aksiEmail; ?>" aria-label="<?= $aksiEmail; ?> untuk <?= $esc($row->email_tujuan); ?>"><span class="<?= $status === 'pending' ? 'icon-[ph--paper-plane-tilt-bold]' : 'icon-[ph--arrow-clockwise-bold]'; ?> size-4" aria-hidden="true"></span></button>
                </form>
              <?php endif; ?>
            </div></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
    <?= pagination_bottom(['from' => $start_number, 'to' => $end_number, 'total' => $total_rows, 'links' => $pagination['links']]); ?>
  </section>
</div>
