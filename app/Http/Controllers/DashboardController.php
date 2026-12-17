<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Hanya owner
        abort_unless(
            Auth::user()?->role === 'owner',
            403
        );

        // Periode bulan berjalan
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        // Statistik pelanggan
        $totalCustomers = Customer::count();

        // Statistik order
        $totalOrders = Order::count();

        $processingOrders = Order::whereNotIn(
            'status',
            ['completed']
        )->count();

        $completedOrders = Order::where(
            'status',
            'completed'
        )->count();

        // Total uang yang masuk bulan ini
        $monthlyRevenue = (int) Payment::whereBetween(
            'paid_at',
            [$startDate, $endDate]
        )->sum('amount');

        // Total pengeluaran bulan ini
        $monthlyExpenses = (int) Expense::whereBetween(
            'expense_date',
            [
                $startDate->toDateString(),
                $endDate->toDateString()
            ]
        )->sum('amount');

        // Selisih kas operasional bulan ini
        $monthlyBalance = $monthlyRevenue - $monthlyExpenses;

        // Total nilai seluruh order
        $totalOrderValue = (int) Order::sum('total_price');

        // Total pembayaran sepanjang waktu
        $totalPayments = (int) Payment::sum('amount');

        // Total piutang seluruh order
        $outstandingAmount = max(
            0,
            $totalOrderValue - $totalPayments
        );

        // Order terbaru
        $recentOrders = Order::with([
            'customer',
            'user'
        ])
            ->withSum('payments as total_paid', 'amount')
            ->latest()
            ->limit(5)
            ->get();

        // Pengeluaran terbaru
        $recentExpenses = Expense::with('user')
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.owner', compact(
            'totalCustomers',
            'totalOrders',
            'processingOrders',
            'completedOrders',
            'monthlyRevenue',
            'monthlyExpenses',
            'monthlyBalance',
            'outstandingAmount',
            'recentOrders',
            'recentExpenses'
        ));
    }
}
