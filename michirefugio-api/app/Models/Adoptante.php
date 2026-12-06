<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Adoptante extends Model
{
    use HasFactory;

    protected $table = 'adoptantes';

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'direccion',
    ];

    public function evaluacionHogar(): HasOne
    {
        return $this->hasOne(EvaluacionHogar::class, 'adoptante_id');
    }

    public function adopciones(): HasMany
    {
        return $this->hasMany(Adopcion::class, 'adoptante_id');
    }
}
