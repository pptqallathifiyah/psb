<?php defined('BASEPATH') OR exit('No direct script access allowed');
$esc = static function ($value) {
    if ($value === null) {
        return '';
    }

    if (is_array($value) || is_object($value)) {
        $value = json_encode(
            $value,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_PRETTY_PRINT
        );
    }

    return html_escape((string) $value);
};

// Kelas ditulis utuh agar terbaca scanner Tailwind.
$badgeAksi = [
    'LOGIN'    => 'bg-emerald-50 text-emerald-800 ring-emerald-700/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20',
    'LOGOUT'   => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
    'CREATE'   => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
    'UPDATE'   => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
    'DELETE'   => 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
    'UPLOAD'   => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
    'EXPORT'   => 'bg-cyan-50 text-cyan-700 ring-cyan-600/20 dark:bg-cyan-500/10 dark:text-cyan-300 dark:ring-cyan-400/20',
    'VERIFY'   => 'bg-teal-50 text-teal-700 ring-teal-600/20 dark:bg-teal-500/10 dark:text-teal-300 dark:ring-teal-400/20',
    'DECISION' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-400/20',
    'SYNC'     => 'bg-orange-50 text-orange-700 ring-orange-600/20 dark:bg-orange-500/10 dark:text-orange-300 dark:ring-orange-400/20',
    'VIEW'     => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10',
];
$badgeDefault = 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-white/5 dark:text-slate-300 dark:ring-white/10';

$decode_json = function ($value) {
    if ($value === null || $value === '') {
        return null;
    }

    $decoded = json_decode($value, true);

    return json_last_error() === JSON_ERROR_NONE
        ? $decoded
        : $value;
};

$format_json = function ($value) {
    return json_encode(
        $value,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );
};

$dataSebelum = $decode_json($log->data_sebelum);
$dataSesudah = $decode_json($log->data_sesudah);

$aksi       = strtoupper((string) $log->aksi);
$badgeClass = $badgeAksi[$aksi] ?? $badgeDefault;
$waktu      = strtotime($log->created_at);
$backUrl    = site_url('admin/log-aktivitas');

/* =========================================================
   Token class (selaras dengan halaman Kelola pendaftar)
   ========================================================= */
$card      = 'rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900';
$focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700/40 dark:focus-visible:ring-emerald-400/40';

$btnSecondary = 'inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:border-emerald-800/40 hover:bg-emerald-50 hover:text-emerald-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-400/30 dark:hover:bg-emerald-400/10 dark:hover:text-emerald-300 ' . $focusRing;

$chip = 'flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/20';
$dt   = 'text-xs text-slate-400 dark:text-slate-500';
$dd   = 'mt-1 text-sm font-medium text-slate-900 dark:text-white';
$secHead = 'flex items-center gap-4 px-5 py-5 sm:px-6';
$secBody = 'grid grid-cols-1 gap-5 border-t border-slate-100 px-5 py-5 dark:border-slate-800 sm:grid-cols-2 sm:px-6';

// Normalisasi data JSON menjadi array.
$before = is_array($dataSebelum)
    ? $dataSebelum
    : (is_object($dataSebelum) ? (array) $dataSebelum : []);

$after = is_array($dataSesudah)
    ? $dataSesudah
    : (is_object($dataSesudah) ? (array) $dataSesudah : []);

// Gabungkan seluruh nama field.
$fields = array_unique(array_merge(
    array_keys($before),
    array_keys($after)
));

// Format nama field agar lebih mudah dibaca.
$formatField = function ($field) {
    return ucwords(str_replace('_', ' ', $field));
};

// Format nilai agar tidak menampilkan JSON mentah.
$formatValue = function ($value) {
    if ($value === null || $value === '') {
        return '-';
    }

    if (is_bool($value)) {
        return $value ? 'Ya' : 'Tidak';
    }

    if (is_array($value) || is_object($value)) {
        $items = [];

        foreach ((array) $value as $key => $item) {
            $text = is_scalar($item) || $item === null
                ? (string) ($item ?? '-')
                : json_encode($item, JSON_UNESCAPED_UNICODE);

            $items[] = is_numeric($key)
                ? $text
                : $key . ': ' . $text;
        }

        return implode(', ', $items);
    }

    return (string) $value;
};

// Ambil field yang mengalami perubahan.
$changes = [];

