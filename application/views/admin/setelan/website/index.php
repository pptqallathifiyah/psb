<?php
$settingsOld = $this->session->flashdata('settings_old') ?: [];
$value = function ($key, $default = '') use ($settings, $settingsOld) {
    if (array_key_exists($key, $settingsOld)) {
        return is_string($settingsOld[$key]) ? $settingsOld[$key] : $default;
    }
    return isset($settings[$key]) && $settings[$key] !== NULL ? $settings[$key] : $default;
};
$logo = $value('logo');
$favicon = $value('favicon');

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   Ditulis utuh agar terbaca scanner Tailwind.
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary   = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;
$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$inp     = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700 dark:[color-scheme:dark]';
$inpIcon = 'w-full rounded-full border border-slate-200 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$sel     = 'w-full appearance-none rounded-full border border-slate-200 bg-white py-2 pl-3.5 pr-9 text-sm text-slate-700 outline-none transition-colors hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700';
$caret   = '<span class="icon-[ph--caret-down-bold] pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></span>';
$lbl     = 'mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300';
$hint    = 'mt-1.5 block text-xs leading-5 text-slate-500 dark:text-slate-400';
$file    = 'block w-full cursor-pointer overflow-hidden rounded-full border border-slate-200 bg-white text-xs text-slate-600 transition-colors file:mr-3 file:cursor-pointer file:border-0 file:bg-emerald-800 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:border-emerald-800/40 hover:file:bg-emerald-900 focus:border-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-800/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:file:bg-emerald-500 dark:file:text-emerald-950 dark:hover:file:bg-emerald-400 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';
$chip    = 'mb-3 flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$h3      = 'text-base font-semibold text-slate-900 dark:text-white';
$desc    = 'mt-0.5 text-sm text-slate-500 dark:text-slate-400';
$sec     = 'scroll-mt-24 grid gap-5 p-5 sm:p-6 xl:grid-cols-[15rem_minmax(0,1fr)] xl:gap-10';
$ico     = 'pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400';
$drop    = 'rounded-lg border border-dashed border-slate-300 bg-slate-50 p-4 dark:border-slate-700 dark:bg-white/[0.03]';
?>
<div class="space-y-6">

    <!-- ===== HEADER HALAMAN ===== -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div class="min-w-0">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
                <span>Manajemen Sistem</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span>Setelan</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Website</span>
            </nav>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Setelan website</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Atur identitas, kontak, alamat, dan tampilan website PSB yang dilihat calon santri.</p>
        </div>
    </section>

    <?= form_open_multipart('admin/setelan/website', ['class' => 'min-w-0', 'autocomplete' => 'off', 'id' => 'form-setelan']); ?>

        <div class="<?= $card; ?> divide-y divide-slate-100 overflow-hidden dark:divide-slate-800">

            <!-- IDENTITAS -->
            <section id="identitas" class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--identification-card-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Identitas</h3>
                    <p class="<?= $desc; ?>">Nama dan alamat utama website Anda.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nama_website" class="<?= $lbl; ?>">Nama website <span class="text-rose-500" aria-hidden="true">*</span></label>
                        <input id="nama_website" name="nama_website" required maxlength="150" value="<?= html_escape($value('nama_website')); ?>" class="<?= $inp; ?>" placeholder="Sistem Penerimaan Santri Baru">
                    </div>
                    <div>
                        <label for="nama_pesantren" class="<?= $lbl; ?>">Nama pesantren <span class="text-rose-500" aria-hidden="true">*</span></label>
                        <input id="nama_pesantren" name="nama_pesantren" required maxlength="150" value="<?= html_escape($value('nama_pesantren')); ?>" class="<?= $inp; ?>" placeholder="Nama pondok pesantren">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="url_website" class="<?= $lbl; ?>">URL website <span class="text-rose-500" aria-hidden="true">*</span></label>
                        <div class="relative">
                            <span class="icon-[ph--globe-bold] <?= $ico; ?>" aria-hidden="true"></span>
                            <input id="url_website" type="url" name="url_website" required maxlength="255" value="<?= html_escape($value('url_website', base_url())); ?>" class="<?= $inpIcon; ?>" placeholder="https://contoh.sch.id">
                        </div>
                        <span class="<?= $hint; ?>">Gunakan URL lengkap dengan http:// atau https://.</span>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="slogan" class="<?= $lbl; ?>">Slogan</label>
                        <input id="slogan" name="slogan" maxlength="255" value="<?= html_escape($value('slogan')); ?>" class="<?= $inp; ?>" placeholder="Slogan singkat pesantren">
                    </div>
                </div>
            </section>

            <!-- LOGO & FAVICON -->
            <section id="aset" class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--image-square-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Logo &amp; favicon</h3>
                    <p class="<?= $desc; ?>">Logo tampil di header website. Favicon tampil di tab browser.</p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <!-- Logo -->
                    <div class="flex flex-col">
                        <span class="<?= $lbl; ?>">Logo website</span>
                        <div class="<?= $drop; ?> flex h-36 items-center justify-center">
                            <img id="logo-preview" src="<?= $logo ? base_url($logo) : ''; ?>" alt="Pratinjau logo" class="<?= $logo ? '' : 'hidden'; ?> max-h-full max-w-full object-contain">
                            <div id="logo-empty" class="<?= $logo ? 'hidden' : ''; ?> text-center text-slate-400 dark:text-slate-500">
                                <span class="icon-[ph--image-square-bold] mx-auto size-8"></span>
                                <p class="mt-1.5 text-xs font-medium">Belum ada logo</p>
                            </div>
                        </div>
                        <input type="file" name="logo" id="logo-input" aria-label="Pilih logo baru" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="<?= $file; ?> mt-3">
                        <span class="<?= $hint; ?>">JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
                    </div>
                    <!-- Favicon -->
                    <div class="flex flex-col">
                        <span class="<?= $lbl; ?>">Favicon</span>
                        <div class="<?= $drop; ?> flex h-36 flex-col justify-center">
                            <div class="mx-auto flex w-full max-w-[14rem] items-center gap-2 rounded-t-lg border border-b-0 border-slate-200 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
                                <img id="favicon-preview" src="<?= $favicon ? base_url($favicon) : ''; ?>" alt="Pratinjau favicon" class="<?= $favicon ? '' : 'hidden'; ?> size-4 shrink-0 object-contain">
                                <span id="favicon-empty" class="<?= $favicon ? 'hidden' : ''; ?> icon-[ph--globe-simple-bold] size-4 shrink-0 text-slate-400"></span>
                                <span id="tab-title" class="truncate text-xs font-medium text-slate-600 dark:text-slate-300"><?= html_escape($value('nama_website', 'Nama website')) ?: 'Nama website'; ?></span>
                            </div>
                            <div class="mx-auto h-2 w-full max-w-[14rem] rounded-b-sm bg-slate-200 dark:bg-slate-700"></div>
                        </div>
                        <input type="file" name="favicon" id="favicon-input" aria-label="Pilih favicon baru" accept=".ico,.jpg,.jpeg,.png,.webp,image/x-icon,image/png,image/jpeg,image/webp" class="<?= $file; ?> mt-3">
                        <span class="<?= $hint; ?>">ICO, JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
                    </div>
                </div>
            </section>

            <!-- KONTAK -->
            <section id="kontak" class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--address-book-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Kontak</h3>
                    <p class="<?= $desc; ?>">Cara calon santri dan wali menghubungi pesantren.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="<?= $lbl; ?>">Email resmi</label>
                        <div class="relative">
                            <span class="icon-[ph--envelope-simple-bold] <?= $ico; ?>" aria-hidden="true"></span>
                            <input id="email" type="email" name="email" maxlength="190" value="<?= html_escape($value('email')); ?>" class="<?= $inpIcon; ?>" placeholder="info@pesantren.sch.id">
                        </div>
                    </div>
                    <div>
                        <label for="no_hp" class="<?= $lbl; ?>">Nomor telepon</label>
                        <div class="relative">
                            <span class="icon-[ph--phone-bold] <?= $ico; ?>" aria-hidden="true"></span>
                            <input id="no_hp" name="no_hp" maxlength="30" value="<?= html_escape($value('no_hp')); ?>" class="<?= $inpIcon; ?>" placeholder="Nomor telepon pesantren">
                        </div>
                    </div>
                    <div>
                        <label for="no_wa" class="<?= $lbl; ?>">Nomor WhatsApp</label>
                        <div class="relative">
                            <span class="icon-[ph--whatsapp-logo-bold] <?= $ico; ?>" aria-hidden="true"></span>
                            <input id="no_wa" name="no_wa" maxlength="30" value="<?= html_escape($value('no_wa')); ?>" class="<?= $inpIcon; ?>" placeholder="628xxxxxxxxxx">
                        </div>
                        <span class="<?= $hint; ?>">Awali dengan kode negara, tanpa tanda + atau spasi.</span>
                    </div>
                    <div>
                        <label for="maps" class="<?= $lbl; ?>">Tautan Google Maps</label>
                        <div class="relative">
                            <span class="icon-[ph--map-trifold-bold] <?= $ico; ?>" aria-hidden="true"></span>
                            <input id="maps" type="url" name="maps" value="<?= html_escape($value('maps')); ?>" class="<?= $inpIcon; ?>" placeholder="https://maps.app.goo.gl/...">
                        </div>
                    </div>
                </div>
            </section>

            <!-- ALAMAT -->
            <section id="alamat" class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--map-pin-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Alamat</h3>
                    <p class="<?= $desc; ?>">Pilih wilayah secara berurutan dari provinsi hingga desa.</p>
                </div>
                <div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="wilayah-provinsi" class="<?= $lbl; ?>">Provinsi</label>
                            <div class="relative">
                                <select id="wilayah-provinsi" name="provinsi" data-selected="<?= html_escape($value('provinsi')); ?>" class="<?= $sel; ?>">
                                    <option value="">Memuat provinsi...</option>
                                </select>
                                <?= $caret; ?>
                            </div>
                        </div>
                        <div>
                            <label for="wilayah-kabupaten" class="<?= $lbl; ?>">Kabupaten/Kota</label>
                            <div class="relative">
                                <select id="wilayah-kabupaten" name="kabupaten" data-selected="<?= html_escape($value('kabupaten')); ?>" disabled class="<?= $sel; ?>">
                                    <option value="">Pilih provinsi terlebih dahulu</option>
                                </select>
                                <?= $caret; ?>
                            </div>
                        </div>
                        <div>
                            <label for="wilayah-kecamatan" class="<?= $lbl; ?>">Kecamatan</label>
                            <div class="relative">
                                <select id="wilayah-kecamatan" name="kecamatan" data-selected="<?= html_escape($value('kecamatan')); ?>" disabled class="<?= $sel; ?>">
                                    <option value="">Pilih kabupaten/kota terlebih dahulu</option>
                                </select>
                                <?= $caret; ?>
                            </div>
                        </div>
                        <div>
                            <label for="wilayah-desa" class="<?= $lbl; ?>">Desa/Kelurahan</label>
                            <div class="relative">
                                <select id="wilayah-desa" name="desa" data-selected="<?= html_escape($value('desa')); ?>" disabled class="<?= $sel; ?>">
                                    <option value="">Pilih kecamatan terlebih dahulu</option>
                                </select>
                                <?= $caret; ?>
                            </div>
                        </div>
                        <div>
                            <label for="rt" class="<?= $lbl; ?>">RT</label>
                            <input id="rt" name="rt" maxlength="10" value="<?= html_escape($value('rt')); ?>" class="<?= $inp; ?>" placeholder="Contoh: 001">
                        </div>
                        <div>
                            <label for="rw" class="<?= $lbl; ?>">RW</label>
                            <input id="rw" name="rw" maxlength="10" value="<?= html_escape($value('rw')); ?>" class="<?= $inp; ?>" placeholder="Contoh: 002">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="kode_pos" class="<?= $lbl; ?>">Kode pos</label>
                            <input id="kode_pos" name="kode_pos" inputmode="numeric" maxlength="10" value="<?= html_escape($value('kode_pos')); ?>" class="<?= $inp; ?> sm:max-w-[calc(50%-0.5rem)]" placeholder="Masukkan kode pos">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="alamat_jalan" class="<?= $lbl; ?>">Alamat jalan/dusun</label>
                            <textarea id="alamat_jalan" name="alamat_jalan" rows="3" maxlength="1000" class="w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700 dark:[color-scheme:dark] resize-y leading-6" placeholder="Nama jalan, nama dusun, nomor bangunan, atau detail alamat lainnya"><?= html_escape($value('alamat_jalan', $value('alamat'))); ?></textarea>
                        </div>
                    </div>
                    <div id="wilayah-status" class="mt-4 hidden items-start gap-2 rounded-lg bg-amber-50 px-4 py-3 text-xs font-medium leading-5 text-amber-800 ring-1 ring-inset ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20" role="status"></div>
                </div>
            </section>

            <!-- KONTEN & SEO -->
            <section id="seo" class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--magnifying-glass-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Konten &amp; SEO</h3>
                    <p class="<?= $desc; ?>">Sambutan untuk pengunjung dan metadata agar mudah ditemukan di mesin pencari.</p>
                </div>
                <div class="space-y-4">
                    <div>
                        <label for="sambutan" class="<?= $lbl; ?>">Sambutan</label>
                        <textarea id="sambutan" name="sambutan" rows="5" class="w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700 dark:[color-scheme:dark] resize-y leading-6" placeholder="Tuliskan sambutan untuk pengunjung website..."><?= html_escape($value('sambutan')); ?></textarea>
                    </div>
                    <div>
                        <div class="flex items-baseline justify-between">
                            <label for="meta_description" class="<?= $lbl; ?>">Meta description</label>
                            <span class="mb-1.5 text-xs font-medium tabular-nums text-slate-400 dark:text-slate-500" data-counter-for="meta_description" data-max="320"></span>
                        </div>
                        <textarea id="meta_description" name="meta_description" rows="2" maxlength="320" class="w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700 dark:[color-scheme:dark] resize-y leading-6" placeholder="Ringkasan singkat website"><?= html_escape($value('meta_description')); ?></textarea>
                    </div>
                    <div>
                        <div class="flex items-baseline justify-between">
                            <label for="meta_keywords" class="<?= $lbl; ?>">Meta keywords</label>
                            <span class="mb-1.5 text-xs font-medium tabular-nums text-slate-400 dark:text-slate-500" data-counter-for="meta_keywords" data-max="1000"></span>
                        </div>
                        <textarea id="meta_keywords" name="meta_keywords" rows="2" maxlength="1000" class="w-full rounded-2xl border border-slate-200 bg-white py-2 pl-3.5 pr-3.5 text-sm text-slate-700 outline-none transition-colors placeholder:text-slate-400 hover:border-emerald-800/40 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:hover:border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:hover:border-emerald-400/40 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20 dark:disabled:bg-white/5 dark:disabled:text-slate-500 dark:disabled:hover:border-slate-700 dark:[color-scheme:dark] resize-y leading-6" placeholder="penerimaan santri baru, pesantren, tahfidz"><?= html_escape($value('meta_keywords')); ?></textarea>
                        <span class="<?= $hint; ?>">Pisahkan dengan koma.</span>
                    </div>
                </div>
            </section>

            <!-- MAINTENANCE -->
            <section id="maintenance" class="<?= $sec; ?>">
                <div>
                    <span class="<?= $chip; ?>"><span class="icon-[ph--wrench-bold] size-5"></span></span>
                    <h3 class="<?= $h3; ?>">Maintenance</h3>
                    <p class="<?= $desc; ?>">Kontrol status pemeliharaan website.</p>
                </div>
                <div>
                    <label class="flex cursor-pointer items-start justify-between gap-6 rounded-2xl border border-slate-200 bg-white p-4 transition-colors hover:border-emerald-800/40 has-[:checked]:border-amber-300 has-[:checked]:bg-amber-50 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-emerald-400/40 dark:has-[:checked]:border-amber-400/30 dark:has-[:checked]:bg-amber-500/10">
                        <span>
                            <span class="block text-sm font-semibold text-slate-900 dark:text-white">Aktifkan mode maintenance</span>
                            <span class="mt-0.5 block text-xs leading-5 text-slate-500 dark:text-slate-400">Status ini disimpan agar bisa dibaca halaman publik. Halaman publik perlu menambahkan pemeriksaan pengaturan ini agar maintenance berfungsi.</span>
                        </span>
                        <span class="relative mt-0.5 inline-flex shrink-0">
                            <input type="checkbox" name="maintenance" value="1" <?= $value('maintenance', '0') === '1' ? 'checked' : ''; ?> class="peer sr-only">
                            <span class="h-6 w-11 rounded-full bg-slate-300 transition-colors peer-checked:bg-amber-500 peer-focus-visible:ring-2 peer-focus-visible:ring-amber-500/40 dark:bg-slate-600 dark:peer-checked:bg-amber-400"></span>
                            <span class="absolute left-0.5 top-0.5 size-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></span>
                        </span>
                    </label>
                    <?php
                    $sampaiVal = (string) $value('maintenance_sampai');
                    $sampaiVal = $sampaiVal !== '' ? str_replace(' ', 'T', substr($sampaiVal, 0, 16)) : '';
                    ?>
                    <div class="mt-4 grid gap-4">
                        <div>
                            <label for="maintenance_sampai" class="<?= $lbl; ?>">Maintenance sampai</label>
                            <input id="maintenance_sampai" type="datetime-local" name="maintenance_sampai" value="<?= html_escape($sampaiVal); ?>" class="<?= $inp; ?> sm:max-w-xs">
                            <span class="<?= $hint; ?>">Setelah waktu ini lewat, website otomatis terbuka kembali (WIB). Kosongkan jika tanpa batas.</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Bilah simpan -->
        <div class="sticky bottom-4 z-20 mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 sm:flex-row sm:items-center sm:justify-between">
            <p id="dirty-note" class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                <span id="dirty-dot" class="size-2 rounded-full bg-slate-300 transition-colors dark:bg-slate-600"></span>
                <span id="dirty-text">Belum ada perubahan</span>
            </p>
            <button type="submit" class="<?= $btnPrimary; ?>">
                <span class="icon-[ph--floppy-disk-bold] size-4"></span> Simpan perubahan
            </button>
        </div>
    <?= form_close(); ?>
