<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pupuk;
use App\Http\Requests\CalculateSAWRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SAWAPIController extends Controller
{
    /**
     * Get list pupuk dengan dosis (untuk dropdown di client)
     *
     * @return JsonResponse
     */
    public function getPupukList(): JsonResponse
    {
        $pupuks = Pupuk::where('user_id', auth()->id())
            ->select('id', 'nama_pupuk', 'dosis', 'merek')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pupuk berhasil diambil',
            'data' => $pupuks,
        ]);
    }

    /**
     * Calculate SAW via API (returns JSON)
     *
     * @param CalculateSAWRequest $request
     * @return JsonResponse
     */
    public function calculateAPI(CalculateSAWRequest $request): JsonResponse
    {
        try {
            // Get pupuk data
            $pupuk = Pupuk::where('id', $request->pupuk_id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

            $jumlah_input = $request->jumlah_input;
            $dosis_standar = $pupuk->dosis;

            // Validasi dosis standar ada
            if (!$dosis_standar) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dosis standar pupuk belum diatur',
                    'error_code' => 'DOSIS_NOT_SET',
                ], 422);
            }

            // Calculate nilai dosis
            $nilai_dosis = $dosis_standar / $jumlah_input;

            // Determine status
            $status = $this->determineStatus($jumlah_input, $dosis_standar);

            // Get recommendation
            $recommendation = $this->getRecommendation($status, $jumlah_input, $dosis_standar);

            // Prepare result data
            $result = [
                'id' => (string) $pupuk->id,
                'nama_pupuk' => $pupuk->nama_pupuk,
                'merek' => $pupuk->merek,
                'jumlah_input' => (float) $jumlah_input,
                'dosis_standar' => (float) $dosis_standar,
                'dosis_unit' => 'kg/ha',
                'nilai_dosis' => round($nilai_dosis, 4),
                'status' => $status,
                'recommendation' => $recommendation,
                'calculated_at' => now()->toIso8601String(),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Perhitungan SAW berhasil',
                'data' => $result,
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pupuk tidak ditemukan',
                'error_code' => 'PUPUK_NOT_FOUND',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get calculation result detail (untuk history view)
     *
     * @param int $calculationId
     * @return JsonResponse
     */
    public function getCalculationDetail($calculationId): JsonResponse
    {
        // Implementasi jika ada table saw_calculations untuk history
        return response()->json([
            'success' => false,
            'message' => 'Fitur history belum tersedia',
        ], 501);
    }

    /**
     * Determine status berdasarkan jumlah input dibanding dosis standar
     *
     * @param float $jumlah_input
     * @param float $dosis_standar
     * @return string
     */
    private function determineStatus($jumlah_input, $dosis_standar): string
    {
        $lower_bound = $dosis_standar * 0.80;
        $upper_bound = $dosis_standar;

        if ($jumlah_input < $lower_bound) {
            return 'Kurang';
        } elseif ($jumlah_input <= $upper_bound) {
            return 'Cukup';
        } else {
            return 'Berlebih';
        }
    }

    /**
     * Get recommendation text based on status
     *
     * @param string $status
     * @param float $jumlah_input
     * @param float $dosis_standar
     * @return string
     */
    private function getRecommendation($status, $jumlah_input, $dosis_standar): string
    {
        switch ($status) {
            case 'Kurang':
                $percentage = round(($jumlah_input / $dosis_standar) * 100, 2);
                return "Jumlah pupuk hanya {$percentage}% dari dosis standar. Tambahkan " . 
                       number_format($dosis_standar - $jumlah_input, 2) . " kg lagi untuk mencapai dosis optimal.";

            case 'Cukup':
                $percentage = round(($jumlah_input / $dosis_standar) * 100, 2);
                return "Jumlah pupuk {$percentage}% dari dosis standar. Dosis ini sudah optimal untuk penggunaan.";

            case 'Berlebih':
                $excess = $jumlah_input - $dosis_standar;
                $percentage = round(($excess / $dosis_standar) * 100, 2);
                return "Jumlah pupuk melebihi standar sebesar {$percentage}%. Kurangi sebanyak " .
                       number_format($excess, 2) . " kg untuk hasil optimal.";

            default:
                return "Status tidak dikenali";
        }
    }
}
