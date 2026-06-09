<?php

namespace App\Http\Controllers;

use App\Models\Pupuk;
use App\Models\Fase;
use App\Models\Kriteria;
use App\Models\NilaiPupuk;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    /**
     * Tampilkan halaman ranking dengan perhitungan SAW
     */
    public function index(Request $request)
    {
        $fases = Fase::all();
        $pupuks = Pupuk::where('user_id', auth()->id())
            ->orderBy('nama_pupuk')
            ->get();

        $selectedFase = $request->get('fase_id');
        $selectedPupukIds = collect($request->input('pupuk_ids', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        if (!$selectedFase && $fases->isNotEmpty()) {
            $selectedFase = $fases->first()->id;
        }

        if (empty($selectedPupukIds)) {
            $selectedPupukIds = $pupuks->pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        $showRanking = $request->has('show_ranking');
        $hasil = [
            'hasil' => [],
            'kriterias' => collect([]),
            'minMaxValues' => [],
            'excludedPupuks' => [],
        ];

        if ($showRanking && $selectedFase) {
            $hasil = $this->hitungSAW($selectedFase, $selectedPupukIds);
        }

        return view('user.ranking.index', compact('fases', 'pupuks', 'selectedFase', 'selectedPupukIds', 'hasil', 'showRanking'));
    }

    /**
     * Hitung ranking menggunakan metode SAW
     */
    private function hitungSAW($faseId, array $selectedPupukIds)
    {
        // 1. Ambil kriteria berdasarkan fase
        // Urutkan berdasarkan ID (insertion order dari seeder) agar konsisten
        $kriterias = Kriteria::where('fase_id', $faseId)
            ->orderBy('id')
            ->get();

        if ($kriterias->isEmpty()) {
            return [
                'hasil' => [],
                'kriterias' => collect([]),
                'minMaxValues' => [],
                'excludedPupuks' => [],
            ];
        }

        // 2. Ambil pupuk milik user yang dipilih untuk dibandingkan
        $pupuks = Pupuk::where('user_id', auth()->id())
        ->whereIn('id', $selectedPupukIds)
        ->with(['nilaiPupuks' => function($query) use ($faseId) {
            $query->whereHas('kriteria', function($q) use ($faseId) {
                $q->where('fase_id', $faseId);
            });
        }])->get();

        if ($pupuks->isEmpty()) {
            return [
                'hasil' => [],
                'kriterias' => $kriterias,
                'minMaxValues' => [],
                'excludedPupuks' => [],
            ];
        }

        if ($pupuks->isEmpty()) {
            return [
                'hasil' => [],
                'kriterias' => $kriterias,
                'minMaxValues' => [],
                'excludedPupuks' => [],
            ];
        }

        // 3. Ambil nilai min dan max untuk setiap kriteria
        $minMaxValues = [];
        foreach ($kriterias as $kriteria) {
            // Nilai yang tidak ada dianggap 0 agar semua pupuk tetap bisa diranking.
            $nilai = $pupuks->map(function ($pupuk) use ($kriteria) {
                $nilaiPupuk = $pupuk->nilaiPupuks->firstWhere('kriteria_id', $kriteria->id);
                return $nilaiPupuk ? (float) $nilaiPupuk->nilai : 0.0;
            });

            $minMaxValues[$kriteria->id] = [
                'min' => $nilai->min(),
                'max' => $nilai->max(),
                'kriteria' => $kriteria,
            ];
        }

        // 4. Hitung normalisasi dan nilai preferensi untuk setiap pupuk
        $hasil = [];
        $maxNormalizedPerKriteria = [];
        foreach ($kriterias as $kriteria) {
            $maxNormalizedPerKriteria[$kriteria->id] = 0.0;
        }

        foreach ($pupuks as $pupuk) {
            $nilaiNormalisasi = [];
            $totalSkor = 0;

            foreach ($kriterias as $kriteria) {
                // Cari nilai pupuk untuk kriteria ini
                $nilaiPupuk = $pupuk->nilaiPupuks->firstWhere('kriteria_id', $kriteria->id);
                
                $nilai = $nilaiPupuk ? (float) $nilaiPupuk->nilai : 0.0;
                $max = $minMaxValues[$kriteria->id]['max'];
                $min = $minMaxValues[$kriteria->id]['min'];

                // Normalisasi berdasarkan tipe kriteria
                if ($kriteria->tipe === 'benefit') {
                    // Benefit: r_ij = x_ij / max(x_ij)
                    $normalized = $max > 0 ? $nilai / $max : 0;
                } else {
                    // Cost: r_ij = min(x_ij) / x_ij
                    $normalized = $nilai > 0 ? $min / $nilai : 0;
                }

                $normalized = round($normalized, 4);

                // Hitung nilai preferensi (normalisasi * bobot)
                $preferensi = round($normalized * $kriteria->bobot, 4);

                $nilaiNormalisasi[$kriteria->id] = [
                    'nilai_asli' => $nilai,
                    'normalized' => $normalized,
                    'bobot' => $kriteria->bobot,
                    'preferensi' => $preferensi,
                ];

                if ($normalized > $maxNormalizedPerKriteria[$kriteria->id]) {
                    $maxNormalizedPerKriteria[$kriteria->id] = $normalized;
                }

                $totalSkor += $preferensi;
            }

            $hasil[] = [
                'pupuk' => $pupuk,
                'nilai_normalisasi' => $nilaiNormalisasi,
                'total_skor' => round($totalSkor, 4),
            ];
        }

        // Tentukan kriteria unggulan untuk setiap pupuk berdasarkan nilai normalisasi tertinggi
        foreach ($hasil as &$item) {
            $unggulKriterias = [];
            foreach ($kriterias as $kriteria) {
                $normalized = $item['nilai_normalisasi'][$kriteria->id]['normalized'] ?? null;
                if ($normalized !== null && $normalized > 0 && $normalized === $maxNormalizedPerKriteria[$kriteria->id]) {
                    $unggulKriterias[] = $kriteria->nama_kriteria;
                }
            }
            $item['unggul_kriterias'] = $unggulKriterias;
        }

        // 5. Urutkan berdasarkan total skor (descending)
        usort($hasil, function($a, $b) {
            return $b['total_skor'] <=> $a['total_skor'];
        });

        // 6. Tambahkan ranking
        $rank = 1;
        foreach ($hasil as &$item) {
            $item['rank'] = $rank++;
        }

        return [
            'hasil' => $hasil,
            'kriterias' => $kriterias,
            'minMaxValues' => $minMaxValues,
            'excludedPupuks' => [],
        ];
    }

    /**
     * Download hasil ranking sebagai CSV
     */
    public function download(Request $request)
    {
        $selectedFase = $request->get('fase_id');
        $selectedPupukIds = collect($request->input('pupuk_ids', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        if (!$selectedFase) {
            return back()->with('error', 'Pilih fase terlebih dahulu');
        }

        if (empty($selectedPupukIds)) {
            $pupuks = Pupuk::where('user_id', auth()->id())->get();
            $selectedPupukIds = $pupuks->pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        $hasil = $this->hitungSAW($selectedFase, $selectedPupukIds);
        $fase = Fase::find($selectedFase);

        if (empty($hasil['hasil'])) {
            return back()->with('error', 'Tidak ada data untuk diunduh');
        }

        // Buat CSV
        $filename = 'ranking_pupuk_' . $fase->nama_fase . '_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename=' . $filename,
        ];

        $callback = function () use ($hasil, $fase) {
            $output = fopen('php://output', 'w');
            
            // UTF-8 BOM untuk Excel
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($output, ['HASIL RANKING PUPUK - METODE SAW']);
            fputcsv($output, ['Fase: ' . $fase->nama_fase]);
            fputcsv($output, ['Tanggal: ' . now()->format('d-m-Y H:i:s')]);
            fputcsv($output, []);

            // Tabel Ranking
            fputcsv($output, ['PERANKINGAN']);
            fputcsv($output, ['Ranking', 'Nama Pupuk', 'Merek', 'Total Skor']);
            
            foreach ($hasil['hasil'] as $item) {
                fputcsv($output, [
                    '#' . $item['rank'],
                    $item['pupuk']->nama_pupuk,
                    $item['pupuk']->merek ?? '-',
                    $item['total_skor'],
                ]);
            }
            
            fputcsv($output, []);
            fputcsv($output, []);

            // Detail Perhitungan
            fputcsv($output, ['DETAIL PERHITUNGAN SAW']);
            
            // Header tabel detail
            $headerDetail = ['Nama Pupuk'];
            foreach ($hasil['kriterias'] as $kriteria) {
                $headerDetail[] = $kriteria->nama_kriteria . ' - Nilai';
                $headerDetail[] = $kriteria->nama_kriteria . ' - Normalisasi';
                $headerDetail[] = $kriteria->nama_kriteria . ' - V (N×B)';
            }
            $headerDetail[] = 'Total Skor';
            
            fputcsv($output, $headerDetail);

            // Data detail
            foreach ($hasil['hasil'] as $item) {
                $rowDetail = [$item['pupuk']->nama_pupuk];
                
                foreach ($hasil['kriterias'] as $kriteria) {
                    if (isset($item['nilai_normalisasi'][$kriteria->id])) {
                        $rowDetail[] = $item['nilai_normalisasi'][$kriteria->id]['nilai_asli'];
                        $rowDetail[] = $item['nilai_normalisasi'][$kriteria->id]['normalized'];
                        $rowDetail[] = $item['nilai_normalisasi'][$kriteria->id]['preferensi'];
                    } else {
                        $rowDetail[] = '-';
                        $rowDetail[] = '-';
                        $rowDetail[] = '-';
                    }
                }
                
                $rowDetail[] = $item['total_skor'];
                fputcsv($output, $rowDetail);
            }

            fputcsv($output, []);
            fputcsv($output, []);

            // Keterangan
            fputcsv($output, ['KETERANGAN']);
            fputcsv($output, ['Nilai: Nilai asli dari kriteria']);
            fputcsv($output, ['Normalisasi (Benefit): Nilai / Max(Nilai)']);
            fputcsv($output, ['Normalisasi (Cost): Min(Nilai) / Nilai']);
            fputcsv($output, ['V: Nilai Preferensi = Normalisasi × Bobot']);
            fputcsv($output, ['Total Skor: Penjumlahan semua nilai preferensi']);

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }
}
