<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['id' => 1, 'nama_role' => 'Admin', 'slug' => 'admin'],
            ['id' => 2, 'nama_role' => 'Customer', 'slug' => 'customer'],
        ]);
    }
}