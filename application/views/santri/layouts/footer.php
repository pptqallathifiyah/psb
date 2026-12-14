</main>

    <!-- Footer hanya tampil di desktop (lg ke atas); di mobile disembunyikan -->
    
    <?php
    $namaPesantren = trim($settings['nama_pesantren'] ?? '');
    $namaPesantren = $namaPesantren !== ''
        ? $namaPesantren
        : 'Portal Penerimaan Santri Baru';

    $logoPesantren = trim($settings['logo'] ?? '');
    ?>

    <footer class="mt-auto hidden border-t border-slate-200 bg-white lg:block">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-8 py-5">

            <!-- Identitas Pesantren -->
            <div class="flex min-w-0 items-center gap-3">

                <?php if ($logoPesantren !== ''): ?>
                    <span class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <img
                            src="<?= base_url($logoPesantren) ?>"
                            alt="Logo <?= html_escape($namaPesantren) ?>"
                            class="size-full object-contain p-1"
                            loading="lazy"
                        >
                    </span>
                <?php else: ?>
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <span class="icon-[ph--graduation-cap-fill] text-xl"></span>
                    </span>
                <?php endif; ?>

                <div class="min-w-0 leading-tight">
                    <p class="truncate text-sm font-bold text-slate-800">
                        <?= html_escape($namaPesantren) ?>
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Portal Calon Santri &middot; Penerimaan Santri Baru
                    </p>
                </div>
            </div>

            <!-- Navigasi Footer -->
            <nav
                aria-label="Tautan footer"
                class="flex shrink-0 items-center gap-1 text-xs font-semibold text-slate-500"
            >
                <a href="<?= site_url('santri/dashboard') ?>"
                class="rounded-lg px-3 py-2 transition hover:bg-slate-50 hover:text-emerald-700">
                    Dashboard
                </a>

                <a href="<?= site_url('santri/pendaftaran') ?>"
                class="rounded-lg px-3 py-2 transition hover:bg-slate-50 hover:text-emerald-700">
                    Pendaftaran
                </a>

                <a href="<?= site_url('santri/pengumuman') ?>"
                class="rounded-lg px-3 py-2 transition hover:bg-slate-50 hover:text-emerald-700">
                    Pengumuman
                </a>

                <a href="<?= site_url('santri/profil') ?>"
                class="rounded-lg px-3 py-2 transition hover:bg-slate-50 hover:text-emerald-700">
                    Profil
                </a>
            </nav>

            <!-- Copyright -->
            <div class="shrink-0 text-right leading-tight">
                <p class="text-xs font-medium text-slate-500">
                    &copy; <?= date('Y') ?>
                    <?= html_escape($namaPesantren) ?>
                </p>

                <p class="mt-0.5 inline-flex items-center gap-1 text-[11px] text-slate-400">
                    <span class="icon-[ph--lock-simple] text-xs"></span>
                    Data Anda dilindungi
                </p>
            </div>

        </div>
    </footer>
</div>
</div>

<!-- Confirmation Modal (Santri): bottom sheet di mobile, dialog di tengah di layar >= sm -->
<div
    id="santriConfirmModal"
    class="fixed inset-0 z-[9999] hidden items-end justify-center sm:items-center sm:p-4"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="santriConfirmTitle"
    aria-describedby="santriConfirmDesc"
