<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login?
        if (Auth::check()) {
            $user = Auth::user();

            // 2. LOGIKA UNTUK PEGAWAI
            // Jika role Pegawai mencoba mengakses halaman apapun di '/admin' (termasuk login admin)
            if ($user->role === 'pegawai') {
                if ($request->is('admin') || $request->is('admin/*')) {
                    return redirect('/pegawai');
                }
            }

            // 3. LOGIKA UNTUK KEUANGAN (ADMIN)
            // Jika role Keuangan mencoba mengakses halaman apapun di '/pegawai'
            elseif ($user->role === 'keuangan') {
                if ($request->is('pegawai') || $request->is('pegawai/*')) {
                    return redirect('/admin');
                }
            }
        }

        return $next($request);
    }
}