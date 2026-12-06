<?php

namespace App\Contracts;

use App\Models\Gato;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface GatoServiceInterface
{
    public function listar(int $porPagina = 10, ?string $estado = null): LengthAwarePaginator;
    public function obtener(Gato $gato): Gato;
    public function crear(array $datos): Gato;
    public function actualizar(Gato $gato, array $datos): Gato;
    public function eliminar(Gato $gato): void;
}
