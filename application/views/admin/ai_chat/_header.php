<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$nav = array(
    array('admin/ai-chat', 'Ringkasan', 'ai-chat-dashboard'),
    array('admin/ai-chat/knowledge', 'Basis pengetahuan', 'ai-chat-knowledge'),
    array('admin/ai-chat/categories', 'Kategori', 'ai-chat-categories'),
    array('admin/ai-chat/conversations', 'Percakapan', 'ai-chat-conversations'),
    array('admin/ai-chat/feedback', 'Masukan', 'ai-chat-feedback'),
    array('admin/ai-chat/usage', 'Pemakaian', 'ai-chat-usage'),
    array('admin/ai-chat/settings', 'Setelan', 'ai-chat-settings')
);
$active = (string) ($active_menu ?? '');
?>
<div class="mb-5 space-y-5">
  <section>
    <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
      <span>Manajemen Sistem</span><span class="icon-[ph--caret-right-bold] size-3"></span><span>Layanan AI</span><span class="icon-[ph--caret-right-bold] size-3"></span><span class="text-emerald-800 dark:text-emerald-400" aria-current="page"><?= html_escape($title); ?></span>
    </nav>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-3">
      <div><h2 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white"><?= html_escape($title); ?></h2><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola sumber informasi dan operasional chatbot website.</p></div>
    </div>
  </section>
  <nav class="flex gap-1 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-1.5 dark:border-slate-800 dark:bg-slate-900" aria-label="Menu chatbot">
    <?php foreach ($nav as $item): $isActive = $active === $item[2]; ?>
      <a href="<?= site_url($item[0]); ?>" data-admin-ajax-nav class="shrink-0 rounded-full px-3.5 py-2 text-sm font-medium transition-colors <?= $isActive ? 'bg-emerald-800 text-white dark:bg-emerald-500 dark:text-emerald-950' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-white/5'; ?>"><?= html_escape($item[1]); ?></a>
    <?php endforeach; ?>
  </nav>
</div>
