@extends('layouts.laundry')

@section('title', 'Pelanggan')
@section('page_title', 'Data Pelanggan')
@section('page_subtitle', 'Kelola data pelanggan LaundryKu')

@section('page_actions')
    <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
@endsection

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('customers.index') }}" class="filters" style="margin-bottom:20px">
            <div class="field grow">
                <label for="search">Cari</label>
                <input class="input" type="text" id="search" name="search" value="{{ $search }}" placeholder="Nama atau nomor telepon">
            </div>
            <button class="btn btn-primary" type="submit">Cari</button>
            @if ($search) <a href="{{ route('customers.index') }}" class="btn">Reset</a> @endif
        </form>

        <div class="table-wrap">
            <table class="lk-table">
                <thead><tr><th>Nama</th><th>Telepon</th><th>Alamat</th><th></th></tr></thead>
                <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td class="strong">{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td class="muted">{{ $customer->address ?: '-' }}</td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm">Edit</a>
                                <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Nonaktifkan pelanggan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Nonaktifkan</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada pelanggan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $customers->links() }}</div>
    </div>
@endsection
