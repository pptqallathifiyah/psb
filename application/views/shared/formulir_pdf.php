<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* =====================================================================
 * HELPER (sama dengan template formulir calon santri)
 * ===================================================================== */

$esc = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

// Ambil nilai dari array ATAU object.
$val = function ($source, $key, $fallback = '—') {
    if (is_array($source)) {
        $v = isset($source[$key]) ? $source[$key] : null;
    } elseif (is_object($source)) {
        $v = isset($source->$key) ? $source->$key : null;
    } else {
        $v = null;
    }
    // Sub-array / object (mis. biodata_santri) dikembalikan apa adanya.
    if (is_array($v) || is_object($v)) return $v;
    if ($v === null || trim((string) $v) === '') return $fallback;
    return trim((string) $v);
};

// Label tampilan untuk nilai enum di database.
$human = function ($value) {
    $map = [
        'hidup'           => 'Hidup',
        'wafat'           => 'Wafat',
        'tidak_diketahui' => 'Tidak diketahui',
        'L'               => 'Laki-laki',
        'P'               => 'Perempuan',
        'sama_ayah'       => 'Sama dengan ayah kandung',
        'sama_ibu'        => 'Sama dengan ibu kandung',
        'lainnya'         => 'Wali lainnya',
    ];
    if (isset($map[$value])) return $map[$value];
    return ucfirst(str_replace('_', ' ', (string) $value));
};

// Penghasilan disimpan sebagai angka (contoh: 500000).
$rupiah = function ($value) {
    if ($value === '' || $value === '—' || $value === null) return '—';
    return is_numeric($value) ? 'Rp' . number_format((float) $value, 0, ',', '.') : $value;
};

$monthNames = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];

$tglIndo = function ($value) use ($monthNames) {
    if (empty($value) || $value === '—') return '—';
    $ts = strtotime($value);
    if (!$ts) return (string) $value;
    return date('d', $ts) . ' ' . $monthNames[(int) date('n', $ts)] . ' ' . date('Y', $ts);
};

$cleanKab = function ($value) {
    return trim(preg_replace('/\bKABUPATEN\s+/i', '', (string) $value));
};

$rows = function ($items) use ($esc) {
    foreach ($items as $label => $value) {
        echo '<tr><td class="label">' . $esc($label) . '</td><td class="value">'
            . $esc(($value === '' || $value === null) ? '—' : $value) . '</td></tr>';
    }
};

$tempatTgl = function ($tempat, $tanggal) use ($cleanKab, $tglIndo) {
    $parts = [];
    $t = $cleanKab($tempat);
    if ($t !== '' && $t !== '—') $parts[] = $t;
    $tg = $tglIndo($tanggal);
    if ($tg !== '—') $parts[] = $tg;
    return $parts ? implode(', ', $parts) : '—';
};

// Gabung dua nilai (RT / RW) tanpa menampilkan pemisah bila salah satu kosong.
$pair = function ($x, $y, $sep = ' / ') {
    $x = ($x === '—') ? '' : $x;
    $y = ($y === '—') ? '' : $y;
    if ($x === '' && $y === '') return '—';
    return $x . ($x !== '' && $y !== '' ? $sep : ($y !== '' ? $sep : '')) . $y;
};

// Detail lengkap ayah/ibu/wali ($k = 'ayah' | 'ibu' | 'wali').
$detailOrtu = function ($o, $k) use ($val, $tempatTgl, $rupiah) {
    $d = ['NIK' => $val($o, 'nik_' . $k)];

    // Tempat/tanggal lahir hanya tampil bila datanya tersedia.
    $tempat  = $val($o, 'tempat_lahir_' . $k, '');
    $tanggal = $val($o, 'tanggal_lahir_' . $k, '');
    if ($tempat !== '' || $tanggal !== '') {
        $d['Tempat, tgl. lahir'] = $tempatTgl($tempat, $tanggal);
    }

    $d['Pendidikan']  = $val($o, 'pendidikan_' . $k);
    $d['Pekerjaan']   = $val($o, 'pekerjaan_' . $k);
    $d['WhatsApp']    = $val($o, 'no_wa_' . $k);
    return $d;
};

