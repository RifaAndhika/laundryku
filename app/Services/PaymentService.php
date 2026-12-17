<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function createPayment(
        Order $order,
        array $data
    ): Payment {

        return DB::transaction(function () use ($order, $data) {

            // Kunci order agar pembayaran tidak berbenturan
            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            // Hitung total pembayaran sebelumnya
            $totalPaid = (int) $order->payments()
                ->sum('amount');

            // Hitung sisa tagihan
            $remaining = (int) $order->total_price - $totalPaid;

            // Validasi jumlah pembayaran
            if (
                $remaining <= 0 ||
                $data['amount'] > $remaining
            ) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal melebihi sisa tagihan atau order sudah lunas.',
                ]);
            }

            // Simpan pembayaran
            return $order->payments()->create([
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'paid_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }
}
