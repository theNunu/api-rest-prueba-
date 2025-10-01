<?php

use App\Http\Controllers\Api\PacienteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rutas de Pacientes
Route::prefix('pacientes')->group(function () {
    Route::get('/', [PacienteController::class, 'index']);       // Listar todos los pacientes
    Route::post('/', [PacienteController::class, 'store']);      // Crear paciente con (opcional) citas
    Route::get('/{id}', [PacienteController::class, 'show']);    // Ver un paciente específico
    Route::put('/{id}', [PacienteController::class, 'update']);  // Actualizar paciente
    Route::delete('/{id}', [PacienteController::class, 'destroy']); // Eliminar paciente
});
