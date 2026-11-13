<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk_gambars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_produk')->constrained('produks')->cascadeOnDelete();
            $table->string('nama_file_gambar', 255);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_gambars');
    }
};