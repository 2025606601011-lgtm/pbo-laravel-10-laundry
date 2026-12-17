<?php

namespace App\Domain\Payments;

// Factory: kode metode → object PaymentMethod yang tepat.
class PaymentMethodFactory
{
    public static function make(string $code): PaymentMethod
    {
        return match ($code) {
            'tunai' => new CashPayment('tunai', 'Tunai'),
            'transfer' => new TransferPayment('transfer', 'Transfer'),
            'qris' => new QrisPayment('qris', 'QRIS'),
            default => throw new \InvalidArgumentException("Metode pembayaran '{$code}' tidak dikenal."),
        };
    }
}
