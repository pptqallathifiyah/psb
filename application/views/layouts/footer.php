<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$ikonSosmed = function ($nama) {
    $n = strtolower((string) $nama);

    foreach ([
        'instagram' => 'icon-[ph--instagram-logo]',
        'facebook'  => 'icon-[ph--facebook-logo]',
        'youtube'   => 'icon-[ph--youtube-logo]',
        'tiktok'    => 'icon-[ph--tiktok-logo]',
        'whatsapp'  => 'icon-[ph--whatsapp-logo]',
        'telegram'  => 'icon-[ph--telegram-logo]',
        'linkedin'  => 'icon-[ph--linkedin-logo]',
        'threads'   => 'icon-[ph--threads-logo]',
        'twitter'   => 'icon-[ph--x-logo]',
    ] as $kunci => $kelas) {
        if (strpos($n, $kunci) !== false) return $kelas;
    }

    return $n === 'x' ? 'icon-[ph--x-logo]' : 'icon-[ph--globe]';
};

$navigasi = [
    ['Beranda', $url['beranda']], ['Tentang Pesantren', site_url('tentang')], ['Cek Status', site_url('cek-status')], ['Alur Pendaftaran', site_url('alur')],
    ['Persyaratan', site_url('persyaratan')], ['Jadwal', site_url('jadwal')], ['Pengumuman', site_url('pengumuman')],
    ['Blog', site_url('blog')], ['Kontak', site_url('kontak')], ['Kebijakan Privasi', site_url('kebijakan-privasi')],
    ['Syarat dan Ketentuan', site_url('syarat-ketentuan')],
];
?>
</main>

<section class="pola relative overflow-hidden bg-emerald-800">
    <div class="mx-auto flex max-w-6xl flex-col items-start gap-6 px-4 py-10 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <div class="max-w-xl">
            <h2 class="font-serif text-2xl font-bold text-white sm:text-3xl">Siap mendaftarkan putra-putri Anda?</h2>
            <p class="mt-2 text-sm leading-6 text-emerald-100">Buat akun, lengkapi data, dan pantau seluruh proses seleksi langsung dari portal pendaftaran.</p>
        </div>
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
            <a href="<?= html_escape($url['daftar']); ?>" class="inline-flex items-center justify-center gap-2 rounded-md bg-amber-500 px-6 py-3 text-sm font-bold text-emerald-950 transition hover:bg-amber-400">
                Buat Akun <span class="icon-[ph--arrow-right] text-base"></span>
            </a>
            <a href="<?= html_escape($url['login']); ?>" class="inline-flex items-center justify-center gap-2 rounded-md border border-white/40 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Masuk</a>
        </div>
    </div>
</section>

<footer class="bg-emerald-950 text-emerald-100/80">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-12">

            <div class="sm:col-span-2 lg:col-span-4">
                <img src="<?= base_url('assets/img/brand-white.png'); ?>" alt="PPTQ Al Lathifiyah Marzuqi" class="h-10 w-auto shrink-0">

                <p class="mt-4 max-w-sm text-sm leading-7">
                    <?= $site['deskripsi'] !== ''
                        ? html_escape(character_limiter($site['deskripsi'], 200))
                        : 'Portal resmi penerimaan santri baru. Daftar online, pantau proses seleksi, dan dapatkan pengumuman langsung dari panitia.'; ?>
                </p>

                <?php if (!empty($sosial_media)): ?>
                    <p class="mt-6 text-xs font-semibold uppercase tracking-widest text-amber-400">Ikuti Kami</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <?php foreach ($sosial_media as $sm): ?>
                            <?php $href = url_aman($sm->url); if ($href === '') continue; ?>
                            <a href="<?= html_escape($href); ?>" target="_blank" rel="noopener noreferrer"
                               title="<?= html_escape($sm->nama_platform); ?>" aria-label="<?= html_escape($sm->nama_platform); ?>"
                               class="flex h-10 w-10 items-center justify-center rounded-md border border-white/15 text-emerald-100 transition hover:border-amber-400 hover:bg-amber-500 hover:text-emerald-950">
                                <span class="<?= $ikonSosmed($sm->nama_platform); ?> text-xl"></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-xs font-semibold uppercase tracking-widest text-amber-400">Navigasi</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <?php foreach ($navigasi as $n): ?>
                        <li>
                            <a href="<?= html_escape($n[1]); ?>" class="inline-flex items-center gap-1.5 transition hover:text-white">
                                <span class="icon-[ph--caret-right] text-xs text-amber-500"></span><?= html_escape($n[0]); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-xs font-semibold uppercase tracking-widest text-amber-400">Portal & Layanan</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <?php foreach ($tautan_aplikasi as $ta): ?>
                        <?php $href = url_aman($ta->url); if ($href === '') continue; ?>
                        <li>
                            <a href="<?= html_escape($href); ?>" target="_blank" rel="noopener noreferrer"
                               title="<?= html_escape((string) $ta->deskripsi); ?>" class="inline-flex items-center gap-1.5 transition hover:text-white">
                                <span class="icon-[ph--arrow-square-out] text-base text-amber-500"></span><?= html_escape($ta->nama); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-xs font-semibold uppercase tracking-widest text-amber-400">Hubungi Kami</h3>
                <ul class="mt-4 space-y-4 text-sm">
                    <?php if ($site['alamat'] !== ''): ?>
                        <li class="flex items-start gap-3">
                            <span class="icon-[ph--map-pin] mt-0.5 shrink-0 text-lg text-amber-500"></span>
                            <span class="leading-6"><?= nl2br(html_escape($site['alamat'])); ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if ($site['wa'] !== ''): ?>
                        <li class="flex items-center gap-3">
                            <span class="icon-[ph--whatsapp-logo] shrink-0 text-lg text-amber-500"></span>
                            <a href="https://wa.me/<?= html_escape($site['wa_num']); ?>" target="_blank" rel="noopener noreferrer" class="transition hover:text-white"><?= html_escape($site['wa']); ?></a>
                        </li>
                    <?php endif; ?>
                    <?php if ($site['email'] !== ''): ?>
                        <li class="flex items-center gap-3">
                            <span class="icon-[ph--envelope-simple] shrink-0 text-lg text-amber-500"></span>
                            <a href="mailto:<?= html_escape($site['email']); ?>" class="break-all transition hover:text-white"><?= html_escape($site['email']); ?></a>
                        </li>
                    <?php endif; ?>
                    <?php if ($site['alamat'] === '' && $site['wa'] === '' && $site['email'] === ''): ?>
                        <li class="text-emerald-100/60">Data kontak belum diisi.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-5 text-xs text-emerald-100/60 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>&copy; <?= date('Y'); ?> <?= html_escape($site['nama_pesantren']); ?>. Hak cipta dilindungi.</p>
            <span><?= html_escape($site['nama_website']); ?></span>
        </div>
    </div>
