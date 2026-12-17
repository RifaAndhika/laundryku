<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Order Laundry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        h1, h2, h3 {
            color: #1e293b;
        }

        h1 {
            margin-top: 0;
        }

        .section {
            margin-top: 30px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .info-row span:first-child {
            color: #64748b;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: bold;
            text-transform: capitalize;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f8fafc;
        }

        .total {
            text-align: right;
            font-size: 22px;
            font-weight: bold;
            margin-top: 20px;
            color: #0f172a;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #475569;
        }

        .btn-secondary:hover {
            background: #334155;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .history {
            list-style: none;
            padding: 0;
        }

        .history li {
            padding: 15px;
            border-left: 3px solid #2563eb;
            background: #f8fafc;
            margin-bottom: 10px;
            border-radius: 0 8px 8px 0;
        }

        .history small {
            display: block;
            color: #64748b;
            margin-top: 5px;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 18px;
            }

            .info-row {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- HEADER --}}
    <h1>Detail Order Laundry</h1>

    <p>Informasi transaksi dan status cucian pelanggan.</p>

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI ORDER --}}
    <div class="section">

        <h2>Informasi Order</h2>

        <div class="info-row">
            <span>Kode Order</span>
            <strong>{{ $order->code }}</strong>
        </div>

        <div class="info-row">
            <span>Customer</span>
            <strong>{{ $order->customer->name ?? '-' }}</strong>
        </div>

        <div class="info-row">
            <span>Kasir</span>
            <strong>{{ $order->user->name ?? '-' }}</strong>
        </div>

        <div class="info-row">
            <span>Tanggal Order</span>
            <strong>{{ $order->order_date }}</strong>
        </div>

        <div class="info-row">
            <span>Estimasi Pengambilan</span>
            <strong>{{ $order->pickup_date ?? '-' }}</strong>
        </div>

        <div class="info-row">
            <span>Status Laundry</span>

            <span class="badge">
                {{ str_replace('_', ' ', $order->status) }}
            </span>
        </div>

        @if ($order->notes)
            <div class="info-row">
                <span>Catatan</span>
                <strong>{{ $order->notes }}</strong>
            </div>
        @endif

    </div>

    {{-- DETAIL LAYANAN --}}
    <div class="section">

        <h2>Detail Layanan</h2>

        <div class="table-wrapper">
            <table>

                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($order->details as $detail)

                        <tr>
                            <td>
                                {{ $detail->service->name ?? 'Layanan tidak tersedia' }}
                            </td>

                            <td>
                                {{ $detail->quantity }}
                            </td>

                            <td>
                                Rp{{ number_format($detail->unit_price, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                Belum ada detail layanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="total">
            Total:
            Rp{{ number_format($order->total_price, 0, ',', '.') }}
        </div>

    </div>

    {{-- UPDATE STATUS --}}
    <div class="section">

        <h2>Update Status Laundry</h2>

        @php
            $transitions = [
                'pending' => 'washing',
                'washing' => 'drying',
                'drying' => 'ironing',
                'ironing' => 'ready_pickup',
                'ready_pickup' => 'completed',
            ];

            $statusLabels = [
                'washing' => 'Mulai Dicuci',
                'drying' => 'Mulai Dikeringkan',
                'ironing' => 'Mulai Disetrika',
                'ready_pickup' => 'Siap Diambil',
                'completed' => 'Selesai',
            ];

            $nextStatus = $transitions[$order->status] ?? null;
        @endphp

        @if ($nextStatus)

            <p>
                Status saat ini:
                <strong>
                    {{ str_replace('_', ' ', $order->status) }}
                </strong>
            </p>

            <form
                action="{{ route('orders.update-status', $order) }}"
                method="POST"
            >

                @csrf
                @method('PATCH')

                <input
                    type="hidden"
                    name="status"
                    value="{{ $nextStatus }}"
                >

                <button type="submit" class="btn">
                    {{ $statusLabels[$nextStatus] }}
                </button>

            </form>

        @else

            <div class="alert alert-success">
                Proses laundry sudah selesai.
            </div>

        @endif

    </div>

    {{-- PEMBAYARAN --}}
<div class="section">

    <h2>Pembayaran Laundry</h2>

    <div class="info-row">
        <span>Total Tagihan</span>
        <strong>
            Rp{{ number_format($order->total_price, 0, ',', '.') }}
        </strong>
    </div>

    <div class="info-row">
        <span>Total Dibayar</span>
        <strong>
            Rp{{ number_format($order->paid_amount, 0, ',', '.') }}
        </strong>
    </div>

    <div class="info-row">
        <span>Sisa Tagihan</span>
        <strong>
            Rp{{ number_format($order->remaining_amount, 0, ',', '.') }}
        </strong>
    </div>

    <div class="info-row">
        <span>Status Pembayaran</span>

        <span class="badge">
            @switch($order->payment_status)
                @case('paid')
                    Lunas
                    @break

                @case('partial')
                    Belum Lunas (DP)
                    @break

                @default
                    Belum Dibayar
            @endswitch
        </span>
    </div>

    @if ($order->remaining_amount > 0)

        <h3>Tambah Pembayaran</h3>

        <form
            action="{{ route('orders.payments.store', $order) }}"
            method="POST"
        >
            @csrf

            <div>
                <label for="amount">Nominal Pembayaran</label>

                <input
                    type="number"
                    id="amount"
                    name="amount"
                    min="1"
                    max="{{ $order->remaining_amount }}"
                    step="1"
                    value="{{ old('amount') }}"
                    required
                >
            </div>

            <br>

            <div>
                <label for="payment_method">Metode Pembayaran</label>

                <select
                    id="payment_method"
                    name="payment_method"
                    required
                >
                    <option value="">Pilih Metode</option>

                    <option value="cash"
                        @selected(old('payment_method') === 'cash')>
                        Cash
                    </option>

                    <option value="transfer"
                        @selected(old('payment_method') === 'transfer')>
                        Transfer
                    </option>

                    <option value="qris"
                        @selected(old('payment_method') === 'qris')>
                        QRIS
                    </option>
                </select>
            </div>

            <br>

            <div>
                <label for="payment_notes">Catatan</label>

                <textarea
                    id="payment_notes"
                    name="notes"
                >{{ old('notes') }}</textarea>
            </div>

            <br>

            <button type="submit" class="btn">
                Simpan Pembayaran
            </button>

        </form>

    @else

        <div class="alert alert-success">
            Pembayaran sudah lunas.
        </div>

    @endif

    <h3>Riwayat Pembayaran</h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($order->payments as $payment)
                    <tr>
                        <td>
                            {{ $payment->paid_at?->format('d M Y H:i') }}
                        </td>

                        <td>
                            {{ strtoupper($payment->payment_method) }}
                        </td>

                        <td>
                            Rp{{ number_format($payment->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $payment->notes ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            Belum ada pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
    {{-- RIWAYAT STATUS --}}
    <div class="section">

        <h2>Riwayat Status Laundry</h2>

        <ul class="history">

            @forelse ($order->statusHistories->sortBy('created_at') as $history)

                <li>

                    <strong>
                        {{ ucwords(str_replace('_', ' ', $history->status)) }}
                    </strong>

                    <small>
                        Diubah oleh:
                        {{ $history->user->name ?? 'Tidak diketahui' }}
                    </small>

                    <small>
                        {{ $history->created_at?->format('d M Y H:i:s') }}
                    </small>

                </li>

            @empty

                <li>
                    Belum ada riwayat perubahan status.
                </li>

            @endforelse

        </ul>

    </div>

    {{-- TOMBOL NAVIGASI --}}
    <div class="actions">

        <a
            href="{{ route('orders.create') }}"
            class="btn btn-secondary"
        >
            Buat Order Baru
        </a>

        <a
            href="{{ route('orders.index') }}"
            class="btn btn-secondary"
        >
            Kembali ke Daftar Order
        </a>

    </div>

</div>

</body>
</html>
