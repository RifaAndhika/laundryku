<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $service->exists ? 'Edit Layanan' : 'Tambah Layanan' }}
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #334155;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        h1 {
            margin-top: 0;
            color: #0f172a;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .help {
            font-size: 13px;
            color: #64748b;
            margin-top: 6px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>
        {{ $service->exists ? 'Edit Layanan' : 'Tambah Layanan' }}
    </h1>

    <p>Masukkan nama layanan dan harga dalam rupiah.</p>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ $service->exists
            ? route('services.update', $service)
            : route('services.store') }}"
        method="POST"
    >

        @csrf

        @if($service->exists)
            @method('PUT')
        @endif

        {{-- NAMA LAYANAN --}}
        <div class="form-group">

            <label for="name">
                Nama Layanan
            </label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Contoh: Cuci Kering"
                value="{{ old('name', $service->name) }}"
                required
                maxlength="255"
            >

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        {{-- HARGA LAYANAN --}}
        <div class="form-group">

            <label for="price">
                Harga Layanan (Rp)
            </label>

            <input
                type="number"
                id="price"
                name="price"
                placeholder="Contoh: 7000"
                value="{{ old('price', $service->price) }}"
                min="1"
                max="2147483647"
                step="1"
                required
            >

            <p class="help">
                Masukkan harga tanpa titik atau simbol rupiah.
            </p>

            @error('price')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        {{-- TOMBOL --}}
        <div class="actions">

            <button
                type="submit"
                class="btn btn-primary"
            >
                {{ $service->exists
                    ? 'Simpan Perubahan'
                    : 'Tambah Layanan' }}
            </button>

            <a
                href="{{ route('services.index') }}"
                class="btn btn-secondary"
            >
                Batal
            </a>

        </div>

    </form>

</div>

</body>
</html>
