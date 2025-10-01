<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PacienteService;
use Illuminate\Http\Request;
use App\Http\Requests\StorePacienteRequest;

class PacienteController extends Controller
{
    protected $pacienteService;

    public function __construct(PacienteService $pacienteService)
    {
        $this->pacienteService = $pacienteService;
    }

    public function store(StorePacienteRequest $request)
    {
        $paciente = $this->pacienteService->crearPacienteConCitas($request->validated());

        return response()->json([
            'message' => 'Paciente creado correctamente',
            'data' => $paciente
        ], 201);
    }
}
