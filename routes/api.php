<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\SAWAPIController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// SAW API Routes
Route::middleware('auth:sanctum')->prefix('saw')->group(function () {
    Route::get('/pupuks', [SAWAPIController::class, 'getPupukList'])->name('api.saw.pupuks');
    Route::post('/calculate', [SAWAPIController::class, 'calculateAPI'])->name('api.saw.calculate');
    Route::get('/calculation/{id}', [SAWAPIController::class, 'getCalculationDetail'])->name('api.saw.detail');
});
