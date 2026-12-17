<?php

namespace App\Domain\Payments;

// Abstraction: metode pembayaran — tidak bisa diinstansiasi langsung.
abstract class PaymentMethod
{
    public function __construct(
        protected string $code,
        protected string $label,
    ) {
    }

    public function code(): string
    {
        return $this->code;
    }

    public function label(): string
    {
        return $this->label;
    }

    // Polymorphism: tiap metode punya cara jelaskan proses bayarnya.
    abstract public function describe(): string;
}
