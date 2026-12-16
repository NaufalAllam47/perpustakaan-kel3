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
        Schema::table('detail_peminjaman', function (Blueprint $table) {
            $table->foreign(['ID_EKSEMPLAR'], 'FK_BERISI')->references(['id_eksemplar'])->on('eksemplar')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['ID_PEMINJAMAN'], 'FK_BERISI2')->references(['id_peminjaman'])->on('peminjaman')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_peminjaman', function (Blueprint $table) {
            $table->dropForeign('FK_BERISI');
            $table->dropForeign('FK_BERISI2');
        });
    }
};
