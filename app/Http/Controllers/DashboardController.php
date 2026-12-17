<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard sesuai role pengguna.
     */
    public function index(Request $request): View
    {
        $stats = [
            'customers_count' => Customer::count(),
            'active_services_count' => Service::where('is_active', true)->count(),
            'orders_count' => Order::count(),
            'paid_total' => (float) Payment::where('status', Payment::STATUS_LUNAS)->sum('amount'),
        ];

        $recentOrders = Order::with('customer')
            ->latest('order_date')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'user' => $request->user(),
            'stats' => $stats,
            'recentOrders' => $recentOrders,
        ]);
    }
}
