<?php

namespace App\Contracts;

use App\Models\EvaluacionHogar;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface EvaluacionHogarServiceInterface
{
    public function listar(int $porPagina = 10): LengthAwarePaginator;
    public function obtener(EvaluacionHogar $evaluacion): EvaluacionHogar;
    public function crear(array $datos): EvaluacionHogar;
    public function actualizar(EvaluacionHogar $evaluacion, array $datos): EvaluacionHogar;
    public function eliminar(EvaluacionHogar $evaluacion): void;
}