</div>

<script>
/* ===== UI: navigasi bagian, pratinjau, penghitung, status perubahan ===== */
(function () {
    'use strict';

    // Scroll-spy untuk navigasi samping
    var links = document.querySelectorAll('[data-nav]');
    if ('IntersectionObserver' in window && links.length) {
        var setActive = function (id) {
            links.forEach(function (a) {
                a.dataset.active = String(a.dataset.nav === id);
            });
        };
        setActive('identitas');
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) setActive(entry.target.id);
            });
        }, { rootMargin: '-20% 0px -70% 0px' });
        links.forEach(function (a) {
            var section = document.getElementById(a.dataset.nav);
            if (section) observer.observe(section);
        });
    }

    // Pratinjau langsung untuk logo & favicon
    function bindPreview(inputId, imgId, emptyId) {
        var input = document.getElementById(inputId);
        var img = document.getElementById(imgId);
        var empty = document.getElementById(emptyId);
        if (!input || !img) return;
        input.addEventListener('change', function () {
            var f = this.files && this.files[0];
            if (!f || !f.type.startsWith('image/')) return;
            img.src = URL.createObjectURL(f);
            img.classList.remove('hidden');
            if (empty) empty.classList.add('hidden');
        });
    }
    bindPreview('logo-input', 'logo-preview', 'logo-empty');
    bindPreview('favicon-input', 'favicon-preview', 'favicon-empty');

    // Judul tab mengikuti nama website
    var nama = document.getElementById('nama_website');
    var tab = document.getElementById('tab-title');
    if (nama && tab) {
        nama.addEventListener('input', function () {
            tab.textContent = this.value.trim() || 'Nama website';
        });
    }

    // Penghitung karakter
    document.querySelectorAll('[data-counter-for]').forEach(function (el) {
        var field = document.getElementById(el.dataset.counterFor);
        if (!field) return;
        var max = el.dataset.max;
        var update = function () { el.textContent = field.value.length + ' / ' + max; };
        field.addEventListener('input', update);
        update();
    });

    // Penanda perubahan belum disimpan
    var form = document.getElementById('form-setelan');
    var dot = document.getElementById('dirty-dot');
    var text = document.getElementById('dirty-text');
    if (form && dot && text) {
        var dirty = false;
        var mark = function () {
            if (dirty) return;
            dirty = true;
            // Kelas ditulis utuh (termasuk varian dark) agar terbaca Tailwind
            dot.classList.remove('bg-slate-300', 'dark:bg-slate-600');
            dot.classList.add('bg-amber-500', 'dark:bg-amber-400');
            text.textContent = 'Ada perubahan yang belum disimpan';
        };
        form.addEventListener('input', mark);
        form.addEventListener('change', mark);
        form.addEventListener('submit', function () { dirty = false; });
        window.addEventListener('beforeunload', function (e) {
            if (dirty) { e.preventDefault(); e.returnValue = ''; }
        });
    }
})();
</script>

