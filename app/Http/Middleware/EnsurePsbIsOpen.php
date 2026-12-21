<?php

namespace App\Http\Middleware;

use App\Models\PsbSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePsbIsOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isAdmin()) {
            return $next($request);
        }

        if (! PsbSetting::current()->is_open) {
            if ($request->routeIs('psb.store')) {
                return redirect()
                    ->route('psb.index')
                    ->withErrors(['psb' => 'Pendaftaran santri baru saat ini sedang ditutup.']);
            }

            return back()->withErrors([
                'psb' => 'Pendaftaran santri baru saat ini sedang ditutup.',
            ]);
        }

        return $next($request);
    }
}