/* =====================================================================
 * SUMBER DATA
 * ===================================================================== */

$i = isset($item) ? $item : [];
$b = $val($i, 'biodata_santri', []);
$a = $val($i, 'alamat_santri', []);
$o = $val($i, 'data_orang_tua', []);
$s = $val($i, 'data_sekolah_asal', []);
if (!is_array($b) && !is_object($b)) $b = [];
if (!is_array($a) && !is_object($a)) $a = [];
if (!is_array($o) && !is_object($o)) $o = [];
if (!is_array($s) && !is_object($s)) $s = [];

$nama  = $val($i, 'nama_lengkap');
$nomor = $val($i, 'no_pendaftaran');

$stamp        = isset($tanggal_cetak) ? strtotime($tanggal_cetak) : time();
$tanggalCetak = date('d', $stamp) . ' ' . $monthNames[(int) date('n', $stamp)] . ' ' . date('Y', $stamp);

$tanggalDaftar = $val($i, 'tanggal_kirim', '');
if ($tanggalDaftar === '') $tanggalDaftar = $val($i, 'created_at', '');

$kabupaten = $cleanKab($val($a, 'kabupaten_kota', ''));
if ($kabupaten === '' || $kabupaten === '—') $kabupaten = 'Tempat';

// Status orang tua / wali (nilai di database: hidup, wafat, tidak_diketahui).
$statusAyah = $val($o, 'status_ayah', '');
$statusIbu  = $val($o, 'status_ibu', '');
$statusWali = $val($o, 'status_wali', '');

// Detail ayah/ibu ditampilkan bila statusnya "hidup" atau status belum tersedia.
$tampilAyah = ($statusAyah === '' || $statusAyah === 'hidup');
$tampilIbu  = ($statusIbu === '' || $statusIbu === 'hidup');

// Wali punya data sendiri bila dipilih "lainnya", bila ayah & ibu keduanya
// tidak hidup, atau bila status belum tersedia tetapi nama wali terisi.
$waliSendiri = ($statusWali === 'lainnya')
    || ($statusAyah !== '' && $statusIbu !== '' && $statusAyah !== 'hidup' && $statusIbu !== 'hidup')
    || ($statusWali === '' && $val($o, 'nama_wali', '') !== '');

/* =====================================================================
 * LOGO
 * ===================================================================== */

$logoPath = defined('FCPATH') ? FCPATH . 'assets/img/main-logo.png' : '';
$logoSrc  = ($logoPath !== '' && is_file($logoPath))
    ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
    : '';

/* =====================================================================
 * IDENTITAS PONDOK (KOP)
 * Kirim $identitas_pondok (object) dari controller, sama seperti formulir calon santri.
 * ===================================================================== */

 $pondok = isset($item['identitas_pondok']) && is_object($item['identitas_pondok'])
    ? $item['identitas_pondok']
    : null;

$alamatParts = [];

// Dusun dari alamat_jalan
$dusun = trim($val($pondok, 'alamat_jalan', ''));

// Hilangkan kata "Dusun" di depan jika sudah tersimpan di database
$dusun = preg_replace('/^Dusun\s+/i', '', $dusun);

if ($dusun !== '' && $dusun !== '—') {
    $alamatParts[] = 'Dusun ' . $dusun;
}

// RT dan RW
$rt = $val($pondok, 'rt', '');
$rw = $val($pondok, 'rw', '');

if ($rt !== '' && $rt !== '—') {
    $alamatParts[] = 'RT.' . $rt;
}

if ($rw !== '' && $rw !== '—') {
    $alamatParts[] = 'RW.' . $rw;
}

