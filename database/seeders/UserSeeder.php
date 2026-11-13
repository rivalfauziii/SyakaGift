<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 1 akun khusus Admin
        User::create([
            'id_role' => 1, // Merujuk ke id 1 di tabel roles (Admin)
            'nama' => 'Administrator Syaka',
            'email' => 'admin@syaka.gift',
            'no_telepon' => '089682230509',
            'password' => Hash::make('admin123'), // Password untuk login
        ]);
    }
}