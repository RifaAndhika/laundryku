@extends('layouts.laundry')

@section('title', 'Order')
@section('page_title', 'Daftar Order')
@section('page_subtitle', 'Cari dan pantau seluruh transaksi laundry')

@section('page_actions')
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Order Baru</a>
@endsection

@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $statusOptions = [
        'pending' => 'Menunggu', 'washing' => 'Dicuci', 'drying' => 'Dikeringkan',
        'ironing' => 'Disetrika', 'ready_pickup' => 'Siap Diambil', 'completed' => 'Selesai',
    ];
@endphp

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('orders.index') }}" class="filters" style="margin-bottom:20px">
            <div class="field grow">
                <label for="search">Cari</label>
                <input class="input" type="text" id="search" name="search" value="{{ $search }}" placeholder="Kode order atau nama pelanggan">
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select class="select" id="status" name="status">
                    <option value="">Semua status</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
            @if ($search || $status)
                <a href="{{ route('orders.index') }}" class="btn">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="lk-table">
                <thead>
                <tr>
                    <th>Kode</th><th>Pelanggan</th><th>Kasir</th><th>Status</th>
                    <th class="num">Total</th><th class="num">Dibayar</th><th>Pembayaran</th><th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($orders as $order)
                    @php
                        $paid = (int) ($order->total_paid ?? 0);
                        $total = (int) $order->total_price;
                        [$payClass, $payLabel] = match (true) {
                            $total > 0 && $paid >= $total => ['lunas', 'Lunas'],
                            $paid > 0 => ['dp', 'DP'],
                            default => ['unpaid', 'Belum bayar'],
                        };
                    @endphp
                    <tr>
                        <td class="strong">{{ $order->code }}</td>
                        <td>{{ $order->customer?->name ?? '-' }}</td>
                        <td class="muted">{{ $order->user?->name ?? '-' }}</td>
                        <td>@include('orders._status-badge', ['status' => $order->status])</td>
                        <td class="num">{{ $rp($total) }}</td>
                        <td class="num pos">{{ $rp($paid) }}</td>
                        <td><span class="badge badge-{{ $payClass }}">{{ $payLabel }}</span></td>
                        <td class="num"><a href="{{ route('orders.show', $order) }}" class="btn btn-sm">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">Tidak ada order ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $orders->links() }}</div>
    </div>
@endsection
