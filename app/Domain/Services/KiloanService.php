<?php

namespace App\Domain\Services;

// Inheritance: layanan kiloan (cuci kering/setrika) — harga per kg.
final class KiloanService extends LaundryService
{
    public const MIN_WEIGHT_KG = 1.0;

    public function calculate(float $quantity, float $unitPrice): float
    {
        $weight = max($quantity, self::MIN_WEIGHT_KG);

        return round($weight * $unitPrice, 2);
    }

    public function describe(): string
    {
        return "Harga per {$this->unit}, minimal " . self::MIN_WEIGHT_KG . " {$this->unit}";
    }
}
