<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    // Menampilkan semua layanan
    public function index(Request $request)
    {
        $this->authorizeStaff();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = $validated['search'] ?? '';

        $services = Service::query()
            ->when($search, function ($query) use ($search) {
                $query->where(
                    'name',
                    'ilike',
                    "%{$search}%"
                );
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('services.index', compact(
            'services',
            'search'
        ));
    }

    // Form tambah layanan
    public function create()
    {
        $this->authorizeOwner();

        return view('services.form', [
            'service' => new Service(),
        ]);
    }

    // Simpan layanan baru
    public function store(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'price' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
        ]);

        Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Form edit layanan
    public function edit(Service $service)
    {
        $this->authorizeOwner();

        return view('services.form', compact('service'));
    }

    // Update layanan
    public function update(Request $request, Service $service)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'price' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
        ]);

        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui!');
    }

    // Nonaktifkan layanan
    public function destroy(Service $service)
    {
        $this->authorizeOwner();

        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil dinonaktifkan!');
    }

    private function authorizeStaff(): void
    {
        abort_unless(
            in_array(
                Auth::user()?->role,
                ['owner', 'kasir'],
                true
            ),
            403
        );
    }

    private function authorizeOwner(): void
    {
        abort_unless(
            Auth::user()?->role === 'owner',
            403
        );
    }
}
