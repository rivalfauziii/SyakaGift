<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->text('pesan_kartu')->nullable()->after('status_pesanan');
            $table->string('nama_pengirim')->nullable()->after('pesan_kartu');
        });
    }

    public function down()
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['pesan_kartu', 'nama_pengirim']);
        });
    }
};