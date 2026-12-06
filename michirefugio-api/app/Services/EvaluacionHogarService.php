<?php

namespace App\Services;

use App\Contracts\EvaluacionHogarServiceInterface;
use App\Models\EvaluacionHogar;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EvaluacionHogarService implements EvaluacionHogarServiceInterface
{
    public function listar(int $porPagina = 10): LengthAwarePaginator
    {
        return EvaluacionHogar::with('adoptante')->latest('id')->paginate($porPagina);
    }

    public function obtener(EvaluacionHogar $evaluacion): EvaluacionHogar
    {
        return $evaluacion->load('adoptante');
    }

    public function crear(array $datos): EvaluacionHogar
    {
        return EvaluacionHogar::create($datos)->load('adoptante');
    }

    public function actualizar(EvaluacionHogar $evaluacion, array $datos): EvaluacionHogar
    {
        $evaluacion->update($datos);
        return $evaluacion->load('adoptante');
    }

    public function eliminar(EvaluacionHogar $evaluacion): void
    {
        $evaluacion->delete();
    }
}
