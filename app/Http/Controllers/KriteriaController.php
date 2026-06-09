<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Fase;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $fases = Fase::all();
        $selectedFase = $request->get('fase_id');

        $kriterias = Kriteria::with('fase')
            ->when($selectedFase, function($query) use ($selectedFase) {
                return $query->where('fase_id', $selectedFase);
            })
            ->get();

        return view('admin.kriteria.index', compact('kriterias', 'fases', 'selectedFase'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fases = Fase::all();
        return view('admin.kriteria.create', compact('fases'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fase_id' => 'required|exists:fases,id',
            'nama_kriteria' => 'required|string|max:255',
            'tipe' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1',
        ]);

        Kriteria::create($validated);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kriteria $kriterium)
    {
        $kriterium->load('fase');
        return view('admin.kriteria.show', compact('kriterium'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kriteria $kriterium)
    {
        $fases = Fase::all();


        return view('admin.kriteria.edit', compact('kriterium', 'fases'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kriteria $kriterium)
    {
        $validated = $request->validate([
            'fase_id' => 'required|exists:fases,id',
            'nama_kriteria' => 'required|string|max:255',
            'tipe' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1',
        ]);

        $kriterium->update($validated);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kriteria $kriterium)
    {
        $kriterium->delete();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus');
    }
}
