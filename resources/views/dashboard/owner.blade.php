@extends('layouts.laundry')

@section('title', 'Dashboard Pemilik')
@section('page_title', 'Dashboard Pemilik')
@section('page_subtitle', 'Periode ' . now()->translatedFormat('F Y') . ' • Laporan keuangan, order & piutang')

@section('page_actions')
    <a href="{{ route('reports.finance') }}" class="btn">{{ now()->translatedFormat('F Y') }}</a>
    <a href="{{ route('reports.finance') }}" class="btn btn-primary">Lihat Laporan Lengkap</a>
@endsection

@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $max = max($monthlyRevenue, $monthlyExpenses, 1);
    $inH = round($monthlyRevenue / $max * 100);
    $outH = round($monthlyExpenses / $max * 100);
@endphp

@section('content')
    <div class="stat-grid">
        <div class="stat">
            <div class="stat-top"><div class="stat-icon green">+</div><div class="stat-label">Total Pemasukan</div></div>
            <div class="stat-value">{{ $rp($monthlyRevenue) }}</div>
            <div class="stat-note green">Pembayaran bulan ini</div>
        </div>
        <div class="stat">
            <div class="stat-top"><div class="stat-icon red">−</div><div class="stat-label">Total Pengeluaran</div></div>
            <div class="stat-value">{{ $rp($monthlyExpenses) }}</div>
            <div class="stat-note">Biaya operasional bulan ini</div>
        </div>
        <div class="stat">
            <div class="stat-top"><div class="stat-icon blue">▢</div><div class="stat-label">Total Order Masuk</div></div>
            <div class="stat-value">{{ number_format($totalOrders, 0, ',', '.') }}
                <span style="font-size:14px;font-weight:600;color:var(--lk-600)">order</span></div>
            <div class="stat-note">{{ $processingOrders }} diproses • {{ $completedOrders }} selesai</div>
        </div>
        <div class="stat">
            <div class="stat-top"><div class="stat-icon">NET</div><div class="stat-label">Saldo Bersih</div></div>
            <div class="stat-value teal">{{ $rp($monthlyBalance) }}</div>
            <div class="stat-note">Pemasukan − pengeluaran</div>
        </div>
    </div>

    <div class="grid-2">
        <div class="stack">
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2>Rekap Pemasukan & Pengeluaran</h2>
                        <p class="card-sub">Ringkasan arus kas dan volume order bulan berjalan</p>
                    </div>
                </div>

                <div class="chart-box">
                    <div class="chart-title">
                        <span>Grafik Pemasukan vs Pengeluaran ({{ now()->translatedFormat('F Y') }})</span>
                        <span class="legend">
                            <span><i style="background:var(--lk-500)"></i>Pemasukan</span>
                            <span><i style="background:var(--coral)"></i>Pengeluaran</span>
                        </span>
                    </div>
                    <div class="bars">
                        <div class="bar-group">
                            <div class="bar in" style="height: {{ max($inH, 3) }}%"></div>
                            <div class="bar out" style="height: {{ max($outH, 3) }}%"></div>
                        </div>
                    </div>
                    <div class="bar-labels"><span>Bulan ini</span></div>
                </div>

                <h2 style="margin:26px 0 12px;font-size:17px">Rincian Order & Keuangan</h2>
                <div class="table-wrap">
                    <table class="lk-table">
                        <thead>
                            <tr><th>Kategori Laporan</th><th class="num">Jumlah</th><th class="num">Nilai</th></tr>
                        </thead>
                        <tbody>
                            <tr><td class="strong">Order sedang diproses</td><td class="num">{{ $processingOrders }} order</td><td class="num muted">–</td></tr>
                            <tr><td class="strong">Order selesai</td><td class="num">{{ $completedOrders }} order</td><td class="num muted">–</td></tr>
                            <tr><td class="strong">Pemasukan bulan ini</td><td class="num muted">–</td><td class="num pos">{{ $rp($monthlyRevenue) }}</td></tr>
                            <tr><td class="strong">Pengeluaran bulan ini</td><td class="num muted">–</td><td class="num neg">{{ $rp($monthlyExpenses) }}</td></tr>
                            <tr><td class="strong">Piutang (belum dibayar)</td><td class="num muted">–</td><td class="num neg">{{ $rp($outstandingAmount) }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <div><h2>Order Terbaru</h2><p class="card-sub">5 transaksi terakhir</p></div>
                    <div class="right"><a href="{{ route('orders.index') }}" class="btn btn-sm">Lihat semua</a></div>
                </div>
                <div class="table-wrap">
                    <table class="lk-table">
                        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Status</th><th class="num">Total</th><th class="num">Dibayar</th></tr></thead>
                        <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="strong"><a href="{{ route('orders.show', $order) }}">{{ $order->code }}</a></td>
                                <td>{{ $order->customer?->name ?? '-' }}</td>
                                <td>@include('orders._status-badge', ['status' => $order->status])</td>
                                <td class="num">{{ $rp($order->total_price) }}</td>
                                <td class="num pos">{{ $rp($order->total_paid ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">Belum ada order.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-head"><div><h2>Ringkasan Piutang</h2><p class="card-sub">Seluruh order sepanjang waktu</p></div></div>
                <div class="chart-box" style="text-align:center">
                    <div style="font-size:12.5px;font-weight:700;letter-spacing:.05em;color:var(--lk-600)">PIUTANG BERJALAN</div>
                    <div style="font-size:28px;font-weight:800;margin:6px 0">{{ $rp($outstandingAmount) }}</div>
                    <div class="muted" style="font-size:13px">Total order − total pembayaran</div>
                </div>
                <div class="form-actions" style="margin-top:16px">
                    <a href="{{ route('orders.index') }}" class="btn btn-primary btn-block">Kelola Order</a>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <div><h2>Pengeluaran Terbaru</h2><p class="card-sub">5 catatan terakhir</p></div>
                    <div class="right"><a href="{{ route('expenses.index') }}" class="btn btn-sm">Semua</a></div>
                </div>
                @forelse ($recentExpenses as $expense)
                    <div style="display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid var(--line)">
                        <div>
                            <div style="font-weight:600">{{ $expense->title }}</div>
                            <div class="muted" style="font-size:12.5px">
                                {{ \Illuminate\Support\Carbon::parse($expense->expense_date)->translatedFormat('d M Y') }}
                                • {{ $expense->user?->name ?? '-' }}
                            </div>
                        </div>
                        <div class="neg" style="white-space:nowrap">{{ $rp($expense->amount) }}</div>
                    </div>
                @empty
                    <p class="muted">Belum ada pengeluaran.</p>
                @endforelse
            </div>

            <div class="card">
                <div class="card-head"><div><h2>Pelanggan</h2><p class="card-sub">Total pelanggan terdaftar</p></div></div>
                <div class="stat-value teal">{{ number_format($totalCustomers, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
@endsection