foreach ($fields as $field) {
    $oldExists = array_key_exists($field, $before);
    $newExists = array_key_exists($field, $after);

    $oldValue = $oldExists ? $before[$field] : null;
    $newValue = $newExists ? $after[$field] : null;

    if (
        $oldExists !== $newExists ||
        $oldValue !== $newValue
    ) {
        $changes[] = [
            'field' => $field,
            'before' => $oldValue,
            'after' => $newValue,
        ];
    }
}

// Nilai kosong ditampilkan sebagai tanda strip.
$tampil = function ($value) use ($esc) {
    $t = $esc($value);
    return $t === '' ? '—' : $t;
};
?>
<div class="space-y-6">

  <!-- ===== HEADER HALAMAN ===== -->
  <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
    <div class="min-w-0">
      <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <span>Manajemen Sistem</span>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <a href="<?= $backUrl ?>" class="transition-colors hover:text-emerald-800 dark:hover:text-emerald-400">Log Aktivitas</a>
        <span class="icon-[ph--caret-right-bold] size-3"></span>
        <span class="text-emerald-800 dark:text-emerald-400" aria-current="page">Detail</span>
      </nav>
      <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Detail log aktivitas</h2>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Informasi lengkap aktivitas yang tercatat dalam sistem.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
      <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $badgeClass ?>"><?= $esc($aksi) ?> &middot; <span class="tabular-nums">#<?= (int) $log->id ?></span></span>
      <a href="<?= $backUrl ?>" class="<?= $btnSecondary ?>">
        <span class="icon-[ph--arrow-left-bold] size-4"></span> Kembali ke log aktivitas
      </a>
    </div>
  </section>

  <!-- Informasi aktivitas -->
  <section class="<?= $card; ?> overflow-hidden">
    <div class="<?= $secHead ?>">
      <span class="<?= $chip ?>"><span class="icon-[ph--info-bold] size-5"></span></span>
      <div>
        <h3 class="text-base font-semibold text-slate-900 dark:text-white">Informasi aktivitas</h3>
        <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Ringkasan aktivitas beserta objek yang terkait.</p>
      </div>
    </div>
    <dl class="<?= $secBody ?> lg:grid-cols-3">
      <div>
        <dt class="<?= $dt ?>">ID log</dt>
        <dd class="<?= $dd ?> tabular-nums">#<?= (int) $log->id ?></dd>
      </div>
      <div>
        <dt class="<?= $dt ?>">User ID</dt>
        <dd class="<?= $dd ?> tabular-nums"><?= $log->user_id ? (int) $log->user_id : 'Sistem' ?></dd>
      </div>
      <div>
        <dt class="<?= $dt ?>">Jenis aktivitas</dt>
        <dd class="mt-1.5"><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?= $badgeClass ?>"><?= $esc($aksi) ?></span></dd>
      </div>
      <div>
        <dt class="<?= $dt ?>">Tabel referensi</dt>
        <dd class="<?= $dd ?>"><?= $esc($log->tabel_referensi ?: '-') ?></dd>
      </div>
      <div>
        <dt class="<?= $dt ?>">ID referensi</dt>
        <dd class="<?= $dd ?> tabular-nums"><?= $log->referensi_id ? (int) $log->referensi_id : '-' ?></dd>
      </div>
      <div>
        <dt class="<?= $dt ?>">Waktu</dt>
        <dd class="<?= $dd ?> tabular-nums"><?= date('d-m-Y H:i:s', $waktu) ?> WIB</dd>
      </div>
      <div class="sm:col-span-2 lg:col-span-3">
        <dt class="<?= $dt ?>">Deskripsi</dt>
        <dd class="mt-1 text-sm leading-6 text-slate-700 dark:text-slate-300"><?= $esc($log->deskripsi ?: '-') ?></dd>
      </div>
    </dl>
  </section>

  <!-- Informasi perangkat -->
  <section class="<?= $card; ?> overflow-hidden">
    <div class="<?= $secHead ?>">
      <span class="<?= $chip ?>"><span class="icon-[ph--devices-bold] size-5"></span></span>
      <div>
        <h3 class="text-base font-semibold text-slate-900 dark:text-white">Informasi perangkat</h3>
        <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Alamat jaringan dan peramban yang digunakan saat aktivitas dilakukan.</p>
      </div>
    </div>
    <dl class="<?= $secBody ?>">

      <!-- IP Address -->
      <div>
        <dt class="<?= $dt ?>">IP Address</dt>
        <dd class="mt-1 font-mono text-sm font-medium tabular-nums text-slate-900 dark:text-white">
          <?= $esc($log->ip_address ?: '-') ?>
        </dd>
      </div>

      <!-- Perangkat -->
      <div>
        <dt class="<?= $dt ?>">Perangkat</dt>
        <dd class="<?= $dd ?>">
          <?php
          $deviceName = trim(
              ($device_info['brand'] !== '-' ? $device_info['brand'] . ' ' : '') .
              ($device_info['model'] !== '-' ? $device_info['model'] : '')
          );
          ?>
          <?= ucwords($esc($deviceName ?: $device_info['device'])) ?>
        </dd>
        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
          <?= $esc(ucfirst($device_info['type'])) ?>
        </p>
      </div>

      <!-- Browser -->
      <div>
        <dt class="<?= $dt ?>">Browser</dt>
        <dd class="<?= $dd ?>">
          <?= $esc($device_info['browser']) ?>
          <?= $esc($device_info['browser_version']) ?>
        </dd>
      </div>

      <!-- Sistem Operasi -->
      <div>
        <dt class="<?= $dt ?>">Sistem Operasi</dt>
        <dd class="<?= $dd ?>">
          <?= $esc($device_info['os']) ?>
          <?= $esc($device_info['os_version']) ?>
        </dd>
      </div>

    </dl>
  </section>

  
  <!-- Detail perubahan -->
  <section class="<?= $card; ?> overflow-hidden">

    <!-- Header -->
    <div class="flex items-center justify-between gap-3 px-5 py-4">
      <div class="flex min-w-0 items-center gap-3">
        <span class="<?= $chip ?>">
          <span class="icon-[ph--git-diff-bold] size-5"></span>
        </span>

        <div class="min-w-0">
          <h3 class="text-base font-semibold text-slate-900 dark:text-white">
            Detail perubahan
          </h3>
          <p class="text-sm text-slate-500 dark:text-slate-400">
            Perbandingan data sebelum dan sesudah.
          </p>
        </div>
      </div>

      <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold tabular-nums text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-400">
        <?= count($changes); ?> perubahan
      </span>
    </div>

    <?php if (!empty($changes)): ?>

      <!-- Daftar perubahan -->
      <div class="divide-y divide-slate-200 border-t border-slate-200 dark:divide-slate-700 dark:border-slate-700">

        <?php foreach ($changes as $change): ?>
          <div class="px-5 py-2">

            <!-- Nama field -->
            <h4 class="mb-2 text-sm font-semibold text-slate-800 dark:text-white">
              <?= $esc($change['field']); ?>
            </h4>

            <!-- Perbandingan -->
            <div class="grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-3">

              <!-- Sebelum -->
              <div class="min-w-0">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                  Sebelum:
                </p>
                <p class="break-words whitespace-pre-wrap text-sm text-rose-500 dark:text-rose-400">
                  <?= $tampil($change['before']); ?>
                </p>
              </div>

              <!-- Panah -->
              <span class="icon-[ph--arrow-right] size-4 shrink-0 text-slate-400 dark:text-slate-500"></span>

              <!-- Sesudah -->
              <div class="min-w-0">
                <p class="mb-0.5 text-sm text-slate-500 dark:text-slate-400">
                  Sesudah:
                </p>
                <p class="break-words whitespace-pre-wrap text-sm font-medium text-emerald-600 dark:text-emerald-400">
                  <?= $tampil($change['after']); ?>
                </p>
              </div>

            </div>
          </div>
        <?php endforeach; ?>

      </div>

    <?php else: ?>

      <!-- Kondisi kosong -->
      <div class="border-t border-slate-200 px-5 py-10 text-center dark:border-slate-700">
        <span class="mx-auto flex size-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400 dark:bg-white/5 dark:text-slate-500">
          <span class="icon-[ph--file-dashed-bold] size-6"></span>
        </span>

        <p class="mt-3 text-sm font-semibold text-slate-900 dark:text-white">
          Tidak ada detail perubahan
        </p>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
          Aktivitas ini tidak mencatat perubahan data.
        </p>
      </div>

    <?php endif; ?>

  </section>
</div>