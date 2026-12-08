<?php

namespace App\Services;

use App\Contracts\AdopcionServiceInterface;
use App\Models\Adopcion;
use App\Models\Adoptante;
use App\Models\Gato;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AdopcionService implements AdopcionServiceInterface
{
    public function listar(int $porPagina = 10, ?User $usuario = null): LengthAwarePaginator
    {
        $consulta = Adopcion::with(['adoptante', 'gato'])->latest('id');

        if ($usuario && $usuario->rol !== 'admin') {
            $consulta->whereHas('adoptante', function ($q) use ($usuario) {
                $q->where('correo', $usuario->email);
            });
        }

        return $consulta->paginate($porPagina);
    }

    public function obtener(Adopcion $adopcion): Adopcion
    {
        return $adopcion->load(['adoptante.evaluacionHogar', 'gato']);
    }

    public function registrar(array $datos): Adopcion
    {
        return DB::transaction(function () use ($datos) {
            $adoptante = Adoptante::with('evaluacionHogar')->findOrFail($datos['adoptante_id']);

            if (! $adoptante->evaluacionHogar || ! $adoptante->evaluacionHogar->aprobado) {
                abort(409, 'El adoptante no cuenta con una evaluación de hogar aprobada.');
            }

            $gato = Gato::lockForUpdate()->findOrFail($datos['gato_id']);

            if ($gato->estado !== 'disponible') {
                abort(409, 'El gato no está disponible para adopción.');
            }

            $adopcion = Adopcion::create([
                ...$datos,
                'estado' => 'pendiente',
            ]);

            $gato->update(['estado' => 'en_proceso']);

            return $adopcion->load(['adoptante', 'gato']);
        });
    }

    public function confirmar(Adopcion $adopcion, array $datos): Adopcion
    {
        return DB::transaction(function () use ($adopcion, $datos) {
            $adopcion = Adopcion::lockForUpdate()->findOrFail($adopcion->id);

            if ($adopcion->estado === 'completada' || $adopcion->fecha_entrega !== null) {
                abort(409, 'Esta adopción ya fue confirmada anteriormente.');
            }

            $adopcion->update([
                'fecha_entrega' => $datos['fecha_entrega'],
                'estado' => 'completada',
                'notas' => $datos['notas'] ?? $adopcion->notas,
            ]);

            Gato::lockForUpdate()->findOrFail($adopcion->gato_id)
                ->update(['estado' => 'adoptado']);

            return $adopcion->load(['adoptante', 'gato']);
        });
    }

    public function eliminar(Adopcion $adopcion): void
    {
        DB::transaction(function () use ($adopcion) {
            $adopcion = Adopcion::lockForUpdate()->findOrFail($adopcion->id);

            $gato = Gato::lockForUpdate()->find($adopcion->gato_id);
            if ($gato) {
                $gato->update(['estado' => 'disponible']);
            }

            $adopcion->delete();
        });
    }
}
