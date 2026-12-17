<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengeluaran | SIM Laundry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #334155;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        h1 {
            margin: 0 0 8px;
            color: #0f172a;
        }

        h2 {
            margin: 8px 0;
        }

        p {
            color: #64748b;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .summary {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }

        .summary strong {
            font-size: 26px;
            color: #1d4ed8;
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

        .primary {
            background: #2563eb;
            color: white;
        }

        .secondary {
            background: #64748b;
            color: white;
        }

        .warning {
            background: #f59e0b;
            color: white;
        }

        .danger {
            background: #ef4444;
            color: white;
        }

        .small {
            padding: 8px 12px;
            font-size: 12px;
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: end;
            margin-bottom: 24px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
        }

        input {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            font-size: 13px;
        }

        .money {
            font-weight: bold;
            color: #dc2626;
            white-space: nowrap;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        .alert {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            margin-top: 22px;
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .card {
                padding: 16px;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Pengeluaran Laundry</h1>
            <p>Catat dan kelola biaya operasional usaha.</p>
        </div>

        <a href="{{ route('expenses.create') }}" class="btn primary">
            + Tambah Pengeluaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="card summary">
        <p>Total Pengeluaran Sesuai Filter</p>

        <strong>
            Rp{{ number_format($totalExpenses, 0, ',', '.') }}
        </strong>
    </div>

    <div class="card">

        {{-- FILTER --}}
        <form
            action="{{ route('expenses.index') }}"
            method="GET"
            class="filters"
        >

            <div class="filter-group">
                <label for="search">Cari Pengeluaran</label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Contoh: Deterjen"
                    value="{{ $search }}"
                >
            </div>

            <div class="filter-group">
                <label for="start_date">Dari Tanggal</label>

                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $startDate }}"
                >
            </div>

            <div class="filter-group">
                <label for="end_date">Sampai Tanggal</label>

                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $endDate }}"
                >
            </div>

            <button type="submit" class="btn primary">
                Filter
            </button>

            <a href="{{ route('expenses.index') }}" class="btn secondary">
                Reset
            </a>
        </form>

        {{-- TABEL --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pengeluaran</th>
                        <th>Nominal</th>
                        <th>Dicatat Oleh</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>
                                {{ $expenses->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $expense->expense_date?->format('d/m/Y') }}
                            </td>

                            <td>
                                <strong>{{ $expense->title }}</strong>
                            </td>

                            <td class="money">
                                Rp{{ number_format($expense->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $expense->user?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $expense->description ?? '-' }}
                            </td>

                            <td>
                                <div class="actions">
                                    <a
                                        href="{{ route('expenses.edit', $expense) }}"
                                        class="btn warning small"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('expenses.destroy', $expense) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn danger small">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:35px;">
                                Belum ada data pengeluaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="pagination">
            <p>
                Total {{ $expenses->total() }} transaksi pengeluaran
                sesuai filter.
            </p>

            {{ $expenses->links() }}
        </div>
    </div>

    <a href="{{ route('orders.index') }}" class="btn secondary">
        Kembali ke Daftar Order
    </a>

</div>

</body>
</html>
