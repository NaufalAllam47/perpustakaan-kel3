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
        Schema::table('denda', function (Blueprint $table) {
            $table->foreign(['ID_DETAIL'], 'FK_DIKENAI')->references(['id_detail'])->on('detail_peminjaman')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            $table->dropForeign('FK_DIKENAI');
        });
    }
};
