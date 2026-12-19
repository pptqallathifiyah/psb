<div class="space-y-6">
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div>
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
        <span>Pengaturan</span><span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800" aria-current="page">Integrasi API</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Integrasi API</h2>
      <p class="mt-1 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Ekspor data pendaftar yang diterima dan telah menyelesaikan daftar ulang, serta sinkronisasi referensi terpusat dari PIDI.</p>
    </div>
    <a class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800" href="<?= site_url('admin/integrasi-api/panduan') ?>"><span class="icon-[ph--book-open-text] size-4"></span>Panduan integrasi</a>
  </section>

  <?php if (is_string($token_once) && $token_once !== ''): ?>
    <section class="rounded-2xl border border-amber-300 bg-amber-50 p-5 dark:border-amber-400/30 dark:bg-amber-400/10" role="alert">
      <div class="flex items-start gap-3"><span class="icon-[ph--key-fill] mt-0.5 size-5 shrink-0 text-amber-700 dark:text-amber-300"></span><div class="min-w-0">
        <h3 class="font-semibold text-amber-950 dark:text-amber-200">Credential PSB — salin sekarang</h3>
        <p class="mt-1 text-sm text-amber-900 dark:text-amber-100">Nilai ini hanya ditampilkan sekali. Tempelkan ke credential endpoint PSB pada operasi di API Gateway.</p>
        <code class="mt-3 block break-all rounded-xl border border-amber-200 bg-white p-3 font-mono text-sm text-slate-900 dark:border-amber-300/20 dark:bg-slate-950/40 dark:text-amber-100"><?= html_escape($token_once) ?></code>
      </div></div>
    </section>
  <?php endif; ?>

  <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800"><h3 class="font-semibold text-slate-900 dark:text-white">Referensi terpusat PIDI</h3><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">PSB menyimpan salinan lokal agar dropdown tetap cepat. Sinkronkan ulang setelah referensi di PIDI berubah.</p></div>
    <div class="grid gap-5 p-5 lg:grid-cols-2">
      <form id="reference-connection-form" method="post" action="<?= site_url('admin/integrasi-api/referensi/simpan') ?>" class="space-y-3">
        <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()) ?>" value="<?= html_escape($this->security->get_csrf_hash()) ?>">
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">URL operasi katalog API Gateway
          <input name="reference_gateway_url" type="url" required maxlength="1000" value="<?= html_escape($reference_gateway_url) ?>" placeholder="http://localhost/api/v1/operations/pidi_reference_catalog" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-xs text-slate-900 outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-emerald-900/30">
        </label>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Credential operasi API Gateway
          <input name="reference_gateway_token" type="password" autocomplete="new-password" maxlength="100" <?= $reference_gateway_configured ? '' : 'required' ?> placeholder="<?= $reference_gateway_configured ? 'Tersimpan aman — kosongkan untuk mempertahankan' : 'Tempel credential gw_…' ?>" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-xs text-slate-900 outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-emerald-900/30">
        </label>
        <p class="text-xs leading-5 text-slate-500 dark:text-slate-400">Buat satu operasi aktif PIDI → PSB di API Gateway, metode GET, endpoint PIDI <code>api/v1/references</code>. Credential disimpan terenkripsi.</p>
        <button id="reference-connection-submit" type="submit" class="rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900">Simpan koneksi referensi</button>
      </form>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-950/50">
        <h4 class="font-semibold text-slate-900 dark:text-white">Sinkronkan cache referensi</h4>
        <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-300">Menyalin wilayah, agama, pendidikan, pekerjaan, status kepegawaian, jenis GTK, dan rentang penghasilan dari PIDI. Data formulir santri dan alamat yayasan akan memakai cache ini.</p>
        <p class="mt-2 text-xs leading-5 text-slate-500 dark:text-slate-400">Sebelum sinkron pertama, jalankan SQL <code>database/pidi_reference_cache.sql</code> pada database PSB.</p>
        <form id="reference-sync-form" method="post" action="<?= site_url('admin/integrasi-api/referensi/sinkronkan') ?>" class="mt-4">
          <input id="reference-sync-csrf" type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()) ?>" value="<?= html_escape($this->security->get_csrf_hash()) ?>">
          <button id="reference-sync-button" type="submit" <?= $reference_gateway_configured ? '' : 'disabled' ?> class="inline-flex items-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900 disabled:cursor-not-allowed disabled:opacity-50"><span class="icon-[ph--arrows-clockwise-bold] size-4"></span>Sinkronkan referensi</button>
        </form>
        <p id="reference-sync-status" class="mt-3 min-h-5 text-sm text-slate-600 dark:text-slate-300" role="status" aria-live="polite"></p>
      </div>
    </div>
  </section>

  <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800"><h3 class="font-semibold text-slate-900 dark:text-white">Credential ekspor PSB ke API Gateway</h3><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">PSB hanya menyimpan hash credential. Rotasi mencabut credential lama sehingga nilainya perlu diperbarui di API Gateway.</p></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-800/70 dark:text-slate-400"><tr><th class="px-5 py-3">Credential</th><th class="px-5 py-3">Prefix</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr></thead><tbody><tr class="text-slate-700 dark:text-slate-200"><td class="px-5 py-4 font-medium">Ekspor data PSB ke API Gateway</td><td class="px-5 py-4 font-mono text-xs"><?= $token_prefix !== '' ? html_escape($token_prefix) . '…' : '—' ?></td><td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold <?= $is_enabled ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-400/10 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' ?>"><?= $is_enabled ? 'Aktif' : 'Nonaktif' ?></span></td><td class="px-5 py-4"><div class="flex justify-end gap-2"><form method="post" action="<?= site_url('admin/integrasi-api/credential/generate') ?>" data-confirm data-confirm-title="Buat credential baru?" data-confirm-text="Credential baru akan mencabut credential lama. Perbarui nilainya di API Gateway setelah dibuat." data-confirm-button="Buat credential" data-confirm-tone="amber" data-confirm-icon="key"><input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()) ?>" value="<?= html_escape($this->security->get_csrf_hash()) ?>"><button type="submit" class="rounded-full bg-emerald-800 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-900"><span class="icon-[ph--key] mr-1 inline-block size-3.5 align-middle"></span><?= $token_prefix !== '' ? 'Rotasi credential' : 'Buat credential' ?></button></form><?php if ($token_prefix !== ''): ?><form method="post" action="<?= site_url('admin/integrasi-api/credential/revoke') ?>" data-confirm data-confirm-title="Cabut credential PSB?" data-confirm-text="API Gateway tidak dapat mengambil data PSB setelah credential dicabut. Buat credential baru dan perbarui konfigurasi API Gateway untuk menyambungkan kembali." data-confirm-button="Cabut credential" data-confirm-tone="rose" data-confirm-icon="warning"><input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()) ?>" value="<?= html_escape($this->security->get_csrf_hash()) ?>"><button type="submit" class="rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50 dark:border-rose-400/30 dark:text-rose-300 dark:hover:bg-rose-400/10">Cabut</button></form><?php endif; ?></div></td></tr></tbody></table></div>
  </section>
