<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $dosisIds = DB::table('kriterias')
            ->where('nama_kriteria', 'like', '%Dosis%')
            ->pluck('id');

        if ($dosisIds->isEmpty()) {
            return;
        }

        DB::table('nilai_pupuks')
            ->whereIn('kriteria_id', $dosisIds)
            ->delete();

        DB::table('kriterias')
            ->whereIn('id', $dosisIds)
            ->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak di-restore karena data historis kriteria Dosis sudah dihapus permanen.
    }
};
