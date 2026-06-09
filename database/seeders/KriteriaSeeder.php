<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fase;
use App\Models\Kriteria;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commonCriteria = [
            ['nama_kriteria' => 'N (Nitrogen)', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'P (Fosfor)', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'K (Kalium)', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Calsium', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Magnesium', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Sulfur', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Zeng', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Mangan', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Molibdenum', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Boron', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Besi', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Harga per Kg (Cost)', 'tipe' => 'cost'],
        ];

        $phaseWeights = [
            'Vegetatif' => [0.2381, 0.1429, 0.1429, 0.0476, 0.0476, 0.0476, 0.0476, 0.0476, 0.0476, 0.0476, 0.0476, 0.0952],
            'Vegetatif Lanjutan' => [0.20, 0.15, 0.15, 0.05, 0.05, 0.05, 0.05, 0.05, 0.05, 0.05, 0.05, 0.10],
            'Generatif' => [0.1304, 0.2174, 0.2174, 0.0435, 0.0435, 0.0435, 0.0435, 0.0435, 0.0435, 0.0435, 0.0435, 0.0870],
        ];

        foreach ($phaseWeights as $phaseName => $weights) {
            $fase = Fase::where('nama_fase', $phaseName)->first();

            if (!$fase) {
                continue;
            }

            foreach ($commonCriteria as $index => $criteriaTemplate) {
                Kriteria::updateOrCreate([
                    'fase_id' => $fase->id,
                    'nama_kriteria' => $criteriaTemplate['nama_kriteria'],
                ], [
                    'tipe' => $criteriaTemplate['tipe'],
                    'bobot' => $weights[$index],
                ]);
            }
        }

        echo "✅ Kriteria seeding completed!\n";
    }
}
