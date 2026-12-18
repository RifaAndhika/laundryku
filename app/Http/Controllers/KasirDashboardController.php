<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirDashboardController extends Controller
{
    public function index()
    {
        // Hanya Kasir
        abort_unless(
            Auth::user()?->role === 'kasir',
            403
        );

        // Jumlah seluruh order
        $totalOrders = Order::count();

        // Jumlah order hari ini
        $todayOrders = Order::whereDate(
            'order_date',
            today()
        )->count();

        // Jumlah pelanggan aktif
        $totalCustomers = Customer::count();

        // Ringkasan berdasarkan status
        $orderStatuses = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        // 10 order terbaru
        $recentOrders = Order::with([
                'customer',
                'user'
            ])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('dashboard.kasir', compact(
            'totalOrders',
            'todayOrders',
            'totalCustomers',
            'orderStatuses',
            'recentOrders'
        ));
    }
}
