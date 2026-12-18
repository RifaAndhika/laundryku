@extends('layouts.laundry')

@php $isEdit = $expense->exists; @endphp

@section('title', $isEdit ? 'Edit Pengeluaran' : 'Tambah Pengeluaran')
@section('page_title', $isEdit ? 'Edit Pengeluaran' : 'Tambah Pengeluaran')
@section('page_subtitle', 'Catat biaya operasional')

@section('page_actions')
    <a href="{{ route('expenses.index') }}" class="btn">← Kembali</a>
@endsection

@section('content')
    <form method="POST" class="card" action="{{ $isEdit ? route('expenses.update', $expense) : route('expenses.store') }}">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="form-grid">
            <div class="field">
                <label for="title">Judul</label>
                <input class="input @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $expense->title) }}" required>
                @error('title') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="amount">Jumlah (Rp)</label>
                <input class="input @error('amount') is-invalid @enderror" type="number" min="1" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" required>
                @error('amount') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="expense_date">Tanggal</label>
                <input class="input @error('expense_date') is-invalid @enderror" type="date" id="expense_date" name="expense_date"
                       value="{{ old('expense_date', $expense->expense_date ? \Illuminate\Support\Carbon::parse($expense->expense_date)->toDateString() : now()->toDateString()) }}" required>
                @error('expense_date') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label for="description">Keterangan</label>
                <textarea class="textarea @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', $expense->description) }}</textarea>
                @error('description') <div class="error-text">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('expenses.index') }}" class="btn">Batal</a>
        </div>
    </form>
@endsection
