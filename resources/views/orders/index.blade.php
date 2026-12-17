<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Transaksi Laundry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #334155;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        h1 {
            margin-top: 0;
            color: #0f172a;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #64748b;
        }

        .filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        input, select {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        input {
            flex: 1;
            min-width: 180px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .processing {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .completed {
            background: #dcfce7;
            color: #166534;
        }

        .unpaid {
            background: #fee2e2;
            color: #991b1b;
        }

        .partial {
            background: #fef3c7;
            color: #92400e;
        }

        .paid {
            background: #dcfce7;
            color: #166534;
        }

        .pagination {
            margin-top: 25px;
        }

        .empty {
            padding: 40px;
            text-align: center;
            color: #64748b;
        }

        .money {
            white-space: nowrap;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 18px;
            }

            .filter {
                flex-direction: column;
            }

            input, select, .filter button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>Daftar Transaksi Laundry</h1>
            <p>Kelola seluruh transaksi pelanggan.</p>
        </div>

        <a href="{{ route('orders.create') }}" class="btn">
            + Buat Order
        </a>

    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <form
        action="{{ route('orders.index') }}"
        method="GET"
        class="filter"
    >

        <input
            type="text"
            name="search"
            placeholder="Cari kode order atau customer..."
            value="{{ $search }}"
        >

        <select name="status">

            <option value="">Semua Status</option>

            @foreach ([
                'pending' => 'Pending',
                'washing' => 'Dicuci',
                'drying' => 'Dikeringkan',
                'ironing' => 'Disetrika',
                'ready_pickup' => 'Siap Diambil',
                'completed' => 'Selesai'
            ] as $value => $label)

                <option
                    value="{{ $value }}"
                    @selected($status === $value)
                >
                    {{ $label }}
                </option>

            @endforeach

        </select>

        <button type="submit" class="btn">
            Cari
        </button>

        <a
            href="{{ route('orders.index') }}"
            class="btn btn-secondary"
        >
            Reset
        </a>

    </form>

    {{-- TABEL TRANSAKSI --}}
    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Kode Order</th>
                    <th>Customer</th>
                    <th>Kasir</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status Cucian</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($orders as $order)

                    @php
                        $paid = (int) ($order->total_paid ?? 0);

                        $remaining = max(
                            0,
                            (int) $order->total_price - $paid
                        );

                        $paymentStatus = $remaining === 0
                            ? 'paid'
                            : ($paid > 0 ? 'partial' : 'unpaid');

                        $paymentLabels = [
                            'paid' => 'Lunas',
                            'partial' => 'DP',
                            'unpaid' => 'Belum Bayar',
                        ];

                        $statusLabels = [
                            'pending' => 'Pending',
                            'washing' => 'Dicuci',
                            'drying' => 'Dikeringkan',
                            'ironing' => 'Disetrika',
                            'ready_pickup' => 'Siap Diambil',
                            'completed' => 'Selesai',
                        ];

                        $statusClass = match ($order->status) {
                            'pending' => 'pending',
                            'completed' => 'completed',
                            default => 'processing',
                        };
                    @endphp

                    <tr>

                        <td>
                            <strong>{{ $order->code }}</strong>
                        </td>

                        <td>
                            {{ $order->customer?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $order->user?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $order->order_date }}
                        </td>

                        <td class="money">
                            Rp{{ number_format(
                                $order->total_price,
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td>
                            <span class="badge {{ $statusClass }}">
                                {{ $statusLabels[$order->status] ?? $order->status }}
                            </span>
                        </td>

                        <td>
                            <span class="badge {{ $paymentStatus }}">
                                {{ $paymentLabels[$paymentStatus] }}
                            </span>

                            @if ($remaining > 0)
                                <small style="display:block;margin-top:6px;">
                                    Sisa:
                                    Rp{{ number_format($remaining, 0, ',', '.') }}
                                </small>
                            @endif
                        </td>

                        <td>
                            <a
                                href="{{ route('orders.show', $order) }}"
                                class="btn"
                            >
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty">
                            Tidak ada transaksi ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination">
        {{ $orders->links() }}
    </div>

</div>

</body>
</html>
