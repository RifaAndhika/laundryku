<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function download(Order $order)
    {
        // Hanya Owner dan Kasir
        abort_unless(
            in_array(
                Auth::user()?->role,
                ['owner', 'kasir'],
                true
            ),
            403
        );

        // Ambil order dan seluruh relasinya
        $order->load([
            'customer',
            'user',
            'details.service',
            'payments',
        ]);

        // Hitung total pembayaran
        $totalPaid = (int) $order->payments->sum('amount');

        // Hitung sisa tagihan
        $remainingAmount = max(
            0,
            (int) $order->total_price - $totalPaid
        );

        // Tentukan status pembayaran
        $paymentStatus = match (true) {
            $remainingAmount === 0 => 'LUNAS',
            $totalPaid > 0 => 'BELUM LUNAS (DP)',
            default => 'BELUM DIBAYAR',
        };

        // Generate PDF dari Blade
        $pdf = Pdf::loadView('invoices.invoice', [
            'order' => $order,
            'totalPaid' => $totalPaid,
            'remainingAmount' => $remainingAmount,
            'paymentStatus' => $paymentStatus,
        ]);

        // Ukuran kertas A5 portrait
        $pdf->setPaper('a5', 'portrait');

        // Download PDF
        return $pdf->download(
            'nota-' . $order->id . '.pdf'
        );
    }
}