>
    <!-- Backdrop -->
    <div
        id="santriConfirmBackdrop"
        class="absolute inset-0 bg-slate-950/50 opacity-0 transition-opacity duration-200 motion-reduce:transition-none"
    ></div>

    <!-- Content -->
    <div
        id="santriConfirmContent"
        class="relative z-10 w-full translate-y-6 overflow-hidden rounded-t-3xl bg-white pb-[env(safe-area-inset-bottom)] opacity-0 shadow-2xl transition-all duration-200 motion-reduce:transition-none sm:max-w-md sm:translate-y-2 sm:scale-95 sm:rounded-2xl sm:pb-0 sm:ring-1 sm:ring-slate-900/5"
    >
        <div class="mx-auto mt-2.5 h-1 w-10 rounded-full bg-slate-200 sm:hidden"></div>

        <button
            type="button"
            id="santriConfirmClose"
            title="Tutup"
            aria-label="Tutup"
            class="absolute right-3 top-3 inline-flex size-9 cursor-pointer items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-200"
        >
            <span class="icon-[ph--x-bold] size-4"></span>
        </button>

        <div class="px-6 pb-5 pt-6 text-center sm:pt-8">
            <div id="santriConfirmHalo" class="mx-auto flex size-16 items-center justify-center rounded-full bg-rose-50 ring-8 ring-rose-50/60">
                <div id="santriConfirmIconWrap" class="flex size-11 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                    <span data-icon-key="trash" class="flex"><span class="icon-[ph--trash-bold] size-5"></span></span>
                    <span data-icon-key="question" class="hidden"><span class="icon-[ph--question-bold] size-5"></span></span>
                    <span data-icon-key="check" class="hidden"><span class="icon-[ph--check-circle-bold] size-5"></span></span>
                </div>
            </div>

            <h3 id="santriConfirmTitle" class="mt-5 text-lg font-bold tracking-tight text-slate-900">
                Hapus data ini?
            </h3>

            <p id="santriConfirmDesc" class="mt-2 text-sm leading-6 text-slate-500">
                Data yang dihapus tidak dapat dikembalikan.
            </p>

            <p
                id="santriConfirmItem"
                class="mt-4 hidden break-words rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold text-slate-700"
            ></p>
        </div>

        <div class="grid grid-cols-2 gap-2.5 px-6 pb-6 sm:border-t sm:border-slate-100 sm:bg-slate-50/70 sm:pt-4">
            <button
                type="button"
                id="santriConfirmCancel"
                class="inline-flex min-h-12 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-200"
            >
                Batal
            </button>

            <button
                type="button"
                id="santriConfirmOk"
                class="inline-flex min-h-12 cursor-pointer items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-600/25 disabled:cursor-not-allowed disabled:opacity-70"
            >
                Ya, hapus
            </button>
        </div>
    </div>
</div>

