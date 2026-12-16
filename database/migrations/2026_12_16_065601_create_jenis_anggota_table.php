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
        Schema::create('jenis_anggota', function (Blueprint $table) {
            $table->string('id_jenis', 10)->primary();
            $table->string('NAMA_JENIS', 20)->unique('uq_nama_jenis');
            $table->integer('BATAS_PINJAM');
            $table->integer('LAMA_PINJAM_HARI');
            $table->decimal('TARIF_DENDA_PER_HARI', 10);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_anggota');
    }
};
