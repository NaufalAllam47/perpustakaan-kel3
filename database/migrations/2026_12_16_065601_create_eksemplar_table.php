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
        Schema::create('eksemplar', function (Blueprint $table) {
            $table->string('id_eksemplar', 10)->primary();
            $table->string('ID_JUDUL', 10)->index('fk_memiliki');
            $table->integer('NO_EKSEMPLAR');
            $table->string('LOKASI_RAK', 20)->nullable();
            $table->string('KONDISI', 50);
            $table->string('STATUS_EKSEMPLAR', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eksemplar');
    }
};
