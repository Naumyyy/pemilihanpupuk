<?php

namespace App\Http\Controllers;

use App\Models\Pupuk;
use Illuminate\Http\Request;

class PupukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // User hanya bisa lihat pupuk miliknya sendiri
        $pupuks = Pupuk::where('user_id', auth()->id())->get();
        return view('user.pupuk.index', compact('pupuks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.pupuk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pupuk' => 'required|string|max:255',
            'merek' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        $pupuk = Pupuk::create($validated);

        return redirect()->route('nilai.create', ['pupuk_id' => $pupuk->id])->with('success', 'Pupuk berhasil ditambahkan. Silakan masukkan nilainya.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pupuk $pupuk)
    {
        // Pastikan user hanya bisa lihat pupuk miliknya sendiri
        if ($pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        $pupuk->load('nilaiPupuks.kriteria.fase');
        return view('user.pupuk.show', compact('pupuk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pupuk $pupuk)
    {
        // Pastikan user hanya bisa edit pupuk miliknya sendiri
        if ($pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.pupuk.edit', compact('pupuk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pupuk $pupuk)
    {
        // Pastikan user hanya bisa update pupuk miliknya sendiri
        if ($pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'nama_pupuk' => 'required|string|max:255',
            'merek' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $pupuk->update($validated);

        return redirect()->route('pupuk.index')->with('success', 'Pupuk berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pupuk $pupuk)
    {
        // Pastikan user hanya bisa delete pupuk miliknya sendiri
        if ($pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        $pupuk->delete();
        return redirect()->route('pupuk.index')->with('success', 'Pupuk berhasil dihapus');
    }
}