// Desa
$desa = $val($pondok, 'desa', '');
if ($desa !== '' && $desa !== '—') {
    $alamatParts[] = 'Ds. ' . $cleanKab($desa);
}

// Kecamatan
$kecamatan = $val($pondok, 'kecamatan', '');
if ($kecamatan !== '' && $kecamatan !== '—') {
    $alamatParts[] = 'Kec. ' . $cleanKab($kecamatan);
}

// Kabupaten
$kabupaten = $val($pondok, 'kabupaten', '');
if ($kabupaten !== '' && $kabupaten !== '—') {
    $alamatParts[] = 'Kab. ' . $cleanKab($kabupaten);
}

// Provinsi
$provinsi = $val($pondok, 'provinsi', '');
if ($provinsi !== '' && $provinsi !== '—') {
    $alamatParts[] = $cleanKab($provinsi);
}

// Kode pos
$kodePos = $val($pondok, 'kode_pos', '');

if ($kodePos !== '' && $kodePos !== '—') {
    $alamatParts[] = 'Kode Pos ' . $kodePos;
}

// Identitas pondok
$namaPondok = $val($pondok, 'nama_pesantren', 'Pondok Pesantren');
$alamatYayasan = implode(', ', $alamatParts);
$teleponYayasan = $val($pondok, 'telepon', '');
$emailYayasan   = $val($pondok, 'email', '');
$websiteYayasan = $val($pondok, 'link_website', '');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Formulir Pendaftaran Calon Santri</title>
<style>
@page { size: A4 portrait; margin: 11mm 12mm 12mm 12mm; }
* { box-sizing: border-box; }
body { font-family: Arial, sans-serif; font-size: 9pt; line-height: 1.35; color: #172033; margin: 0; }
.header { margin-bottom: 5px; }

.kop { width: 100%; border-collapse: collapse; table-layout: fixed; }
.kop td { vertical-align: middle; }
.kop-logo { width: 16%; text-align: center; }
.kop-logo img { width: 90px; height: 90px; object-fit: contain; }
.kop-text { text-align: center; padding-right: 16%; }
.org { font-size: 12pt; font-weight: 500; line-height: 1.3; }
.org-name { font-size: 17pt; font-weight: bold; line-height: 1.2; margin: 1px 0 3px; color: #14532d; }
.org-address { font-size: 7.5pt; line-height: 1.4; }
.org-contact { margin-top: 2px; font-size: 7.5pt; line-height: 1.4; text-align: center; }
.org-contact span { display: inline-block; margin: 0 4px; }
.kop-divider { border-bottom: 2px solid #14532d; margin: 7px 0 5px; }

h1 { font-size: 12pt; font-weight: bold; text-align: center; margin: 4px 0 5px; color: #14532d; text-transform: uppercase; }

.meta { width: 100%; border-collapse: collapse; table-layout: fixed; }
.meta td { background: #f0fdf4; border: 1px solid #d1d5db; padding: 6px; font-size: 8pt; vertical-align: top; overflow-wrap: anywhere; }

.section { margin-top: 9px; page-break-inside: avoid; }
.section-title { background: #ecfdf5; border-left: 3px solid #15803d; padding: 5px 7px; margin: 0 0 5px; font-size: 8pt; color: #14532d; font-weight: bold; }
table.data { width: 100%; border-collapse: collapse; }
table.data td { border-bottom: 1px solid #e5e7eb; padding: 3px 5px; vertical-align: top; }
table.data td.label { width: 34%; color: #64748b; }
table.data td.value { font-weight: bold; overflow-wrap: break-word; }
table.cols { width: 100%; border-collapse: collapse; table-layout: fixed; }
table.cols > tbody > tr > td { width: 50%; vertical-align: top; padding-right: 7px; }
table.cols > tbody > tr > td:last-child { padding-right: 0; padding-left: 7px; }

.declaration { margin-top: 12px; padding: 7px 9px; background: #f8fafc; border: 1px solid #e2e8f0; font-size: 8pt; }

.signature-table { width: 100%; margin-top: 10px; border-collapse: collapse; table-layout: fixed; text-align: center; font-size: 8.5pt; page-break-inside: avoid; }
.signature-table td { width: 50%; vertical-align: top; padding: 0 8px; }
.signature-table .space { height: 50px; }
.signature-table .name { font-weight: bold; text-decoration: underline; min-height: 10px; }

.footer-note { position: fixed; bottom: 0; left: 0; right: 0; border-top: 1px solid #d1d5db; padding-top: 5px; font-size: 7.5pt; color: #64748b; text-align: center; }
</style>
</head>
<body>

<div class="header">
    <table class="kop">
        <tr>
            <td class="kop-logo">
                <?php if ($logoSrc !== ''): ?>
                    <img src="<?= $logoSrc; ?>" alt="Logo PPTQ Al Lathifiyah Marzuqi">
                <?php endif; ?>
            </td>
            <td class="kop-text">
                <div style="font-size: 18px; font-weight:bold;">YAYASAN PONDOK PESANTREN TAHFIDZUL QUR'AN</div>
                <div class="org-name">AL LATHIFIYAH MARZUQI SYAKUR</div>
                <div class="org-address"><?= $esc($alamatYayasan); ?></div>
                <div class="org-contact">
                    <span>HP./WA <?= $esc($teleponYayasan); ?></span>
                    <span>e-mail: <?= $esc($emailYayasan); ?></span>
                </div>
            </td>
        </tr>
    </table>

    <div class="kop-divider"></div>

    <h1>Formulir Pendaftaran Calon Santri Baru</h1>

    <table class="meta">
        <tr>
            <td><strong>No. Pendaftaran:</strong> <?= $esc($nomor); ?></td>
            <td><strong>Jenjang:</strong> <?= $esc($val($i, 'jenjang')); ?></td>
            <td><strong>Periode:</strong> <?= $esc($val($i, 'tahun_ajaran')); ?><?php $gel = $val($i, 'gelombang', ''); if ($gel !== '') echo ' Gelombang ' . $esc($gel); ?></td>
        </tr>
    </table>
</div>

<!-- A & B -->
<table class="cols">
    <tr>
        <td>
            <div class="section">
                <div class="section-title">A. Biodata Calon Santri</div>
                <table class="data">
                    <tbody>
                        <?php $rows([
                            'Nama lengkap'          => ucwords(strtolower($nama)),
                            'NISN'                  => $val($i, 'nisn'),
                            'NIK'                   => $val($b, 'nik'),
                            'Nomor KK'              => $val($b, 'nomor_kk'),
                            'Jenis kelamin'         => $human($val($b, 'jenis_kelamin', '')),
                            'Tempat, tgl. lahir'    => $tempatTgl($val($b, 'tempat_lahir', ''), $val($b, 'tanggal_lahir', '')),
                            'Kebutuhan khusus'      => $human($val($b, 'kebutuhan_khusus', '')),
                        ]); ?>
                    </tbody>
                </table>
            </div>
        </td>
        <td>
            <div class="section">
                <div class="section-title">B. Alamat Tempat Tinggal</div>
                <table class="data">
                    <tbody>
                        <?php $rows([
                            'Alamat'         => ucwords(strtolower($val($a, 'alamat_jalan'))),
                            'RT / RW'        => $pair($val($a, 'rt', ''), $val($a, 'rw', '')),
                            'Desa/Kelurahan' => $val($a, 'desa_kelurahan'),
                            'Kecamatan'      => $val($a, 'kecamatan'),
                            'Kabupaten/Kota' => $cleanKab($val($a, 'kabupaten_kota', '')),
                            'Provinsi'       => $val($a, 'provinsi'),
                            'Kode Pos'       => $val($a, 'kode_pos'),
                        ]); ?>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
</table>

<!-- C & D -->
<table class="cols">
    <tr>
        <td>
            <div class="section">
                <div class="section-title">C. Data Ayah Kandung</div>
                <table class="data">
                    <tbody>
                        <?php
                        $dataAyah = ['Nama ayah' => ucwords(strtolower($val($o, 'nama_ayah')))];
                        if ($statusAyah !== '') {
                            $dataAyah['Status ayah'] = ucwords(strtolower($human($statusAyah)));
                        }
                        if ($tampilAyah) {
                            $dataAyah += $detailOrtu($o, 'ayah');
                        }
                        $rows($dataAyah);
                        ?>
                    </tbody>
                </table>
            </div>
        </td>
        <td>
            <div class="section">
                <div class="section-title">D. Data Ibu Kandung</div>
                <table class="data">
                    <tbody>
                        <?php
                        $dataIbu = ['Nama ibu' => ucwords(strtolower($val($o, 'nama_ibu')))];
                        if ($statusIbu !== '') {
                            $dataIbu['Status ibu'] = ucwords(strtolower($human($statusIbu)));
                        }
                        if ($tampilIbu) {
                            $dataIbu += $detailOrtu($o, 'ibu');
                        }
                        $rows($dataIbu);
                        ?>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
</table>

<!-- E & F -->
<table class="cols">
    <tr>
        <td>
            <div class="section">
                <div class="section-title">E. Data Wali</div>
                <table class="data">
                    <tbody>
                        <?php
                        $dataWali = [];
                        if ($statusWali !== '') {
                            $dataWali['Status wali'] = ucwords(strtolower($human($statusWali)));
                        }
                        if ($waliSendiri) {
                            $dataWali['Nama wali']     = $val($o, 'nama_wali');
                            $dataWali['Hubungan wali'] = $human($val($o, 'hubungan_wali', ''));
                            $dataWali += $detailOrtu($o, 'wali');
                            $dataWali['Alamat wali']   = $val($o, 'alamat_wali');
                        }
                        $rows($dataWali);
                        ?>
                    </tbody>
                </table>
            </div>
        </td>
        <td>
            <div class="section">
                <div class="section-title">F. Sekolah Asal</div>
                <table class="data">
                    <tbody>
                        <?php
                        $dataSekolah = [
                            'Nama sekolah'    => strtoupper(strtolower($val($s, 'nama_sekolah'))),
                            'NPSN'            => $val($s, 'npsn'),
                        ];

                        // NSM hanya tampil jika ada isinya.
                        $nsm = $val($s, 'nsm', '');
                        if ($nsm !== '' && $nsm !== '—') {
                            $dataSekolah['NSM'] = $nsm;
                        }

                        $dataSekolah += [
                            'Kecamatan'       => $val($s, 'kecamatan_sekolah'),
                            'Kabupaten/Kota'  => $cleanKab($val($s, 'kabupaten_sekolah', '')),
                        ];
                        $rows($dataSekolah);
                        ?>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
</table>

<div class="declaration">Saya menyatakan bahwa data yang tercantum pada formulir ini benar sesuai keadaan sebenarnya dan dapat dipertanggungjawabkan.</div>

<table class="signature-table">
    <tr>
        <td>
            <div>Mengetahui,</div>
            <div>Orang Tua/Wali</div>
            <div class="space"></div>
            <div class="name">_____________________________</div>
        </td>
        <td>
            <div>
                <?= $esc(ucwords(strtolower(preg_replace('/^(Kabupaten|Kota)\s+/i', '', trim($kabupaten))))); ?>,
                <?= $esc($tanggalCetak); ?>
            </div>
            <div>Calon Santri,</div>
            <div class="space"></div>
            <div class="name"><?= $esc(strtoupper($nama)); ?></div>
        </td>
    </tr>
</table>

<div class="footer-note">
    Dokumen ini diterbitkan melalui sistem pendaftaran santri baru PPTQ Al Lathifiyah Marzuqi.
    No. Pendaftaran: <?= $esc($nomor); ?>
</div>

</body>
</html>