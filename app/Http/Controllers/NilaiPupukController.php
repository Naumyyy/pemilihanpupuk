<?php

namespace App\Http\Controllers;

use App\Models\NilaiPupuk;
use App\Models\Pupuk;
use App\Models\Kriteria;
use App\Models\Fase;
use Illuminate\Http\Request;

class NilaiPupukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pupuks = Pupuk::where('user_id', auth()->id())->get();
        $fases = Fase::with('kriterias')->get();
        
        $selectedPupuk = $request->get('pupuk_id');
        $selectedFase = $request->get('fase_id');

        $nilaiPupuks = NilaiPupuk::with(['pupuk', 'kriteria.fase'])
            ->whereHas('pupuk', function($query) {
                $query->where('user_id', auth()->id());
            })
            ->when($selectedPupuk, function($query) use ($selectedPupuk) {
                return $query->where('pupuk_id', $selectedPupuk);
            })
            ->when($selectedFase, function($query) use ($selectedFase) {
                return $query->whereHas('kriteria', function($q) use ($selectedFase) {
                    $q->where('fase_id', $selectedFase);
                });
            })
            ->get();

        return view('user.nilai.index', compact('nilaiPupuks', 'pupuks', 'fases', 'selectedPupuk', 'selectedFase'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $pupuks = Pupuk::where('user_id', auth()->id())->get();
        $fases = Fase::with(['kriterias' => function ($query) {
            $query->orderBy('nama_kriteria');
        }])->orderBy('id')->get();
        $defaultFase = $fases->first();
        $inputKriterias = $defaultFase ? $defaultFase->kriterias : collect([]);

        // Prioritaskan N, P, K agar tampil di atas pada form (urut: N, P, K, lalu kriteria lain)
        if ($inputKriterias->isNotEmpty()) {
            $priorityOrder = ['n (nitrogen)', 'p (fosfor)', 'k (kalium)'];
            $inputKriterias = $inputKriterias->sortBy(function ($k) use ($priorityOrder) {
                $name = strtolower(trim($k->nama_kriteria));
                $pos = array_search($name, $priorityOrder);
                return $pos === false ? 1000 + intval($k->id) : $pos;
            })->values();
        }
        
        $selectedPupuk = $request->get('pupuk_id');
        $existingNilai = collect([]);
        $nilaiByNamaKriteria = collect([]);

        // Ambil semua nilai yang sudah ada untuk pupuk ini pada seluruh fase
        if ($selectedPupuk) {
            $nilaiPupuks = NilaiPupuk::with('kriteria')->where('pupuk_id', $selectedPupuk)->get();
            
            // Koleksi nilai dengan struktur yang jelas
            foreach ($nilaiPupuks as $np) {
                $existingNilai[$np->kriteria_id] = $np->nilai;

                if ($np->kriteria) {
                    $keyByName = strtolower(trim($np->kriteria->nama_kriteria));
                    if (!$nilaiByNamaKriteria->has($keyByName)) {
                        $nilaiByNamaKriteria[$keyByName] = [
                            'nilai' => $np->nilai,
                            'harga_total' => $np->harga_total,
                            'berat_kemasan' => $np->berat_kemasan,
                        ];
                    }
                }
                
                // Simpan harga_total dengan key yang jelas
                if ($np->harga_total !== null) {
                    $existingNilai['harga_total_' . $np->kriteria_id] = $np->harga_total;
                }
                
                // Simpan berat_kemasan dengan key yang jelas
                if ($np->berat_kemasan !== null) {
                    $existingNilai['berat_kemasan_' . $np->kriteria_id] = $np->berat_kemasan;
                }
            }

            // Jika nilai tersimpan ada di fase lain, gunakan sebagai fallback untuk fase input.
            foreach ($inputKriterias as $kriteria) {
                $keyByName = strtolower(trim($kriteria->nama_kriteria));
                $fallback = $nilaiByNamaKriteria->get($keyByName);

                if (!$fallback) {
                    continue;
                }

                if (!isset($existingNilai[$kriteria->id]) && array_key_exists('nilai', $fallback)) {
                    $existingNilai[$kriteria->id] = $fallback['nilai'];
                }

                $hargaKey = 'harga_total_' . $kriteria->id;
                if (!isset($existingNilai[$hargaKey]) && array_key_exists('harga_total', $fallback) && $fallback['harga_total'] !== null) {
                    $existingNilai[$hargaKey] = $fallback['harga_total'];
                }

                $beratKey = 'berat_kemasan_' . $kriteria->id;
                if (!isset($existingNilai[$beratKey]) && array_key_exists('berat_kemasan', $fallback) && $fallback['berat_kemasan'] !== null) {
                    $existingNilai[$beratKey] = $fallback['berat_kemasan'];
                }
            }
        }

        return view('user.nilai.create', compact('pupuks', 'fases', 'defaultFase', 'inputKriterias', 'selectedPupuk', 'existingNilai'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pupuk_id' => 'required|exists:pupuks,id',
            'nilai' => 'required|array',
            'nilai.*' => 'nullable|numeric|min:0',
            'harga_total' => 'nullable|array',
            'harga_total.*' => 'nullable|numeric|min:0',
            'berat_kemasan' => 'nullable|array',
            'berat_kemasan.*' => 'nullable|numeric|min:0',
        ]);

        // Pastikan pupuk milik user yang login
        $pupuk = Pupuk::find($validated['pupuk_id']);
        if ($pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        $createCount = 0;
        $updateCount = 0;
        $invalidCount = 0;

        $validKriteriaIds = Kriteria::pluck('id')->map(fn ($id) => (string) $id)->all();
        $validKriteriaMap = array_flip($validKriteriaIds);

        // Loop setiap kriteria yang diinput
        foreach ($validated['nilai'] as $kriteriaId => $nilaiValue) {
            // Skip jika nilai kosong
            if ($nilaiValue === null || $nilaiValue === '') {
                // Tapi jika ada harga_total atau berat_kemasan, jangan skip
                $hargaTotal = $validated['harga_total'][$kriteriaId] ?? null;
                $beratKemasan = $validated['berat_kemasan'][$kriteriaId] ?? null;
                
                if (!$hargaTotal && !$beratKemasan) {
                    continue;
                }
            }

            if (!isset($validKriteriaMap[(string) $kriteriaId])) {
                $invalidCount++;
                continue;
            }

            // Ambil data harga untuk kriteria ini
            $hargaTotal = $validated['harga_total'][$kriteriaId] ?? null;
            $beratKemasan = $validated['berat_kemasan'][$kriteriaId] ?? null;

            // Validasi berat_kemasan tidak boleh 0
            if ($beratKemasan !== null && $beratKemasan == 0) {
                $invalidCount++;
                continue;
            }

            $sourceKriteria = Kriteria::find((int) $kriteriaId);
            if (!$sourceKriteria) {
                $invalidCount++;
                continue;
            }

            // Sekali input: terapkan nilai ke semua fase untuk nama kriteria yang sama.
            $targetKriteriaIds = Kriteria::whereRaw('LOWER(TRIM(nama_kriteria)) = ?', [strtolower(trim($sourceKriteria->nama_kriteria))])
                ->pluck('id');

            if ($targetKriteriaIds->isEmpty()) {
                $invalidCount++;
                continue;
            }

            foreach ($targetKriteriaIds as $targetKriteriaId) {
                $nilaiPupuk = NilaiPupuk::updateOrCreate([
                    'pupuk_id' => $validated['pupuk_id'],
                    'kriteria_id' => $targetKriteriaId,
                ], [
                    'nilai' => $nilaiValue,
                    'harga_total' => $hargaTotal,
                    'berat_kemasan' => $beratKemasan,
                ]);

                if ($nilaiPupuk->wasRecentlyCreated) {
                    $createCount++;
                } else {
                    $updateCount++;
                }
            }
        }

        if (($createCount + $updateCount) > 0) {
            $message = "Berhasil menyimpan nilai pupuk: {$createCount} baru, {$updateCount} diperbarui";
            if ($invalidCount > 0) {
                $message .= " ({$invalidCount} data tidak valid dilewati)";
            }
            return redirect()->route('nilai.index')->with('success', $message);
        } else {
            return back()->withErrors(['error' => 'Tidak ada nilai yang berhasil disimpan. Pastikan minimal ada satu nilai valid yang diisi.'])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(NilaiPupuk $nilai)
    {
        if ($nilai->pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        $nilai->load(['pupuk', 'kriteria.fase']);
        return view('user.nilai.show', compact('nilai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, NilaiPupuk $nilai)
    {
        if ($nilai->pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        $pupukId = $request->get('pupuk_id', $nilai->pupuk_id);

        // Validasi kepemilikan pupuk
        $pupuk = Pupuk::where('id', $pupukId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $fases = Fase::with(['kriterias' => function ($query) {
            $query->orderBy('nama_kriteria');
        }])->orderBy('id')->get();
        $defaultFase = $fases->first();
        $inputKriterias = $defaultFase ? $defaultFase->kriterias : collect([]);

        // Prioritaskan N, P, K agar tampil di atas pada form (urut: N, P, K, lalu kriteria lain)
        if ($inputKriterias->isNotEmpty()) {
            $priorityOrder = ['n (nitrogen)', 'p (fosfor)', 'k (kalium)'];
            $inputKriterias = $inputKriterias->sortBy(function ($k) use ($priorityOrder) {
                $name = strtolower(trim($k->nama_kriteria));
                $pos = array_search($name, $priorityOrder);
                return $pos === false ? 1000 + intval($k->id) : $pos;
            })->values();
        }

        $nilaiPupuks = NilaiPupuk::with('kriteria')->where('pupuk_id', $pupukId)->get();
        $existingNilai = collect([]);
        $nilaiByNamaKriteria = collect([]);

        foreach ($nilaiPupuks as $np) {
            $existingNilai[$np->kriteria_id] = $np->nilai;

            if ($np->kriteria) {
                $keyByName = strtolower(trim($np->kriteria->nama_kriteria));
                if (!$nilaiByNamaKriteria->has($keyByName)) {
                    $nilaiByNamaKriteria[$keyByName] = [
                        'nilai' => $np->nilai,
                        'harga_total' => $np->harga_total,
                        'berat_kemasan' => $np->berat_kemasan,
                    ];
                }
            }
            
            // Simpan harga_total dengan key yang jelas
            if ($np->harga_total !== null) {
                $existingNilai['harga_total_' . $np->kriteria_id] = $np->harga_total;
            }
            
            // Simpan berat_kemasan dengan key yang jelas
            if ($np->berat_kemasan !== null) {
                $existingNilai['berat_kemasan_' . $np->kriteria_id] = $np->berat_kemasan;
            }
        }

        // Jika nilai tersimpan ada di fase lain, gunakan sebagai fallback untuk fase input.
        foreach ($inputKriterias as $kriteria) {
            $keyByName = strtolower(trim($kriteria->nama_kriteria));
            $fallback = $nilaiByNamaKriteria->get($keyByName);

            if (!$fallback) {
                continue;
            }

            if (!isset($existingNilai[$kriteria->id]) && array_key_exists('nilai', $fallback)) {
                $existingNilai[$kriteria->id] = $fallback['nilai'];
            }

            $hargaKey = 'harga_total_' . $kriteria->id;
            if (!isset($existingNilai[$hargaKey]) && array_key_exists('harga_total', $fallback) && $fallback['harga_total'] !== null) {
                $existingNilai[$hargaKey] = $fallback['harga_total'];
            }

            $beratKey = 'berat_kemasan_' . $kriteria->id;
            if (!isset($existingNilai[$beratKey]) && array_key_exists('berat_kemasan', $fallback) && $fallback['berat_kemasan'] !== null) {
                $existingNilai[$beratKey] = $fallback['berat_kemasan'];
            }
        }

        return view('user.nilai.edit', compact('nilai', 'pupuk', 'fases', 'defaultFase', 'inputKriterias', 'existingNilai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NilaiPupuk $nilai)
    {
        if ($nilai->pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'pupuk_id' => 'required|exists:pupuks,id',
            'nilai' => 'required|array',
            'nilai.*' => 'nullable|numeric|min:0',
            'harga_total' => 'nullable|array',
            'harga_total.*' => 'nullable|numeric|min:0',
            'berat_kemasan' => 'nullable|array',
            'berat_kemasan.*' => 'nullable|numeric|min:0',
        ]);

        // Validasi kepemilikan pupuk
        $pupuk = Pupuk::where('id', $validated['pupuk_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $updateCount = 0;
        $createCount = 0;
        $invalidCount = 0;

        $validKriteriaIds = Kriteria::pluck('id')->map(fn ($id) => (string) $id)->all();
        $validKriteriaMap = array_flip($validKriteriaIds);

        // Loop semua nilai yang disubmit
        foreach ($validated['nilai'] as $kriteriaId => $nilaiValue) {
            // Skip jika nilai kosong dan tidak ada harga data
            $hargaTotal = $validated['harga_total'][$kriteriaId] ?? null;
            $beratKemasan = $validated['berat_kemasan'][$kriteriaId] ?? null;
            
            if ($nilaiValue === null || $nilaiValue === '') {
                if (!$hargaTotal && !$beratKemasan) {
                    continue;
                }
            }

            // Validasi berat_kemasan tidak boleh 0
            if ($beratKemasan !== null && $beratKemasan == 0) {
                $invalidCount++;
                continue;
            }

            if (!isset($validKriteriaMap[(string) $kriteriaId])) {
                $invalidCount++;
                continue;
            }

            $sourceKriteria = Kriteria::find((int) $kriteriaId);
            if (!$sourceKriteria) {
                $invalidCount++;
                continue;
            }

            // Sekali edit: terapkan nilai ke semua fase untuk nama kriteria yang sama.
            $targetKriteriaIds = Kriteria::whereRaw('LOWER(TRIM(nama_kriteria)) = ?', [strtolower(trim($sourceKriteria->nama_kriteria))])
                ->pluck('id');

            if ($targetKriteriaIds->isEmpty()) {
                $invalidCount++;
                continue;
            }

            foreach ($targetKriteriaIds as $targetKriteriaId) {
                $nilaiPupuk = NilaiPupuk::updateOrCreate([
                    'pupuk_id' => $validated['pupuk_id'],
                    'kriteria_id' => $targetKriteriaId,
                ], [
                    'nilai' => $nilaiValue,
                    'harga_total' => $hargaTotal,
                    'berat_kemasan' => $beratKemasan,
                ]);

                if ($nilaiPupuk->wasRecentlyCreated) {
                    $createCount++;
                } else {
                    $updateCount++;
                }
            }
        }

        $message = "Berhasil mengupdate {$updateCount} nilai";
        if ($createCount > 0) {
            $message .= " dan menambahkan {$createCount} nilai baru";
        }
        if ($invalidCount > 0) {
            $message .= " ({$invalidCount} data tidak valid dilewati)";
        }

        return redirect()->route('nilai.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, NilaiPupuk $nilai)
    {
        if ($nilai->pupuk->user_id !== auth()->id()) {
            abort(403);
        }

        // Cek apakah ini delete semua untuk pupuk
        if ($request->has('delete_all') && $request->delete_all == '1') {
            $pupukId = $request->pupuk_id;
            
            // Validasi kepemilikan pupuk
            $pupuk = Pupuk::where('id', $pupukId)
                ->where('user_id', auth()->id())
                ->firstOrFail();

            $deleteQuery = NilaiPupuk::where('pupuk_id', $pupukId);

            // Jika fase_id dikirim, tetap dukung hapus berdasarkan fase untuk kompatibilitas.
            if ($request->filled('fase_id')) {
                $kriteriaIds = Kriteria::where('fase_id', $request->fase_id)->pluck('id');
                $deleteQuery->whereIn('kriteria_id', $kriteriaIds);
            }

            $deletedCount = $deleteQuery->delete();
            
            return redirect()->route('nilai.index')
                ->with('success', "Berhasil menghapus {$deletedCount} nilai pupuk");
        }

        // Hapus satu nilai saja
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Nilai pupuk berhasil dihapus');
    }
}
