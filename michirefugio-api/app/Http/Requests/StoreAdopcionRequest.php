<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdopcionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'adoptante_id' => ['required', 'integer', 'exists:adoptantes,id'],
            'gato_id' => ['required', 'integer', 'exists:gatos,id'],
            'fecha_solicitud' => ['required', 'date'],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
