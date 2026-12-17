<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Menampilkan daftar riwayat pembayaran dan order yang masih memiliki tagihan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $method = (string) $request->query('method', '');
        $status = (string) $request->query('status', '');

        $validMethods = array_keys(Payment::methods());
        $validStatuses = array_keys(Payment::statuses());

        $payments = Payment::query()
            ->with([
                'order' => function ($orderQuery) {
                    $orderQuery->with('customer')
                        ->withSum('payments as paid_amount', 'amount');
                },
            ])
            ->when($search !== '', function ($query) use ($search) {
                $like = "%{$search}%";
                $query->where(function ($subQuery) use ($like) {
                    $subQuery->where('payment_code', 'like', $like)
                        ->orWhereHas('order', function ($orderQuery) use ($like) {
                            $orderQuery->where('order_code', 'like', $like)
                                ->orWhereHas('customer', function ($customerQuery) use ($like) {
                                    $customerQuery->where('name', 'like', $like)
                                        ->orWhere('phone', 'like', $like);
                                });
                        });
                });
            })
            ->when(in_array($method, $validMethods, true), function ($query) use ($method) {
                $query->where('method', $method);
            })
            ->when(in_array($status, $validStatuses, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('payment_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $pendingOrders = Order::query()
            ->with('customer')
            ->withSum('payments as paid_amount', 'amount')
            ->where('total_price', '>', 0)
            ->latest('order_date')
            ->latest('id')
            ->get()
            ->filter(fn (Order $order) => ! $order->isPaidOff())
            ->values();

        return view('payments.index', [
            'payments' => $payments,
            'pendingOrders' => $pendingOrders,
            'search' => $search,
            'method' => $method,
            'status' => $status,
            'methods' => Payment::methods(),
            'statuses' => Payment::statuses(),
        ]);
    }

    /**
     * Menampilkan formulir pencatatan pembayaran untuk order yang belum lunas.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $selectedOrderId = $request->query('order_id');

        if ($selectedOrderId) {
            $requestedOrder = Order::withSum('payments as paid_amount', 'amount')->find($selectedOrderId);
            if ($requestedOrder && $requestedOrder->isPaidOff()) {
                return redirect()
                    ->route('orders.show', $requestedOrder)
                    ->with('status', "Order {$requestedOrder->order_code} sudah lunas dan tidak memiliki sisa tagihan.");
            }
        }

        $unpaidOrders = Order::query()
            ->with('customer')
            ->withSum('payments as paid_amount', 'amount')
            ->where('total_price', '>', 0)
            ->latest('order_date')
            ->latest('id')
            ->get()
            ->filter(fn (Order $order) => ! $order->isPaidOff())
            ->values();

        return view('payments.create', [
            'unpaidOrders' => $unpaidOrders,
            'selectedOrderId' => $selectedOrderId,
            'methods' => Payment::methods(),
        ]);
    }

    /**
     * Menyimpan pembayaran (DP, sebagian, atau pelunasan) secara atomik di dalam DB::transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $validMethods = array_keys(Payment::methods());

        $validated = $request->validate(
            [
                'order_id' => ['required', 'integer', 'exists:orders,id'],
                'payment_date' => ['required', 'date'],
                'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
                'method' => ['required', Rule::in($validMethods)],
                'notes' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'order_id.required' => 'Order yang akan dibayar wajib dipilih.',
                'order_id.exists' => 'Order yang dipilih tidak ditemukan.',
                'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
                'payment_date.date' => 'Format tanggal pembayaran tidak valid.',
                'amount.required' => 'Nominal pembayaran wajib diisi.',
                'amount.numeric' => 'Nominal pembayaran harus berupa angka.',
                'amount.gt' => 'Nominal pembayaran harus lebih besar dari Rp0.',
                'amount.max' => 'Nominal pembayaran melebihi batas maksimum.',
                'method.required' => 'Metode pembayaran wajib dipilih.',
                'method.in' => 'Metode pembayaran harus Tunai, Transfer, atau QRIS.',
                'notes.max' => 'Catatan pembayaran maksimal 1000 karakter.',
            ]
        );

        $payment = DB::transaction(function () use ($validated): Payment {
            /** @var Order $order */
            $order = Order::query()
                ->whereKey((int) $validated['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $totalPrice = round((float) $order->total_price, 2);
            $alreadyPaid = round((float) $order->payments()->sum('amount'), 2);
            $remainingAmount = round(max(0, $totalPrice - $alreadyPaid), 2);
            $amount = round((float) $validated['amount'], 2);

            if ($remainingAmount <= 0) {
                throw ValidationException::withMessages([
                    'order_id' => "Order {$order->order_code} sudah lunas dan tidak memiliki sisa tagihan.",
                ]);
            }

            if ($amount > $remainingAmount) {
                $formattedRemaining = number_format($remainingAmount, 0, ',', '.');

                throw ValidationException::withMessages([
                    'amount' => "Nominal pembayaran melebihi sisa tagihan sebesar Rp {$formattedRemaining}.",
                ]);
            }

            $newTotalPaid = round($alreadyPaid + $amount, 2);
            $isSettled = $newTotalPaid >= $totalPrice;

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_code' => Payment::generatePaymentCode(),
                'payment_date' => $validated['payment_date'],
                'amount' => $amount,
                'method' => $validated['method'],
                'status' => $isSettled ? Payment::STATUS_LUNAS : Payment::STATUS_BELUM_LUNAS,
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($isSettled) {
                $order->payments()->update(['status' => Payment::STATUS_LUNAS]);
                $payment->refresh();
            }

            return $payment;
        });

        return redirect()
            ->route('payments.show', $payment)
            ->with('status', "Pembayaran {$payment->payment_code} berhasil dicatat.");
    }

    /**
     * Menampilkan detail transaksi pembayaran beserta riwayat pembayaran order terkait.
     */
    public function show(Payment $payment): View
    {
        $payment->load([
            'order.customer',
            'order.orderDetails.service',
            'order.payments' => fn ($query) => $query->orderBy('payment_date')->orderBy('id'),
        ]);

        return view('payments.show', [
            'payment' => $payment,
            'order' => $payment->order,
        ]);
    }

    /**
     * Menampilkan bukti pembayaran / struk yang siap dicetak melalui browser.
     */
    public function receipt(Payment $payment): View
    {
        $payment->load([
            'order.customer',
            'order.orderDetails.service',
            'order.payments' => fn ($query) => $query->orderBy('payment_date')->orderBy('id'),
        ]);

        return view('payments.receipt', [
            'payment' => $payment,
            'order' => $payment->order,
        ]);
    }
}
