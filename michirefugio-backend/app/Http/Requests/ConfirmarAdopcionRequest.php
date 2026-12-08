<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmarAdopcionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha_entrega' => [
                'required',
                'date',
            ],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
