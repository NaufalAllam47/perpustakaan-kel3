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
        Schema::table('judul_pengarang', function (Blueprint $table) {
            $table->foreign(['ID_PENGARANG'], 'FK_MENULIS')->references(['id_pengarang'])->on('pengarang')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['ID_JUDUL'], 'FK_MENULIS2')->references(['id_judul'])->on('judul_buku')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('judul_pengarang', function (Blueprint $table) {
            $table->dropForeign('FK_MENULIS');
            $table->dropForeign('FK_MENULIS2');
        });
    }
};
