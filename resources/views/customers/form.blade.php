@extends('layouts.laundry')

@php $isEdit = $customer->exists; @endphp

@section('title', $isEdit ? 'Edit Pelanggan' : 'Tambah Pelanggan')
@section('page_title', $isEdit ? 'Edit Pelanggan' : 'Tambah Pelanggan')
@section('page_subtitle', 'Lengkapi data pelanggan')

@section('page_actions')
    <a href="{{ route('customers.index') }}" class="btn">← Kembali</a>
@endsection

@section('content')
    <form method="POST" class="card" action="{{ $isEdit ? route('customers.update', $customer) : route('customers.store') }}">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="form-grid">
            <div class="field">
                <label for="name">Nama</label>
                <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $customer->name) }}" required>
                @error('name') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="phone">Nomor Telepon</label>
                <input class="input @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                @error('phone') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label for="address">Alamat</label>
                <textarea class="textarea @error('address') is-invalid @enderror" id="address" name="address">{{ old('address', $customer->address) }}</textarea>
                @error('address') <div class="error-text">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('customers.index') }}" class="btn">Batal</a>
        </div>
    </form>
@endsection
