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
        Schema::create('reservasi', function (Blueprint $table) {
            $table->comment('Table \'db_perpustakaan_kel3.reservasi\' doesn\'t exist in engine');
            $table->string('id_reservasi', 10);
            $table->string('ID_ANGGOTA', 10);
            $table->string('ID_JUDUL', 10);
            $table->date('TGL_RESERVASI');
            $table->date('TGL_KADALUARSA')->nullable();
            $table->string('STATUS_RESERVASI', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
