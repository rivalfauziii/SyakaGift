<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input kosong atau format email salah
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Kolom email wajib diisi.',
            'email.email' => 'Format penulisan email tidak valid.',
            'password.required' => 'Kolom password wajib diisi.',
        ]);

        // 2. Cek apakah email terdaftar di database
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email ini belum terdaftar di sistem kami.']);
        }

        // 3. Cek apakah kombinasi email dan password cocok
        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['password' => 'Kata sandi yang Anda masukkan salah.']);
        }

        // 4. Regenerasi sesi untuk keamanan
        $request->session()->regenerate();

        // 5. Cek role pengguna setelah login berhasil
        $authenticatedUser = auth()->user();

        // Ambil nama role dari relasi dan ubah jadi huruf kecil agar tidak sensitif kapital
        $roleName = strtolower(optional($authenticatedUser->role)->name);

        // Cek berdasarkan ID (1) atau nama role ('admin')
        if (optional($authenticatedUser->role)->id == 1 || $roleName === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Jika bukan admin (pelanggan), kembalikan ke halaman yang dituju sebelumnya
        return redirect()->intended(route('shop.index', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}