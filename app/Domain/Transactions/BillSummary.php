<?php

namespace App\Domain\Transactions;

use App\Traits\FormatsRupiah;
use App\Interfaces\PayableInterface;
use App\Interfaces\ReportableInterface;

// Constructor wajib: ringkasan tagihan order untuk nota/laporan.
// Mengimplementasikan PayableInterface + ReportableInterface.
final class BillSummary implements PayableInterface, ReportableInterface
{
    use FormatsRupiah;

    public function __construct(
        private string $invoiceNo,
        private string $customerName,
        private float $total,
        private float $paid,
    ) {
        if ($total < 0 || $paid < 0) {
            throw new \InvalidArgumentException('Nominal tidak boleh negatif.');
        }
    }

    public function invoiceNo(): string { return $this->invoiceNo; }
    public function customerName(): string { return $this->customerName; }

    public function totalAmount(): float { return $this->total; }
    public function paidAmount(): float { return $this->paid; }
    public function remainingAmount(): float { return round(max(0, $this->total - $this->paid), 2); }
    public function isPaidOff(): bool { return $this->total <= 0 || $this->paid >= $this->total; }

    // Polymorphism: ringkasan untuk laporan.
    public function summary(): array
    {
        return [
            'invoice' => $this->invoiceNo,
            'pelanggan' => $this->customerName,
            'total' => $this->formatRupiah($this->total),
            'terbayar' => $this->formatRupiah($this->paid),
            'sisa' => $this->formatRupiah($this->remainingAmount()),
            'lunas' => $this->isPaidOff() ? 'Ya' : 'Belum',
        ];
    }
}
