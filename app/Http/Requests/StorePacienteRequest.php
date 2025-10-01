<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePacienteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // lo uncio que se agrega, lo demas se crea con un comando
            //  php artisan make:request StorePacienteRequest
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|unique:pacientes,email',
            'fecha_nacimiento' => 'required|date',
            'cita_ids' => 'array',
            'cita_ids.*' => 'exists:citas,id',
        ];
    }
}