<script>
(() => {
    const modal = document.getElementById('santriConfirmModal');
    if (!modal) return;

    const $ = (id) => document.getElementById(id);
    const backdrop  = $('santriConfirmBackdrop');
    const content   = $('santriConfirmContent');
    const halo      = $('santriConfirmHalo');
    const iconWrap  = $('santriConfirmIconWrap');
    const titleEl   = $('santriConfirmTitle');
    const descEl    = $('santriConfirmDesc');
    const itemEl    = $('santriConfirmItem');
    const cancelBtn = $('santriConfirmCancel');
    const closeBtn  = $('santriConfirmClose');
    const okBtn     = $('santriConfirmOk');
    const icons     = modal.querySelectorAll('[data-icon-key]');

    const defaults = {
        title: titleEl.textContent.trim(),
        desc:  descEl.textContent.trim(),
        label: okBtn.textContent.trim(),
    };

    // Kelas keadaan tersembunyi untuk animasi masuk/keluar.
    const hiddenState = ['opacity-0', 'translate-y-6', 'sm:translate-y-2', 'sm:scale-95'];

    const baseHalo = 'mx-auto flex size-16 items-center justify-center rounded-full ring-8 ';
    const baseIcon = 'flex size-11 items-center justify-center rounded-full ';
    const baseBtn  = 'inline-flex min-h-12 cursor-pointer items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition focus:outline-none focus-visible:ring-4 disabled:cursor-not-allowed disabled:opacity-70 ';

    const tones = {
        rose: {
            halo: 'bg-rose-50 ring-rose-50/60',
            icon: 'bg-rose-100 text-rose-600',
            btn:  'bg-rose-600 hover:bg-rose-700 focus-visible:ring-rose-600/25',
        },
        emerald: {
            halo: 'bg-emerald-50 ring-emerald-50/60',
            icon: 'bg-emerald-100 text-emerald-600',
            btn:  'bg-emerald-700 hover:bg-emerald-800 focus-visible:ring-emerald-700/25',
        },
        amber: {
            halo: 'bg-amber-50 ring-amber-50/60',
            icon: 'bg-amber-100 text-amber-600',
            btn:  'bg-amber-600 hover:bg-amber-700 focus-visible:ring-amber-600/25',
        },
    };

    const approved = new WeakSet();
    let pending = null;
    let lastFocus = null;

    const open = (d) => {
        lastFocus = document.activeElement;
        const tone = tones[d.confirmTone] || tones.rose;

        halo.className     = baseHalo + tone.halo;
        iconWrap.className = baseIcon + tone.icon;
        okBtn.className    = baseBtn + tone.btn;

        const key = d.confirmIcon || 'trash';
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
            content.classList.remove(...hiddenState);
        });
        cancelBtn.focus();
    };

    const close = (immediate = false) => {
        pending = null;
        backdrop.classList.add('opacity-0');
        content.classList.add(...hiddenState);

        const finish = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            if (lastFocus && !immediate) lastFocus.focus();
        };
        immediate ? finish() : setTimeout(finish, 200);
    };

    // Konfirmasi logout (sidebar dan dropdown profil). Capture phase agar tetap jalan
    // meskipun dropdown memakai stopPropagation().
    document.addEventListener('click', (e) => {
        const tombol = e.target.closest('a[data-confirm-logout]');
        if (!tombol) return;

        e.preventDefault();
        if (!modal.classList.contains('hidden')) return;

        pending = { logoutUrl: tombol.href };

        open({
            confirmTitle: 'Yakin ingin keluar?',
            confirmMessage: 'Anda akan keluar dari akun santri. Pastikan aktivitas Anda sudah selesai.',
            confirmLabel: 'Ya, Keluar',
            confirmTone: 'rose',
            confirmIcon: 'question'
        });
    }, true);

    // Cegat submit pada form/tombol yang punya atribut data-confirm
    document.addEventListener('submit', (e) => {
        const form = e.target;

        if (approved.has(form)) {
            approved.delete(form);
            return;
        }

        const src = (e.submitter && e.submitter.hasAttribute('data-confirm'))
            ? e.submitter
            : (form.hasAttribute('data-confirm') ? form : null);
        if (!src) return;

        e.preventDefault();
        pending = { form, submitter: e.submitter || null };
        open(src.dataset);
    });

    okBtn.addEventListener('click', () => {
        if (!pending) return;

        // Proses logout
        if (pending.logoutUrl) {
            const urlLogout = pending.logoutUrl;

            okBtn.disabled = true;
            okBtn.textContent = 'Keluar...';

            window.location.href = urlLogout;
            return;
        }

        // Proses konfirmasi form biasa
        const { form, submitter } = pending;

        if (!form.checkValidity()) {
            close();
            form.reportValidity();
            return;
        }

        // Hanya form yang menargetkan tab baru (Mulai Tes) yang membuka tab dan memuat ulang halaman.
        const bukaTab   = form.target === '_blank';
        const labelAwal = okBtn.textContent;

        okBtn.disabled = true;

        if (bukaTab) {
            okBtn.textContent = 'Membuka tes...';

            // Buka tab baru langsung dari interaksi klik pengguna.
            const tabTes = window.open('about:blank', 'santriGoogleForm');

            if (!tabTes) {
                okBtn.disabled = false;
                okBtn.textContent = labelAwal;

                alert('Browser memblokir tab baru. Izinkan pop-up untuk website ini, lalu coba kembali.');
                return;
            }

            // Arahkan form ke tab baru.
            form.target = 'santriGoogleForm';
        } else {
            okBtn.textContent = 'Memproses...';
        }

        // Izinkan submit berikutnya melewati handler konfirmasi.
        approved.add(form);

        // Kirim form secara native.
        form.requestSubmit(submitter || undefined);

        // Tutup modal pada tab pendaftaran.
        close(true);

        // Refresh tab pendaftaran hanya jika tes dibuka di tab baru.
        if (bukaTab) {
            setTimeout(() => {
                window.location.reload();
            }, 2500);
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

    // Tombol Back browser tidak boleh memunculkan modal yang masih terbuka
    window.addEventListener('pageshow', (e) => {
        if (e.persisted && !modal.classList.contains('hidden')) close(true);
    });
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (event) {
        const closeAlert = event.target.closest('[data-dismiss-flash]');
        if (!closeAlert) return;

        const alert = closeAlert.closest('[role="alert"], [role="status"]');
        if (!alert) return;

        const alertWrapper = alert.parentElement;
        const flashStack = alertWrapper.parentElement;
        alertWrapper.remove();
        if (flashStack.hasAttribute('data-flash-stack') && !flashStack.querySelector('[role="alert"], [role="status"]')) {
            flashStack.remove();
        }
    });

    // ---------- Sidebar desktop: ciut/lebar via data-collapsed, ingat pilihan pengguna ----------
    const sidebar = document.getElementById('santriSidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebar && sidebarToggle) {
        const storageKey = 'santriSidebarCollapsed';

        const syncToggle = function () {
            sidebarToggle.setAttribute('aria-expanded', sidebar.dataset.collapsed === 'true' ? 'false' : 'true');
        };
        syncToggle();

        sidebarToggle.addEventListener('click', function () {
            const collapsed = sidebar.dataset.collapsed !== 'true';
            sidebar.dataset.collapsed = collapsed ? 'true' : 'false';
            try { localStorage.setItem(storageKey, collapsed ? '1' : '0'); } catch (e) {}
            syncToggle();
        });
    }

    // ---------- Dropdown notifikasi (bottom sheet di mobile) dan profil ----------
    const notifBackdrop = document.getElementById('notificationBackdrop');

    // [tombol, panel, kelas tampil]
    const dropdownPairs = [
        ['notificationToggle', 'notificationDropdown', 'flex'],
        ['profileToggle', 'profileDropdown', 'block']
    ];

    function closeDropdowns(returnFocus) {
        dropdownPairs.forEach(function (pair) {
            const button = document.getElementById(pair[0]);
            const panel = document.getElementById(pair[1]);

            if (!button || !panel) return;

            const wasOpen = !panel.classList.contains('hidden');
            panel.classList.add('hidden');
            panel.classList.remove(pair[2]);
            button.setAttribute('aria-expanded', 'false');

            if (wasOpen && returnFocus === true) button.focus();
        });

        if (notifBackdrop) notifBackdrop.classList.add('hidden');
    }

    dropdownPairs.forEach(function (pair) {
        const button = document.getElementById(pair[0]);
        const panel = document.getElementById(pair[1]);

        if (!button || !panel) return;

        button.addEventListener('click', function (event) {
            event.stopPropagation();

            const willOpen = panel.classList.contains('hidden');
            closeDropdowns();

            if (willOpen) {
                panel.classList.remove('hidden');
                panel.classList.add(pair[2]);
                button.setAttribute('aria-expanded', 'true');

                if (pair[1] === 'notificationDropdown' && notifBackdrop) {
                    notifBackdrop.classList.remove('hidden');
                }
            }
        });

        panel.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    });

    if (notifBackdrop) notifBackdrop.addEventListener('click', function () { closeDropdowns(); });

    document.addEventListener('click', function () { closeDropdowns(); });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeDropdowns(true);
    });
});
</script>

</body>
</html>
