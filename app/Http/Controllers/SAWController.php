<?php

namespace App\Http\Controllers;

use App\Models\Pupuk;
use App\Http\Requests\CalculateSAWRequest;
use Illuminate\Http\Request;

class SAWController extends Controller
{
    /**
     * Show form untuk input jumlah pupuk
     */
    public function form()
    {
        $pupuks = Pupuk::where('user_id', auth()->id())->get();
        return view('saw.form', compact('pupuks'));
    }

    /**
     * Calculate SAW dan tampilkan hasil
     */
    public function calculate(CalculateSAWRequest $request)
    {
        // Get pupuk data
        $pupuk = Pupuk::findOrFail($request->pupuk_id);
        $jumlah_input = $request->jumlah_input;
        $dosis_standar = $pupuk->dosis;

        // Validasi dosis standar ada
        if (!$dosis_standar) {
            return back()->withError('Dosis standar pupuk belum diatur');
        }

        // Calculate nilai dosis (cost criterion)
        $nilai_dosis = $dosis_standar / $jumlah_input;

        // Determine status
        $status = $this->determineStatus($jumlah_input, $dosis_standar);

        // Prepare result data
        $result = [
            'nama_pupuk' => $pupuk->nama_pupuk,
            'jumlah_input' => $jumlah_input,
            'dosis_standar' => $dosis_standar,
            'nilai_dosis' => round($nilai_dosis, 4),
            'status' => $status,
        ];

        return view('saw.result', compact('result'));
    }

    /**
     * Determine status berdasarkan jumlah input dibanding dosis standar
     *
     * @param float $jumlah_input - Jumlah input user
     * @param float $dosis_standar - Dosis standar dari database
     * @return string
     */
    private function determineStatus($jumlah_input, $dosis_standar)
    {
        $lower_bound = $dosis_standar * 0.80; // 80% dari dosis standar
        $upper_bound = $dosis_standar; // 100% dari dosis standar

        if ($jumlah_input < $lower_bound) {
            return 'Kurang';
        } elseif ($jumlah_input <= $upper_bound) {
            return 'Cukup';
        } else {
            return 'Berlebih';
        }
    }

    /**
     * Show calculation history (optional)
     */
    public function history()
    {
        // Implementasi jika ingin menyimpan history perhitungan
        return view('saw.history');
    }
}
