<?php

namespace App\Http\Controllers;

use App\Models\Fase;
use App\Models\Kriteria;
use App\Models\Pupuk;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Tampilkan dashboard admin
     */
    public function dashboard()
    {
        $totalFase = Fase::count();
        $totalKriteria = Kriteria::count();
        $totalPupuk = Pupuk::count();

        return view('admin.dashboard', compact('totalFase', 'totalKriteria', 'totalPupuk'));
    }
}
