<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdopcionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'adoptante_id' => $this->adoptante_id,
            'gato_id' => $this->gato_id,
            'fecha_solicitud' => $this->fecha_solicitud?->toDateString(),
            'fecha_entrega' => $this->fecha_entrega?->toDateString(),
            'dias_adaptacion' => $this->dias_adaptacion,
            'estado' => $this->estado,
            'notas' => $this->notas,
            'adoptante' => $this->whenLoaded(
                'adoptante',
                fn () => new AdoptanteResource($this->adoptante)
            ),
            'gato' => $this->whenLoaded(
                'gato',
                fn () => new GatoResource($this->gato)
            ),
        ];
    }
}
