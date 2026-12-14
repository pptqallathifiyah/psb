<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul); ?></title>
</head>
<body>

    <p>
        Kepada<br>
        Yth. Saudara/i<br>
        <strong><?= html_escape($nama); ?></strong>
    </p>

    <div>
        <?= $pesan; ?>
    </div>

    <p class="mt-12 mb-0">
        <strong>PERHATIAN!</strong>
        Simpan baik-baik email pemberitahuan ini.
    </p>

    <p>
        (Catatan: pesan ini di-generate otomatis oleh sistem,
        mohon untuk tidak <i>di-reply</i>/tidak dibalas)
    </p>

    <p>
        <strong>PPTQ Al Lathifiyah Marzuqi</strong>
    </p>

</body>
</html>