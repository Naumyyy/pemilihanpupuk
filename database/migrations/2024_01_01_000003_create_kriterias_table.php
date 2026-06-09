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
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fase_id')->constrained('fases')->onDelete('cascade');
            $table->string('nama_kriteria'); // N, P, K, Harga, Dosis, dll
            $table->enum('tipe', ['benefit', 'cost'])->default('benefit'); // benefit atau cost
            $table->decimal('bobot', 5, 2); // Bobot kriteria (0.00 - 1.00)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriterias');
    }
};
