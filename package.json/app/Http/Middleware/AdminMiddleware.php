<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle admin authentication check
     * Middleware ini akan memastikan bahwa hanya admin yang sudah login
     * yang bisa mengakses routes yang dilindungi
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login sebagai admin
        if (!Auth::guard('admin')->check()) {
            // Jika belum login, redirect ke halaman login admin
            return redirect()->route('admin.login')
                           ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Jika sudah login, lanjutkan ke request berikutnya
        return $next($request);
    }
}