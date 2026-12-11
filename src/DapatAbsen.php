<?php

declare(strict_types=1);

interface DapatAbsen
{
    public function absen(string $tanggal, string $status): string;
}
