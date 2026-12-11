<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../../src/Database.php';

class KelasController extends Controller
{
    public function index(): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, nama_kelas, kapasitas_maksimal FROM kelas ORDER BY id ASC');
        $daftarKelas = $stmt->fetchAll();

        $this->view('kelas/index', [
            'daftarKelas' => $daftarKelas,
        ]);
    }
}
