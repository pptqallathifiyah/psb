</main>

    <footer class="border-t border-slate-200 px-4 py-4 dark:border-slate-800 sm:px-6 xl:px-8">
        <div class="mx-auto flex max-w-screen-2xl flex-col items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400 sm:flex-row">
            <p>
                &copy; <?= date('Y'); ?>
                <span class="font-medium text-slate-700 dark:text-slate-300"><?= html_escape($settings['nama_pesantren'] ?? 'Pondok Pesantren'); ?></span>.
                Hak cipta dilindungi.
            </p>

            <p class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 font-medium text-slate-600 dark:bg-white/5 dark:text-slate-300">
                <span class="relative flex size-2">
                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-60 motion-reduce:animate-none"></span>
                    <span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span>
                </span>
                Panel administrator
            </p>
        </div>
    </footer>
</div>
</div>

<!-- Modal konfirmasi hapus -->
<div
    id="globalDeleteModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center overflow-y-auto p-4"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="deleteModalTitle"
    aria-describedby="deleteModalDescription"
>
    <div
        id="deleteModalBackdrop"
        class="absolute inset-0 bg-slate-900/50 opacity-0 transition-opacity duration-200 motion-reduce:transition-none"
    ></div>

    <div
        id="deleteModalContent"
        class="relative z-10 w-full max-w-sm translate-y-2 scale-95 overflow-hidden rounded-2xl bg-white opacity-0 shadow-xl ring-1 ring-slate-200 transition-all duration-200 motion-reduce:transition-none dark:bg-slate-900 dark:ring-slate-800"
    >
        <button
            type="button"
            id="closeDeleteModal"
            title="Tutup"
            aria-label="Tutup"
            class="absolute right-3 top-3 inline-flex size-8 items-center justify-center rounded-full text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 dark:hover:bg-white/5 dark:hover:text-slate-200 dark:focus-visible:ring-slate-700"
        >
            <span class="icon-[ph--x-bold] size-4"></span>
        </button>

        <div class="px-6 pb-5 pt-7 text-center">
            <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400">
                <span class="icon-[ph--trash-bold] size-6"></span>
            </div>

            <h3 id="deleteModalTitle" class="mt-4 text-base font-semibold text-slate-900 dark:text-white">
                Hapus data ini?
            </h3>

            <p id="deleteModalDescription" class="mt-1.5 text-sm leading-6 text-slate-500 dark:text-slate-400">
                Data yang dihapus tidak dapat dikembalikan.
            </p>

            <p
                id="deleteModalItem"
                class="mt-4 hidden break-words rounded-xl bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 ring-1 ring-inset ring-slate-200 dark:bg-white/5 dark:text-slate-200 dark:ring-slate-700"
            ></p>
        </div>

        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50 px-6 py-3 dark:border-slate-800 dark:bg-white/[0.02] sm:flex-row sm:justify-end">
            <button
                type="button"
                id="cancelDelete"
                class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:focus-visible:ring-slate-700"
            >
                Batal
            </button>

            <form id="globalDeleteForm" method="post" action="" class="contents">
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input
                        type="hidden"
                        name="<?= $this->security->get_csrf_token_name(); ?>"
                        value="<?= $this->security->get_csrf_hash(); ?>"
                    >
                <?php endif; ?>

                <button
                    type="submit"
                    id="confirmDelete"
                    class="inline-flex items-center justify-center gap-2 rounded-full bg-rose-600 px-5 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-rose-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-600/25 disabled:cursor-not-allowed disabled:opacity-70"
                >
                    <span class="icon-[ph--trash-bold] size-4"></span>
                    <span id="confirmDeleteLabel">Ya, hapus</span>
                </button>
            </form>
        </div>
    </div>
</div>

<div
    id="globalConfirmModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center overflow-y-auto p-4"
    role="alertdialog"
    aria-modal="true"
    aria-hidden="true"
    aria-labelledby="confirmModalTitle"
    aria-describedby="confirmModalDescription"
