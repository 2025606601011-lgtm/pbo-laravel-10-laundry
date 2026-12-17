<?php

namespace App\Interfaces;

// Kontrak objek yang bisa dirangkum menjadi laporan.
interface ReportableInterface
{
    /** @return array<string, float|int|string> */
    public function summary(): array;
}
