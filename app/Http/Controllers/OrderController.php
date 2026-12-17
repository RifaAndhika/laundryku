<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    // Tampilkan form transaksi
    public function create()
    {
        abort_unless(
            in_array(Auth::user()->role, ['owner', 'kasir'], true),
            403
        );

        $customers = Customer::orderBy('name')->get();

        $services = Service::orderBy('name')->get();

        return view('orders.create', compact(
            'customers',
            'services'
        ));
    }

    // Simpan transaksi laundry
    public function store(Request $request)
    {
        abort_unless(
            in_array(Auth::user()->role, ['owner', 'kasir'], true),
            403
        );

        // Validasi input
        $validated = $request->validate([
            'customer_id' => [
                'required',
                'integer',
                Rule::exists('customers', 'id')
                    ->whereNull('deleted_at'),
            ],

            'pickup_date' => [
                'nullable',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.service_id' => [
                'required',
                'integer',
                Rule::exists('services', 'id')
                    ->whereNull('deleted_at'),
            ],

            'items.*.quantity' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999.99',
                'decimal:0,2',
            ],
        ]);

        $order = $this->orderService->createOrder(
            $validated,
            Auth::id()
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order laundry berhasil dibuat!');
    }

    // Detail transaksi
    public function show(Order $order)
    {
        abort_unless(
            in_array(Auth::user()->role, ['owner', 'kasir'], true),
            403
        );

        $order->load([
            'customer',
            'user',
            'details.service',
            'statusHistories.user',
            'payments',
        ]);

        return view('orders.show', compact('order'));
    }

        public function updateStatus(Request $request, Order $order)
    {
        abort_unless(
            in_array(Auth::user()->role, ['owner', 'kasir'], true),
            403
        );

        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    'pending',
                    'washing',
                    'drying',
                    'ironing',
                    'ready_pickup',
                    'completed',
                ]),
            ],
        ]);

        $this->orderService->updateStatus(
            $order,
            $validated['status'],
            Auth::id()
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Status laundry berhasil diperbarui!');
    }

        public function index(Request $request)
            {
                abort_unless(
                    in_array(Auth::user()->role, ['owner', 'kasir'], true),
                    403
                );

                $validated = $request->validate([
                    'search' => ['nullable', 'string', 'max:100'],
                    'status' => [
                        'nullable',
                        Rule::in([
                            'pending',
                            'washing',
                            'drying',
                            'ironing',
                            'ready_pickup',
                            'completed',
                        ]),
                    ],
                ]);

                $search = $validated['search'] ?? null;
                $status = $validated['status'] ?? null;

                $query = Order::query()
                    ->with(['customer', 'user'])
                    ->withSum('payments as total_paid', 'amount');

                // Pencarian
                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('code', 'ilike', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where(
                                'name',
                                'ilike',
                                "%{$search}%"
                            );
                        });
                    });
                }

                // Filter status
                if ($status) {
                    $query->where('status', $status);
                }

                // Urutkan transaksi terbaru
                $orders = $query
                    ->latest()
                    ->paginate(10)
                    ->withQueryString();

                return view('orders.index', compact(
                    'orders',
                    'search',
                    'status'
                ));
            }
}