>
    <!-- Backdrop -->
    <div
        id="confirmModalBackdrop"
        class="absolute inset-0 bg-slate-900/50 opacity-0 transition-opacity duration-200 motion-reduce:transition-none"
    ></div>

    <!-- Panel -->
    <div
        id="confirmModalContent"
        class="relative z-10 w-full max-w-sm translate-y-2 scale-95 overflow-hidden rounded-2xl bg-white opacity-0 shadow-xl ring-1 ring-slate-200 transition-all duration-200 motion-reduce:transition-none dark:bg-slate-900 dark:ring-slate-800"
    >

        <!-- Tombol tutup -->
        <button
            type="button"
            id="closeConfirmModal"
            title="Tutup"
            aria-label="Tutup"
            class="absolute right-3 top-3 inline-flex size-8 items-center justify-center rounded-full text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 dark:hover:bg-white/5 dark:hover:text-slate-200 dark:focus-visible:ring-slate-700"
        >
            <span class="icon-[ph--x-bold] size-4"></span>
        </button>

        <!-- Isi -->
        <div class="px-6 pb-6 pt-8 text-center">

            <!-- Halo + ikon: warna diatur JS lewat data-confirm-tone -->
            <div
                id="confirmModalHalo"
                class="mx-auto flex size-12 items-center justify-center rounded-full bg-emerald-50 dark:bg-emerald-400/10"
            >
                <div
                    id="confirmModalIconWrap"
                    class="flex items-center justify-center text-emerald-700 dark:text-emerald-300"
                    aria-hidden="true"
                >
                    <span data-icon-key="question" class="flex"><span class="icon-[ph--question-bold] size-6"></span></span>
                    <span data-icon-key="check"    class="hidden"><span class="icon-[ph--check-circle-bold] size-6"></span></span>
                    <span data-icon-key="key"      class="hidden"><span class="icon-[ph--key-bold] size-6"></span></span>
                    <span data-icon-key="sync"     class="hidden"><span class="icon-[ph--arrows-clockwise-bold] size-6"></span></span>
                    <span data-icon-key="save"     class="hidden"><span class="icon-[ph--floppy-disk-bold] size-6"></span></span>
                    <span data-icon-key="logout"   class="hidden"><span class="icon-[ph--sign-out-bold] size-6"></span></span>
                    <span data-icon-key="warning"  class="hidden"><span class="icon-[ph--warning-bold] size-6"></span></span>
                    <span data-icon-key="trash"    class="hidden"><span class="icon-[ph--trash-bold] size-6"></span></span>
                </div>
            </div>

            <h3
                id="confirmModalTitle"
                class="mt-4 text-base font-semibold tracking-tight text-slate-900 dark:text-white"
            >
                Lanjutkan tindakan ini?
            </h3>

            <p
                id="confirmModalDescription"
                class="mt-1.5 text-sm leading-6 text-slate-500 dark:text-slate-400"
            >
                Pastikan data sudah benar sebelum melanjutkan.
            </p>

            <!-- Nama item (opsional, ditampilkan JS bila ada data-confirm-item) -->
            <p
                id="confirmModalItem"
                class="mt-4 hidden break-words rounded-xl bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 ring-1 ring-inset ring-slate-200 dark:bg-white/5 dark:text-slate-200 dark:ring-slate-700"
            ></p>

        </div>

        <!-- Aksi -->
        <div class="grid grid-cols-2 gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4 dark:border-slate-800 dark:bg-white/[0.02] sm:flex sm:justify-end">

            <button
                type="button"
                id="cancelConfirm"
                class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:focus-visible:ring-slate-700"
            >
                Batal
            </button>

            <button
                type="button"
                id="okConfirm"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-emerald-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/25 disabled:cursor-not-allowed disabled:opacity-70"
            >
                Ya, lanjutkan
            </button>

        </div>
    </div>
</div>

<!-- Tema (terang / gelap / sistem) -->
<script>
(function () {
    'use strict';

    var KEY = 'psb-admin-theme';
    var root = document.documentElement;
    var meta = document.querySelector('meta[name="theme-color"]');
    var mq = window.matchMedia('(prefers-color-scheme: dark)');
    var options = document.querySelectorAll('[data-theme-value]');

    function getMode() {
        try { return localStorage.getItem(KEY) || 'system'; } catch (e) { return 'system'; }
    }

    function apply(mode) {
        var dark = mode === 'dark' || (mode === 'system' && mq.matches);

        root.classList.toggle('dark', dark);
        root.style.colorScheme = dark ? 'dark' : 'light';
        if (meta) meta.setAttribute('content', dark ? '#0f172a' : '#ffffff');

        options.forEach(function (option) {
            option.setAttribute('aria-checked', option.getAttribute('data-theme-value') === mode ? 'true' : 'false');
        });
    }

    function setMode(mode) {
        try { localStorage.setItem(KEY, mode); } catch (e) {}
        apply(mode);
    }

    options.forEach(function (option) {
        option.addEventListener('click', function () {
            setMode(option.getAttribute('data-theme-value'));

            var menu = document.getElementById('theme-menu');
            if (menu) menu.classList.add('hidden');
            document.querySelectorAll('[data-dropdown-toggle="theme-menu"]').forEach(function (btn) {
                btn.setAttribute('aria-expanded', 'false');
            });
        });
    });

    var onSystemChange = function () {
        if (getMode() === 'system') apply('system');
    };
    if (mq.addEventListener) mq.addEventListener('change', onSystemChange);
    else if (mq.addListener) mq.addListener(onSystemChange);

    window.addEventListener('storage', function (event) {
        if (event.key === KEY) apply(getMode());
    });

    apply(getMode());
})();
</script>

<!-- Dropdown generik -->
<script>
(function () {
    'use strict';

    function closeAll(except) {
        document.querySelectorAll('[data-dropdown-menu]').forEach(function (menu) {
            if (menu === except) return;
            menu.classList.add('hidden');
        });
        document.querySelectorAll('[data-dropdown-toggle]').forEach(function (btn) {
            if (except && btn.getAttribute('data-dropdown-toggle') === except.id) return;
            btn.setAttribute('aria-expanded', 'false');
        });
    }

    window.psbCloseDropdowns = function () { closeAll(null); };

    document.addEventListener('click', function (event) {
        var toggle = event.target.closest('[data-dropdown-toggle]');

        if (toggle) {
            var menu = document.getElementById(toggle.getAttribute('data-dropdown-toggle'));
            if (!menu) return;

            var willOpen = menu.classList.contains('hidden');
            closeAll(menu);
            menu.classList.toggle('hidden', !willOpen);
            toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            return;
        }

        if (!event.target.closest('[data-dropdown-menu]')) closeAll(null);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        var openToggle = document.querySelector('[data-dropdown-toggle][aria-expanded="true"]');
        closeAll(null);
        if (openToggle) openToggle.focus();
    });
})();
</script>

