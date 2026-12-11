<?php
/** @var string $mode */
/** @var string $actionUrl */
/** @var array<string, mixed> $siswa */
/** @var string $error */
$e = static fn(mixed $v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $mode === 'edit' ? 'Ubah Siswa' : 'Tambah Siswa' ?> - MVC Proyek 1</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 32px auto; padding: 0 16px; }
        .row { margin-bottom: 12px; }
        label { display: inline-block; width: 90px; }
        input { padding: 6px 8px; width: 260px; }
        button { padding: 7px 14px; cursor: pointer; }
        .err { background: #ffebee; color: #b71c1c; padding: 10px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1><?= $mode === 'edit' ? 'Ubah Data Siswa' : 'Tambah Data Siswa' ?></h1>

    <?php if ($error !== ''): ?>
        <div class="err"><?= $e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= $e($actionUrl) ?>">
        <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="id" value="<?= $e($siswa['id']) ?>">
        <?php endif; ?>

        <div class="row">
            <label for="nis">NIS:</label>
            <input type="text" id="nis" name="nis" value="<?= $e($siswa['nis']) ?>" required>
        </div>
        <div class="row">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" value="<?= $e($siswa['nama']) ?>" required>
        </div>
        <div class="row">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= $e($siswa['email']) ?>">
        </div>

        <button type="submit"><?= $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Siswa' ?></button>
        <a href="/siswa" style="margin-left:10px;">Kembali</a>
    </form>
</body>
</html>
