<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Owner | SIM Laundry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #334155;
        }

        a {
            text-decoration: none;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 245px;
            background: #0f172a;
            color: white;
            padding: 25px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: white;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .brand span {
            color: #60a5fa;
        }

        .nav-label {
            color: #94a3b8;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 25px 12px 12px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1e40af;
            color: white;
        }

        /* MAIN */

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .topbar h1 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 28px;
        }

        .topbar p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .user-info {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .user-info strong {
            display: block;
            color: #0f172a;
        }

        .user-info small {
            color: #64748b;
        }

        /* STATS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px rgba(0,0,0,0.025);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            background: #eff6ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .stat-title {
            font-size: 13px;
            color: #64748b;
            margin: 0 0 10px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .stat-value.money {
            font-size: 21px;
        }

        .stat-card.green .stat-icon {
            background: #dcfce7;
        }

        .stat-card.orange .stat-icon {
            background: #fef3c7;
        }

        .stat-card.red .stat-icon {
            background: #fee2e2;
        }

        /* SECTION */

        .section-title {
            margin: 32px 0 18px;
            color: #0f172a;
            font-size: 19px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            min-width: 0;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .card-header h3 {
            margin: 0;
            color: #0f172a;
            font-size: 17px;
        }

        .card-header a {
            color: #2563eb;
            font-size: 13px;
            font-weight: bold;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 480px;
        }

        th, td {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        th {
            color: #64748b;
            background: #f8fafc;
            font-weight: 600;
        }

        td {
            color: #334155;
        }

        .badge {
            display: inline-block;
            font-size: 11px;
            padding: 6px 9px;
            border-radius: 6px;
            font-weight: bold;
            white-space: nowrap;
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

        .expense-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .expense-item:last-child {
            border: none;
        }

        .expense-item strong {
            font-size: 14px;
            color: #0f172a;
        }

        .expense-item small {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .expense-amount {
            color: #dc2626;
            font-weight: bold;
            font-size: 13px;
            white-space: nowrap;
        }

        .empty {
            padding: 25px 0;
            color: #64748b;
            text-align: center;
        }

        /* RESPONSIVE */

        @media(max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 205px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 650px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .sidebar nav {
                display: flex;
                gap: 5px;
                overflow-x: auto;
            }

            .sidebar a {
                white-space: nowrap;
                margin: 0;
            }

            .nav-label {
                display: none;
            }

            .main {
                padding: 15px;
            }

            .topbar h1 {
                font-size: 23px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">
            SIM <span>Laundry</span>
        </div>

        <nav>
            <a
                href="{{ route('owner.dashboard') }}"
                class="active"
            >
                Dashboard
            </a>

            <a href="{{ route('orders.index') }}">
                Transaksi Laundry
            </a>

            <a href="{{ route('customers.index') }}">
                Pelanggan
            </a>

            <a href="{{ route('services.index') }}">
                Layanan
            </a>

            <a href="{{ route('expenses.index') }}">
                Pengeluaran
            </a>
        </nav>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main">

        {{-- TOPBAR --}}
        <div class="topbar">

            <div>
                <h1>Dashboard Owner</h1>

                <p>
                    Ringkasan operasional dan keuangan SIM Laundry.
                </p>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <small>Owner Laundry</small>
            </div>

        </div>

        {{-- STATISTIK OPERASIONAL --}}
        <h2 class="section-title">
            Statistik Operasional
        </h2>

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon">👥</div>

                <p class="stat-title">
                    Total Pelanggan Aktif
                </p>

                <p class="stat-value">
                    {{ number_format($totalCustomers, 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📦</div>

                <p class="stat-title">
                    Total Order
                </p>

                <p class="stat-value">
                    {{ number_format($totalOrders, 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">🧺</div>

                <p class="stat-title">
                    Order Belum Selesai
                </p>

                <p class="stat-value">
                    {{ number_format($processingOrders, 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card green">
                <div class="stat-icon">✅</div>

                <p class="stat-title">
                    Order Selesai
                </p>

                <p class="stat-value">
                    {{ number_format($completedOrders, 0, ',', '.') }}
                </p>
            </div>

        </div>

        {{-- STATISTIK KEUANGAN --}}
        <h2 class="section-title">
            Ringkasan Keuangan Bulan Ini
        </h2>

        <div class="stats-grid">

            <div class="stat-card green">
                <div class="stat-icon">💰</div>

                <p class="stat-title">
                    Pembayaran Diterima
                </p>

                <p class="stat-value money">
                    Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card red">
                <div class="stat-icon">💸</div>

                <p class="stat-title">
                    Pengeluaran Operasional
                </p>

                <p class="stat-value money">
                    Rp{{ number_format($monthlyExpenses, 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📈</div>

                <p class="stat-title">
                    Selisih Kas Operasional
                </p>

                <p class="stat-value money"
                   style="color: {{ $monthlyBalance >= 0 ? '#16a34a' : '#dc2626' }};">
                    Rp{{ number_format($monthlyBalance, 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">🧾</div>

                <p class="stat-title">
                    Piutang Pelanggan (Total)
                </p>

                <p class="stat-value money">
                    Rp{{ number_format($outstandingAmount, 0, ',', '.') }}
                </p>
            </div>

        </div>

        <p style="font-size:13px;color:#64748b;">
            Selisih kas dihitung dari pembayaran yang diterima dikurangi
            pengeluaran yang dicatat pada bulan berjalan.
            Angka ini bukan perhitungan laba bersih akuntansi.
            Piutang merupakan total seluruh periode.
        </p>

        {{-- DATA TERBARU --}}
        <h2 class="section-title">
            Aktivitas Terbaru
        </h2>

        <div class="content-grid">

            {{-- ORDER TERBARU --}}
            <div class="card">

                <div class="card-header">
                    <h3>Order Terbaru</h3>

                    <a href="{{ route('orders.index') }}">
                        Lihat Semua
                    </a>
                </div>

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentOrders as $order)

                                @php
                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'washing' => 'Dicuci',
                                        'drying' => 'Dikeringkan',
                                        'ironing' => 'Disetrika',
                                        'ready_pickup' => 'Siap Diambil',
                                        'completed' => 'Selesai',
                                    ];

                                    $statusClass = match($order->status) {
                                        'pending' => 'pending',
                                        'completed' => 'completed',
                                        default => 'processing',
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}"
                                           style="color:#2563eb;font-weight:bold;">
                                            {{ $order->code }}
                                        </a>
                                    </td>

                                    <td>
                                        {{ $order->customer?->name ?? '-' }}
                                    </td>

                                    <td>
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
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="empty">
                                        Belum ada order.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>

                </div>

            </div>

            {{-- PENGELUARAN TERBARU --}}
            <div class="card">

                <div class="card-header">
                    <h3>Pengeluaran Terbaru</h3>

                    <a href="{{ route('expenses.index') }}">
                        Lihat Semua
                    </a>
                </div>

                @forelse($recentExpenses as $expense)

                    <div class="expense-item">

                        <div>
                            <strong>{{ $expense->title }}</strong>

                            <small>
                                {{ $expense->expense_date?->format('d/m/Y') }}
                            </small>
                        </div>

                        <span class="expense-amount">
                            - Rp{{ number_format(
                                $expense->amount,
                                0,
                                ',',
                                '.'
                            ) }}
                        </span>

                    </div>

                @empty

                    <p class="empty">
                        Belum ada pengeluaran.
                    </p>

                @endforelse

            </div>

        </div>

    </main>

</div>

</body>
</html>
