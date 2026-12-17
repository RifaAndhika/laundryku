<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $expense->exists ? 'Edit Pengeluaran' : 'Tambah Pengeluaran' }}
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            color: #334155;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        h1 {
            margin-top: 0;
            color: #0f172a;
        }

        .group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font: inherit;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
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
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .primary {
            background: #2563eb;
            color: white;
        }

        .secondary {
            background: #64748b;
            color: white;
        }

        @media(max-width:600px) {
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
        {{ $expense->exists ? 'Edit Pengeluaran' : 'Tambah Pengeluaran' }}
    </h1>

    <p>Isi informasi biaya operasional laundry.</p>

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
        action="{{ $expense->exists
            ? route('expenses.update', $expense)
            : route('expenses.store') }}"
        method="POST"
    >
        @csrf

        @if($expense->exists)
            @method('PUT')
        @endif

        <div class="group">
            <label for="title">Nama Pengeluaran</label>

            <input
                type="text"
                id="title"
                name="title"
                placeholder="Contoh: Pembelian Deterjen"
                value="{{ old('title', $expense->title) }}"
                maxlength="255"
                required
            >

            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="group">
            <label for="amount">Nominal (Rp)</label>

            <input
                type="number"
                id="amount"
                name="amount"
                placeholder="Contoh: 150000"
                value="{{ old('amount', $expense->amount) }}"
                min="1"
                max="2147483647"
                step="1"
                required
            >

            @error('amount')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="group">
            <label for="expense_date">Tanggal Pengeluaran</label>

            <input
                type="date"
                id="expense_date"
                name="expense_date"
                value="{{ old(
                    'expense_date',
                    $expense->expense_date?->format('Y-m-d')
                        ?? now()->toDateString()
                ) }}"
                required
            >

            @error('expense_date')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="group">
            <label for="description">Keterangan</label>

            <textarea
                id="description"
                name="description"
                maxlength="1000"
                placeholder="Keterangan tambahan..."
            >{{ old('description', $expense->description) }}</textarea>

            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn primary">
                {{ $expense->exists
                    ? 'Simpan Perubahan'
                    : 'Tambah Pengeluaran' }}
            </button>

            <a href="{{ route('expenses.index') }}" class="btn secondary">
                Batal
            </a>
        </div>
    </form>

</div>

</body>
</html>
