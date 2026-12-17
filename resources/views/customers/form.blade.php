<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $customer->exists ? 'Edit Customer' : 'Tambah Customer' }}
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            margin: 0;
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
            color: #0f172a;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-secondary {
            background: #64748b;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        @media (max-width: 600px) {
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
        {{ $customer->exists ? 'Edit Customer' : 'Tambah Customer' }}
    </h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ $customer->exists
            ? route('customers.update', $customer)
            : route('customers.store') }}"
        method="POST"
    >

        @csrf

        @if ($customer->exists)
            @method('PUT')
        @endif

        <div class="form-group">

            <label for="name">Nama Customer</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $customer->name) }}"
                required
            >

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        <div class="form-group">

            <label for="phone">Nomor HP</label>

            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone', $customer->phone) }}"
                required
            >

            @error('phone')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        <div class="form-group">

            <label for="address">Alamat</label>

            <textarea
                id="address"
                name="address"
            >{{ old('address', $customer->address) }}</textarea>

            @error('address')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        <div class="actions">

            <button type="submit" class="btn">
                {{ $customer->exists
                    ? 'Simpan Perubahan'
                    : 'Tambah Customer' }}
            </button>

            <a href="{{ route('customers.index') }}"
               class="btn btn-secondary">
                Batal
            </a>

        </div>

    </form>

</div>

</body>
</html>
