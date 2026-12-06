<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Adopcion extends Pivot
{
    protected $table = 'adopciones';

    public $incrementing = true;

    protected $fillable = [
        'adoptante_id',
        'gato_id',
        'fecha_solicitud',
        'fecha_entrega',
        'estado',
        'notas',
    ];

    protected $appends = ['dias_adaptacion'];

    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'date:Y-m-d',
            'fecha_entrega' => 'date:Y-m-d',
        ];
    }

    public function adoptante(): BelongsTo
    {
        return $this->belongsTo(Adoptante::class, 'adoptante_id');
    }

    public function gato(): BelongsTo
    {
        return $this->belongsTo(Gato::class, 'gato_id');
    }

    protected function diasAdaptacion(): Attribute
    {
        return Attribute::get(function (): ?int {
            if (! $this->fecha_entrega) {
                return null;
            }

            $entrega = Carbon::parse($this->fecha_entrega)->startOfDay();
            $hoy = Carbon::today();

            if ($entrega->isFuture()) {
                return 0;
            }

            return (int) $entrega->diffInDays($hoy);
        });
    }
}
