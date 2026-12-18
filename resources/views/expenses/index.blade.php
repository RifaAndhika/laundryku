@extends('layouts.laundry')

@section('title', 'Pengeluaran')
@section('page_title', 'Pengeluaran')
@section('page_subtitle', 'Catatan biaya operasional (deterjen, parfum, listrik, dll.)')

@section('page_actions')
    <a href="{{ route('expenses.create') }}" class="btn btn-primary">+ Tambah Pengeluaran</a>
@endsection

@section('content')
    <div class="stat-grid">
        <div class="stat">
            <div class="stat-top"><div class="stat-icon red">−</div><div class="stat-label">Total Pengeluaran</div></div>
            <div class="stat-value">Rp {{ number_format((int) $totalExpenses, 0, ',', '.') }}</div>
            <div class="stat-note">Sesuai filter yang dipilih</div>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('expenses.index') }}" class="filters" style="margin-bottom:20px">
            <div class="field grow">
                <label for="search">Cari</label>
                <input class="input" type="text" id="search" name="search" value="{{ $search }}" placeholder="Judul pengeluaran">
            </div>
            <div class="field">
                <label for="start_date">Dari tanggal</label>
                <input class="input" type="date" id="start_date" name="start_date" value="{{ $startDate }}">
            </div>
            <div class="field">
                <label for="end_date">Sampai tanggal</label>
                <input class="input" type="date" id="end_date" name="end_date" value="{{ $endDate }}">
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
            @if ($search || $startDate || $endDate) <a href="{{ route('expenses.index') }}" class="btn">Reset</a> @endif
        </form>

        <div class="table-wrap">
            <table class="lk-table">
                <thead><tr><th>Tanggal</th><th>Judul</th><th>Keterangan</th><th>Petugas</th><th class="num">Jumlah</th><th></th></tr></thead>
                <tbody>
                @forelse ($expenses as $expense)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($expense->expense_date)->translatedFormat('d M Y') }}</td>
                        <td class="strong">{{ $expense->title }}</td>
                        <td class="muted">{{ $expense->description ?: '-' }}</td>
                        <td>{{ $expense->user?->name ?? '-' }}</td>
                        <td class="num neg">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm">Edit</a>
                                <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada pengeluaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $expenses->links() }}</div>
    </div>
@endsection
