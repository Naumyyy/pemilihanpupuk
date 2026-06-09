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
        $faseIds = DB::table('fases')->pluck('id');

        foreach ($faseIds as $faseId) {
            DB::table('kriterias')->updateOrInsert(
                [
                    'fase_id' => $faseId,
                    'nama_kriteria' => 'Mangan',
                ],
                [
                    'tipe' => 'benefit',
                    'bobot' => 0.05,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $manganIds = DB::table('kriterias')
            ->where('nama_kriteria', 'Mangan')
            ->pluck('id');

        if ($manganIds->isEmpty()) {
            return;
        }

        DB::table('nilai_pupuks')
            ->whereIn('kriteria_id', $manganIds)
            ->delete();

        DB::table('kriterias')
            ->whereIn('id', $manganIds)
            ->delete();
    }
};