<!-- Modal konfirmasi umum -->
<script>
(() => {
    const modal = document.getElementById('globalConfirmModal');
    if (!modal) return;

    const $ = (id) => document.getElementById(id);
    const backdrop  = $('confirmModalBackdrop');
    const content   = $('confirmModalContent');
    const halo      = $('confirmModalHalo');
    const iconWrap  = $('confirmModalIconWrap');
    const titleEl   = $('confirmModalTitle');
    const descEl    = $('confirmModalDescription');
    const itemEl    = $('confirmModalItem');
    const cancelBtn = $('cancelConfirm');
    const closeBtn  = $('closeConfirmModal');
    const okBtn     = $('okConfirm');
    const icons     = modal.querySelectorAll('[data-icon-key]');

    const defaults = {
        title: titleEl.textContent.trim(),
        desc:  descEl.textContent.trim(),
        label: okBtn.textContent.trim(),
    };

    const baseHalo = 'mx-auto flex size-12 items-center justify-center rounded-full ';
    const baseIcon = 'flex items-center justify-center ';
    const baseBtn  = 'inline-flex items-center justify-center gap-2 rounded-full px-5 py-2 text-sm font-medium text-white shadow-sm transition-colors focus:outline-none focus-visible:ring-4 disabled:cursor-not-allowed disabled:opacity-70 ';

    const tones = {
        brand: {
            halo: 'bg-emerald-50 dark:bg-emerald-400/10',
            icon: 'text-emerald-700 dark:text-emerald-300',
            btn:  'bg-emerald-800 hover:bg-emerald-900 focus-visible:ring-emerald-700/25',
        },
        emerald: {
            halo: 'bg-emerald-50 dark:bg-emerald-400/10',
            icon: 'text-emerald-700 dark:text-emerald-300',
            btn:  'bg-emerald-800 hover:bg-emerald-900 focus-visible:ring-emerald-700/25',
        },
        rose: {
            halo: 'bg-rose-50 dark:bg-rose-500/15',
            icon: 'text-rose-600 dark:text-rose-400',
            btn:  'bg-rose-600 hover:bg-rose-700 focus-visible:ring-rose-600/25',
        },
        amber: {
            halo: 'bg-amber-50 dark:bg-amber-500/15',
            icon: 'text-amber-600 dark:text-amber-400',
            btn:  'bg-amber-600 hover:bg-amber-700 focus-visible:ring-amber-600/25',
        },
    };

    const approved = new WeakSet();
    let pending = null;
    let lastFocus = null;

    const open = (d) => {
        lastFocus = document.activeElement;
        const tone = tones[d.confirmTone] || tones.brand;

        halo.className     = baseHalo + tone.halo;
        iconWrap.className = baseIcon + tone.icon;
        okBtn.className    = baseBtn + tone.btn;

        const key = d.confirmIcon || 'question';
        icons.forEach((el) => {
            const on = el.dataset.iconKey === key;
            el.classList.toggle('hidden', !on);
            el.classList.toggle('flex', on);
        });

        titleEl.textContent = d.confirmTitle   || defaults.title;
        descEl.textContent  = d.confirmMessage || defaults.desc;
        itemEl.textContent  = d.confirmName    || '';
        itemEl.classList.toggle('hidden', !d.confirmName);

        okBtn.disabled    = false;
        okBtn.textContent = d.confirmLabel || defaults.label;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            content.classList.remove('opacity-0', 'scale-95', 'translate-y-2');
        });
        cancelBtn.focus();
    };

    const close = (immediate = false) => {
        pending = null;
        backdrop.classList.add('opacity-0');
        content.classList.add('opacity-0', 'scale-95', 'translate-y-2');

        const finish = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            if (lastFocus && !immediate) lastFocus.focus();
        };
        immediate ? finish() : setTimeout(finish, 200);
    };

    // Cegat submit form yang menggunakan konfirmasi umum atau reset akses.
    document.addEventListener('submit', (e) => {
        const form = e.target;

        if (approved.has(form)) {
            approved.delete(form);
            return;
        }

        const src = (e.submitter && (
            e.submitter.hasAttribute('data-confirm') ||
            e.submitter.hasAttribute('data-confirm-reset')
        ))
            ? e.submitter
            : (
                form.hasAttribute('data-confirm') ||
                form.hasAttribute('data-confirm-reset')
            )
                ? form
                : null;

        if (!src) return;

        e.preventDefault();

        pending = {
            form,
            submitter: e.submitter || null
        };

        open({
            confirmTitle: src.dataset.confirmTitle,
            confirmMessage: src.dataset.confirmText,
            confirmLabel: src.dataset.confirmButton,
            confirmTone: src.dataset.confirmTone || 'amber',
            confirmIcon: src.dataset.confirmIcon || 'warning'
        });
    });

    // Konfirmasi logout
    document.addEventListener('click', (e) => {
        const tombol = e.target.closest('[data-confirm-logout]');
        if (!tombol) return;

        e.preventDefault();
        if (window.psbCloseDropdowns) window.psbCloseDropdowns();

        pending = { logoutUrl: tombol.href };

        open({
            confirmTitle: 'Yakin ingin keluar?',
            confirmMessage: 'Sesi administrator Anda akan diakhiri. Pastikan pekerjaan Anda sudah selesai.',
            confirmLabel: 'Ya, keluar',
            confirmTone: 'rose',
            confirmIcon: 'key'
        });
    });

    okBtn.addEventListener('click', () => {
        if (!pending) return;

        if (pending.logoutUrl) {
            okBtn.disabled = true;
            okBtn.textContent = 'Keluar...';
            window.location.href = pending.logoutUrl;
            return;
        }

        const { form, submitter } = pending;

        if (!form.checkValidity()) {
            close();
            form.reportValidity();
            return;
        }

        // Simpan referensi sebelum modal ditutup.
        pending = null;

        okBtn.disabled = true;
        okBtn.textContent = 'Memproses...';

        approved.add(form);

        // Submit form asli, termasuk seluruh hidden input CSRF.
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit(submitter || undefined);
        } else {
            approved.delete(form);
            HTMLFormElement.prototype.submit.call(form);
        }
    });

    cancelBtn.addEventListener('click', () => close());
    closeBtn.addEventListener('click', () => close());
    backdrop.addEventListener('click', () => close());

    document.addEventListener('keydown', (e) => {
        if (modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') close();

        if (e.key === 'Tab') {
            const f = modal.querySelectorAll('button:not([disabled])');
            if (!f.length) return;
            const first = f[0], last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    window.addEventListener('pageshow', (e) => {
        if (e.persisted && !modal.classList.contains('hidden')) close(true);
    });
})();
</script>

<!-- Modal hapus -->
<script>

(() => {
    'use strict';

    const modal = document.getElementById('globalDeleteModal');
    if (!modal) return;

    const $ = (id) => document.getElementById(id);

    const backdrop   = $('deleteModalBackdrop');
    const content    = $('deleteModalContent');
    const form       = $('globalDeleteForm');
    const titleEl    = $('deleteModalTitle');
    const descEl     = $('deleteModalDescription');
    const itemEl     = $('deleteModalItem');
    const cancelBtn  = $('cancelDelete');
    const closeBtn   = $('closeDeleteModal');
    const confirmBtn = $('confirmDelete');
    const labelEl    = $('confirmDeleteLabel');

    const defaults = {
        title: titleEl.textContent.trim(),
        desc: descEl.textContent.trim(),
        label: labelEl.textContent.trim()
    };

    let lastFocus = null;
    let submitting = false;

    const open = (data) => {
        if (submitting) return;

        lastFocus = document.activeElement;

        form.action = data.deleteUrl || '';

        titleEl.textContent = data.deleteTitle || defaults.title;
        descEl.textContent = data.deleteMessage || defaults.desc;
        itemEl.textContent = data.deleteName || '';

        itemEl.classList.toggle('hidden', !data.deleteName);

        confirmBtn.disabled = false;
        labelEl.textContent = defaults.label;

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            content.classList.remove(
                'opacity-0',
                'scale-95',
                'translate-y-2'
            );
        });

        cancelBtn.focus();
    };

    const close = () => {
        if (submitting) return;

        backdrop.classList.add('opacity-0');

        content.classList.add(
            'opacity-0',
            'scale-95',
            'translate-y-2'
        );

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');

            document.body.classList.remove('overflow-hidden');

            if (lastFocus) lastFocus.focus();
        }, 200);
    };

    // Tangkap tombol hapus global.
    document.addEventListener('click', (e) => {
        const trigger = e.target.closest(
            '[data-delete-url], [data-confirm-delete]'
        );

        if (!trigger || !trigger.dataset.deleteUrl) return;

        e.preventDefault();

        open(trigger.dataset);
    });

    // Tombol batal dan tutup.
    cancelBtn.addEventListener('click', close);
    closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', close);

    // Keyboard.
    document.addEventListener('keydown', (e) => {
        if (modal.classList.contains('hidden')) return;

        if (e.key === 'Escape') {
            close();
        }

        if (e.key === 'Tab') {
            const buttons = modal.querySelectorAll(
                'button:not([disabled])'
            );

            if (!buttons.length) return;

            const first = buttons[0];
            const last = buttons[buttons.length - 1];

            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (
                !e.shiftKey &&
                document.activeElement === last
            ) {
                e.preventDefault();
                first.focus();
            }
        }
    });

    // Submit penghapusan.
    form.addEventListener('submit', (e) => {
        if (submitting) {
            e.preventDefault();
            return;
        }

        if (!form.action || !form.checkValidity()) {
            e.preventDefault();
            return;
        }

        submitting = true;

        confirmBtn.disabled = true;
        labelEl.textContent = 'Menghapus...';
    });

    // Reset jika halaman dipulihkan dari BFCache.
    window.addEventListener('pageshow', () => {
        submitting = false;

        confirmBtn.disabled = false;
        labelEl.textContent = defaults.label;

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        backdrop.classList.add('opacity-0');

        content.classList.add(
            'opacity-0',
            'scale-95',
            'translate-y-2'
        );

        document.body.classList.remove('overflow-hidden');
    });

})();
</script>

