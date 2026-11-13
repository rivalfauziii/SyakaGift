<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesanan')->constrained('pesanans')->cascadeOnDelete();
            $table->string('id_invoice_xendit', 255)->unique();
            $table->string('url_pembayaran', 255);
            $table->string('metode_pembayaran', 50)->nullable();
            $table->enum('status_pembayaran', ['Pending', 'Paid', 'Expired'])->default('Pending');
            $table->dateTime('waktu_dibayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};