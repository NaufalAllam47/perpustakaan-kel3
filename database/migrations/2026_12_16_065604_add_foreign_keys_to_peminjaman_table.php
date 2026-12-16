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
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->foreign(['ID_ANGGOTA'], 'FK_MEMINJAM')->references(['id_anggota'])->on('anggota')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['ID_PETUGAS'], 'FK_MENCATAT')->references(['id_petugas'])->on('petugas')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropForeign('FK_MEMINJAM');
            $table->dropForeign('FK_MENCATAT');
        });
    }
};
