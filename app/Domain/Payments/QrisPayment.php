<?php

namespace App\Domain\Payments;

// Inheritance: QRIS — pembayaran digital instan.
final class QrisPayment extends PaymentMethod
{
    public function describe(): string
    {
        return 'Pembayaran QRIS; dana masuk instan via scan kode QR.';
    }
}
