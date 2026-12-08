<?php

use App\Http\Controllers\Api\AdopcionController;
use App\Http\Controllers\Api\AdoptanteController;
use App\Http\Controllers\Api\EvaluacionHogarController;
use App\Http\Controllers\Api\GatoController;
use App\Http\Controllers\AuthController;
use App\Http\Responses\ApiResponse;
use Illuminate\Support\Facades\Route;

// 1. Rutas Públicas
Route::get('/ping', function () {
    return ApiResponse::success(['app' => 'MichiRefugio'], 'API funcionando');
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/gatos', [GatoController::class, 'index']);
Route::get('/gatos/{gato}', [GatoController::class, 'show']);

// 2. Rutas Protegidas (Requieren Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/mi-perfil-adoptante', [AdoptanteController::class, 'miPerfil']);

    // Rutas compartidas (Admin y Usuario autenticado)
    Route::apiResource('evaluaciones-hogar', EvaluacionHogarController::class)
        ->only(['index', 'show', 'store'])
        ->parameters(['evaluaciones-hogar' => 'evaluacion']);

    Route::apiResource('adopciones', AdopcionController::class)
        ->only(['index', 'show', 'store'])
        ->parameters(['adopciones' => 'adopcion']);

    Route::apiResource('adoptantes', AdoptanteController::class)
        ->only(['store', 'show', 'update']);

    // 3. Rutas Exclusivas de Administrador (role:admin)
    Route::middleware('role:admin')->group(function () {
        Route::post('/gatos', [GatoController::class, 'store']);
        Route::put('/gatos/{gato}', [GatoController::class, 'update']);
        Route::post('/gatos/{gato}', [GatoController::class, 'update']);
        Route::delete('/gatos/{gato}', [GatoController::class, 'destroy']);

        Route::apiResource('adoptantes', AdoptanteController::class)
            ->only(['index', 'destroy']);

        Route::apiResource('evaluaciones-hogar', EvaluacionHogarController::class)
            ->only(['update', 'destroy'])
            ->parameters(['evaluaciones-hogar' => 'evaluacion']);

        Route::patch('/adopciones/{adopcion}/confirmar', [AdopcionController::class, 'confirmar']);
        Route::delete('/adopciones/{adopcion}', [AdopcionController::class, 'destroy']);
    });
});
