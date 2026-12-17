<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function store(Request $request, Order $order)
    {
        // Hanya owner dan kasir
        abort_unless(
            in_array(
                Auth::user()->role,
                ['owner', 'kasir'],
                true
            ),
            403
        );

        $validated = $request->validate([
            'amount' => [
                'required',
                'integer',
                'min:1',
            ],

            'payment_method' => [
                'required',
                Rule::in([
                    'cash',
                    'transfer',
                    'qris',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $this->paymentService->createPayment(
            $order,
            $validated
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil disimpan!');
    }
}
