<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(\Illuminate\Http\Request $request)
    {
        // 1. Validasi input dari form (input dari form tetap bernama 'name')
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $user = $request->user();

        // 2. Update data ke model User (PERBAIKAN DI SINI)
        $user->nama = $request->name; // Gunakan ->nama sesuai kolom di database
        $user->email = $request->email;
        $user->no_telepon = $request->no_telepon;

        // 3. Sistem bawaan Breeze (verifikasi ulang jika email diubah)
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // 4. Simpan ke database
        $user->save();

        return redirect()->route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
