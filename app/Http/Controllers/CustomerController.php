<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    // Menampilkan daftar customer
    public function index(Request $request)
    {
        $this->authorizeStaff();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = $validated['search'] ?? '';

        $customers = Customer::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%")
                      ->orWhere('phone', 'ilike', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact(
            'customers',
            'search'
        ));
    }

    // Form tambah customer
    public function create()
    {
        $this->authorizeStaff();

        return view('customers.form', [
            'customer' => new Customer(),
        ]);
    }

    // Simpan customer baru
    public function store(Request $request)
    {
        $this->authorizeStaff();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('customers', 'phone'),
            ],
            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan!');
    }

    // Form edit customer
    public function edit(Customer $customer)
    {
        $this->authorizeStaff();

        return view('customers.form', compact('customer'));
    }

    // Update customer
    public function update(
        Request $request,
        Customer $customer
    ) {
        $this->authorizeStaff();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('customers', 'phone')
                    ->ignore($customer->id),
            ],
            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer berhasil diperbarui!');
    }

    // Soft delete customer
    public function destroy(Customer $customer)
    {
        $this->authorizeStaff();

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer berhasil dinonaktifkan!');
    }

    // Pemeriksaan role sederhana
    private function authorizeStaff(): void
    {
        abort_unless(
            in_array(
                Auth::user()?->role,
                ['owner', 'kasir'],
                true
            ),
            403
        );
    }
}
