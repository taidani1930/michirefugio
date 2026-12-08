<?php

namespace App\Contracts;

use App\Models\Adopcion;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AdopcionServiceInterface
{
    public function listar(int $porPagina = 10, ?User $usuario = null): LengthAwarePaginator;

    public function obtener(Adopcion $adopcion): Adopcion;

    public function registrar(array $datos): Adopcion;

    public function confirmar(Adopcion $adopcion, array $datos): Adopcion;

    public function eliminar(Adopcion $adopcion): void;
}
