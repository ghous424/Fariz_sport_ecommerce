<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Proteksi Guest: Pengecekan awal, pastikan user sudah login
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        // 2. Validasi Status: Pertahankan logika pengecekan is_active
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Akun Anda telah dinonaktifkan.');
        }

        // 3. Isolasi 2 Aktor (Admin & Customer) berdasarkan kolom `role` pada tabel `pengguna`
        if (!$user->isAdmin()) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}
