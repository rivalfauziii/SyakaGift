<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE pembayarans MODIFY status_pembayaran ENUM('Pending','Paid','Expired','Cancelled') NOT NULL DEFAULT 'Pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pembayarans MODIFY status_pembayaran ENUM('Pending','Paid','Expired') NOT NULL DEFAULT 'Pending'");
    }
};