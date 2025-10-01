<?php

namespace App\Services;

use App\Repositories\PacienteRepository;
use App\Models\Paciente;

class PacienteService
{
    protected $pacienteRepository;

    public function __construct(PacienteRepository $pacienteRepository)
    {
        $this->pacienteRepository = $pacienteRepository;
    }

    public function crearPacienteConCitas(array $data): Paciente
    {
        $citaIds = $data['cita_ids'] ?? [];
        unset($data['cita_ids']);

        $paciente = $this->pacienteRepository->create($data);

        if (!empty($citaIds)) {
            $this->pacienteRepository->assignCitas($paciente, $citaIds);
        }

        return $paciente;
    }
}
