<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to = $request->query('to', now()->toDateString());
        $type = $request->query('type', 'harian'); // harian | bulanan | rentang

        $paymentsQuery = Payment::query()
            ->with(['order.customer', 'order.orderDetails.service'])
            ->whereBetween('payment_date', [$from, $to])
            ->latest('payment_date')
            ->latest('id');

        $payments = $paymentsQuery->paginate(15)->withQueryString();

        $reportService = new ReportService($from, $to);
        $paymentsAll = $reportService->payments();
        $ordersAll = $reportService->orders();

        $stats = [
            'total_pendapatan' => $paymentsAll->sum('amount'),
            'jumlah_pembayaran' => $paymentsAll->count(),
            'jumlah_order' => $ordersAll->count(),
            'order_lunas' => $ordersAll->filter->isPaidOff()->count(),
            'order_belum_lunas' => $ordersAll->reject->isPaidOff()->count(),
            'rata_rata' => $paymentsAll->count() ? round($paymentsAll->sum('amount') / $paymentsAll->count(), 2) : 0,
        ];

        // Breakdown per metode
        $perMetode = $paymentsAll->groupBy('method')->map(fn ($g) => $g->sum('amount'))->all();

        // Breakdown harian untuk grafik
        $harian = $paymentsAll->groupBy(fn ($p) => $p->payment_date?->format('Y-m-d'))
            ->map(fn ($g, $tgl) => ['tanggal' => \Carbon\Carbon::parse($tgl)->format('d/m'), 'total' => $g->sum('amount')])
            ->sortKeys()
            ->values();

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'type' => $type,
            'payments' => $payments,
            'stats' => $stats,
            'perMetode' => $perMetode,
            'harian' => $harian,
            'methods' => Payment::methods(),
            'reportSummary' => $reportService->summary(),
        ]);
    }
}
