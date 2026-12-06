<?php

namespace App\Services;

use App\Contracts\AdoptanteServiceInterface;
use App\Models\Adoptante;
use App\Models\Gato;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AdoptanteService implements AdoptanteServiceInterface
{
    public function listar(int $porPagina = 10): LengthAwarePaginator
    {
        return Adoptante::with('evaluacionHogar')->latest('id')->paginate($porPagina);
    }

    public function obtener(Adoptante $adoptante): Adoptante
    {
        return $adoptante->load(['evaluacionHogar', 'adopciones.gato']);
    }

    public function crear(array $datos): Adoptante
    {
        return Adoptante::create($datos)->load('evaluacionHogar');
    }

    public function actualizar(Adoptante $adoptante, array $datos): Adoptante
    {
        $adoptante->update($datos);
        return $adoptante->load('evaluacionHogar');
    }

    public function eliminar(Adoptante $adoptante): void
    {
        DB::transaction(function () use ($adoptante) {
            // Devolver a "disponible" cualquier gato que estuviera en adopción con este adoptante
            $gatosIds = $adoptante->adopciones()->pluck('gato_id');
            if ($gatosIds->isNotEmpty()) {
                Gato::whereIn('id', $gatosIds)->update(['estado' => 'disponible']);
            }

            // Eliminar adopciones y evaluación de hogar asociadas
            $adoptante->adopciones()->delete();
            $adoptante->evaluacionHogar()->delete();

            $adoptante->delete();
        });
    }
}
