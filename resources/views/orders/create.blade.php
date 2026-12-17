<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Order Laundry</title>
</head>
<body>

    <h1>Buat Order Laundry</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">

        @csrf

        <div>
            <label>Customer</label>

            <select name="customer_id" required>
                <option value="">Pilih Customer</option>

                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}"
                        @selected(old('customer_id') == $customer->id)>
                        {{ $customer->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <br>

        <div>
            <label>Layanan</label>

            <select name="items[0][service_id]" required>
                <option value="">Pilih Layanan</option>

                @foreach ($services as $service)
                    <option value="{{ $service->id }}"
                        @selected(old('items.0.service_id') == $service->id)>
                        {{ $service->name }}
                        - Rp{{ number_format($service->price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Jumlah / Berat</label>

            <input
                type="number"
                name="items[0][quantity]"
                step="0.01"
                min="0.01"
                value="{{ old('items.0.quantity', 1) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Tanggal Pengambilan</label>

            <input
                type="date"
                name="pickup_date"
                value="{{ old('pickup_date') }}"
            >
        </div>

        <br>

        <div>
            <label>Catatan</label>

            <textarea name="notes">{{ old('notes') }}</textarea>
        </div>

        <br>

        <button type="submit">
            Simpan Order
        </button>

    </form>

</body>
</html>
