<?php

namespace App\Domain\Services;

// Inheritance: layanan satuan (cuci sepatu, bed cover) — harga per pcs.
final class SatuanService extends LaundryService
{
    public function calculate(float $quantity, float $unitPrice): float
    {
        $pcs = max(1, (int) round($quantity));

        return round($pcs * $unitPrice, 2);
    }

    public function describe(): string
    {
        return "Harga per {$this->unit}, minimal 1 {$this->unit}";
    }
}
