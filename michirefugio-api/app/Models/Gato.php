<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gato extends Model
{
    use HasFactory;

    protected $table = 'gatos';

    protected $fillable = [
        'nombre',
        'color_pelaje',
        'edad_meses',
        'temperamento',
        'imagen',
        'esterilizado',
        'vacunas_al_dia',
        'estado',
    ];

    protected $appends = ['imagen_url'];

    public function getImagenUrlAttribute(): ?string
    {
        return $this->imagen ? asset('storage/' . $this->imagen) : null;
    }

    public function adopciones()
    {
        return $this->hasMany(Adopcion::class, 'gato_id');
    }
}
