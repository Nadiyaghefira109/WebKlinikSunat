<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MedisMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses modul medis.');
        }

        if (!Auth::user()->isMedis() && !Auth::user()->isAdmin()) {
            abort(403, 'Akses terbatas untuk Tenaga Medis (Dokter).');
        }

        return $next($request);
    }
}
