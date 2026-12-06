<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GatoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Convierte strings "true"/"false" de multipart/form-data a booleanos reales
        foreach (['esterilizado', 'vacunas_al_dia'] as $campo) {
            if ($this->has($campo) && is_string($this->$campo)) {
                $this->merge([
                    $campo => filter_var($this->$campo, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
                ]);
            }
        }
    }

    public function rules(): array
    {
        $esActualizacion = $this->route('gato') !== null;
        $reglaRequerido = $esActualizacion ? 'sometimes' : 'required';

        return [
            'nombre' => [$reglaRequerido, 'string', 'max:80'],
            'color_pelaje' => [$reglaRequerido, 'string', 'max:60'],
            'edad_meses' => [$reglaRequerido, 'integer', 'min:1', 'max:300'],
            'temperamento' => [$reglaRequerido, Rule::in(['tranquilo', 'jugueton', 'timido', 'carinoso', 'independiente'])],
            'esterilizado' => [$reglaRequerido, 'boolean'],
            'vacunas_al_dia' => [$reglaRequerido, 'boolean'],
            'estado' => ['sometimes', Rule::in(['disponible', 'en_proceso', 'adoptado'])],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