<?php
$flash_success   = $this->session->flashdata('success');
$flash_error     = $this->session->flashdata('error');
$flash_warning   = $this->session->flashdata('warning');
$flash_info      = $this->session->flashdata('info');
$settings_errors = $this->session->flashdata('settings_errors');

$flash_message = '';
$flash_type    = 'success';
$flash_title   = '';

if (!empty($settings_errors) && is_array($settings_errors)) {
    $messages = [];

    foreach ($settings_errors as $error) {
        if (is_string($error) && trim(strip_tags($error)) !== '') {
            $messages[] = trim(strip_tags($error));
        }
    }

    if (!empty($messages)) {
        $flash_title   = 'Setelan belum tersimpan';
        $flash_message = implode("\n", $messages);
        $flash_type    = 'error';
    }
} elseif (!empty($flash_error)) {
    $flash_message = (string) $flash_error;
    $flash_type    = 'error';
} elseif (!empty($flash_success)) {
    $flash_message = (string) $flash_success;
    $flash_type    = 'success';
} elseif (!empty($flash_warning)) {
    $flash_message = (string) $flash_warning;
    $flash_type    = 'warning';
} elseif (!empty($flash_info)) {
    $flash_message = (string) $flash_info;
    $flash_type    = 'info';
}
?>

<!-- Data flash: dibaca saat halaman dimuat dan setelah navigasi AJAX -->
<div id="flash-data" hidden
     data-type="<?= html_escape($flash_type); ?>"
     data-title="<?= html_escape($flash_title); ?>"
     data-message="<?= html_escape($flash_message); ?>"></div>

