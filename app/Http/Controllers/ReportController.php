<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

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
            'start_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],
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
            ->whereBetween('expense_date', [
                $startDate,
                $endDate,
            ]);

        // Ringkasan
        $totalIncome = (int) (clone $paymentQuery)
            ->sum('amount');

        $totalExpenses = (int) (clone $expenseQuery)
            ->sum('amount');

        $balance = $totalIncome - $totalExpenses;

        $paymentCount = (clone $paymentQuery)->count();

        $expenseCount = (clone $expenseQuery)->count();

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
            'payments',
            'expenses'
        ));
    }
}
