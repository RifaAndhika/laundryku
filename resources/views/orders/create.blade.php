@extends('layouts.laundry')

@section('title', 'Order Baru')
@section('page_title', 'Input Pesanan')
@section('page_subtitle', 'Catat pesanan masuk dan timbang cucian')

@section('page_actions')
    <a href="{{ route('orders.index') }}" class="btn">← Kembali</a>
@endsection

@php
    $oldItems = old('items', [['service_id' => '', 'quantity' => '']]);
@endphp

@section('content')
    <form method="POST" action="{{ route('orders.store') }}" class="card">
        @csrf

        <div class="card-head"><div><h2>Data Pesanan</h2><p class="card-sub">Pilih pelanggan lalu tambahkan layanan</p></div></div>

        <div class="form-grid">
            <div class="field">
                <label for="customer_id">Pelanggan</label>
                <select class="select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                    <option value="">— Pilih pelanggan —</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
                @error('customer_id') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="pickup_date">Tanggal Pengambilan</label>
                <input class="input @error('pickup_date') is-invalid @enderror" type="date" id="pickup_date" name="pickup_date" value="{{ old('pickup_date') }}">
                @error('pickup_date') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="field full">
                <label>Layanan & Berat/Jumlah</label>
                <div id="items">
                    @foreach ($oldItems as $i => $item)
                        <div class="item-row">
                            <select class="select" name="items[{{ $i }}][service_id]" required>
                                <option value="">— Pilih layanan —</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}" @selected(($item['service_id'] ?? '') == $service->id)>
                                        {{ $service->name }} — Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            <input class="input" type="number" step="0.01" min="0.01" name="items[{{ $i }}][quantity]" value="{{ $item['quantity'] ?? '' }}" placeholder="Qty / Kg" required>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">✕</button>
                        </div>
                    @endforeach
                </div>
                @error('items') <div class="error-text">{{ $message }}</div> @enderror
                <button type="button" class="btn btn-sm" id="addItem">+ Tambah Layanan</button>
            </div>

            <div class="field full">
                <label for="notes">Catatan</label>
                <textarea class="textarea @error('notes') is-invalid @enderror" id="notes" name="notes" placeholder="Opsional">{{ old('notes') }}</textarea>
                @error('notes') <div class="error-text">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Order</button>
            <a href="{{ route('orders.index') }}" class="btn">Batal</a>
        </div>
    </form>

    <template id="itemTemplate">
        <div class="item-row">
            <select class="select" name="items[__i__][service_id]" required>
                <option value="">— Pilih layanan —</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }} — Rp {{ number_format($service->price, 0, ',', '.') }}</option>
                @endforeach
            </select>
            <input class="input" type="number" step="0.01" min="0.01" name="items[__i__][quantity]" placeholder="Qty / Kg" required>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">✕</button>
        </div>
    </template>
@endsection

@push('scripts')
<script>
    let nextIndex = {{ count($oldItems) }};
    const items = document.getElementById('items');

    document.getElementById('addItem').addEventListener('click', () => {
        const html = document.getElementById('itemTemplate').innerHTML.replaceAll('__i__', nextIndex++);
        items.insertAdjacentHTML('beforeend', html);
    });

    function removeRow(btn) {
        if (items.children.length > 1) btn.closest('.item-row').remove();
    }
</script>
@endpush
