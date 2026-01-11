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
        Schema::create('input_data_mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('Nama');
            $table->string('NPM')->unique();
            $table->string('Nomor_Telepon');
            $table->string('Program_Studi');
            $table->string('Mata_Kuliah');
            $table->string('Jam_Kuliah');
            $table->string('Saran/Komentar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('input_data_mahasiswas');
    }
};
