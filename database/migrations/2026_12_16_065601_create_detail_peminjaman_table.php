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
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->string('id_detail', 10)->primary();
            $table->string('ID_EKSEMPLAR', 10);
            $table->string('ID_PEMINJAMAN', 10);
            $table->date('TGL_KEMBALI')->nullable();

            $table->index(['ID_EKSEMPLAR', 'ID_PEMINJAMAN'], 'ak_uq_peminjaman_eksemplar');
            $table->unique(['ID_PEMINJAMAN', 'ID_EKSEMPLAR'], 'uq_peminjaman_eksemplar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};
