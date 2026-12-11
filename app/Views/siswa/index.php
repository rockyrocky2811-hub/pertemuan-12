<?php
/** @var array<int, array<string, mixed>> $daftarSiswa */
/** @var string $pesan */
/** @var string $error */
$e = static fn(mixed $v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa - MVC Proyek 1</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 840px; margin: 32px auto; padding: 0 16px; }
        nav a { margin-right: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f4f6f8; }
        .ok { background: #e8f5e9; color: #1b5e20; padding: 10px; margin: 12px 0; }
        .err { background: #ffebee; color: #b71c1c; padding: 10px; margin: 12px 0; }
        .btn { display: inline-block; padding: 6px 12px; background: #1976d2; color: #fff; text-decoration: none; border-radius: 4px; }
        button { padding: 5px 10px; cursor: pointer; }
    </style>
</head>
<body>
    <nav>
        <a href="/siswa"><strong>Data Siswa</strong></a>
        <a href="/kelas">Daftar Kelas</a>
    </nav>

    <h1>Daftar Siswa (Struktur MVC)</h1>
    <p><a class="btn" href="/siswa/create">+ Tambah Siswa</a></p>

    <?php if ($pesan !== ''): ?>
        <div class="ok"><?= $e($pesan) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="err"><?= $e($error) ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarSiswa)): ?>
                <tr><td colspan="5">Belum ada data siswa.</td></tr>
            <?php else: ?>
                <?php foreach ($daftarSiswa as $row): ?>
                    <tr>
                        <td><?= $e($row['id']) ?></td>
                        <td><?= $e($row['nis']) ?></td>
                        <td><?= $e($row['nama']) ?></td>
                        <td><?= $e($row['email'] ?: '-') ?></td>
                        <td>
                            <a href="/siswa/edit?id=<?= urlencode((string) $row['id']) ?>">Ubah</a>
                            <form method="post" action="/siswa/delete" style="display:inline; margin-left:6px;">
                                <input type="hidden" name="id" value="<?= $e($row['id']) ?>">
                                <button type="submit" onclick="return confirm('Hapus data siswa ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
