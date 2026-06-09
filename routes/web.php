<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FaseController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PupukController;
use App\Http\Controllers\NilaiPupukController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\SAWController;
use App\Http\Controllers\DocumentationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page publik
Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    if (! auth()->check()) {
        return redirect('/');
    }

    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // CRUD Fase
    Route::resource('fase', FaseController::class);
    
    // CRUD Kriteria
    Route::resource('kriteria', KriteriaController::class);
});

// User Routes
Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    
    // CRUD Pupuk
    Route::resource('pupuk', PupukController::class);
    
    // CRUD Nilai Pupuk
    Route::resource('nilai', NilaiPupukController::class);
    
    // Ranking/Hasil SAW
    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');
    Route::get('/ranking/download', [RankingController::class, 'download'])->name('ranking.download');

    // Debug route: kriteria order for a given fase name (temporary)
    Route::get('/debug/kriteria-order', function () {
        $fase = App\Models\Fase::where('nama_fase', 'Vegetatif Lanjutan')->first();
        if (! $fase) {
            return response()->json(['error' => 'fase not found'], 404);
        }

        $kriterias = App\Models\Kriteria::where('fase_id', $fase->id)->orderBy('nama_kriteria')->get();

        return response()->json($kriterias->map(fn($k) => [
            'id' => $k->id,
            'nama_kriteria' => $k->nama_kriteria,
            'bobot' => $k->bobot,
        ]));
    })->name('debug.kriteria_order');
});

// SAW Routes (user)
Route::middleware(['auth', 'role:user'])->prefix('saw')->group(function () {
    Route::get('/form', [SAWController::class, 'form'])->name('saw.form');
    Route::post('/calculate', [SAWController::class, 'calculate'])->name('saw.calculate');
    Route::get('/history', [SAWController::class, 'history'])->name('saw.history');
});

// Documentation Routes (public)
Route::prefix('documentation')->group(function () {
    Route::get('/', [DocumentationController::class, 'index'])->name('documentation.index');
    Route::get('/database', [DocumentationController::class, 'database'])->name('documentation.database');
    Route::get('/erd', [DocumentationController::class, 'erd'])->name('documentation.erd');
    Route::get('/saw-method', [DocumentationController::class, 'sawMethod'])->name('documentation.saw');
});

// Public debug route (temporary) to inspect kriteria order for Vegetatif Lanjutan
Route::get('/debug/kriteria-order-public', function () {
    $fase = App\Models\Fase::where('nama_fase', 'Vegetatif Lanjutan')->first();
    if (! $fase) {
        return response()->json(['error' => 'fase not found'], 404);
    }

    $kriterias = App\Models\Kriteria::where('fase_id', $fase->id)->orderBy('nama_kriteria')->get();

    return response()->json($kriterias->map(fn($k) => [
        'id' => $k->id,
        'nama_kriteria' => $k->nama_kriteria,
        'bobot' => $k->bobot,
    ]));
});

// Public debug: run hitungSAW for Vegetatif Lanjutan and return simplified results
Route::get('/debug/hitung-vegetatif-lanjutan', function () {
    $fase = App\Models\Fase::where('nama_fase', 'Vegetatif Lanjutan')->first();
    if (! $fase) {
        return response()->json(['error' => 'fase not found'], 404);
    }

    $pupukIds = App\Models\Pupuk::where('user_id', 1)->pluck('id')->toArray();
    // try with user_id=1 (demo user). If different, fall back to all pupuks
    if (empty($pupukIds)) {
        $pupukIds = App\Models\Pupuk::pluck('id')->toArray();
    }

    $controller = new App\Http\Controllers\RankingController();
    $hasil = $controller->hitungSAW($fase->id, $pupukIds);

    $simple = array_map(fn($it) => [
        'nama' => $it['pupuk']->nama_pupuk,
        'merek' => $it['pupuk']->merek ?? '-',
        'total_skor' => $it['total_skor'],
        'rank' => $it['rank'] ?? null,
    ], $hasil['hasil']);

    return response()->json([
        'kriterias' => array_map(fn($k) => ['id' => $k->id, 'nama' => $k->nama_kriteria, 'bobot' => $k->bobot], $hasil['kriterias']->toArray()),
        'hasil' => $simple,
    ]);
});

