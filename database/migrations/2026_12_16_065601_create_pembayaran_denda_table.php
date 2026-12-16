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
        Schema::create('pembayaran_denda', function (Blueprint $table) {
            $table->string('id_bayar', 10)->primary();
            $table->string('ID_DENDA', 10)->index('ak_uq_bayar_denda');
            $table->string('ID_PETUGAS', 10)->index('fk_menerima');
            $table->date('TGL_BAYAR');
            $table->decimal('JUMLAH_BAYAR', 10);

            $table->unique(['ID_DENDA'], 'uq_bayar_denda');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_denda');
    }
};
