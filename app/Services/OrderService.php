<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function createOrder(array $data, int $userId): Order
    {
        return DB::transaction(function () use ($data, $userId) {

            // 1. Buat order awal
            $order = Order::create([
                'code' => 'ORD-' . Str::uuid(),
                'customer_id' => $data['customer_id'],
                'user_id' => $userId,
                'total_price' => 0,
                'status' => 'pending',
                'order_date' => now()->toDateString(),
                'pickup_date' => $data['pickup_date'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $totalPrice = 0;

            // 2. Simpan setiap layanan
            foreach ($data['items'] as $item) {

                $service = Service::query()
                    ->whereKey($item['service_id'])
                    ->whereNull('deleted_at')
                    ->firstOrFail();

                $quantity = (float) $item['quantity'];

                // Harga selalu diambil dari database
                $unitPrice = (int) $service->price;

                // Rupiah dibulatkan menjadi bilangan bulat
                $subtotal = (int) round($quantity * $unitPrice);

                // 3. Buat order detail
                $order->details()->create([
                    'service_id' => $service->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $totalPrice += $subtotal;
            }

            // 4. Update total berdasarkan detail
            $order->update([
                'total_price' => $totalPrice,
            ]);

            // 5. Simpan status pertama
            $order->statusHistories()->create([
                'user_id' => $userId,
                'status' => 'pending',
            ]);

            return $order->load([
                'customer',
                'details.service',
                'statusHistories',
            ]);
        });
    }

    public function updateStatus(
    Order $order,
    string $newStatus,
    int $userId
): Order {

    $allowedTransitions = [
        'pending' => ['washing'],
        'washing' => ['drying'],
        'drying' => ['ironing'],
        'ironing' => ['ready_pickup'],
        'ready_pickup' => ['completed'],
        'completed' => [],
    ];

    return DB::transaction(function () use (
        $order,
        $newStatus,
        $userId,
        $allowedTransitions
    ) {
        // Kunci baris agar tidak diubah bersamaan
        $order = Order::query()
            ->lockForUpdate()
            ->findOrFail($order->id);

        $currentStatus = $order->status;

        $allowed = $allowedTransitions[$currentStatus] ?? [];

        if (!in_array($newStatus, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => 'Perubahan status tidak diperbolehkan.',
            ]);
        }

        // Update status saat ini
        $order->update([
            'status' => $newStatus,
        ]);

        // Simpan riwayat perubahan
        $order->statusHistories()->create([
            'user_id' => $userId,
            'status' => $newStatus,
        ]);

        return $order->load('statusHistories.user');
    });
}
}
