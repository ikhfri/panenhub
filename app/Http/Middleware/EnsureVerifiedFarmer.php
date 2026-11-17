<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVerifiedFarmer
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $farmer = $request->user()?->farmerProfile;

        if (! $farmer || $farmer->verification_status !== 'verified') {
            return redirect()
                ->route('home')
                ->with('error', 'Akun petani kamu belum terverifikasi.');
        }

        return $next($request);
    }
}
