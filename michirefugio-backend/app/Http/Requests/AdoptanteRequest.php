<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdoptanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'correo' => [
                'required',
                'email',
                'max:150',
                Rule::unique('adoptantes', 'correo')->ignore($this->route('adoptante')),
            ],
            'telefono' => ['required', 'string', 'max:20', 'regex:/^[0-9+\s()-]{7,20}$/'],
            'direccion' => ['required', 'string', 'max:255'],
        ];
    }
}
