<?php

namespace App\Services;

use App\Domain\Payments\PaymentMethodFactory;
use App\Domain\Transactions\BillSummary;
use App\Exceptions\OverpaymentException;
use App\Models\Order;
use App\Models\Payment;
use App\Traits\LogsActivity;
use Illuminate\Support\Facades\DB;

// Service layer: pencatatan pembayaran (DP/sebagian/pelunasan).
class PaymentService
{
    use LogsActivity;

    /**
     * Catat pembayaran untuk order; tolak nominal melebihi sisa tagihan.
     * Mengembalikan ringkasan tagihan (BillSummary) untuk struk/laporan.
     */
    public function recordPayment(Order $order, float $amount, string $method, string $paymentDate, ?string $notes = null): Payment
    {
        // Validasi & resolusi metode via domain PaymentMethod (Abstraction/Polymorphism)
        $methodObj = PaymentMethodFactory::make($method);
        return DB::transaction(function () use ($order, $amount, $method, $paymentDate, $notes) {
            /** @var Order $locked */
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $total = round((float) $locked->total_price, 2);
            $paid = round((float) $locked->payments()->sum('amount'), 2);
            $remaining = round(max(0, $total - $paid), 2);
            $amount = round($amount, 2);

            if ($remaining <= 0) {
                throw new \DomainException("Order {$locked->order_code} sudah lunas.");
            }
            if ($amount > $remaining) {
                throw new OverpaymentException("Nominal melebihi sisa tagihan Rp " . number_format($remaining, 0, ',', '.'));
            }

            $isSettled = round($paid + $amount, 2) >= $total;

            $payment = Payment::create([
                'order_id' => $locked->id,
                'payment_code' => Payment::generatePaymentCode(),
                'payment_date' => $paymentDate,
                'amount' => $amount,
                'method' => $method,
                'status' => $isSettled ? Payment::STATUS_LUNAS : Payment::STATUS_BELUM_LUNAS,
                'notes' => $notes,
            ]);

            if ($isSettled) {
                $locked->payments()->update(['status' => Payment::STATUS_LUNAS]);
                $payment->refresh();
            }

            $this->logActivity('Pembayaran dicatat', ['payment' => $payment->payment_code, 'amount' => $amount]);

            return $payment;
        });
    }

    /**
     * Buat BillSummary domain object untuk nota struk.
     */
    public function billSummary(Order $order): BillSummary
    {
        return new BillSummary(
            $order->order_code,
            $order->customer?->name ?? '-',
            (float) $order->total_price,
            (float) $order->payments()->sum('amount'),
        );
    }
}
