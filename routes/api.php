<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramaController;
use App\Http\Controllers\CandidaturaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
    use App\Http\Controllers\AuthController;

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);


    Route::get('/programas', [ProgramaController::class, 'index']);
    Route::get('/programas/{id}', [ProgramaController::class, 'show']);

    Route::middleware(['auth:sanctum', 'is_admin'])->group(function () {
        Route::post('/programas', [ProgramaController::class, 'store']);
        Route::put('/programas/{id}', [ProgramaController::class, 'update']);
        Route::delete('/programas/{id}', [ProgramaController::class, 'destroy']);
    });


    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/candidaturas', [CandidaturaController::class, 'index']);
        Route::post('/candidaturas', [CandidaturaController::class, 'store']);
    });

    Route::middleware(['auth:sanctum', 'is_admin'])->group(function () {
        Route::get('/candidaturas/{id}', [CandidaturaController::class, 'show']);
        Route::put('/candidaturas/{id}', [CandidaturaController::class, 'update']);
        Route::delete('/candidaturas/{id}', [CandidaturaController::class, 'destroy']);
    });
