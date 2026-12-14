<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PSB Al Lathifiyah - Kirim Pendaftaran</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">

<div style="display:none;max-height:0;overflow:hidden;opacity:0;">
    Berkas pendaftaran kamu sudah kami terima. Nomor pendaftaran: <?= html_escape($no_pendaftaran); ?>
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:24px 12px;">
<tr><td align="center">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">

    <!-- Header -->
    <tr><td style="padding:24px 28px 16px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td width="56" valign="middle">
                <img src="<?= html_escape($logo_url); ?>" width="48" height="48" alt="Logo" style="display:block;border:0;border-radius:10px;">
            </td>
            <td valign="middle" style="padding-left:12px;">
                <div style="font-size:15px;font-weight:bold;color:#1e293b;">Admin Penerimaan Santri Baru</div>
                <div style="font-size:13px;color:#64748b;margin-top:2px;">PPTQ Al Lathifiyah Marzuqi</div>
            </td>
            <td valign="top" align="right" style="font-size:12px;color:#64748b;white-space:nowrap;">
                <?= html_escape($tanggal); ?>
            </td>
        </tr>
        </table>
    </td></tr>
    <tr><td style="padding:0 28px;"><div style="height:3px;background:#4f46e5;border-radius:2px;"></div></td></tr>

    <!-- Isi -->
    <tr><td style="padding:24px 28px 8px 28px;font-size:15px;line-height:1.7;">
        <p style="margin:0;">Kepada<br>Yth. Saudara/i<br>
            <strong style="font-size:16px;"><?= html_escape($nama); ?></strong>
        </p>

        <p style="margin:20px 0 0 0;"><?= psb_isi_html($isi); ?></p>

        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:18px 0;width:100%;">
        <tr><td style="background:#eef2ff;border-radius:12px;padding:14px 18px;">
            <div style="font-size:12px;color:#4f46e5;">Nomor pendaftaran</div>
            <div style="font-size:20px;font-weight:bold;color:#312e81;letter-spacing:1px;"><?= html_escape($no_pendaftaran); ?></div>
        </td></tr>
        </table>

        <p style="margin:0;">
            Informasi pengumuman hasil seleksi lebih lanjut, mohon cek secara berkala notifikasi pada
            akun website masing-masing dan email yang didaftarkan.
        </p>

        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:22px 0;">
        <tr><td style="background:#4f46e5;border-radius:12px;">
            <a href="<?= html_escape($url_dashboard); ?>" style="display:inline-block;padding:12px 22px;font-size:14px;font-weight:bold;color:#ffffff;text-decoration:none;">Buka akun pendaftaran</a>
        </td></tr>
        </table>

        <p style="margin:0 0 20px 0;">Admin PSB Al Lathifiyah,</p>
    </td></tr>

    <!-- Perhatian -->
    <tr><td style="padding:0 28px 24px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr><td style="background:#fffbeb;border:1px solid #fde68a;border-radius:12px;padding:14px 18px;font-size:14px;line-height:1.6;color:#78350f;">
            <strong>PERHATIAN!</strong> Simpan baik-baik email pemberitahuan ini ya.
        </td></tr>
        </table>
        <p style="margin:14px 0 0 0;font-size:12px;line-height:1.6;color:#64748b;">
            (Catatan: pesan ini dibuat otomatis oleh sistem, mohon untuk tidak di-reply atau dibalas)
        </p>
    </td></tr>

    <!-- Footer -->
    <tr><td style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:16px 28px;text-align:center;font-size:12px;color:#64748b;">
        Pondok Pesantren Tahfidzul Qur'an Al Lathifiyah
    </td></tr>

</table>
</td></tr>
</table>
</body>
</html>