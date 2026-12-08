<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluacionHogarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'adoptante_id' => $this->adoptante_id,
            'tipo_vivienda' => $this->tipo_vivienda,
            'tiene_mallas_proteccion' => $this->tiene_mallas_proteccion,
            'tiene_otras_mascotas' => $this->tiene_otras_mascotas,
            'horas_solo_al_dia' => $this->horas_solo_al_dia,
            'aprobado' => $this->aprobado,
            'observaciones' => $this->observaciones,
            'adoptante' => $this->whenLoaded(
                'adoptante',
                fn () => new AdoptanteResource($this->adoptante)
            ),
        ];
    }
}
