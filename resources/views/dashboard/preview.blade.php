@extends('layouts.laundry')

@section('title', 'Preview Dashboard')

@section('page-title', 'Dashboard Pemilik')

@section('page-description')
    Ringkasan operasional dan keuangan LaundryKu
@endsection

@section('content')

    <div class="laundry-card">

        <h2>Selamat Datang di LaundryKu</h2>

        <p>
            Halo, {{ auth()->user()->name }}!
        </p>

        <p>
            Layout dashboard baru berhasil digunakan.
        </p>

    </div>

@endsection
