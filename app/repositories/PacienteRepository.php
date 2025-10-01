<?php

namespace App\Repositories;

use App\Models\Paciente;

class PacienteRepository
{
    public function create(array $data): Paciente
    {
        return Paciente::create($data);
    }

    public function assignCitas(Paciente $paciente, array $citaIds): Paciente
    {
        foreach ($citaIds as $id) {
            $paciente->citas()->where('id', $id)->update(['paciente_id' => $paciente->id]);
        }
        return $paciente->load('citas');
    }
}
