<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->integer('id_log', true);
            $table->string('nama_tabel', 50);
            $table->string('jenis_aktivitas', 10);
            $table->string('id_data', 30)->nullable();
            $table->dateTime('waktu')->useCurrent();
            $table->string('user_pelaku', 100);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
