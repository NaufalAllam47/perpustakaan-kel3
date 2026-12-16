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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->string('id_peminjaman', 10)->primary();
            $table->string('ID_ANGGOTA', 10)->index('fk_meminjam');
            $table->string('ID_PETUGAS', 10)->index('fk_mencatat');
            $table->date('TGL_PINJAM');
            $table->date('TGL_BATAS_KEMBALI');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
