<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class BackupController extends Controller
{
    // Daftar dataset yang bisa diekspor
    private const DATASETS = [
        'customers' => ['label' => 'Pelanggan', 'desc' => 'Semua pelanggan, termasuk yang dinonaktifkan', 'filter' => false],
        'services' => ['label' => 'Layanan & Harga', 'desc' => 'Semua layanan, termasuk yang dinonaktifkan', 'filter' => false],
        'orders' => ['label' => 'Order', 'desc' => 'Transaksi laundry beserta total dibayar', 'filter' => true],
        'order-details' => ['label' => 'Rincian Order', 'desc' => 'Layanan dan jumlah tiap order', 'filter' => true],
        'payments' => ['label' => 'Pembayaran', 'desc' => 'Riwayat pembayaran', 'filter' => true],
        'expenses' => ['label' => 'Pengeluaran', 'desc' => 'Catatan biaya operasional', 'filter' => true],
    ];

    private function authorizeOwner(): void
    {
        abort_unless(Auth::user()?->role === 'owner', 403);
    }

    // Halaman Backup & Ekspor
    public function index()
    {
        $this->authorizeOwner();

        return view('backup.index', ['datasets' => self::DATASETS]);
    }

    // Unduh satu dataset sebagai CSV
    public function export(Request $request, string $dataset)
    {
        $this->authorizeOwner();

        abort_unless(array_key_exists($dataset, self::DATASETS), 404);

        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $start = $validated['start_date'] ?? null;
        $end = $validated['end_date'] ?? null;

        $filename = sprintf('laundryku-%s-%s.csv', $dataset, now()->format('Ymd-His'));

        return response()->streamDownload(function () use ($dataset, $start, $end) {
            $out = fopen('php://output', 'w');
            $this->writeCsv($out, $dataset, $start, $end);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Unduh semua dataset dalam satu ZIP (arsip)
   public function exportAll()
{
    $this->authorizeOwner();

    abort_unless(
        class_exists(\ZipArchive::class),
        500,
        'Ekstensi PHP ZIP belum aktif.'
    );

    $path = tempnam(
        sys_get_temp_dir(),
        'laundryku-backup-'
    );

    if ($path === false) {
        abort(500, 'Gagal membuat file sementara.');
    }

    $zip = new \ZipArchive();

    try {
        $result = $zip->open(
            $path,
            \ZipArchive::OVERWRITE
        );

        if ($result !== true) {
            throw new \RuntimeException(
                'Gagal membuka ZIP. Kode: ' . $result
            );
        }

        foreach (array_keys(self::DATASETS) as $dataset) {

            $buffer = fopen('php://temp', 'w+');

            if ($buffer === false) {
                throw new \RuntimeException(
                    'Gagal membuat buffer CSV.'
                );
            }

            try {
                $this->writeCsv(
                    $buffer,
                    $dataset,
                    null,
                    null
                );

                rewind($buffer);

                $contents = stream_get_contents($buffer);

                if ($contents === false) {
                    throw new \RuntimeException(
                        'Gagal membaca CSV: ' . $dataset
                    );
                }

                if (!$zip->addFromString(
                    $dataset . '.csv',
                    $contents
                )) {
                    throw new \RuntimeException(
                        'Gagal menambahkan CSV: ' . $dataset
                    );
                }

            } finally {
                fclose($buffer);
            }
        }

        if (!$zip->close()) {
            throw new \RuntimeException(
                'Gagal menyimpan file ZIP.'
            );
        }

        return response()
            ->download(
                $path,
                'laundryku-backup-' .
                now()->format('Ymd-His') .
                '.zip'
            )
            ->deleteFileAfterSend(true);

    } catch (\Throwable $e) {

        if (file_exists($path)) {
            @unlink($path);
        }

        report($e);

        throw $e;
    }
}

    /*
    |--------------------------------------------------------------------------
    | Penulis CSV
    |--------------------------------------------------------------------------
    */

    private function writeCsv($handle, string $dataset, ?string $start, ?string $end): void
    {
        // BOM agar Excel membaca UTF-8 dengan benar
        fwrite($handle, "\xEF\xBB\xBF");

        [$headers, $rows] = match ($dataset) {
            'customers' => $this->customers(),
            'services' => $this->services(),
            'orders' => $this->orders($start, $end),
            'order-details' => $this->orderDetails($start, $end),
            'payments' => $this->payments($start, $end),
            'expenses' => $this->expenses($start, $end),
        };

        // Pemisah titik koma: sesuai pengaturan Excel versi Indonesia
        fputcsv($handle, $headers, ';');

        foreach ($rows as $row) {
            fputcsv($handle, array_map([$this, 'safe'], $row), ';');
        }
    }

    // Cegah formula injection di Excel (=, +, -, @ di awal teks)
    private function safe(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }

    private function customers(): array
    {
        $rows = Customer::withTrashed()->orderBy('id')->lazyById(500)
            ->map(fn ($c) => [
                $c->id, $c->name, $c->phone, $c->address,
                $c->deleted_at ? 'Nonaktif' : 'Aktif',
                $c->created_at?->format('Y-m-d H:i:s'),
            ]);

        return [['ID', 'Nama', 'Telepon', 'Alamat', 'Status', 'Dibuat'], $rows];
    }

    private function services(): array
    {
        $rows = Service::withTrashed()->orderBy('id')->lazyById(500)
            ->map(fn ($s) => [
                $s->id, $s->name, $s->price,
                $s->deleted_at ? 'Nonaktif' : 'Aktif',
                $s->created_at?->format('Y-m-d H:i:s'),
            ]);

        return [['ID', 'Layanan', 'Harga', 'Status', 'Dibuat'], $rows];
    }

    private function orders(?string $start, ?string $end): array
    {
        $rows = Order::query()
            ->with(['customer' => fn ($q) => $q->withTrashed(), 'user'])
            ->withSum('payments as total_paid', 'amount')
            ->when($start, fn ($q) => $q->whereDate('order_date', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('order_date', '<=', $end))
            ->orderBy('id')
            ->lazyById(500)
            ->map(function ($o) {
                $paid = (int) ($o->total_paid ?? 0);

                return [
                    $o->code,
                    $o->order_date,
                    $o->customer?->name,
                    $o->customer?->phone,
                    $o->user?->name,
                    $o->status,
                    (int) $o->total_price,
                    $paid,
                    max(0, (int) $o->total_price - $paid),
                    $o->pickup_date,
                    $o->notes,
                ];
            });

        return [
            ['Kode', 'Tanggal Order', 'Pelanggan', 'Telepon', 'Kasir', 'Status',
             'Total', 'Dibayar', 'Sisa', 'Tanggal Ambil', 'Catatan'],
            $rows,
        ];
    }

    private function orderDetails(?string $start, ?string $end): array
    {
        $rows = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->join('services', 'services.id', '=', 'order_details.service_id')
            ->when($start, fn ($q) => $q->whereDate('orders.order_date', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('orders.order_date', '<=', $end))
            ->orderBy('orders.id')
            ->orderBy('order_details.id')
            ->select('orders.code', 'services.name as service', 'order_details.quantity')
            ->cursor()
            ->map(fn ($d) => [$d->code, $d->service, $d->quantity]);

        return [['Kode Order', 'Layanan', 'Jumlah'], $rows];
    }

    private function payments(?string $start, ?string $end): array
    {
        $rows = Payment::query()
            ->with(['order.customer' => fn ($q) => $q->withTrashed()])
            ->when($start, fn ($q) => $q->whereDate('paid_at', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('paid_at', '<=', $end))
            ->orderBy('id')
            ->lazyById(500)
            ->map(fn ($p) => [
                $p->id,
                $p->paid_at,
                $p->order?->code,
                $p->order?->customer?->name,
                $p->payment_method,
                (int) $p->amount,
                $p->notes,
            ]);

        return [['ID', 'Tanggal Bayar', 'Kode Order', 'Pelanggan', 'Metode', 'Jumlah', 'Catatan'], $rows];
    }

    private function expenses(?string $start, ?string $end): array
    {
        $rows = Expense::query()
            ->with('user')
            ->when($start, fn ($q) => $q->whereDate('expense_date', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('expense_date', '<=', $end))
            ->orderBy('id')
            ->lazyById(500)
            ->map(fn ($e) => [
                $e->id,
                $e->expense_date,
                $e->title,
                (int) $e->amount,
                $e->description,
                $e->user?->name,
            ]);

        return [['ID', 'Tanggal', 'Judul', 'Jumlah', 'Keterangan', 'Petugas'], $rows];
    }
}
