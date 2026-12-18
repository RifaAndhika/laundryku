<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        // Pertahankan response JSON
        if ($request->wantsJson()) {
            return new JsonResponse([
                'two_factor' => false
            ], 200);
        }

        // Ambil pengguna yang berhasil login
        $user = $request->user();

        // Redirect berdasarkan role
        if ($user?->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

        if ($user?->role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        // Role selain owner dan kasir
        abort(403, 'Role pengguna tidak dikenali.');
    }
}
