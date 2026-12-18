@extends('layouts.laundry')

@php $isOwner = auth()->user()?->role === 'owner'; @endphp

@section('title', 'Layanan')
@section('page_title', 'Layanan & Harga')
@section('page_subtitle', 'Daftar layanan laundry yang tersedia')

@section('page_actions')
    @if ($isOwner)
        <a href="{{ route('services.create') }}" class="btn btn-primary">+ Tambah Layanan</a>
    @endif
@endsection

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('services.index') }}" class="filters" style="margin-bottom:20px">
            <div class="field grow">
                <label for="search">Cari</label>
                <input class="input" type="text" id="search" name="search" value="{{ $search }}" placeholder="Nama layanan">
            </div>
            <button class="btn btn-primary" type="submit">Cari</button>
            @if ($search) <a href="{{ route('services.index') }}" class="btn">Reset</a> @endif
        </form>

        <div class="table-wrap">
            <table class="lk-table">
                <thead><tr><th>Layanan</th><th class="num">Harga</th>@if ($isOwner)<th></th>@endif</tr></thead>
                <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td class="strong">{{ $service->name }}</td>
                        <td class="num">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        @if ($isOwner)
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Nonaktifkan layanan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Nonaktifkan</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $isOwner ? 3 : 2 }}" class="empty">Belum ada layanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $services->links() }}</div>
    </div>
@endsection
