<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../../src/SiswaRepository.php';
require_once __DIR__ . '/../../src/Siswa.php';

class SiswaController extends Controller
{
    private SiswaRepository $repo;

    public function __construct(?SiswaRepository $repo = null)
    {
        $this->repo = $repo ?? new SiswaRepository();
    }

    // GET /siswa
    public function index(): void
    {
        $pesan = $_GET['pesan'] ?? '';
        $error = $_GET['error'] ?? '';
        $daftarSiswa = $this->repo->findAll();

        $this->view('siswa/index', [
            'daftarSiswa' => $daftarSiswa,
            'pesan' => $pesan,
            'error' => $error,
        ]);
    }

    // GET /siswa/create
    public function create(): void
    {
        $this->view('siswa/form', [
            'mode' => 'create',
            'actionUrl' => '/siswa/store',
            'siswa' => ['id' => '', 'nis' => '', 'nama' => '', 'email' => ''],
            'error' => $_GET['error'] ?? '',
        ]);
    }

    // POST /siswa/store
    public function store(): void
    {
        $nis = trim((string) ($_POST['nis'] ?? ''));
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        if ($nis === '' || $nama === '') {
            $this->redirect('/siswa/create?error=' . urlencode('NIS dan Nama wajib diisi.'));
        }

        try {
            $this->repo->create(new Siswa($nama, $nis, $email), 1);
            $this->redirect('/siswa?pesan=' . urlencode('Data siswa berhasil ditambahkan.'));
        } catch (Throwable $e) {
            $this->redirect('/siswa/create?error=' . urlencode('Gagal menyimpan: ' . $e->getMessage()));
        }
    }

    // GET /siswa/edit
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $data = $id > 0 ? $this->repo->findById($id) : null;

        if (!$data) {
            $this->redirect('/siswa?error=' . urlencode('Data siswa tidak ditemukan.'));
        }

        $this->view('siswa/form', [
            'mode' => 'edit',
            'actionUrl' => '/siswa/update',
            'siswa' => $data,
            'error' => $_GET['error'] ?? '',
        ]);
    }

    // POST /siswa/update
    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $nis = trim((string) ($_POST['nis'] ?? ''));
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        if ($id <= 0 || $nis === '' || $nama === '') {
            $this->redirect('/siswa?error=' . urlencode('Data ubah tidak valid.'));
        }

        try {
            $this->repo->update($id, $nis, $nama, $email);
            $this->redirect('/siswa?pesan=' . urlencode('Data siswa berhasil diubah.'));
        } catch (Throwable $e) {
            $this->redirect('/siswa?error=' . urlencode('Gagal mengubah: ' . $e->getMessage()));
        }
    }

    // POST /siswa/delete
    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('/siswa?error=' . urlencode('ID siswa tidak valid.'));
        }

        try {
            $this->repo->delete($id);
            $this->redirect('/siswa?pesan=' . urlencode('Data siswa berhasil dihapus.'));
        } catch (Throwable $e) {
            $this->redirect('/siswa?error=' . urlencode('Gagal menghapus: ' . $e->getMessage()));
        }
    }
}
