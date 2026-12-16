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
        Schema::create('judul_buku', function (Blueprint $table) {
            $table->string('id_judul', 10)->primary();
            $table->string('ID_PENERBIT', 10)->index('fk_menerbitkan');
            $table->string('ID_KATEGORI', 10)->index('fk_dikelompokkan');
            $table->string('ISBN', 20)->unique('uq_isbn');
            $table->string('JUDUL', 200);
            $table->integer('TAHUN_TERBIT')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('judul_buku');
    }
};
