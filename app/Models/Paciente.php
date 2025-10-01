<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = ['nombre', 'email', 'fecha_nacimiento'];

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}
