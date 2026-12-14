<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('admin/ai_chat/_header'); $card = 'rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900'; ?>
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
<?php $stats = array(
  array('Basis pengetahuan', $overview['knowledge_total'], 'ph--books-bold', 'ai-chat-knowledge'),
  array('Terbit', $overview['knowledge_published'], 'ph--check-circle-bold', 'ai-chat-knowledge'),
  array('Sesi percakapan', $overview['session_total'], 'ph--chats-bold', 'ai-chat-conversations'),
  array('Pesan', $overview['message_total'], 'ph--chat-text-bold', 'ai-chat-conversations'),
  array('Sesi aktif', $overview['session_active'], 'ph--broadcast-bold', 'ai-chat-conversations'),
  array('Masukan', $overview['feedback_total'], 'ph--chat-centered-text-bold', 'ai-chat-feedback'),
  array('Catatan pemakaian', $overview['usage_errors'], 'ph--warning-circle-bold', 'ai-chat-usage'),
  array('Kategori', $overview['category_total'], 'ph--tag-bold', 'ai-chat-categories')
); foreach ($stats as $stat): $targets = array('ai-chat-knowledge' => 'knowledge', 'ai-chat-conversations' => 'conversations', 'ai-chat-feedback' => 'feedback', 'ai-chat-usage' => 'usage', 'ai-chat-categories' => 'categories'); ?>
  <a href="<?= site_url('admin/ai-chat/' . $targets[$stat[3]]); ?>" class="<?= $card; ?> group transition-colors hover:border-emerald-700/30">
    <div class="flex items-center justify-between"><span class="text-sm text-slate-500 dark:text-slate-400"><?= html_escape($stat[0]); ?></span><span class="icon-[<?= $stat[2]; ?>] size-5 text-emerald-700 dark:text-emerald-400"></span></div>
    <p class="mt-4 text-3xl font-semibold tabular-nums text-slate-900 dark:text-white"><?= number_format((int) $stat[1]); ?></p>
  </a>
<?php endforeach; ?>
</section>
<section class="mt-5 grid gap-5 xl:grid-cols-[1.2fr_.8fr]">
  <div class="<?= $card; ?>">
    <div class="flex items-start gap-3"><span class="icon-[ph--shield-check-bold] mt-0.5 size-5 text-emerald-700 dark:text-emerald-400"></span><div><h3 class="font-semibold text-slate-900 dark:text-white">Batas akses AI</h3><p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">Chatbot hanya menerima konteks dari basis pengetahuan dan layanan data publik. Tabel akun, biodata, dokumen pendaftar, hasil seleksi individual, dan catatan admin tidak diberikan ke Gemini.</p><p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">API key Gemini tidak ditampilkan atau disimpan dalam menu ini. Kunci tetap di konfigurasi server.</p></div></div>
  </div>
  <div class="<?= $card; ?>"><h3 class="font-semibold text-slate-900 dark:text-white">Akses cepat</h3><div class="mt-4 flex flex-wrap gap-2">
    <a class="rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white dark:bg-emerald-500 dark:text-emerald-950" href="<?= site_url('admin/ai-chat/knowledge/tambah'); ?>">Tambah pengetahuan</a>
    <a class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 dark:border-slate-700 dark:text-slate-200" href="<?= site_url('admin/ai-chat/settings'); ?>">Setelan chatbot</a>
  </div></div>
</section>
