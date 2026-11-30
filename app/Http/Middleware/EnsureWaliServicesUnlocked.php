<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWaliServicesUnlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->hasPendingSantriVerification()) {
            return redirect()
                ->route('parent.dashboard')
                ->with('error', 'Layanan E-Wallet, SPP, Koperasi, dan Donasi aktif setelah pendaftaran santri Anda disetujui admin.');
        }

        return $next($request);
    }
}
