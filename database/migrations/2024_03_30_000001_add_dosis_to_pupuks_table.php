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
        Schema::table('pupuks', function (Blueprint $table) {
            $table->decimal('dosis', 8, 2)->nullable()->comment('Dosis standar dalam kg/ha');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pupuks', function (Blueprint $table) {
            $table->dropColumn('dosis');
        });
    }
};
