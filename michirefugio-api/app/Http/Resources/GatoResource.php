<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GatoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'color_pelaje' => $this->color_pelaje,
            'edad_meses' => $this->edad_meses,
            'temperamento' => $this->temperamento,
            'imagen' => $this->imagen,
            'imagen_url' => $this->imagen_url,
            'esterilizado' => $this->esterilizado,
            'vacunas_al_dia' => $this->vacunas_al_dia,
            'estado' => $this->estado,
        ];
    }
}
