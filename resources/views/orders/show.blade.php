@extends('layouts.laundry')

@section('title', 'Detail Order')
@section('page_title', 'Order ' . $order->code)
@section('page_subtitle', 'Pelanggan: ' . ($order->customer?->name ?? '-'))

@section('page_actions')
    <a href="{{ route('orders.index') }}" class="btn">← Kembali</a>
    @if (Route::has('orders.invoice'))
        <a href="{{ route('orders.invoice', $order) }}" class="btn btn-primary">Unduh Nota</a>
    @endif
@endsection

@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $totalPaid = (int) $order->payments->sum('amount');
    $remaining = max(0, (int) $order->total_price - $totalPaid);
    $payLabel = match (true) {
        $remaining === 0 => ['lunas', 'LUNAS'],
        $totalPaid > 0 => ['dp', 'BELUM LUNAS (DP)'],
        default => ['unpaid', 'BELUM DIBAYAR'],
    };
    $statusOptions = [
        'pending' => 'Menunggu', 'washing' => 'Dicuci', 'drying' => 'Dikeringkan',
        'ironing' => 'Disetrika', 'ready_pickup' => 'Siap Diambil', 'completed' => 'Selesai',
    ];
@endphp

@section('content')
    <div class="grid-2">
        <div class="stack">
            <div class="card">
                <div class="card-head">
                    <div><h2>Informasi Order</h2></div>
                    <div class="right">@include('orders._status-badge', ['status' => $order->status])</div>
                </div>
                <dl class="kv">
                    <dt>Kode</dt><dd>{{ $order->code }}</dd>
                    <dt>Pelanggan</dt><dd>{{ $order->customer?->name ?? '-' }} • {{ $order->customer?->phone }}</dd>
                    <dt>Kasir</dt><dd>{{ $order->user?->name ?? '-' }}</dd>
                    <dt>Tanggal Order</dt><dd>{{ $order->order_date ? \Illuminate\Support\Carbon::parse($order->order_date)->translatedFormat('d F Y') : '-' }}</dd>
                    <dt>Pengambilan</dt><dd>{{ $order->pickup_date ? \Illuminate\Support\Carbon::parse($order->pickup_date)->translatedFormat('d F Y') : '-' }}</dd>
                    <dt>Catatan</dt><dd>{{ $order->notes ?: '-' }}</dd>
                </dl>
            </div>

            <div class="card">
                <div class="card-head"><div><h2>Rincian Layanan</h2></div></div>
                <div class="table-wrap">
                    <table class="lk-table">
                        <thead><tr><th>Layanan</th><th class="num">Qty</th><th class="num">Harga</th><th class="num">Subtotal</th></tr></thead>
                        <tbody>
                        @foreach ($order->details as $detail)
                            @php
                                $price = $detail->price ?? $detail->service?->price ?? 0;
                                $subtotal = $detail->subtotal ?? ($price * $detail->quantity);
                            @endphp
                            <tr>
                                <td class="strong">{{ $detail->service?->name ?? '-' }}</td>
                                <td class="num">{{ rtrim(rtrim(number_format($detail->quantity, 2, ',', '.'), '0'), ',') }}</td>
                                <td class="num">{{ $rp($price) }}</td>
                                <td class="num strong">{{ $rp($subtotal) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><div><h2>Riwayat Pembayaran</h2></div></div>
                <div class="table-wrap">
                    <table class="lk-table">
                        <thead><tr><th>Tanggal</th><th>Metode</th><th>Catatan</th><th class="num">Jumlah</th></tr></thead>
                        <tbody>
                        @forelse ($order->payments as $payment)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->translatedFormat('d M Y H:i') }}</td>
                                <td style="text-transform:uppercase">{{ $payment->payment_method }}</td>
                                <td class="muted">{{ $payment->notes ?: '-' }}</td>
                                <td class="num pos">{{ $rp($payment->amount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty">Belum ada pembayaran.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-head"><div><h2>Tagihan</h2></div><div class="right"><span class="badge badge-{{ $payLabel[0] }}">{{ $payLabel[1] }}</span></div></div>
                <div class="summary-lines">
                    <div><span class="muted">Total tagihan</span><strong>{{ $rp($order->total_price) }}</strong></div>
                    <div><span class="muted">Sudah dibayar</span><strong class="pos">{{ $rp($totalPaid) }}</strong></div>
                    <div class="total"><span>Sisa tagihan</span><span class="{{ $remaining > 0 ? 'neg' : 'pos' }}">{{ $rp($remaining) }}</span></div>
                </div>
            </div>

            @if ($remaining > 0)
                <form method="POST" action="{{ route('orders.payments.store', $order) }}" class="card">
                    @csrf
                    <div class="card-head"><div><h2>Tambah Pembayaran</h2></div></div>
                    <div class="stack" style="gap:16px">
                        <div class="field">
                            <label for="amount">Jumlah (Rp)</label>
                            <input class="input @error('amount') is-invalid @enderror" type="number" min="1" id="amount" name="amount" value="{{ old('amount', $remaining) }}" required>
                            @error('amount') <div class="error-text">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="payment_method">Metode</label>
                            <select class="select" id="payment_method" name="payment_method" required>
                                <option value="cash" @selected(old('payment_method') === 'cash')>Tunai</option>
                                <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer</option>
                                <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="pay_notes">Catatan</label>
                            <textarea class="textarea" id="pay_notes" name="notes" style="min-height:70px">{{ old('notes') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Simpan Pembayaran</button>
                    </div>
                </form>
            @endif

            <form method="POST" action="{{ route('orders.update-status', $order) }}" class="card">
                @csrf
                @method('PATCH')
                <div class="card-head"><div><h2>Ubah Status</h2></div></div>
                <div class="field">
                    <select class="select" name="status">
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary btn-block">Perbarui Status</button></div>
            </form>

            <div class="card">
                <div class="card-head"><div><h2>Riwayat Status</h2></div></div>
                <ul class="timeline">
                    @forelse ($order->statusHistories as $history)
                        <li>
                            <span class="dot"></span>
                            <div>
                                @include('orders._status-badge', ['status' => $history->status])
                                <div class="muted" style="font-size:12.5px;margin-top:4px">
                                    {{ $history->created_at?->translatedFormat('d M Y H:i') }} • {{ $history->user?->name ?? '-' }}
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="muted">Belum ada riwayat.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
