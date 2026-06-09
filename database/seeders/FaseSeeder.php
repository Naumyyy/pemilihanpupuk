<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fase;

class FaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fases = [
            [
                'nama_fase' => 'Vegetatif',
                'deskripsi' => 'Fase pertumbuhan daun dan batang tanaman kedelai. Fokus pada pembentukan struktur vegetatif.',
            ],
            [
                'nama_fase' => 'Vegetatif Lanjutan',
                'deskripsi' => 'Fase lanjutan pertumbuhan vegetatif dengan pembentukan cabang dan daun maksimal.',
            ],
            [
                'nama_fase' => 'Generatif',
                'deskripsi' => 'Fase pembungaan dan pembentukan polong. Fokus pada produksi bunga dan biji.',
            ],
        ];

        foreach ($fases as $fase) {
            Fase::create($fase);
        }

        echo "✅ Fase seeding completed!\n";
    }
}