</footer>

<div class="fixed bottom-24 right-5 z-40 flex w-14 flex-col items-center gap-3">
    <button type="button" id="btn-atas" aria-label="Kembali ke atas"
        class="hidden h-11 w-11 items-center justify-center rounded-full bg-emerald-800 text-white shadow-lg transition hover:bg-emerald-900">
        <span class="icon-[ph--arrow-up] text-xl"></span>
    </button>
</div>

<?php $this->load->view('partials/ai_chat_widget'); ?>

<script>
(function () {
    'use strict';

    const $ = (id) => document.getElementById(id);
    const tombol = $('menu-toggle');
    const menu = $('menu-mobile');
    const icoBuka = $('ico-buka');
    const icoTutup = $('ico-tutup');
    const btnAtas = $('btn-atas');
    let menunggu = false;

    function aturMenu(terbuka) {
        if (!tombol || !menu) return;
        menu.classList.toggle('hidden', !terbuka);
        icoBuka.classList.toggle('hidden', terbuka);
        icoTutup.classList.toggle('hidden', !terbuka);
        tombol.setAttribute('aria-expanded', String(terbuka));
    }

    function perbarui() {
        if (btnAtas) {
            const tampil = window.pageYOffset > 500;
            btnAtas.classList.toggle('hidden', !tampil);
            btnAtas.classList.toggle('flex', tampil);
        }

    }

    if (tombol && menu) {
        tombol.addEventListener('click', () => aturMenu(menu.classList.contains('hidden')));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') aturMenu(false); });
    }

    if (btnAtas) btnAtas.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    if (menu) menu.addEventListener('click', (e) => { if (e.target.closest('a')) aturMenu(false); });

    window.addEventListener('scroll', () => {
        if (menunggu) return;
        menunggu = true;
        window.requestAnimationFrame(() => { perbarui(); menunggu = false; });
    }, { passive: true });

    window.addEventListener('resize', perbarui);
    perbarui();
})();
</script>
<script>
(function () {
    'use strict';
    const context = document.modelContext || (typeof navigator !== 'undefined' && navigator.modelContext);
    if (!context || typeof context.registerTool !== 'function') return;
    const registerTool = function (tool) {
        if (typeof navigator !== 'undefined' && navigator.modelContext) {
            return navigator.modelContext.registerTool(tool);
        }
        return document.modelContext.registerTool(tool);
    };

    const pages = {
        beranda: '<?= html_escape(base_url()); ?>',
        tentang: '<?= html_escape(site_url('tentang')); ?>',
        alur: '<?= html_escape(site_url('alur')); ?>',
        persyaratan: '<?= html_escape(site_url('persyaratan')); ?>',
        jadwal: '<?= html_escape(site_url('jadwal')); ?>',
        pengumuman: '<?= html_escape(site_url('pengumuman')); ?>',
        berita: '<?= html_escape(site_url('blog')); ?>',
        kontak: '<?= html_escape(site_url('kontak')); ?>'
    };
    const publicInfo = {
        pesantren: <?= json_encode($site['nama_pesantren'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
        email: <?= json_encode($site['email'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
        whatsapp: <?= json_encode($site['wa'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
        pages: pages
    };
    (async function () {
      try {
        await registerTool({
            name: 'get_psb_public_information',
            description: 'Membaca nama pesantren, kontak, dan tautan halaman publik PSB.',
            inputSchema: { type: 'object', properties: {}, additionalProperties: false },
            execute: async function () { return JSON.stringify(publicInfo); }
        });
        await registerTool({
            name: 'open_psb_information_page',
            description: 'Membuka halaman informasi publik PSB yang dipilih.',
            inputSchema: {
                type: 'object',
                properties: { page: { type: 'string', enum: Object.keys(pages), description: 'Halaman publik yang akan dibuka.' } },
                required: ['page'],
                additionalProperties: false
            },
            execute: async function ({ page }) {
                if (!Object.prototype.hasOwnProperty.call(pages, page)) throw new Error('Halaman tidak tersedia.');
                window.location.assign(pages[page]);
                return 'Membuka halaman informasi publik.';
            }
        });
      } catch (error) {
        // WebMCP masih eksperimental dan tidak tersedia pada sebagian besar browser.
      }
    })();
})();
</script>
<?= $extra_js; ?>
</body>
</html>
