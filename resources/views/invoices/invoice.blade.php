<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Nota Laundry</title>

    <style>
        @page {
            margin: 25px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .header h1 {
            margin: 0;
            color: #2563eb;
            font-size: 23px;
        }

        .header p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 9px;
        }

        .invoice-title {
            text-align: center;
            margin: 15px 0;
            font-size: 15px;
            font-weight: bold;
        }

        .section {
            margin-bottom: 17px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 5px 0;
            vertical-align: top;
        }

        .info-table td:first-child {
            width: 40%;
            color: #64748b;
        }

        .items-table th {
            background: #eff6ff;
            padding: 9px 6px;
            text-align: left;
            border-bottom: 1px solid #bfdbfe;
        }

        .items-table td {
            padding: 9px 6px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 18px;
        }

        .summary td {
            padding: 7px 5px;
        }

        .summary td:last-child {
            text-align: right;
            font-weight: bold;
        }

        .summary .total {
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
        }

        .summary .remaining {
            background: #f8fafc;
        }

        .status-box {
            text-align: center;
            padding: 12px;
            margin-top: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .status-box strong {
            font-size: 13px;
            color: #1d4ed8;
        }

        .notes {
            margin-top: 18px;
            background: #f8fafc;
            padding: 12px;
            line-height: 1.6;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px dashed #94a3b8;
            padding-top: 14px;
            text-align: center;
            color: #64748b;
            font-size: 9px;
            line-height: 1.6;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">

        <h1>SIM LAUNDRY</h1>

        <p>
            Layanan Laundry Profesional
        </p>

        <p>
            Bukti Transaksi Laundry
        </p>

    </div>

    <div class="invoice-title">
        NOTA TRANSAKSI
    </div>

    {{-- INFORMASI TRANSAKSI --}}
    <div class="section">

        <div class="section-title">
            Informasi Transaksi
        </div>

        <table class="info-table">

            <tr>
                <td>Kode Order</td>
                <td>: {{ $order->code }}</td>
            </tr>

            <tr>
                <td>Tanggal Order</td>
                <td>: {{ $order->order_date }}</td>
            </tr>

            <tr>
                <td>Estimasi Pengambilan</td>
                <td>: {{ $order->pickup_date ?? '-' }}</td>
            </tr>

            <tr>
                <td>Status Laundry</td>
                <td>
                    : {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                </td>
            </tr>

            <tr>
                <td>Petugas</td>
                <td>: {{ $order->user?->name ?? '-' }}</td>
            </tr>

        </table>

    </div>

    {{-- INFORMASI CUSTOMER --}}
    <div class="section">

        <div class="section-title">
            Informasi Pelanggan
        </div>

        <table class="info-table">

            <tr>
                <td>Nama Pelanggan</td>
                <td>: {{ $order->customer?->name ?? '-' }}</td>
            </tr>

            <tr>
                <td>Nomor HP</td>
                <td>: {{ $order->customer?->phone ?? '-' }}</td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>: {{ $order->customer?->address ?? '-' }}</td>
            </tr>

        </table>

    </div>

    {{-- RINCIAN LAYANAN --}}
    <div class="section">

        <div class="section-title">
            Rincian Layanan
        </div>

        <table class="items-table">

            <thead>
                <tr>
                    <th>Layanan</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>

            <tbody>

                @foreach($order->details as $detail)

                    <tr>

                        <td>
                            {{ $detail->service?->name ?? 'Layanan Laundry' }}
                        </td>

                        <td class="text-center">
                            {{ $detail->quantity }}
                        </td>

                        <td class="text-right">
                            {{ number_format(
                                $detail->unit_price,
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td class="text-right">
                            {{ number_format(
                                $detail->subtotal,
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="section">

        <table class="summary">

            <tr class="total">
                <td>TOTAL TAGIHAN</td>

                <td>
                    Rp{{ number_format(
                        $order->total_price,
                        0,
                        ',',
                        '.'
                    ) }}
                </td>
            </tr>

            <tr>
                <td>Total Dibayar</td>

                <td>
                    Rp{{ number_format(
                        $totalPaid,
                        0,
                        ',',
                        '.'
                    ) }}
                </td>
            </tr>

            <tr class="remaining">
                <td>Sisa Tagihan</td>

                <td>
                    Rp{{ number_format(
                        $remainingAmount,
                        0,
                        ',',
                        '.'
                    ) }}
                </td>
            </tr>

        </table>

    </div>

    {{-- STATUS PEMBAYARAN --}}
    <div class="status-box">

        <div>Status Pembayaran</div>

        <br>

        <strong>
            {{ $paymentStatus }}
        </strong>

    </div>

    {{-- CATATAN --}}
    @if($order->notes)

        <div class="notes">

            <strong>Catatan:</strong>

            <br>

            {{ $order->notes }}

        </div>

    @endif

    {{-- FOOTER --}}
    <div class="footer">

        <strong>Terima kasih telah menggunakan layanan kami!</strong>

        <br>

        Simpan nota ini sebagai bukti transaksi laundry.

        <br>

        Nota dibuat secara otomatis oleh SIM Laundry.

    </div>

</body>
</html>
