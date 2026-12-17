<?php

namespace App\Domain\Services;

use App\Interfaces\PricingInterface;

// Abstraction: class induk tidak bisa diinstansiasi langsung.
// Implementasi harga didelegasikan ke PricingInterface (polymorphism).
abstract class LaundryService implements PricingInterface
{
    public function __construct(
        protected int $serviceId,
        protected string $name,
        protected float $price,
        protected string $unit,
    ) {
    }

    public function getServiceId(): int
    {
        return $this->serviceId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getUnit(): string
    {
        return $this->unit;
    }
}
