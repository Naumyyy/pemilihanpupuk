<?php

namespace App\Http\Controllers;

use App\Models\Fase;
use Illuminate\Http\Request;

class FaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fases = Fase::withCount('kriterias')->get();
        return view('admin.fase.index', compact('fases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.fase.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_fase' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Fase::create($validated);

        return redirect()->route('fase.index')->with('success', 'Fase berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Fase $fase)
    {
        $fase->load('kriterias');
        return view('admin.fase.show', compact('fase'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fase $fase)
    {
        return view('admin.fase.edit', compact('fase'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fase $fase)
    {
        $validated = $request->validate([
            'nama_fase' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $fase->update($validated);

        return redirect()->route('fase.index')->with('success', 'Fase berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fase $fase)
    {
        $fase->delete();
        return redirect()->route('fase.index')->with('success', 'Fase berhasil dihapus');
    }
}
