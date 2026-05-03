<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
// BARIS WAJIB: Memanggil Facade Auth agar bisa digunakan di bawah
use Illuminate\Support\Facades\Auth;

class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
{
    // 1. Cek dulu apakah user sudah login atau belum
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    // 2. Cek apakah role user yang login ada di dalam daftar $roles (bisa banyak role)
    if (in_array(Auth::user()->role, $roles)) {
        return $next($request);
    }

    // 3. Kalau role tidak cocok, JANGAN di-redirect, tapi di-ABORT
    // Ini kuncinya biar file 403.blade.php (Meme lo) kebuka
    abort(403);
}
}