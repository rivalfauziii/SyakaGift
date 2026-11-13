<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        // Mengambil data user beserta jumlah pesanan mereka
        $pelanggans = User::withCount('pesenans')->with([
            'pesenans' => function ($q) {
                $q->latest();
            }
        ])->get();

        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    // Anda bisa menambahkan method lain di sini nanti, misal: show(), destroy(), dll.
}