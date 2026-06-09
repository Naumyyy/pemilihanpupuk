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
        Schema::create('nilai_pupuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pupuk_id')->constrained('pupuks')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriterias')->onDelete('cascade');
            $table->decimal('nilai', 10, 2); // Nilai kandungan pupuk untuk kriteria tertentu
            $table->timestamps();
            
            // Pastikan kombinasi pupuk_id dan kriteria_id unik
            $table->unique(['pupuk_id', 'kriteria_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_pupuks');
    }
};
