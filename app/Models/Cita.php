<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $fillable = ['fecha_cita', 'motivo', 'paciente_id'];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}
