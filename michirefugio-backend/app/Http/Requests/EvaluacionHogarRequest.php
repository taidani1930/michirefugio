<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EvaluacionHogarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $esAdmin = $this->user()?->rol === 'admin';

        $reglas = [
            'tipo_vivienda' => ['required', Rule::in(['casa', 'departamento', 'otro'])],
            'tiene_mallas_proteccion' => ['required', 'boolean'],
            'tiene_otras_mascotas' => ['required', 'boolean'],
            'horas_solo_al_dia' => ['required', 'integer', 'min:0', 'max:24'],
            'aprobado' => $esAdmin ? ['required', 'boolean'] : ['prohibited'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ];

        if ($this->isMethod('POST')) {
            $reglas['adoptante_id'] = [
                'required',
                'integer',
                'exists:adoptantes,id',
                Rule::unique('evaluaciones_hogar', 'adoptante_id'),
            ];
        }

        return $reglas;
    }
}
