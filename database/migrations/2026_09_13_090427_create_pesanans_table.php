<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pesanan', 50)->unique();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('id_alamat')->constrained('alamats')->cascadeOnDelete();
            $table->date('tanggal_pengiriman');
            $table->enum('waktu_pengiriman', ['10.00', '14.00']);
            $table->decimal('subtotal_produk', 10, 2);
            $table->decimal('ongkos_kirim', 10, 2);
            $table->decimal('total_harga_akhir', 10, 2);
            $table->string('status_pesanan', 50);
            $table->string('nama_kurir', 100)->nullable();
            $table->string('no_telepon_kurir', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};