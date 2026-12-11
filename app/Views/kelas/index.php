<?php
/** @var array<int, array<string, mixed>> $daftarKelas */
$e = static fn(mixed $v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kelas - MVC Proyek 1</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 720px; margin: 32px auto; padding: 0 16px; }
        nav a { margin-right: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f4f6f8; }
    </style>
</head>
<body>
    <nav>
        <a href="/siswa">Data Siswa</a>
        <a href="/kelas"><strong>Daftar Kelas</strong></a>
    </nav>
    <h1>Daftar Kelas</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kelas</th>
                <th>Kapasitas Maksimal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarKelas as $k): ?>
                <tr>
                    <td><?= $e($k['id']) ?></td>
                    <td><?= $e($k['nama_kelas']) ?></td>
                    <td><?= $e($k['kapasitas_maksimal']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
