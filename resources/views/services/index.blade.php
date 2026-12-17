<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Layanan | SIM Laundry</title>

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
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            color: #0f172a;
            margin: 0 0 8px;
        }

        p {
            color: #64748b;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 12px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        input {
            flex: 1;
            min-width: 180px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #f8fafc;
            font-size: 13px;
            color: #64748b;
        }

        .price {
            font-weight: 700;
            color: #0f172a;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #64748b;
        }

        .footer {
            margin-top: 25px;
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .card {
                padding: 18px;
            }

            .search-form {
                flex-direction: column;
            }

            input {
                width: 100%;
            }

            .search-form .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- HEADER --}}
    <div class="header">

        <div>
            <h1>Manajemen Layanan</h1>
            <p>Kelola jenis dan harga layanan laundry.</p>
        </div>

        @if(auth()->user()->role === 'owner')
            <a
                href="{{ route('services.create') }}"
                class="btn btn-primary"
            >
                + Tambah Layanan
            </a>
        @endif

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CARD --}}
    <div class="card">

        {{-- PENCARIAN --}}
        <form
            action="{{ route('services.index') }}"
            method="GET"
            class="search-form"
        >

            <input
                type="text"
                name="search"
                placeholder="Cari nama layanan..."
                value="{{ $search ?? '' }}"
            >

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            <a
                href="{{ route('services.index') }}"
                class="btn btn-secondary"
            >
                Reset
            </a>

        </form>

        {{-- TABEL --}}
        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Harga</th>

                        @if(auth()->user()->role === 'owner')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($services as $service)

                        <tr>

                            <td>
                                {{ $services->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $service->name }}</strong>
                            </td>

                            <td class="price">
                                Rp{{ number_format(
                                    $service->price,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                            @if(auth()->user()->role === 'owner')
                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route('services.edit', $service) }}"
                                            class="btn btn-warning btn-sm"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('services.destroy', $service) }}"
                                            method="POST"
                                            onsubmit="return confirm('Nonaktifkan layanan ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>
                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="4"
                                class="empty"
                            >
                                Belum ada layanan tersedia.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="footer">

            <p>
                Total layanan aktif:
                {{ $services->total() }}
            </p>

            {{ $services->links() }}

        </div>

    </div>

    {{-- NAVIGASI --}}
    <div class="footer">

        <a
            href="{{ route('orders.index') }}"
            class="btn btn-secondary"
        >
            Kembali ke Daftar Order
        </a>

    </div>

</div>

</body>
</html>
