<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Hanya Owner
        abort_unless(
            Auth::user()?->role === 'owner',
            403
        );

        // Validasi filter
        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ]);

        // Default: bulan berjalan
        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->endOfMonth()->toDateString();

        // Validasi rentang final
        if ($endDate < $startDate) {
            return back()->withErrors([
                'end_date' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            ])->withInput();
        }

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // Query penerimaan
        $paymentQuery = Payment::query()
            ->whereBetween('paid_at', [$start, $end]);

        // Query pengeluaran
        $expenseQuery = Expense::query()
            ->whereBetween('expense_date', [$startDate, $endDate]);

        // Query order pada periode (berdasarkan tanggal order)
        $orderQuery = Order::query()
            ->whereDate('order_date', '>=', $startDate)
            ->whereDate('order_date', '<=', $endDate);

        // Ringkasan keuangan
        $totalIncome = (int) (clone $paymentQuery)->sum('amount');
        $totalExpenses = (int) (clone $expenseQuery)->sum('amount');
        $balance = $totalIncome - $totalExpenses;

        $paymentCount = (clone $paymentQuery)->count();
        $expenseCount = (clone $expenseQuery)->count();

        // Ringkasan order
        $orderCount = (clone $orderQuery)->count();
        $orderValue = (int) (clone $orderQuery)->sum('total_price');

        // Sudah dibayar untuk order pada periode ini (tanpa melihat tanggal bayar)
        $orderPaid = (int) Payment::whereIn(
            'order_id',
            (clone $orderQuery)->select('id')
        )->sum('amount');

        $orderOutstanding = max(0, $orderValue - $orderPaid);

        // Order per status
        $ordersByStatus = (clone $orderQuery)
            ->select(
                'status',
                DB::raw('COUNT(*) as total'),
                DB::raw('COALESCE(SUM(total_price), 0) as value')
            )
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // Layanan terlaris pada periode
        $topServices = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->join('services', 'services.id', '=', 'order_details.service_id')
            ->whereDate('orders.order_date', '>=', $startDate)
            ->whereDate('orders.order_date', '<=', $endDate)
            ->select(
                'services.name',
                DB::raw('COUNT(DISTINCT orders.id) as order_total'),
                DB::raw('SUM(order_details.quantity) as quantity_total')
            )
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('order_total')
            ->limit(5)
            ->get();

        // Detail pembayaran
        $payments = $paymentQuery
            ->with(['order.customer'])
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'payment_page')
            ->withQueryString();

        // Detail pengeluaran
        $expenses = $expenseQuery
            ->with('user')
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'expense_page')
            ->withQueryString();

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'totalIncome',
            'totalExpenses',
            'balance',
            'paymentCount',
            'expenseCount',
            'orderCount',
            'orderValue',
            'orderPaid',
            'orderOutstanding',
            'ordersByStatus',
            'topServices',
            'payments',
            'expenses'
        ));
    }
}
