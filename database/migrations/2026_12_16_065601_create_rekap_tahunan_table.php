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
        Schema::create('rekap_tahunan', function (Blueprint $table) {
            $table->integer('tahun')->primary();
            $table->integer('jumlah_peminjaman');
            $table->integer('jumlah_buku_dipinjam');
            $table->integer('jumlah_denda');
            $table->decimal('total_denda', 12);
            $table->decimal('denda_belum_lunas', 12);
            $table->dateTime('dibuat_pada')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_tahunan');
    }
};
