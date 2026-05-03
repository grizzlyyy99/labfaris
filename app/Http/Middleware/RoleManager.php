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
    public function handle(Request $request, Closure $next, $role): Response 
    {
        // 1. Cek dulu apakah user sudah login atau belum
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Cek apakah role user yang sedang login sesuai dengan role yang diminta rute
        if (Auth::user()->role == $role) {
            return $next($request);
        }

        // 3. Kalau role tidak cocok (user nakal), lempar balik ke dashboard
        return redirect('dashboard')->with('error', 'Lo nggak punya akses ke sini, Bre!');
    }
}