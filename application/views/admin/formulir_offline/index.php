<?php defined('BASEPATH') OR exit('No direct script access allowed');
$esc = static function ($value) { return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8'); };
$setting = $settings ?? [];
$namaPondok = 'AL LATHIFIYAH MARZUQI SYAKUR';
$alamat = array_filter([
    !empty($setting['alamat_jalan']) ? $setting['alamat_jalan'] : '',
    !empty($setting['rt']) ? 'RT.' . $setting['rt'] : '',
    !empty($setting['rw']) ? 'RW.' . $setting['rw'] : '',
    !empty($setting['desa']) ? 'Ds. ' . $setting['desa'] : '',
    !empty($setting['kecamatan']) ? 'Kec. ' . $setting['kecamatan'] : '',
    !empty($setting['kabupaten']) ? $setting['kabupaten'] : '',
    !empty($setting['kode_pos']) ? 'Kode Pos ' . $setting['kode_pos'] : '',
]);
$alamatPondok = implode(', ', $alamat);
$logoPath = FCPATH . 'assets/img/main-logo.png';
$logoSrc = is_file($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';
$simpleRow = static function ($label, $valueType = 'fill', $valueHtml = '') use ($esc) {
    echo '<table class="fields field-row"><colgroup><col width="35%" style="width:35%"><col width="65%" style="width:65%"></colgroup><tr>';
    echo '<td class="label" width="35%" style="width:35%">' . $esc($label) . '</td>';
    echo '<td class="' . $esc($valueType) . '" width="65%" style="width:65%">' . $valueHtml . '</td></tr></table>';
};
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formulir Pendaftaran Calon Santri Baru - Offline</title>
<style>
@page { size: A4 portrait; margin: 11mm 12mm 12mm; }
* { box-sizing: border-box; }
body { margin: 0; color: #172033; background: #fff; font-family: Arial, sans-serif; font-size: 9pt; line-height: 1.35; }
.toolbar { position: sticky; top: 0; z-index: 5; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 12px 20px; color: #fff; background: #064e3b; box-shadow: 0 2px 8px #0002; }
.toolbar p { margin: 0; font-size: 14px; }
.toolbar button { padding: 10px 16px; border: 0; border-radius: 5px; color: #052e23; background: #f59e0b; font-weight: 700; cursor: pointer; }
.paper { width: 186mm; min-height: 274mm; margin: 16px auto; padding: 0; background: #fff; }
.header { margin-bottom: 7px; }
.kop { width: 100%; border-collapse: collapse; table-layout: fixed; }
.kop td { vertical-align: middle; }
.kop-logo { width: 16%; text-align: center; }
.kop-logo img { width: 90px; height: 90px; object-fit: contain; }
.kop-text { padding-right: 16%; text-align: center; }
.org { font-size: 12pt; font-weight: 500; line-height: 1.3; }
.org-name { margin: 1px 0 3px; color: #14532d; font-size: 17pt; font-weight: bold; line-height: 1.2; text-transform: uppercase; }
.org-address, .org-contact { font-size: 7.5pt; line-height: 1.4; }
.org-contact { margin-top: 2px; }
.kop-divider { margin: 7px 0 5px; border-bottom: 2px solid #14532d; }
h1 { margin: 4px 0 5px; color: #14532d; font-size: 12pt; font-weight: bold; text-align: center; text-transform: uppercase; }
.section { margin-top: 9px; page-break-inside: avoid; }
.section + .section .section-title { border-top: 0; }
.section-title { margin: 0 0 5px; padding: 5px 7px; border-left: 3px solid #15803d; background: #ecfdf5; color: #14532d; font-size: 10pt; font-weight: bold; }
table.fields { width: 100%; border-collapse: collapse; table-layout: fixed; }
table.fields td { padding: 4px 6px; border: 1px solid #d1d5db; vertical-align: middle; font-size: 10pt; }
table.fields td.label { width: 35%; color: #3a3a3a; font-size: 10pt; font-weight: normal; border-right-color: #94a3b8; }
table.fields td.fill { width: 65%; }
.field-row { margin: 0; }
.paired-layout { width: 100%; margin-top: 4mm; border-collapse: collapse; table-layout: fixed; }
.section-title + .paired-layout { margin-top: 0; }
.paired-layout > tbody > tr > td { width: 50%; padding: 0 7px 0 0; vertical-align: top; }
.paired-layout > tbody > tr > td:last-child { padding: 0 0 0 7px; }
.choices { white-space: nowrap; font-size: 10pt; line-height: 1.35; }
.check { display: inline-block; width: 10px; height: 10px; margin: 0 3px 0 1px; border: 1px solid #111; vertical-align: middle; }
.signature-area { margin-top: 9mm; page-break-inside: avoid; }
.signature-table { width: 100%; border-collapse: collapse; table-layout: fixed; text-align: center; font-size: 10pt; }
.signature-table td { width: 50%; padding: 0 12px; vertical-align: top; }
.signature-space { height: 18mm; }
.signature-line { width: 68%; margin: 0 auto; border-top: 1px solid #111; }
.pdf-output { background: #fff !important; }
.pdf-output .paper { width: auto; min-height: 0; margin: 0; padding: 0; box-shadow: none; }
@media print {
  body { background: #fff; }
  .toolbar { display: none !important; }
  .paper { width: auto; min-height: 0; margin: 0; padding: 0; box-shadow: none; }
}
</style>
</head>
<body class="<?= empty($pdf_output) ? '' : 'pdf-output'; ?>">
<?php if (empty($pdf_output)): ?><div class="toolbar"><p><strong>Formulir pendaftaran offline</strong> &middot; satu halaman A4</p><button type="button" onclick="window.print()">Cetak formulir</button></div><?php endif; ?>
<main class="paper">
  <header class="header">
    <table class="kop"><tr>
      <td class="kop-logo"><?php if ($logoSrc !== ''): ?><img src="<?= $logoSrc; ?>" alt="Logo PPTQ Al Lathifiyah Marzuqi"><?php endif; ?></td>
      <td class="kop-text">
        <div class="org">YAYASAN PONDOK PESANTREN TAHFIDZUL QUR'AN</div>
        <div class="org-name"><?= $esc($namaPondok); ?></div>
        <div class="org-address"><?= $esc($alamatPondok); ?></div>
        <div class="org-contact"><span>HP. <?= !empty($setting['no_hp']) ? $esc($setting['no_hp']) : ''; ?></span><?= !empty($setting['email']) ? ' &nbsp; <span>e-mail: ' . $esc($setting['email']) . '</span>' : ''; ?></div>
      </td>
    </tr></table>
    <div class="kop-divider"></div>
    <h1>Formulir Pendaftaran Calon Santri Baru</h1>
  </header>

  <section class="section">
    <h2 class="section-title">A. Identitas Calon Santri</h2>
    <table class="paired-layout"><tr>
      <td><?php $simpleRow('Nama lengkap'); $simpleRow('NISN'); $simpleRow('Email aktif'); $simpleRow('Nomor WhatsApp'); $simpleRow('Jenjang pilihan', 'choices', '<span class="check"></span>MTs &nbsp; <span class="check"></span>SMA'); ?></td>
      <td><?php $simpleRow('NIK'); $simpleRow('Nomor KK'); $simpleRow('TTL'); $simpleRow('Jenis kelamin', 'choices', '<span class="check"></span>Laki-laki &nbsp; <span class="check"></span>Perempuan'); $simpleRow('Anak ke'); ?></td>
    </tr></table>
  </section>

  <table class="paired-layout"><tr>
    <td><section class="section">
      <h2 class="section-title">B. Alamat Tempat Tinggal</h2>
      <?php $simpleRow('Provinsi'); $simpleRow('Kabupaten/kota'); $simpleRow('Kecamatan'); $simpleRow('Desa/kelurahan'); $simpleRow('Dusun / jalan'); $simpleRow('RT / RW', 'fill', 'RT: ............ &nbsp;&nbsp; RW: ............'); ?>
    </section></td>
    <td><section class="section">
      <h2 class="section-title">C. Sekolah Asal</h2>
      <?php $simpleRow('Nama sekolah'); $simpleRow('NPSN'); $simpleRow('Tahun lulus'); $simpleRow('Provinsi'); $simpleRow('Kabupaten/kota'); $simpleRow('Kecamatan'); ?>
    </section></td>
  </tr></table>

  <table class="paired-layout"><tr>
    <td><section class="section">
      <h2 class="section-title">D. Data Ayah Kandung</h2>
      <?php $simpleRow('Nama ayah'); $simpleRow('Status', 'choices', '<span class="check"></span>Hidup &nbsp; <span class="check"></span>Wafat'); $simpleRow('NIK'); $simpleRow('TTL'); $simpleRow('Nomor WhatsApp'); ?>
    </section></td>
    <td><section class="section">
      <h2 class="section-title">E. Data Ibu Kandung</h2>
      <?php $simpleRow('Nama ibu'); $simpleRow('Status', 'choices', '<span class="check"></span>Hidup &nbsp; <span class="check"></span>Wafat'); $simpleRow('NIK'); $simpleRow('TTL'); $simpleRow('Nomor WhatsApp'); ?>
    </section></td>
  </tr></table>

  <section class="signature-area">
    <table class="signature-table"><tr>
      <td><div>Mengetahui,</div><strong>Orang Tua/Wali</strong><div class="signature-space"></div><div class="signature-line"></div></td>
      <td><div>......................., .................... 20.....</div><strong>Calon Santri</strong><div class="signature-space"></div><div class="signature-line"></div></td>
    </tr></table>
  </section>
</main>
</body>
</html>
