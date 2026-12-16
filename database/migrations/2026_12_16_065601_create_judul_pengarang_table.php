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
        Schema::create('judul_pengarang', function (Blueprint $table) {
            $table->string('ID_PENGARANG', 10);
            $table->string('ID_JUDUL', 10)->index('fk_menulis2');
            $table->smallInteger('URUTAN_PENGARANG');

            $table->primary(['ID_PENGARANG', 'ID_JUDUL']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('judul_pengarang');
    }
};
