<?php

namespace App\Contracts;

use App\Models\Adoptante;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AdoptanteServiceInterface
{
    public function listar(int $porPagina = 10): LengthAwarePaginator;
    public function obtener(Adoptante $adoptante): Adoptante;
    public function crear(array $datos): Adoptante;
    public function actualizar(Adoptante $adoptante, array $datos): Adoptante;
    public function eliminar(Adoptante $adoptante): void;
}
