<?php

namespace App\Domain\Payments;

// Inheritance: transfer bank — perlu konfirmasi mutasi.
final class TransferPayment extends PaymentMethod
{
    public function describe(): string
    {
        return 'Transfer bank; pembayaran dianggap masuk setelah mutasi terverifikasi.';
    }
}
