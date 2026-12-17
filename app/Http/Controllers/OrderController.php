<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar transaksi order dengan pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $validStatuses = array_keys(Order::statuses());

        $orders = Order::query()
            ->with(['customer'])
            ->withCount('orderDetails')
            ->withSum('payments as paid_amount', 'amount')
            ->when($search !== '', function ($query) use ($search) {
                $like = "%{$search}%";
                $query->where(function ($subQuery) use ($like) {
                    $subQuery->where('order_code', 'like', $like)
                        ->orWhereHas('customer', function ($customerQuery) use ($like) {
                            $customerQuery->where('name', 'like', $like)
                                ->orWhere('phone', 'like', $like);
                        });
                });
            })
            ->when(in_array($status, $validStatuses, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('order_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'search' => $search,
            'status' => $status,
            'statuses' => Order::statuses(),
        ]);
    }

    /**
     * Menampilkan formulir pembuatan transaksi order baru.
     */
    public function create(): View
    {
        $customers = Customer::query()
            ->orderBy('name')
            ->get(['id', 'name', 'phone']);

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'unit', 'price']);

        return view('orders.create', [
            'customers' => $customers,
            'services' => $services,
        ]);
    }

    /**
     * Menyimpan transaksi order beserta seluruh rincian layanan dalam database transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'customer_id' => ['required', 'integer', 'exists:customers,id'],
                'order_date' => ['required', 'date'],
                'estimated_finish' => ['nullable', 'date', 'after_or_equal:order_date'],
                'notes' => ['nullable', 'string', 'max:1000'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.service_id' => ['required', 'integer', 'exists:services,id'],
                'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
                'items.*.notes' => ['nullable', 'string', 'max:500'],
            ],
            [
                'customer_id.required' => 'Pelanggan wajib dipilih.',
                'customer_id.exists' => 'Pelanggan yang dipilih tidak ditemukan.',
                'order_date.required' => 'Tanggal order wajib diisi.',
                'order_date.date' => 'Format tanggal order tidak valid.',
                'estimated_finish.date' => 'Format estimasi selesai tidak valid.',
                'estimated_finish.after_or_equal' => 'Estimasi selesai tidak boleh lebih awal dari tanggal order.',
                'notes.max' => 'Catatan order maksimal 1000 karakter.',
                'items.required' => 'Minimal harus ada 1 layanan dalam transaksi.',
                'items.min' => 'Minimal harus ada 1 layanan dalam transaksi.',
                'items.*.service_id.required' => 'Layanan pada setiap baris wajib dipilih.',
                'items.*.service_id.exists' => 'Layanan yang dipilih tidak valid.',
                'items.*.quantity.required' => 'Jumlah/berat layanan wajib diisi.',
                'items.*.quantity.numeric' => 'Jumlah/berat layanan harus berupa angka.',
                'items.*.quantity.gt' => 'Jumlah/berat layanan harus lebih dari 0.',
                'items.*.quantity.max' => 'Jumlah/berat layanan melebihi batas maksimum.',
                'items.*.notes.max' => 'Catatan item maksimal 500 karakter.',
            ]
        );

        $serviceIds = collect($validated['items'])
            ->pluck('service_id')
            ->unique()
            ->all();

        $servicesById = Service::query()
            ->whereIn('id', $serviceIds)
            ->get()
            ->keyBy('id');

        $detailPayloads = [];
        $totalPrice = 0.0;

        foreach ($validated['items'] as $index => $item) {
            /** @var Service|null $service */
            $service = $servicesById->get((int) $item['service_id']);

            if (! $service || ! $service->is_active) {
                throw ValidationException::withMessages([
                    "items.{$index}.service_id" => 'Layanan yang dipilih sedang tidak aktif atau tidak tersedia.',
                ]);
            }

            $quantity = round((float) $item['quantity'], 2);
            // Snapshot harga layanan saat transaksi dibuat agar perubahan tarif di masa depan tidak mengubah histori transaksi.
            $unitPrice = round((float) $service->price, 2);
            $subtotal = round($quantity * $unitPrice, 2);

            $detailPayloads[] = [
                'service_id' => $service->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'notes' => $item['notes'] ?? null,
            ];

            $totalPrice = round($totalPrice + $subtotal, 2);
        }

        $order = DB::transaction(function () use ($validated, $detailPayloads, $totalPrice): Order {
            $order = Order::create([
                'order_code' => Order::generateOrderCode(),
                'customer_id' => (int) $validated['customer_id'],
                'order_date' => $validated['order_date'],
                'estimated_finish' => $validated['estimated_finish'] ?? null,
                'status' => Order::STATUS_DITERIMA,
                'total_price' => $totalPrice,
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->orderDetails()->createMany($detailPayloads);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', "Transaksi order {$order->order_code} berhasil dibuat.");
    }

    /**
     * Menampilkan detail order beserta rincian item layanan dan riwayat pembayaran.
     */
    public function show(Order $order): View
    {
        $order->load(['customer', 'orderDetails.service', 'payments']);

        return view('orders.show', [
            'order' => $order,
            'statuses' => Order::statuses(),
        ]);
    }

    /**
     * Memperbarui status pengerjaan cucian pada order.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validStatuses = array_keys(Order::statuses());

        $validated = $request->validate(
            [
                'status' => ['required', Rule::in($validStatuses)],
            ],
            [
                'status.required' => 'Status order wajib dipilih.',
                'status.in' => 'Status order tidak valid.',
            ]
        );

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('status', "Status order {$order->order_code} berhasil diperbarui menjadi \"{$order->statusLabel()}\".");
    }
}
