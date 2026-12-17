<?php

namespace App\Interfaces;

// Kontrak perhitungan harga layanan — Polymorphism via implementasi berbeda.
interface PricingInterface
{
    /**
     * Hitung subtotal untuk kuantitas tertentu.
     */
    public function calculate(float $quantity, float $unitPrice): float;

    /**
     * Deskripsi singkat aturan harga layanan ini.
     */
    public function describe(): string;
}
