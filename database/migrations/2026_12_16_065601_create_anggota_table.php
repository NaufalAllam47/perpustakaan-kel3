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
        Schema::create('anggota', function (Blueprint $table) {
            $table->string('id_anggota', 10)->primary();
            $table->string('ID_JENIS', 10)->index('fk_menjadi');
            $table->string('NO_INDUK', 20)->unique('uq_no_induk');
            $table->string('NAMA_ANGGOTA', 100);
            $table->string('ALAMAT', 150)->nullable();
            $table->string('EMAIL', 100)->nullable();
            $table->date('TGL_DAFTAR');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
