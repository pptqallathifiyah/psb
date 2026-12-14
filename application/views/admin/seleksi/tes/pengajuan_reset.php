<?php defined('BASEPATH') OR exit('No direct script access allowed');

$e = static function ($v) {
    return html_escape((string) ($v ?? ''));
};

$label = static function ($v) {
    return ucfirst(str_replace('_', ' ', (string) $v));
};

$statusFilter = $status_filter ?? '';

$stats = $stats ?? [];
$rows = $rows ?? [];

$badge = [
    'menunggu' => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
    'disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20',
    'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
];

$card = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';

$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-900 dark:bg-emerald-500 dark:text-emerald-950 dark:hover:bg-emerald-400 ' . $focusRing;

$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-white/5 ' . $focusRing;

$mini = 'w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 outline-none transition-colors placeholder:text-slate-400 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/20';

$badgeCls = 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset';

$filterUrl = site_url('admin/seleksi/tes/pengajuan-reset');
?>

<div class="space-y-6">

    <!-- Header -->
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                <span>Menu Utama</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span>Seleksi</span>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <a href="<?= site_url('admin/seleksi/tes') ?>" class="hover:text-emerald-700 dark:hover:text-emerald-400">
                    Tes Seleksi
                </a>
                <span class="icon-[ph--caret-right-bold] size-3"></span>
                <span class="text-emerald-800 dark:text-emerald-400">
                    Pengajuan Reset Akses
                </span>
            </nav>

            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                Pengajuan reset akses tes
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Tinjau dan proses permohonan pengembalian akses tes dari calon santri.
            </p>
        </div>

        <a href="<?= site_url('admin/seleksi/tes') ?>" class="<?= $btnSecondary ?>">
            <span class="icon-[ph--arrow-left-bold] size-4"></span>
            Kembali ke peserta
        </a>
    </section>

    <!-- Statistik -->
    <section class="grid grid-cols-2 gap-4 sm:grid-cols-4">

        <?php
        $statCards = [
            ['Total pengajuan', 'total', 'icon-[ph--files-bold]', 'slate'],
            ['Menunggu', 'menunggu', 'icon-[ph--clock-countdown-bold]', 'amber'],
            ['Disetujui', 'disetujui', 'icon-[ph--check-circle-bold]', 'emerald'],
            ['Ditolak', 'ditolak', 'icon-[ph--x-circle-bold]', 'rose'],
        ];

        $statColors = [
            'slate' => 'bg-slate-100 text-slate-600 dark:bg-white/5 dark:text-slate-300',
            'amber' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
            'emerald' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
            'rose' => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300',
        ];
        ?>

        <?php foreach ($statCards as $item): ?>
            <div class="<?= $card ?> p-4">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">
                        <?= $e($item[0]) ?>
                    </p>

                    <span class="flex size-9 items-center justify-center rounded-lg <?= $statColors[$item[3]] ?>">
                        <span class="<?= $item[2] ?> size-4"></span>
                    </span>
                </div>

                <p class="mt-3 text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">
                    <?= number_format((int) ($stats[$item[1]] ?? 0), 0, ',', '.') ?>
                </p>
            </div>
        <?php endforeach; ?>

    </section>

    <!-- Daftar pengajuan -->
    <section class="<?= $card ?> overflow-hidden">

        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-slate-800">

            <div>
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                    Daftar pengajuan
                </h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Periksa alasan pengajuan sebelum mengambil keputusan.
                </p>
            </div>

            <form method="get" action="<?= $filterUrl ?>" class="flex items-center gap-2">
                <label for="status" class="sr-only">Filter status</label>

                <select
                    id="status"
                    name="status"
                    onchange="this.form.submit()"
                    class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                >
                    <option value="">Semua status</option>
                    <option value="menunggu" <?= $statusFilter === 'menunggu' ? 'selected' : '' ?>>
                        Menunggu
                    </option>
                    <option value="disetujui" <?= $statusFilter === 'disetujui' ? 'selected' : '' ?>>
                        Disetujui
                    </option>
                    <option value="ditolak" <?= $statusFilter === 'ditolak' ? 'selected' : '' ?>>
                        Ditolak
                    </option>
                </select>
            </form>

        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">

                <thead class="border-b border-slate-100 bg-slate-50 text-xs font-semibold text-slate-500 dark:border-slate-800 dark:bg-white/[0.03] dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3">Calon santri</th>
                        <th class="px-6 py-3">Jadwal tes</th>
                        <th class="px-6 py-3">Alasan pengajuan</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Waktu pengajuan</th>
                        <th class="px-6 py-3">Tindakan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
                                    <span class="icon-[ph--inbox-bold] size-7"></span>
                                </span>

                                <p class="mt-4 font-semibold text-slate-900 dark:text-white">
                                    Belum ada pengajuan
                                </p>

                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    Pengajuan reset akses dari calon santri akan muncul di sini.
                                </p>
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($rows as $row): ?>
                            <?php
                            $status = $row['status_pengajuan'];
                            $isPending = $status === 'menunggu';

                            $waktuPengajuan = !empty($row['dibuat_pada'])
                                ? date('d M Y, H:i', strtotime($row['dibuat_pada']))
                                : '—';

                            $rentangJadwal = date(
                                'd M Y H:i',
                                strtotime($row['tanggal_mulai'])
                            ) . ' – ' . date(
                                'd M Y H:i',
                                strtotime($row['tanggal_selesai'])
                            );
                            ?>

                            <tr class="align-top transition-colors hover:bg-slate-50/70 dark:hover:bg-white/[0.02]">

                                <!-- Santri -->
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900 dark:text-white">
                                        <?= ucwords(strtolower($e($row['nama_lengkap']))) ?>
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        NISN: <?= $e($row['nisn']) ?>
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        <?= $e($row['no_pendaftaran']) ?>
                                        · <?= $e($row['jenjang']) ?>
                                    </p>
                                </td>

                                <!-- Jadwal -->
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-800 dark:text-slate-200">
                                        <?= $e($row['nama_seleksi']) ?>
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        <?= $e($row['nama_periode']) ?>
                                    </p>

                                    <p class="mt-1 text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                        <?= $e($rentangJadwal) ?>
                                    </p>
                                </td>

                                <!-- Alasan -->
                                <td class="max-w-xs px-6 py-4">
                                    <p class="whitespace-pre-line break-words leading-5 text-slate-600 dark:text-slate-300">
                                        <?= $e($row['alasan']) ?>
                                    </p>

                                    <?php if (!empty($row['waktu_mulai'])): ?>
                                        <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">
                                            Mulai tes:
                                            <?= date('d/m/Y H:i', strtotime($row['waktu_mulai'])) ?>
                                        </p>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    <span class="<?= $badgeCls ?> <?= $badge[$status] ?? $badge['menunggu'] ?>">
                                        <?= $e($label($status)) ?>
                                    </span>

                                    <?php if (!empty($row['diproses_pada'])): ?>
                                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                            <?= date('d/m/Y H:i', strtotime($row['diproses_pada'])) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($row['catatan_admin'])): ?>
                                        <details class="mt-2">
                                            <summary class="cursor-pointer text-xs font-semibold text-slate-500 hover:text-emerald-700 dark:text-slate-400 dark:hover:text-emerald-400">
                                                Catatan admin
                                            </summary>
                                            <p class="mt-2 whitespace-pre-line text-xs leading-5 text-slate-600 dark:text-slate-300">
                                                <?= $e($row['catatan_admin']) ?>
                                            </p>
                                        </details>
                                    <?php endif; ?>
                                </td>

                                <!-- Waktu pengajuan -->
                                <td class="whitespace-nowrap px-6 py-4 text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                    <?= $e($waktuPengajuan) ?>
                                </td>

                                <!-- Tindakan -->
                                <td class="min-w-[230px] px-6 py-4">

                                    <?php if ($isPending): ?>

                                        <div class="space-y-3">

                                            <form
                                                method="post"
                                                action="<?= site_url('admin/seleksi/tes/proses-pengajuan-reset/' . (int) $row['pengajuan_id']) ?>"
                                                data-confirm
                                                data-confirm-title="Setujui pengajuan reset?"
                                                data-confirm-message="Akses tes calon santri akan dikembalikan. Waktu mulai dan waktu selesai sebelumnya akan dikosongkan."
                                                data-confirm-label="Ya, setujui"
                                                data-confirm-tone="emerald"
                                                data-confirm-icon="check"
                                            >
                                                <?= form_hidden(
                                                    $this->security->get_csrf_token_name(),
                                                    $this->security->get_csrf_hash()
                                                ) ?>

                                                <input type="hidden" name="keputusan" value="disetujui">

                                                <button type="submit" class="<?= $btnPrimary ?> w-full">
                                                    <span class="icon-[ph--check-circle-bold] size-4"></span>
                                                    Setujui
                                                </button>
                                            </form>

                                            <form
                                                method="post"
                                                action="<?= site_url('admin/seleksi/tes/proses-pengajuan-reset/' . (int) $row['pengajuan_id']) ?>"
                                                class="space-y-2 rounded-xl border border-rose-200 bg-rose-50/50 p-3 dark:border-rose-400/20 dark:bg-rose-400/5"
                                            >
                                                <?= form_hidden(
                                                    $this->security->get_csrf_token_name(),
                                                    $this->security->get_csrf_hash()
                                                ) ?>

                                                <input type="hidden" name="keputusan" value="ditolak">

                                                <label class="block text-xs font-semibold text-rose-800 dark:text-rose-300">
                                                    Catatan penolakan
                                                </label>

                                                <textarea
                                                    name="catatan_admin"
                                                    rows="2"
                                                    required
                                                    maxlength="1000"
                                                    class="<?= $mini ?> resize-y"
                                                    placeholder="Tuliskan alasan penolakan..."
                                                ></textarea>

                                                <button
                                                    type="submit"
                                                    class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-rose-200 bg-white px-3 py-2 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40 dark:border-rose-400/20 dark:bg-rose-400/10 dark:text-rose-300 dark:hover:bg-rose-400/20"
                                                >
                                                    <span class="icon-[ph--x-circle-bold] size-4"></span>
                                                    Tolak pengajuan
                                                </button>
                                            </form>

                                        </div>

                                    <?php else: ?>

                                        <span class="text-xs text-slate-400 dark:text-slate-500">
                                            Pengajuan sudah diproses.
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
            Menampilkan <?= number_format(count($rows), 0, ',', '.') ?> pengajuan.
        </div>

    </section>

    <!-- Informasi -->
    <div class="flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm leading-6 text-sky-900 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-200">
        <span class="icon-[ph--info-fill] mt-0.5 size-5 shrink-0 text-sky-600 dark:text-sky-400"></span>

        <p>
            <strong>Informasi:</strong>
            persetujuan hanya dapat dilakukan selama jadwal tes masih berlangsung dan peserta masih memenuhi syarat. Penolakan wajib disertai catatan admin. Seluruh keputusan tetap tersimpan sebagai riwayat pengajuan.
        </p>
    </div>

</div>