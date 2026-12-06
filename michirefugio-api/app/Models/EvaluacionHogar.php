<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluacionHogar extends Model
{
    protected $table = 'evaluaciones_hogar';

    protected $fillable = [
        'adoptante_id',
        'tipo_vivienda',
        'tiene_mallas_proteccion',
        'tiene_otras_mascotas',
        'horas_solo_al_dia',
        'aprobado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'tiene_mallas_proteccion' => 'boolean',
            'tiene_otras_mascotas' => 'boolean',
            'horas_solo_al_dia' => 'integer',
            'aprobado' => 'boolean',
        ];
    }

    public function adoptante(): BelongsTo
    {
        return $this->belongsTo(Adoptante::class, 'adoptante_id');
    }
}
