<?php

declare(strict_types=1);

require_once __DIR__ . '/Pengguna.php';
require_once __DIR__ . '/DapatAbsen.php';

class Siswa extends Pengguna implements DapatAbsen
{
    private string $nis;

    public function __construct(string $nama, string $nis = '', string $email = '')
    {
        parent::__construct($nama, $email);
        $this->nis = $nis;
    }

    public function getNis(): string
    {
        return $this->nis;
    }

    public function absen(string $tanggal, string $status): string
    {
        return "{$this->nama} ({$tanggal}): {$status}";
    }
}