<script>
(function () {
    'use strict';

    window.psbFlashAlert = function (type, title, text) {
        var main = document.querySelector('#admin-main-shell main') || document.querySelector('main');
        if (!main) return;
        main.querySelectorAll('[data-admin-flash-alert]').forEach(function (el) { el.remove(); });

        var kind = ['success', 'error', 'warning', 'info'].indexOf(type) >= 0 ? type : 'success';
        var styles = {
            success: ['border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-400/20 dark:bg-emerald-500/10 dark:text-emerald-200', 'icon-[ph--check-circle-fill] text-emerald-600 dark:text-emerald-400'],
            error:   ['border-rose-200 bg-rose-50 text-rose-900 dark:border-rose-400/20 dark:bg-rose-500/10 dark:text-rose-200', 'icon-[ph--warning-circle-fill] text-rose-600 dark:text-rose-400'],
            warning: ['border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-400/20 dark:bg-amber-500/10 dark:text-amber-200', 'icon-[ph--warning-fill] text-amber-600 dark:text-amber-400'],
            info:    ['border-sky-200 bg-sky-50 text-sky-900 dark:border-sky-400/20 dark:bg-sky-500/10 dark:text-sky-200', 'icon-[ph--info-fill] text-sky-600 dark:text-sky-400']
        };
        var box = document.createElement('div');
        box.className = 'admin-flash-message mb-5 flex items-center gap-2.5 rounded-lg border px-3.5 py-2 text-sm ' + styles[kind][0];
        box.setAttribute('role', kind === 'error' ? 'alert' : 'status');
        box.setAttribute('data-admin-flash-alert', '');

        var icon = document.createElement('span');
        icon.className = styles[kind][1] + ' size-5 shrink-0';
        icon.setAttribute('aria-hidden', 'true');
        box.appendChild(icon);

        var body = document.createElement('p');
        body.className = 'min-w-0 flex-1 whitespace-pre-line';
        body.textContent = text || title || '';
        box.appendChild(body);

        var close = document.createElement('button');
        close.type = 'button';
        close.className = 'ml-1 inline-flex size-7 shrink-0 items-center justify-center rounded-full text-current/70 transition hover:bg-black/5 hover:text-current focus:outline-none focus-visible:ring-2 focus-visible:ring-current dark:hover:bg-white/10';
        close.setAttribute('aria-label', 'Tutup alert');
        close.innerHTML = '<span class="icon-[ph--x-bold] size-3.5" aria-hidden="true"></span>';
        close.addEventListener('click', function () { box.remove(); });
        box.appendChild(close);

        var breadcrumb = main.querySelector('nav[aria-label="Breadcrumb"]');
        var pageHeading = breadcrumb ? breadcrumb.closest('section') : null;
        if (!pageHeading) {
            var heading = main.querySelector('h1, h2');
            pageHeading = heading ? heading.closest('section, header') : null;
        }

        if (pageHeading && pageHeading.parentNode) {
            pageHeading.parentNode.insertBefore(box, pageHeading.nextSibling);
        } else {
            main.insertBefore(box, main.firstChild);
        }
    };

    window.psbShowFlash = function (el) {
        if (!el) return;
        var message = el.getAttribute('data-message') || '';
        if (message === '') return;
        window.psbFlashAlert(el.getAttribute('data-type'), el.getAttribute('data-title'), message);
    };

    document.addEventListener('DOMContentLoaded', function () {
        window.psbShowFlash(document.getElementById('flash-data'));
    });
})();
</script>

