<?php

namespace App\Domain\Payments;

// Inheritance: pembayaran tunai — kembalian mungkin ada.
final class CashPayment extends PaymentMethod
{
    public function describe(): string
    {
        return 'Pembayaran tunai di kasir; kembalian dikembalikan langsung.';
    }
}
