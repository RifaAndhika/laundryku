@extends('layouts.laundry')

@section('title', 'Dashboard Kasir')
@section('page_title', 'Dashboard Kasir')
@section('page_subtitle', 'Catat pesanan masuk, timbang cucian, dan proses penjemputan dengan cepat')

@section('page_actions')
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Input Pesanan</a>
@endsection

@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $labels = [
        'pending' => 'Menunggu', 'washing' => 'Dicuci', 'drying' => 'Dikeringkan',
        'ironing' => 'Disetrika', 'ready_pickup' => 'Siap Diambil', 'completed' => 'Selesai',
    ];
@endphp

@section('content')
    <div class="stat-grid">
        <div class="stat">
            <div class="stat-top"><div class="stat-icon blue">▢</div><div class="stat-label">Total Order</div></div>
            <div class="stat-value">{{ number_format($totalOrders, 0, ',', '.') }}</div>
            <div class="stat-note">Seluruh transaksi</div>
        </div>
        <div class="stat">
            <div class="stat-top"><div class="stat-icon green">+</div><div class="stat-label">Order Hari Ini</div></div>
            <div class="stat-value teal">{{ number_format($todayOrders, 0, ',', '.') }}</div>
            <div class="stat-note green">{{ now()->translatedFormat('d F Y') }}</div>
        </div>
        <div class="stat">
            <div class="stat-top"><div class="stat-icon amber">☺</div><div class="stat-label">Pelanggan Aktif</div></div>
            <div class="stat-value">{{ number_format($totalCustomers, 0, ',', '.') }}</div>
            <div class="stat-note">Terdaftar di sistem</div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-head">
                <div><h2>Order Terbaru</h2><p class="card-sub">10 transaksi terakhir</p></div>
                <div class="right"><a href="{{ route('orders.index') }}" class="btn btn-sm">Lihat semua</a></div>
            </div>
            <div class="table-wrap">
                <table class="lk-table">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Status</th><th class="num">Total</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="strong">{{ $order->code }}</td>
                            <td>{{ $order->customer?->name ?? '-' }}</td>
                            <td>@include('orders._status-badge', ['status' => $order->status])</td>
                            <td class="num">{{ $rp($order->total_price) }}</td>
                            <td class="num"><a href="{{ route('orders.show', $order) }}" class="btn btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Belum ada order.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><div><h2>Status Cucian</h2><p class="card-sub">Jumlah order per status</p></div></div>
            @forelse ($orderStatuses as $row)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--line)">
                    @include('orders._status-badge', ['status' => $row->status])
                    <strong>{{ $row->total }} order</strong>
                </div>
            @empty
                <p class="muted">Belum ada data status.</p>
            @endforelse
            <div class="form-actions">
                <a href="{{ route('orders.create') }}" class="btn btn-primary btn-block">+ Input Pesanan Baru</a>
            </div>
        </div>
    </div>
@endsection