<script>
/* ===== Wilayah (logika asli dipertahankan) ===== */
(function () {
    'use strict';

    const WILAYAH_ENDPOINT = <?= json_encode(base_url('admin/wilayah/')); ?>;

    const selects = {
        provinsi: document.getElementById('wilayah-provinsi'),
        kabupaten: document.getElementById('wilayah-kabupaten'),
        kecamatan: document.getElementById('wilayah-kecamatan'),
        desa: document.getElementById('wilayah-desa')
    };

    const statusBox = document.getElementById('wilayah-status');

    if (!selects.provinsi || !selects.kabupaten || !selects.kecamatan || !selects.desa) {
        return;
    }

    // Bisa membaca data lama berupa nama maupun kode wilayah.
    const selected = {
        provinsi: selects.provinsi.dataset.selected || '',
        kabupaten: selects.kabupaten.dataset.selected || '',
        kecamatan: selects.kecamatan.dataset.selected || '',
        desa: selects.desa.dataset.selected || ''
    };

    const config = {
        provinsi: { endpoint: 'provinces', placeholder: 'Pilih provinsi' },
        kabupaten: { endpoint: 'regencies', placeholder: 'Pilih kabupaten/kota' },
        kecamatan: { endpoint: 'districts', placeholder: 'Pilih kecamatan' },
        desa: { endpoint: 'villages', placeholder: 'Pilih desa/kelurahan' }
    };

    const children = {
        provinsi: ['kabupaten', 'kecamatan', 'desa'],
        kabupaten: ['kecamatan', 'desa'],
        kecamatan: ['desa'],
        desa: []
    };

    function normalize(value) {
        return String(value || '').trim().toLocaleLowerCase('id');
    }

    function setStatus(message, visible) {
        if (!statusBox) return;
        statusBox.textContent = message || '';
        statusBox.classList.toggle('hidden', !visible);
        statusBox.classList.toggle('flex', !!visible);
    }

    function setPlaceholder(select, message) {
        select.replaceChildren(new Option(message, ''));
        select.disabled = true;
    }

    function resetChildren(level) {
        children[level].forEach(function (child) {
            setPlaceholder(selects[child], 'Pilih wilayah sebelumnya terlebih dahulu');
        });
    }

    function fillSelect(select, items, placeholder, savedValue) {
        const fragment = document.createDocumentFragment();

        fragment.appendChild(new Option(placeholder, ''));

        items.slice().sort(function (a, b) {
            return String(a.name || '').localeCompare(
                String(b.name || ''),
                'id',
                { sensitivity: 'base', numeric: true }
            );
        }).forEach(function (item) {
            // VALUE adalah NAMA, bukan kode.
            const option = new Option(item.name, item.name);

            // Kode hanya digunakan untuk mengambil data turunan.
            option.dataset.code = item.code;

            if (
                savedValue &&
                (
                    normalize(item.name) === normalize(savedValue) ||
                    String(item.code) === String(savedValue)
                )
            ) {
                option.selected = true;
            }

            fragment.appendChild(option);
        });

        select.replaceChildren(fragment);
        select.disabled = items.length === 0;
    }

    function getSelectedCode(level) {
        const select = selects[level];
        const option = select.options[select.selectedIndex];

        return option ? (option.dataset.code || '') : '';
    }

    async function loadItems(level, code) {
        let url = WILAYAH_ENDPOINT + config[level].endpoint;

        if (level !== 'provinsi') {
            if (!code) return [];
            url += '/' + encodeURIComponent(code);
        }

        const response = await fetch(url, {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Request ' + url + ' gagal. HTTP ' + response.status);
        }

        const payload = await response.json();

        if (!payload || !Array.isArray(payload.data)) {
            throw new Error('Format respons ref_wilayah tidak valid.');
        }

        return payload.data;
    }

    async function loadLevel(level, parentCode, savedValue) {
        const select = selects[level];

        setPlaceholder(select, 'Memuat data...');
        resetChildren(level);

        if (level !== 'provinsi' && !parentCode) {
            setPlaceholder(select, 'Pilih wilayah sebelumnya terlebih dahulu');
            return;
        }

        try {
            const items = await loadItems(level, parentCode);

            fillSelect(select, items, config[level].placeholder, savedValue);

            // Setelah pilihan lama ditemukan, lanjutkan ke tingkat berikutnya.
            const selectedOption = select.options[select.selectedIndex];
            const nextCode = selectedOption ? selectedOption.dataset.code : '';

            const nextLevel = {
                provinsi: 'kabupaten',
                kabupaten: 'kecamatan',
                kecamatan: 'desa'
            }[level];

            if (savedValue && selectedOption && selectedOption.value && nextLevel) {
                await loadLevel(nextLevel, nextCode, selected[nextLevel]);
            }
        } catch (error) {
            console.error('Gagal memuat wilayah:', error);

            setPlaceholder(select, 'Data gagal dimuat — coba muat ulang');

            setStatus(
                'Referensi wilayah lokal gagal dimuat. Periksa isi tabel ref_wilayah dan log PHP.',
                true
            );
        }
    }

    selects.provinsi.addEventListener('change', async function () {
        selected.provinsi = this.value;
        selected.kabupaten = '';
        selected.kecamatan = '';
        selected.desa = '';
        setStatus('', false);
        await loadLevel('kabupaten', getSelectedCode('provinsi'), '');
    });

    selects.kabupaten.addEventListener('change', async function () {
        selected.kabupaten = this.value;
        selected.kecamatan = '';
        selected.desa = '';
        setStatus('', false);
        await loadLevel('kecamatan', getSelectedCode('kabupaten'), '');
    });

    selects.kecamatan.addEventListener('change', async function () {
        selected.kecamatan = this.value;
        selected.desa = '';
        setStatus('', false);
        await loadLevel('desa', getSelectedCode('kecamatan'), '');
    });

    selects.desa.addEventListener('change', function () {
        selected.desa = this.value;
        setStatus('', false);
    });

    // Memuat pilihan sekaligus memulihkan data yang sudah tersimpan.
    loadLevel('provinsi', '', selected.provinsi);
})();
</script>
