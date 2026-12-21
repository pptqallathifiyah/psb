<?php defined('BASEPATH') OR exit('No direct script access allowed');
$esc = static function ($value) { return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8'); };
$setting = $settings ?? [];
$namaPondok = 'AL LATHIFIYAH MARZUQI SYAKUR';
$alamat = array_filter([
    !empty($setting['alamat_jalan']) ? 'Dusun ' . $setting['alamat_jalan'] : '',
    !empty($setting['rt']) ? 'RT.' . $setting['rt'] : '',
    !empty($setting['rw']) ? 'RW.' . $setting['rw'] : '',
    !empty($setting['desa']) ? 'Ds. ' . $setting['desa'] : '',
    !empty($setting['kecamatan']) ? 'Kec. ' . $setting['kecamatan'] : '',
    !empty($setting['kabupaten']) ? 'Kab. ' . $setting['kabupaten'] : '',
    !empty($setting['provinsi']) ? $setting['provinsi'] : '',
    !empty($setting['kode_pos']) ? 'Kode Pos ' . $setting['kode_pos'] : '',
]);
$alamatPondok = implode(', ', $alamat);
$logoPath = FCPATH . 'assets/img/main-logo.png';
$logoSrc = is_file($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';
$formRow = static function (array $cells) use ($esc) {
    echo '<table class="fields field-row"><colgroup>';
    foreach ($cells as $cell) {
        $width = (float) $cell['width'] . '%';
        echo '<col width="' . $width . '" style="width:' . $width . '">';
    }
    echo '</colgroup><tr>';
    foreach ($cells as $cell) {
        $type = $cell['type'] ?? 'fill';
        $width = (float) $cell['width'] . '%';
        $content = $type === 'label' ? $esc($cell['text'] ?? '') : ($cell['html'] ?? '');
        echo '<td class="' . $esc($type) . '" width="' . $width . '" style="width:' . $width . '">' . $content . '</td>';
    }
    echo '</tr></table>';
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
body { margin: 0; color: #111; background: #fff; font-family: Arial, sans-serif; font-size: 9pt; line-height: 1.25; }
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
h1 { margin: 4px 0 8px; color: #111; font-size: 11pt; text-align: center; text-transform: uppercase; }
.section { margin-top: 0; page-break-inside: avoid; }
.section + .section .section-title { border-top: 0; }
.section-title { margin: 0; padding: 3px 6px; border: 1px solid #111; background: #fff; color: #111; font-size: 9pt; font-weight: bold; text-transform: uppercase; }
table.fields { width: 100%; border-collapse: collapse; table-layout: fixed; }
table.fields td { height: 10mm; padding: 2px 4px; border: 1px solid #111; vertical-align: middle; }
table.fields td.label { background: #fff; font-size: 8.5pt; font-weight: normal; }
table.fields td.fill { background: #fff; }
.field-row { margin-top: -1px; }
.section-title + .field-row { margin-top: -1px; }
.field-row td.label { white-space: nowrap; }
.paired-layout { width: 100%; margin-top: 4mm; border-collapse: collapse; table-layout: fixed; }
.paired-layout > tbody > tr > td { width: 50%; padding: 0 4px 0 0; vertical-align: top; }
.paired-layout > tbody > tr > td:last-child { padding: 0 0 0 4px; }
.paired-layout .section-title { min-height: 7mm; }
.choices { white-space: nowrap; font-size: 8.5pt; }
.check { display: inline-block; width: 9px; height: 9px; margin: 0 3px 0 1px; border: 1px solid #111; vertical-align: -1px; }
.signature-area { margin-top: 9mm; page-break-inside: avoid; }
.signature-table { width: 100%; border-collapse: collapse; table-layout: fixed; text-align: center; font-size: 8pt; }
.signature-table td { width: 50%; padding: 0 12px; vertical-align: top; }
.signature-space { height: 15mm; }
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
    <?php
    $formRow([
        ['type' => 'label', 'text' => 'Nama lengkap', 'width' => 12], ['type' => 'fill', 'width' => 40],
        ['type' => 'label', 'text' => 'NISN', 'width' => 6], ['type' => 'fill', 'width' => 18],
        ['type' => 'label', 'text' => 'Anak ke', 'width' => 8], ['type' => 'fill', 'width' => 16],
    ]);
    $formRow([
        ['type' => 'label', 'text' => 'Email aktif', 'width' => 10], ['type' => 'fill', 'width' => 35],
        ['type' => 'label', 'text' => 'Nomor WhatsApp', 'width' => 15], ['type' => 'fill', 'width' => 40],
    ]);
    $formRow([
        ['type' => 'label', 'text' => 'Jenjang pilihan', 'width' => 13], ['type' => 'choices', 'width' => 19, 'html' => '<span class="check"></span>MTs &nbsp; <span class="check"></span>SMA'],
        ['type' => 'label', 'text' => 'NIK', 'width' => 6], ['type' => 'fill', 'width' => 18],
        ['type' => 'label', 'text' => 'Nomor KK', 'width' => 10], ['type' => 'fill', 'width' => 34],
    ]);
    $formRow([
        ['type' => 'label', 'text' => 'Tempat, tanggal lahir', 'width' => 16], ['type' => 'fill', 'width' => 34],
        ['type' => 'label', 'text' => 'Jenis kelamin', 'width' => 12], ['type' => 'choices', 'width' => 38, 'html' => '<span class="check"></span>Laki-laki &nbsp; <span class="check"></span>Perempuan'],
    ]);
    ?>
  </section>

  <table class="paired-layout"><tr>
    <td><section class="section">
      <h2 class="section-title">B. Alamat Tempat Tinggal</h2>
      <?php
      $formRow([
          ['type' => 'label', 'text' => 'Provinsi', 'width' => 24], ['type' => 'fill', 'width' => 76],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Kabupaten/kota', 'width' => 34], ['type' => 'fill', 'width' => 66],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Kecamatan', 'width' => 22], ['type' => 'fill', 'width' => 28],
          ['type' => 'label', 'text' => 'Desa/kelurahan', 'width' => 23], ['type' => 'fill', 'width' => 27],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Dusun / jalan', 'width' => 30], ['type' => 'fill', 'width' => 70],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'RT', 'width' => 10], ['type' => 'fill', 'width' => 20],
          ['type' => 'label', 'text' => 'RW', 'width' => 10], ['type' => 'fill', 'width' => 60],
      ]);
      ?>
    </section></td>
    <td><section class="section">
      <h2 class="section-title">C. Sekolah Asal</h2>
      <?php
      $formRow([
          ['type' => 'label', 'text' => 'Nama sekolah asal', 'width' => 34], ['type' => 'fill', 'width' => 66],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'NPSN', 'width' => 18], ['type' => 'fill', 'width' => 22],
          ['type' => 'label', 'text' => 'Tahun lulus', 'width' => 28], ['type' => 'fill', 'width' => 32],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Provinsi', 'width' => 26], ['type' => 'fill', 'width' => 74],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Kabupaten/kota', 'width' => 38], ['type' => 'fill', 'width' => 62],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Kecamatan', 'width' => 26], ['type' => 'fill', 'width' => 74],
      ]);
      ?>
    </section></td>
  </tr></table>

  <table class="paired-layout"><tr>
    <td><section class="section">
      <h2 class="section-title">D. Data Ayah Kandung</h2>
      <?php
      $formRow([
          ['type' => 'label', 'text' => 'Nama ayah kandung', 'width' => 36], ['type' => 'fill', 'width' => 64],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Status', 'width' => 20], ['type' => 'choices', 'width' => 80, 'html' => '<span class="check"></span>Hidup &nbsp; <span class="check"></span>Wafat &nbsp; <span class="check"></span>Tidak diketahui'],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'NIK', 'width' => 12], ['type' => 'fill', 'width' => 23],
          ['type' => 'label', 'text' => 'Tempat, tanggal lahir', 'width' => 32], ['type' => 'fill', 'width' => 33],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Nomor WhatsApp', 'width' => 34], ['type' => 'fill', 'width' => 66],
      ]);
      ?>
    </section></td>
    <td><section class="section">
      <h2 class="section-title">E. Data Ibu Kandung</h2>
      <?php
      $formRow([
          ['type' => 'label', 'text' => 'Nama ibu kandung', 'width' => 36], ['type' => 'fill', 'width' => 64],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Status', 'width' => 20], ['type' => 'choices', 'width' => 80, 'html' => '<span class="check"></span>Hidup &nbsp; <span class="check"></span>Wafat &nbsp; <span class="check"></span>Tidak diketahui'],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'NIK', 'width' => 12], ['type' => 'fill', 'width' => 23],
          ['type' => 'label', 'text' => 'Tempat, tanggal lahir', 'width' => 32], ['type' => 'fill', 'width' => 33],
      ]);
      $formRow([
          ['type' => 'label', 'text' => 'Nomor WhatsApp', 'width' => 34], ['type' => 'fill', 'width' => 66],
      ]);
      ?>
    </section></td>
  </tr></table>

  <section class="signature-area">
    <table class="signature-table"><tr>
      <td><div>Mengetahui,</div><strong>Orang Tua/Wali</strong><div class="signature-space"></div><div class="signature-line"></div></td>
      <td><div>......................., ............. 20.....</div><strong>Calon Santri</strong><div class="signature-space"></div><div class="signature-line"></div></td>
    </tr></table>
  </section>
</main>
</body>
</html>
