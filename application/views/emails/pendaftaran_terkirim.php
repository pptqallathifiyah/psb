<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PSB Al Lathifiyah - Kirim Pendaftaran</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f4;font-family:Arial,Helvetica,sans-serif;color:#292524;">

<div style="display:none;max-height:0;overflow:hidden;opacity:0;">
    Berkas pendaftaran kamu sudah kami terima. Nomor pendaftaran: <?= html_escape($no_pendaftaran); ?>
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f4;padding:24px 12px;">
<tr><td align="center">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:8px;overflow:hidden;border:1px solid #e7e5e4;">

    <!-- Header -->
    <tr><td style="padding:24px 28px 16px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td width="56" valign="middle">
            <img src="<?= html_escape($logo_url); ?>" width="44" height="44" alt="Logo PPTQ Al Lathifiyah" style="display:block;border:0;object-fit:contain;">
            </td>
            <td valign="middle" style="padding-left:12px;">
                <div style="font-size:15px;font-weight:bold;color:#064e3b;">Panitia Penerimaan Santri Baru</div>
                <div style="font-size:13px;color:#78716c;margin-top:3px;">Informasi resmi PSB</div>
            </td>
            <td valign="top" align="right" style="font-size:12px;color:#78716c;white-space:nowrap;">
                <?= html_escape($tanggal); ?>
            </td>
        </tr>
        </table>
    </td></tr>
    <tr><td style="height:3px;background:#d97706;"></td></tr>

    <!-- Isi -->
    <tr><td style="padding:24px 28px 8px 28px;font-size:15px;line-height:1.7;">
        <p style="margin:0;">Kepada<br>Yth. Saudara/i<br>
            <strong style="font-size:16px;"><?= html_escape($nama); ?></strong>
        </p>

        <p style="margin:20px 0 0 0;"><?= psb_isi_html($isi); ?></p>

        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:18px 0;width:100%;">
        <tr><td style="background:#ecfdf5;border-radius:4px;padding:14px 18px;">
            <div style="font-size:12px;color:#065f46;">Nomor pendaftaran</div>
            <div style="font-size:20px;font-weight:bold;color:#022c22;letter-spacing:1px;"><?= html_escape($no_pendaftaran); ?></div>
        </td></tr>
        </table>

        <p style="margin:0;">
            Informasi pengumuman hasil seleksi lebih lanjut, mohon cek secara berkala notifikasi pada
            akun website masing-masing dan email yang didaftarkan.
        </p>

        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:22px 0;">
        <tr><td style="background:#065f46;border-radius:4px;">
            <a href="<?= html_escape($url_dashboard); ?>" style="display:inline-block;padding:12px 20px;font-size:14px;font-weight:bold;color:#ffffff;text-decoration:none;">Buka akun PSB</a>
        </td></tr>
        </table>

    </td></tr>

    <!-- Perhatian -->
    <tr><td style="padding:0 28px 24px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr><td style="background:#fffbeb;border:1px solid #fde68a;border-radius:4px;padding:12px 15px;font-size:13px;line-height:1.6;color:#78350f;">
            <strong>PERHATIAN!</strong> Simpan baik-baik email pemberitahuan ini ya.
        </td></tr>
        </table>
        <p style="margin:14px 0 0 0;font-size:12px;line-height:1.6;color:#64748b;">
        (Pesan ini dibuat otomatis oleh sistem. Mohon tidak membalas email ini.)
        </p>
    </td></tr>

    <!-- Footer -->
    <tr><td style="background:#064e3b;padding:15px 28px;text-align:center;font-size:12px;color:#ecfdf5;">
        PPTQ Al Lathifiyah Marzuqi | Panitia PSB
    </td></tr>

</table>
</td></tr>
</table>
</body>
</html>
