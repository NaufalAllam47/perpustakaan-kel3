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
        Schema::table('judul_buku', function (Blueprint $table) {
            $table->foreign(['ID_KATEGORI'], 'FK_DIKELOMPOKKAN')->references(['id_kategori'])->on('kategori')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['ID_PENERBIT'], 'FK_MENERBITKAN')->references(['id_penerbit'])->on('penerbit')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('judul_buku', function (Blueprint $table) {
            $table->dropForeign('FK_DIKELOMPOKKAN');
            $table->dropForeign('FK_MENERBITKAN');
        });
    }
};
