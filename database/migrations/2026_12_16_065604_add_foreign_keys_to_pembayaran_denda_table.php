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
        Schema::table('pembayaran_denda', function (Blueprint $table) {
            $table->foreign(['ID_DENDA'], 'FK_DIBAYAR')->references(['id_denda'])->on('denda')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['ID_PETUGAS'], 'FK_MENERIMA')->references(['id_petugas'])->on('petugas')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran_denda', function (Blueprint $table) {
            $table->dropForeign('FK_DIBAYAR');
            $table->dropForeign('FK_MENERIMA');
        });
    }
};
