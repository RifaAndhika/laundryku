@extends('layouts.laundry')

@section('title', 'Laporan')
@section('page_title', 'Laporan Keuangan')
@section('page_subtitle', \Illuminate\Support\Carbon::parse($startDate)->translatedFormat('d M Y') . ' – ' . \Illuminate\Support\Carbon::parse($endDate)->translatedFormat('d M Y'))

@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $max = max($totalIncome, $totalExpenses, 1);
@endphp

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('reports.finance') }}" class="filters">
            <div class="field">
                <label for="start_date">Dari tanggal</label>
                <input class="input" type="date" id="start_date" name="start_date" value="{{ $startDate }}">
            </div>
            <div class="field">
                <label for="end_date">Sampai tanggal</label>
                <input class="input" type="date" id="end_date" name="end_date" value="{{ $endDate }}">
            </div>
            <button class="btn btn-primary" type="submit">Tampilkan</button>
            <a href="{{ route('reports.finance') }}" class="btn">Bulan ini</a>
        </form>
    </div>

    <div class="stat-grid">
        <div class="stat">
            <div class="stat-top"><div class="stat-icon green">+</div><div class="stat-label">Total Pemasukan</div></div>
            <div class="stat-value">{{ $rp($totalIncome) }}</div>
            <div class="stat-note green">{{ $paymentCount }} pembayaran</div>
        </div>
        <div class="stat">
            <div class="stat-top"><div class="stat-icon red">−</div><div class="stat-label">Total Pengeluaran</div></div>
            <div class="stat-value">{{ $rp($totalExpenses) }}</div>
            <div class="stat-note">{{ $expenseCount }} pengeluaran</div>
        </div>
        <div class="stat">
            <div class="stat-top"><div class="stat-icon">NET</div><div class="stat-label">Saldo Bersih</div></div>
            <div class="stat-value {{ $balance >= 0 ? 'teal' : 'neg' }}">{{ $rp($balance) }}</div>
            <div class="stat-note">Pemasukan − pengeluaran</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><div><h2>Perbandingan Pemasukan vs Pengeluaran</h2><p class="card-sub">Pada periode terpilih</p></div></div>
        <div class="chart-box">
            <div class="chart-title">
                <span>Grafik Periode</span>
                <span class="legend">
                    <span><i style="background:var(--lk-500)"></i>Pemasukan</span>
                    <span><i style="background:var(--coral)"></i>Pengeluaran</span>
                </span>
            </div>
            <div class="bars">
                <div class="bar-group">
                    <div class="bar in" style="height: {{ max(round($totalIncome / $max * 100), 3) }}%"></div>
                    <div class="bar out" style="height: {{ max(round($totalExpenses / $max * 100), 3) }}%"></div>
                </div>
            </div>
            <div class="bar-labels"><span>Periode</span></div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><div><h2>Detail Pembayaran</h2></div></div>
        <div class="table-wrap">
            <table class="lk-table">
                <thead><tr><th>Tanggal</th><th>Order</th><th>Pelanggan</th><th>Metode</th><th class="num">Jumlah</th></tr></thead>
                <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->translatedFormat('d M Y H:i') }}</td>
                        <td class="strong">{{ $payment->order?->code ?? '-' }}</td>
                        <td>{{ $payment->order?->customer?->name ?? '-' }}</td>
                        <td style="text-transform:uppercase">{{ $payment->payment_method }}</td>
                        <td class="num pos">{{ $rp($payment->amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Tidak ada pembayaran pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $payments->links() }}</div>
    </div>

    <div class="card">
        <div class="card-head"><div><h2>Detail Pengeluaran</h2></div></div>
        <div class="table-wrap">
            <table class="lk-table">
                <thead><tr><th>Tanggal</th><th>Judul</th><th>Petugas</th><th class="num">Jumlah</th></tr></thead>
                <tbody>
                @forelse ($expenses as $expense)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($expense->expense_date)->translatedFormat('d M Y') }}</td>
                        <td class="strong">{{ $expense->title }}</td>
                        <td>{{ $expense->user?->name ?? '-' }}</td>
                        <td class="num neg">{{ $rp($expense->amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Tidak ada pengeluaran pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $expenses->links() }}</div>
    </div>
@endsection