<!-- Sidebar + navigasi AJAX -->
<script>
(function () {
    'use strict';

    var root = document.documentElement;
    var sidebar = document.getElementById('admin-sidebar');
    var backdrop = document.getElementById('admin-sidebar-backdrop');
    var openButton = document.getElementById('admin-sidebar-open');
    var closeButton = document.getElementById('admin-sidebar-close');
    var collapseButton = document.getElementById('admin-sidebar-collapse');
    var collapseIcon = document.getElementById('admin-sidebar-collapse-icon');
    var mainShell = document.getElementById('admin-main-shell');
    var progressBar = document.getElementById('nav-progress');
    var storageKey = 'psb-admin-sidebar-collapsed';
    var desktopQuery = window.matchMedia('(min-width: 1024px)');
    var navigating = false;

    if (!sidebar || !mainShell) return;

    /* =========================================================
       Helper
       ========================================================= */
    function splitClasses(value) {
        return (value || '').split(/\s+/).filter(Boolean);
    }

    function isCollapsed() {
        return root.classList.contains('sb-collapsed');
    }

    function isIconOnly() {
        return desktopQuery.matches && isCollapsed();
    }

    // Tukar class aktif/idle berdasarkan data-active-class dan data-idle-class.
    function applyState(el, active) {
        var activeClasses = splitClasses(el.getAttribute('data-active-class'));
        var idleClasses = splitClasses(el.getAttribute('data-idle-class'));

        activeClasses.concat(idleClasses).forEach(function (name) {
            el.classList.remove(name);
        });
        (active ? activeClasses : idleClasses).forEach(function (name) {
            el.classList.add(name);
        });
    }

    // Saat mode ikon: semua grup tertutup. Selain itu: buka grup yang berisi halaman aktif.
    function syncGroups() {
        var iconOnly = isIconOnly();

        sidebar.querySelectorAll('details.sidebar-group').forEach(function (group) {
            if (iconOnly) {
                group.removeAttribute('open');
            } else if (group.getAttribute('data-group-active') === '1') {
                group.setAttribute('open', '');
            }
        });
    }

    /* =========================================================
       Progress bar navigasi
       ========================================================= */
    var progressTimer = null;

    function progressStart() {
        if (!progressBar) return;
        clearTimeout(progressTimer);
        progressBar.style.transition = 'none';
        progressBar.style.transform = 'scaleX(0)';
        progressBar.style.opacity = '1';
        void progressBar.offsetWidth;
        progressBar.style.transition = 'transform 1.4s cubic-bezier(.1,.7,.2,1)';
        progressBar.style.transform = 'scaleX(.85)';
    }

    function progressDone() {
        if (!progressBar) return;
        progressBar.style.transition = 'transform .2s ease-out, opacity .3s ease .2s';
        progressBar.style.transform = 'scaleX(1)';
        progressBar.style.opacity = '0';
        progressTimer = setTimeout(function () {
            progressBar.style.transition = 'none';
            progressBar.style.transform = 'scaleX(0)';
        }, 600);
    }

    /* =========================================================
       Sidebar: collapse, buka, tutup
       ========================================================= */
    function setCollapsed(collapsed, persist) {
        root.classList.toggle('sb-collapsed', collapsed);

        if (collapseButton) {
            var label = collapsed ? 'Perlebar sidebar' : 'Ciutkan sidebar';
            collapseButton.setAttribute('aria-label', label);
            collapseButton.setAttribute('title', label);
        }
        if (collapseIcon) {
            collapseIcon.classList.toggle('rotate-180', collapsed);
        }

        syncGroups();

        if (persist) {
            try { localStorage.setItem(storageKey, collapsed ? '1' : '0'); } catch (e) {}
        }
    }

    function openSidebar() {
        if (!backdrop) return;
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (openButton) openButton.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        if (!backdrop) return;
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        if (openButton) openButton.setAttribute('aria-expanded', 'false');
    }

    if (openButton) openButton.addEventListener('click', openSidebar);
    if (closeButton) closeButton.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);

    if (collapseButton) {
        collapseButton.addEventListener('click', function () {
            setCollapsed(!isCollapsed(), true);
        });
    }

    // Mode ikon: klik grup melebarkan sidebar agar submenu tetap mudah diakses.
    sidebar.querySelectorAll('.sidebar-group > summary').forEach(function (summary) {
        summary.addEventListener('click', function (event) {
            if (isIconOnly()) {
                event.preventDefault();
                setCollapsed(false, true);
                summary.parentElement.setAttribute('open', '');
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeSidebar();
    });

    // Sinkronkan kondisi awal (class sb-collapsed sudah dipasang di <head>).
    setCollapsed(isCollapsed(), false);

    // Aktifkan kembali transisi setelah kondisi awal terpasang.
    requestAnimationFrame(function () {
        requestAnimationFrame(function () {
            root.classList.remove('no-anim');
        });
    });

    function onDesktopChange(event) {
        if (!event.matches) closeSidebar();
        syncGroups();
    }
    if (desktopQuery.addEventListener) {
        desktopQuery.addEventListener('change', onDesktopChange);
    } else {
        desktopQuery.addListener(onDesktopChange);
    }

    /* =========================================================
       Sinkronisasi status aktif sidebar setelah navigasi AJAX
       ========================================================= */
    function updateSidebar(doc) {
        var incomingSidebar = doc.getElementById('admin-sidebar');
        if (!incomingSidebar) return;

        var incomingLinks = {};
        incomingSidebar.querySelectorAll('[data-nav-link]').forEach(function (item) {
            incomingLinks[item.getAttribute('href')] = item;
        });

        sidebar.querySelectorAll('[data-nav-link]').forEach(function (link) {
            var match = incomingLinks[link.getAttribute('href')];
            if (!match) return;

            var active = match.hasAttribute('aria-current');

            applyState(link, active);

            if (active) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });

        var incomingGroups = {};
        incomingSidebar.querySelectorAll('details.sidebar-group').forEach(function (item) {
            incomingGroups[item.getAttribute('data-group')] = item;
        });

        sidebar.querySelectorAll('details.sidebar-group').forEach(function (group) {
            var match = incomingGroups[group.getAttribute('data-group')];
            if (!match) return;

            var active = match.getAttribute('data-group-active') === '1';
            var summary = group.querySelector('summary');

            group.setAttribute('data-group-active', active ? '1' : '0');
            if (summary) applyState(summary, active);
            if (active && !isIconOnly()) group.setAttribute('open', '');
        });
    }

    /* =========================================================
       Navigasi AJAX
       ========================================================= */
    function executeScripts(container) {
        Array.from(container.querySelectorAll('script')).forEach(function (oldScript) {
            var newScript = document.createElement('script');

            Array.from(oldScript.attributes).forEach(function (attribute) {
                newScript.setAttribute(attribute.name, attribute.value);
            });

            newScript.textContent = oldScript.textContent;
            oldScript.replaceWith(newScript);
        });
    }

    async function navigate(url, addHistory) {
        if (navigating) return;

        navigating = true;
        root.setAttribute('aria-busy', 'true');
        progressStart();

        try {
            var response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            var finalUrl = response.url || url;

            var html = await response.text();
            var doc = new DOMParser().parseFromString(html, 'text/html');

            var incomingShell = doc.getElementById('admin-main-shell');
            var incomingMain = incomingShell ? incomingShell.querySelector('main') : null;
            var currentMain = mainShell.querySelector('main');

            // Bukan halaman admin (mis. diarahkan ke login): pakai navigasi normal.
            if (!incomingMain || !currentMain) {
                window.location.href = finalUrl;
                return;
            }

            if (window.psbCloseDropdowns) window.psbCloseDropdowns();

            currentMain.replaceChildren.apply(
                currentMain,
                Array.from(incomingMain.childNodes).map(function (node) {
                    return document.importNode(node, true);
                })
            );

            // Animasi masuk singkat.
            currentMain.classList.add('opacity-0', 'translate-y-2');
            void currentMain.offsetWidth;
            currentMain.classList.remove('opacity-0', 'translate-y-2');

            var currentTitle = mainShell.querySelector('header h1');
            var incomingTitle = incomingShell.querySelector('header h1');
            if (currentTitle && incomingTitle) {
                currentTitle.textContent = incomingTitle.textContent;
            }

            updateSidebar(doc);

            if (doc.title) document.title = doc.title;

            if (addHistory) {
                history.pushState({ ajaxNavigation: true }, '', finalUrl);
            }

            executeScripts(currentMain);

            // Tampilkan pesan flash dari halaman baru (berada di luar <main>).
            if (window.psbShowFlash) window.psbShowFlash(doc.getElementById('flash-data'));

            window.scrollTo({ top: 0, behavior: 'instant' });
        } catch (error) {
            console.error('Navigasi halaman gagal:', error);
            window.location.href = url;
        } finally {
            navigating = false;
            root.removeAttribute('aria-busy');
            progressDone();
        }
    }

    function handleAdminNavigation(event, link, closeMobileSidebar) {
        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            link.target === '_blank' ||
            link.hasAttribute('download')
        ) {
            return;
        }

        var rawHref = link.getAttribute('href') || '';
        if (rawHref === '' || rawHref.charAt(0) === '#') return;

        var url = new URL(link.href, window.location.href);

        if (url.origin !== window.location.origin) return;

        // Logout ditangani modal konfirmasi.
        if (/\/logout\/?$/.test(url.pathname)) return;

        event.preventDefault();

        if (closeMobileSidebar && !desktopQuery.matches) closeSidebar();

        if (
            url.pathname.replace(/\/+$/, '') === window.location.pathname.replace(/\/+$/, '') &&
            url.search === window.location.search
        ) {
            return;
        }

        navigate(url.href, true);
    }

    sidebar.addEventListener('click', function (event) {
        var link = event.target.closest('a[href]');
        if (!link || !sidebar.contains(link)) return;
        handleAdminNavigation(event, link, true);
    });

    // Tab dalam modul yang sama hanya mengganti konten main, sidebar tetap terpasang.
    mainShell.addEventListener('click', function (event) {
        var link = event.target.closest('a[data-admin-ajax-nav][href]');
        if (!link || !mainShell.contains(link)) return;
        handleAdminNavigation(event, link, false);
    });

    window.addEventListener('popstate', function () {
        navigate(window.location.href, false);
    });
})();
</script>
<script>
/* Sortir tabel admin dari judul kolom; kolom nomor urut dan aksi dibiarkan tetap. */
(function () {
    'use strict';

    var collator = new Intl.Collator('id', { numeric: true, sensitivity: 'base' });
    var monthMap = {
        jan: 0, januari: 0, feb: 1, februari: 1, mar: 2, maret: 2,
        apr: 3, april: 3, mei: 4, jun: 5, juni: 5, jul: 6, juli: 6,
        agu: 7, agustus: 7, sep: 8, september: 8, okt: 9, oktober: 9,
        nov: 10, november: 10, des: 11, desember: 11
    };

    function labelOf(th) {
        var copy = th.cloneNode(true);
        copy.querySelectorAll('[data-sort-indicator], .icon-\\[ph--caret-up-bold\\], .icon-\\[ph--caret-down-bold\\], .icon-\\[ph--arrows-down-up-bold\\]').forEach(function (node) { node.remove(); });
        return (copy.textContent || '').replace(/\s+/g, ' ').trim();
    }

    function excluded(th) {
        if (th.hasAttribute('data-sort-exclude') || th.querySelector('input, button, a')) return true;
        var label = labelOf(th).toLocaleLowerCase('id').replace(/[.:]/g, '').trim();
        return ['aksi', 'tindakan', 'opsi', 'no', '#', 'nomor urut', 'urutan', ''].indexOf(label) !== -1;
    }

    function isSequenceHeader(th) {
        var label = labelOf(th).toLocaleLowerCase('id').replace(/[.:]/g, '').trim();
        return ['no', '#', 'nomor urut', 'urutan'].indexOf(label) !== -1;
    }

    function dateValue(text) {
        var iso = text.match(/\b(\d{4})-(\d{1,2})-(\d{1,2})(?:[ t](\d{1,2}):(\d{2})(?::(\d{2}))?)?/i);
        if (iso) return new Date(+iso[1], +iso[2] - 1, +iso[3], +(iso[4] || 0), +(iso[5] || 0), +(iso[6] || 0)).getTime();

        var dmy = text.match(/\b(\d{1,2})[ ./-]([a-zA-Z]+|\d{1,2})[ ./-](\d{4})(?:\s+(\d{1,2}):(\d{2})(?::(\d{2}))?)?/i);
        if (!dmy) return null;
        var month = /^\d+$/.test(dmy[2]) ? (+dmy[2] - 1) : monthMap[dmy[2].toLocaleLowerCase('id')];
        if (month === undefined || month < 0 || month > 11) return null;
        return new Date(+dmy[3], month, +dmy[1], +(dmy[4] || 0), +(dmy[5] || 0), +(dmy[6] || 0)).getTime();
    }

    function sortableValue(cell) {
        if (!cell) return '';
        if (cell.hasAttribute('data-sort-value')) return cell.getAttribute('data-sort-value');
        var time = cell.querySelector('time[datetime]');
        if (time) return time.getAttribute('datetime');
        var text = (cell.innerText || cell.textContent || '').replace(/\s+/g, ' ').trim();
        var date = dateValue(text);
        if (date !== null && !Number.isNaN(date)) return date;

        var numeric = text.replace(/\s/g, '').replace(/^(rp|idr|usd)/i, '').replace(/%$/, '');
        if (/^[+-]?[\d.,]+$/.test(numeric)) {
            if (numeric.indexOf(',') !== -1 && numeric.indexOf('.') !== -1) {
                numeric = numeric.lastIndexOf(',') > numeric.lastIndexOf('.')
                    ? numeric.replace(/\./g, '').replace(',', '.')
                    : numeric.replace(/,/g, '');
            } else if (/^[-+]?\d{1,3}(\.\d{3})+$/.test(numeric)) {
                numeric = numeric.replace(/\./g, '');
            } else if (numeric.indexOf(',') !== -1) {
                numeric = numeric.replace(',', '.');
            }
            var number = Number(numeric);
            if (Number.isFinite(number)) return number;
        }
        return text;
    }

    function compareValues(a, b) {
        if (typeof a === 'number' && typeof b === 'number') return a - b;
        return collator.compare(String(a), String(b));
    }

    function updateIndicator(th, direction) {
        th.setAttribute('aria-sort', direction || 'none');
        var icon = th.querySelector('[data-sort-indicator]');
        if (!icon) return;
        icon.className = direction === 'ascending'
            ? 'icon-[ph--caret-up-bold] mr-1.5 inline-block size-3.5 align-middle text-emerald-700 dark:text-emerald-300'
            : direction === 'descending'
                ? 'icon-[ph--caret-down-bold] mr-1.5 inline-block size-3.5 align-middle text-emerald-700 dark:text-emerald-300'
                : 'icon-[ph--arrows-down-up-bold] mr-1.5 inline-block size-3.5 align-middle text-slate-400 dark:text-slate-500';
    }

    function sortBy(th) {
        var table = th.closest('table');
        var body = table && table.tBodies.length ? table.tBodies[0] : null;
        if (!body) return;

        var column = Array.prototype.indexOf.call(th.parentNode.children, th);
        var direction = th.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending';
        var rows = Array.prototype.slice.call(body.rows).filter(function (row) {
            return !row.hasAttribute('data-sort-ignore') && row.cells.length > column && !row.cells[0].hasAttribute('colspan');
        });
        var fixedRows = Array.prototype.slice.call(body.rows).filter(function (row) {
            return row.hasAttribute('data-sort-ignore') || !row.cells.length || row.cells[0].hasAttribute('colspan');
        });

        var sequenceAttribute = table.getAttribute('data-sort-sequence-column');
        var sequenceColumn = sequenceAttribute === null ? -1 : parseInt(sequenceAttribute, 10);
        var sequenceStart = 1;
        if (sequenceColumn >= 0 && rows.length && rows[0].cells[sequenceColumn]) {
            var initialNumber = (rows[0].cells[sequenceColumn].textContent || '').replace(/[^\d]/g, '');
            if (initialNumber !== '') sequenceStart = parseInt(initialNumber, 10);
        }

        rows = rows.map(function (row, index) {
            return { row: row, index: index, value: sortableValue(row.cells[column]) };
        }).sort(function (a, b) {
            var result = compareValues(a.value, b.value);
            return (direction === 'ascending' ? result : -result) || (a.index - b.index);
        }).map(function (item) { return item.row; });

        rows.forEach(function (row, index) {
            if (sequenceColumn >= 0 && row.cells[sequenceColumn]) {
                row.cells[sequenceColumn].textContent = String(sequenceStart + index);
            }
            body.appendChild(row);
        });
        fixedRows.forEach(function (row) { body.appendChild(row); });
        table.querySelectorAll('thead th[data-sortable="true"]').forEach(function (header) {
            updateIndicator(header, header === th ? direction : null);
        });
    }

    function initializeTable(table) {
        if (table.hasAttribute('data-sort-initialized')) return;
        var headers = table.querySelectorAll('thead th');
        if (!headers.length) return;
        table.setAttribute('data-sort-initialized', 'true');

        headers.forEach(function (th) {
            if (isSequenceHeader(th)) {
                table.setAttribute('data-sort-sequence-column', String(Array.prototype.indexOf.call(th.parentNode.children, th)));
                th.setAttribute('data-sort-exclude', 'sequence');
                return;
            }
            if (excluded(th)) return;
            th.setAttribute('data-sortable', 'true');
            th.setAttribute('tabindex', '0');
            th.setAttribute('aria-sort', 'none');
            th.classList.add('cursor-pointer', 'select-none');
            th.title = 'Urutkan berdasarkan ' + labelOf(th);
            var indicator = document.createElement('span');
            indicator.setAttribute('data-sort-indicator', '1');
            indicator.className = 'icon-[ph--arrows-down-up-bold] mr-1.5 inline-block size-3.5 align-middle text-slate-400 dark:text-slate-500';
            indicator.setAttribute('aria-hidden', 'true');
            th.insertBefore(indicator, th.firstChild);
        });
    }

    document.querySelectorAll('table').forEach(initializeTable);

    document.addEventListener('click', function (event) {
        var th = event.target.closest('th[data-sortable="true"]');
        if (th) sortBy(th);
    });

    document.addEventListener('keydown', function (event) {
        var th = event.target.closest && event.target.closest('th[data-sortable="true"]');
        if (th && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            sortBy(th);
        }
    });

    if ('MutationObserver' in window) {
        new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType !== 1) return;
                    if (node.matches('table')) initializeTable(node);
                    node.querySelectorAll && node.querySelectorAll('table').forEach(initializeTable);
                });
            });
        }).observe(document.body, { childList: true, subtree: true });
    }
})();
</script>
</body>
</html>
