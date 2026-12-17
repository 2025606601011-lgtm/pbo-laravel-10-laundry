<?php

namespace App\Interfaces;

// Kontrak objek yang bisa menerima pembayaran.
interface PayableInterface
{
    public function totalAmount(): float;
    public function paidAmount(): float;
    public function remainingAmount(): float;
    public function isPaidOff(): bool;
}
