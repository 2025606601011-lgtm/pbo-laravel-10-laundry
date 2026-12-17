<?php

namespace App\Traits;

// Trait: reusable formatting nominal Rupiah.
trait FormatsRupiah
{
    public function formatRupiah(float|int|string|null $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
