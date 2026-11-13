<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('login');
        }

        // 2. Ambil 'slug' dari relasi role milik user yang sedang login (admin/customer)
        $userRole = Auth::user()->role->slug;

        // 3. Jika role tidak sesuai dengan yang diizinkan di route, tolak aksesnya
        if ($userRole !== $role) {
            abort(403, 'Akses Ditolak. Halaman ini khusus ' . ucfirst($role) . '.');
        }

        return $next($request);
    }
}