</div>

<script>
(() => {
  const connectionForm = document.getElementById('reference-connection-form');
  if (connectionForm) {
    connectionForm.addEventListener('submit', () => {
      const submit = document.getElementById('reference-connection-submit');
      if (!submit || submit.disabled) return;
      submit.disabled = true;
      submit.textContent = 'Menyimpan…';
      submit.classList.add('opacity-70', 'cursor-wait');
    });
  }

  const form = document.getElementById('reference-sync-form');
  if (!form) return;
  const button = document.getElementById('reference-sync-button');
  const status = document.getElementById('reference-sync-status');
  let csrf = document.getElementById('reference-sync-csrf');
  const types = ['wilayah', 'agama', 'pendidikan', 'pekerjaan', 'status_kepegawaian', 'jenis_gtk', 'rentang_penghasilan'];

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (button.disabled) return;
    button.disabled = true;
    let total = 0;
    try {
      for (const type of types) {
        let after = '';
        let more = true;
        while (more) {
          status.textContent = 'Menyinkronkan ' + type.replaceAll('_', ' ') + '… (' + total + ' data diproses)';
          const body = new FormData();
          body.append(csrf.name, csrf.value);
          body.append('type', type);
          body.append('after', after);
          const response = await fetch(form.action, { method: 'POST', body, credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
          const result = await response.json();
          if (result.csrf_name && result.csrf_hash) {
            csrf.name = result.csrf_name;
            csrf.value = result.csrf_hash;
          }
          if (!response.ok) throw new Error(result.error || 'Sinkronisasi gagal.');
          total += Number(result.count || 0);
          more = Boolean(result.has_more);
          after = result.next_cursor || '';
          if (more && !after) throw new Error('Kursor sinkronisasi tidak valid.');
        }
      }
      status.textContent = 'Sinkronisasi selesai. ' + total + ' data referensi diperbarui.';
      status.className = 'mt-3 min-h-5 text-sm text-emerald-700 dark:text-emerald-300';
    } catch (error) {
      status.textContent = error.message || 'Sinkronisasi referensi gagal.';
      status.className = 'mt-3 min-h-5 text-sm text-rose-700 dark:text-rose-300';
    } finally {
      button.disabled = false;
    }
  });
})();
</script>
