<?php

namespace App\Services;

use App\Domain\Services\LaundryServiceFactory;
use App\Domain\Transactions\InvoiceNumberGenerator;
use App\Exceptions\InvalidQuantityException;
use App\Exceptions\ServiceInactiveException;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use App\Traits\LogsActivity;
use Illuminate\Support\Facades\DB;

// Service layer: pembuatan transaksi/order cuci.
class TransactionService
{
    use LogsActivity;

    /**
     * Buat order baru dengan detail item; subtotal dihitung via domain service (PricingInterface).
     *
     * @param array<int, array{service_id:int, quantity:float, notes?:string|null}> $items
     */
    public function createOrder(
        int $customerId,
        array $items,
        string $orderDate,
        ?string $estimatedFinish = null,
        ?string $notes = null
    ): Order {
        return DB::transaction(function () use ($customerId, $items, $orderDate, $estimatedFinish, $notes) {
            $order = Order::create([
                'order_code' => InvoiceNumberGenerator::next('ORD'),
                'customer_id' => $customerId,
                'order_date' => $orderDate,
                'estimated_finish' => $estimatedFinish,
                'status' => Order::STATUS_DITERIMA,
                'total_price' => 0,
                'notes' => $notes,
            ]);

            $total = 0.0;
            foreach ($items as $item) {
                $serviceModel = Service::findOrFail($item['service_id']);
                if (! $serviceModel->is_active) {
                    throw new ServiceInactiveException("Layanan {$serviceModel->name} sedang nonaktif.");
                }

                $qty = round((float) $item['quantity'], 2);
                if ($qty <= 0) {
                    throw new InvalidQuantityException('Jumlah/berat layanan harus lebih dari 0.');
                }

                $domain = LaundryServiceFactory::make($serviceModel);
                $subtotal = $domain->calculate($qty, (float) $serviceModel->price);

                OrderDetail::create([
                    'order_id' => $order->id,
                    'service_id' => $serviceModel->id,
                    'quantity' => $qty,
                    'unit_price' => round((float) $serviceModel->price, 2),
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?? null,
                ]);

                $total += $subtotal;
            }

            $order->update(['total_price' => round($total, 2)]);
            $this->logActivity('Order dibuat', ['order' => $order->order_code, 'total' => $order->total_price]);

            return $order->fresh('orderDetails.service', 'customer');
        });
    }
}
