<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    private function authorizeOwner(): void
    {
        abort_unless(
            Auth::user()?->role === 'owner',
            403
        );
    }

    public function index(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $search = $validated['search'] ?? '';
        $startDate = $validated['start_date'] ?? '';
        $endDate = $validated['end_date'] ?? '';

        $query = Expense::query()
            ->with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(
                    'title',
                    'ilike',
                    "%{$search}%"
                );
            })
            ->when($startDate, function ($query) use ($startDate) {
                $query->whereDate(
                    'expense_date',
                    '>=',
                    $startDate
                );
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate(
                    'expense_date',
                    '<=',
                    $endDate
                );
            });

        // Total seluruh pengeluaran sesuai filter
        $totalExpenses = (clone $query)->sum('amount');

        $expenses = $query
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('expenses.index', compact(
            'expenses',
            'totalExpenses',
            'search',
            'startDate',
            'endDate'
        ));
    }

    public function create()
    {
        $this->authorizeOwner();

        return view('expenses.form', [
            'expense' => new Expense(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
            'expense_date' => [
                'required',
                'date',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        // Petugas diambil dari user yang login
        $validated['user_id'] = Auth::id();

        Expense::create($validated);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    public function edit(Expense $expense)
    {
        $this->authorizeOwner();

        return view('expenses.form', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
            'expense_date' => [
                'required',
                'date',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        // user_id lama dipertahankan
        $expense->update($validated);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    public function destroy(Expense $expense)
    {
        $this->authorizeOwner();

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus!');
    }
}
