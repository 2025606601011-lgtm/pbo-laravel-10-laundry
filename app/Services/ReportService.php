<?php

namespace App\Services;

use App\Interfaces\ReportableInterface;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Collection;

// Service layer: rekap laporan pendapatan & operasional.
class ReportService implements ReportableInterface
{
    use \App\Traits\FormatsRupiah;

    public function __construct(private string $from, private string $to) {}

    public function payments(): Collection
    {
        return Payment::with(['order.customer'])->whereBetween('payment_date', [$this->from, $this->to])->get();
    }

    public function orders(): Collection
    {
        return Order::whereBetween('order_date', [$this->from, $this->to])->get();
    }

    // ReportableInterface: ringkasan laporan periode ini.
    public function summary(): array
    {
        $payments = $this->payments();
        $orders = $this->orders();

        return [
            'periode' => "{$this->from} s/d {$this->to}",
            'pendapatan' => $this->formatRupiah($payments->sum('amount')),
            'pembayaran' => $payments->count(),
            'order' => $orders->count(),
            'lunas' => $orders->filter->isPaidOff()->count(),
        ];
    }
}
