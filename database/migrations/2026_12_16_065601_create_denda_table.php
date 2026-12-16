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
        Schema::create('denda', function (Blueprint $table) {
            $table->string('id_denda', 10)->primary();
            $table->string('ID_DETAIL', 10)->index('ak_uq_denda_detail');
            $table->integer('JUMLAH_HARI_TERLAMBAT');
            $table->decimal('TOTAL_DENDA', 10);
            $table->string('STATUS_BAYAR', 30);

            $table->unique(['ID_DETAIL'], 'uq_denda_detail');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};
