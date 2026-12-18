@extends('layouts.laundry')

@php $isEdit = $service->exists; @endphp

@section('title', $isEdit ? 'Edit Layanan' : 'Tambah Layanan')
@section('page_title', $isEdit ? 'Edit Layanan' : 'Tambah Layanan')
@section('page_subtitle', 'Atur nama layanan dan harga')

@section('page_actions')
    <a href="{{ route('services.index') }}" class="btn">← Kembali</a>
@endsection

@section('content')
    <form method="POST" class="card" action="{{ $isEdit ? route('services.update', $service) : route('services.store') }}">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="form-grid">
            <div class="field">
                <label for="name">Nama Layanan</label>
                <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $service->name) }}" required>
                @error('name') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="price">Harga (Rp)</label>
                <input class="input @error('price') is-invalid @enderror" type="number" min="1" id="price" name="price" value="{{ old('price', $service->price) }}" required>
                @error('price') <div class="error-text">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('services.index') }}" class="btn">Batal</a>
        </div>
    </form>
@endsection
