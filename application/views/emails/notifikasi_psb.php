<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul); ?></title>
</head>
<body style="margin:0;padding:0;background:#f5f5f4;font-family:Arial,Helvetica,sans-serif;color:#292524;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">Pemberitahuan baru dari panitia PSB PPTQ Al Lathifiyah Marzuqi.</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f4;padding:24px 12px;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border:1px solid #e7e5e4;border-radius:8px;overflow:hidden;">
    <tr><td style="padding:22px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
            <td width="52" valign="middle"><img src="<?= html_escape($logo_url); ?>" width="44" height="44" alt="Logo PPTQ Al Lathifiyah" style="display:block;object-fit:contain;border:0;"></td>
            <td valign="middle" style="padding-left:12px;"><div style="font-size:15px;font-weight:bold;color:#064e3b;">Panitia Penerimaan Santri Baru</div><div style="font-size:13px;color:#78716c;margin-top:3px;">Informasi resmi PSB</div></td>
        </tr></table>
    </td></tr>
    <tr><td style="height:3px;background:#d97706;"></td></tr>
    <tr><td style="padding:26px 28px 10px;font-size:14px;line-height:1.7;">
        <h1 style="margin:0 0 20px;font-family:Georgia,serif;font-size:22px;line-height:1.35;color:#064e3b;"><?= html_escape($judul); ?></h1>
        <p style="margin:0 0 18px;">Kepada Yth. Saudara/i<br><strong style="font-size:15px;color:#022c22;"><?= html_escape($nama); ?></strong></p>
        <div><?= $pesan; ?></div>
        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:22px 0 12px;"><tr><td style="background:#065f46;border-radius:4px;">
            <a href="<?= html_escape($url_dashboard); ?>" style="display:inline-block;padding:12px 20px;font-size:14px;font-weight:bold;color:#ffffff;text-decoration:none;">Buka akun PSB</a>
        </td></tr></table>
    </td></tr>
    <tr><td style="padding:8px 28px 22px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td style="background:#fffbeb;border:1px solid #fde68a;border-radius:4px;padding:12px 15px;font-size:13px;line-height:1.6;color:#78350f;">
            <strong>Perhatian:</strong> simpan pemberitahuan ini. Panitia tidak pernah meminta kata sandi atau kode akses melalui email.
        </td></tr></table>
        <p style="margin:12px 0 0;font-size:12px;line-height:1.6;color:#78716c;">Pesan ini dibuat otomatis oleh sistem. Mohon tidak membalas email ini.</p>
    </td></tr>
    <tr><td style="background:#064e3b;padding:15px 28px;text-align:center;font-size:12px;color:#ecfdf5;">PPTQ Al Lathifiyah Marzuqi | Panitia PSB</td></tr>
</table>
</td></tr></table>
</body>
</html>
