@extends('layouts.laundry')

@section('title', 'Backup & Ekspor')
@section('page_title', 'Backup & Ekspor Data')
@section('page_subtitle', 'Unduh arsip data usaha dalam format CSV (bisa dibuka di Excel)')

@section('page_actions')
    <a href="{{ route('backup.export-all') }}" class="btn btn-primary">Unduh Semua (ZIP)</a>
@endsection

@section('content')
    <div class="alert alert-success" style="background:var(--lk-100);color:var(--lk-800);border-color:var(--line)">
        Simpan file arsip di tempat aman (flashdisk atau penyimpanan cloud). Disarankan unduh setiap akhir bulan.
    </div>

    <div class="stat-grid">
        @foreach ($datasets as $key => $dataset)
            <form method="GET" action="{{ route('backup.export', $key) }}" class="card">
                <h2>{{ $dataset['label'] }}</h2>
                <p class="card-sub" style="margin-bottom:16px">{{ $dataset['desc'] }}</p>

                @if ($dataset['filter'])
                    <div class="form-grid" style="gap:12px">
                        <div class="field">
                            <label>Dari tanggal</label>
                            <input class="input" type="date" name="start_date">
                        </div>
                        <div class="field">
                            <label>Sampai tanggal</label>
                            <input class="input" type="date" name="end_date">
                        </div>
                    </div>
                    <p class="muted" style="font-size:12.5px;margin-top:8px">Kosongkan tanggal untuk mengunduh semua data.</p>
                @endif

                <div class="form-actions">
                    <button type="submit" class="btn btn-block">Ekspor CSV</button>
                </div>
            </form>
        @endforeach
    </div>
@endsection
