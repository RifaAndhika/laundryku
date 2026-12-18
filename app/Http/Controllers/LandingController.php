<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::orderBy('name')->get(['id', 'name', 'price']);

        // Cek status hanya diproses jika ada input ?phone=
        $tracking = $request->has('phone') ? $this->track($request) : null;

        return view('welcome', compact('services', 'tracking'));
    }

    private function track(Request $request): array
    {
        $result = ['error' => null, 'name' => null, 'orders' => collect()];

        $validator = Validator::make($request->only('phone'), [
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{9,20}$/'],
        ], [
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Nomor telepon tidak valid. Contoh: 081234567890.',
        ]);

        if ($validator->fails()) {
            $result['error'] = $validator->errors()->first('phone');
            return $result;
        }

        // Batasi percobaan: 10 kali per menit per IP
        $key = 'track:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 10)) {
            $result['error'] = 'Terlalu banyak percobaan. Coba lagi dalam '
                . RateLimiter::availableIn($key) . ' detik.';
            return $result;
        }

        RateLimiter::hit($key, 60);

        // Samakan format: 0812..., 62812..., +62 812... dianggap nomor yang sama
        $digits = preg_replace('/\D+/', '', $request->input('phone'));
        $candidates = [$digits];

        if (str_starts_with($digits, '62')) {
            $candidates[] = '0' . substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $candidates[] = '62' . substr($digits, 1);
        }

        $orders = Order::query()
            ->whereHas('customer', function ($query) use ($candidates) {
                $query->withTrashed()->whereIn(
                    DB::raw("regexp_replace(phone, '\\D', '', 'g')"),
                    $candidates
                );
            })
            ->with(['customer' => fn ($q) => $q->withTrashed()])
            ->withSum('payments as total_paid', 'amount')
            ->latest()
            ->limit(5)
            ->get();

        $result['orders'] = $orders;

        if ($orders->isNotEmpty()) {
            $result['name'] = Str::mask($orders->first()->customer?->name ?? 'Pelanggan', '*', 2);
        }

        return $result;
    }
}
