<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Menambahkan kolom harga_total dan berat_kemasan untuk perhitungan harga per kg
     * Kolom 'nilai' akan tetap digunakan untuk nilai harga_per_kg
     */
    public function up(): void
    {
        Schema::table('nilai_pupuks', function (Blueprint $table) {
            // Tambah kolom untuk input harga total (dalam rupiah)
            $table->decimal('harga_total', 12, 2)->nullable()->after('nilai');
            
            // Tambah kolom untuk input berat kemasan (dalam kg)
            $table->decimal('berat_kemasan', 10, 2)->nullable()->after('harga_total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilai_pupuks', function (Blueprint $table) {
            $table->dropColumn(['harga_total', 'berat_kemasan']);
        });
    }
};
