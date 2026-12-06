<?php

namespace App\Services;

use App\Contracts\GatoServiceInterface;
use App\Models\Gato;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class GatoService implements GatoServiceInterface
{
    public function listar(int $porPagina = 10, ?string $estado = null): LengthAwarePaginator
    {
        return Gato::query()
            ->when($estado, fn ($consulta) => $consulta->where('estado', $estado))
            ->latest('id')
            ->paginate($porPagina);
    }

    public function obtener(Gato $gato): Gato
    {
        return $gato;
    }

    public function crear(array $datos): Gato
    {
        if (isset($datos['imagen']) && $datos['imagen'] instanceof UploadedFile) {
            $datos['imagen'] = $datos['imagen']->store('gatos', 'public');
        }

        return Gato::create([...$datos, 'estado' => 'disponible']);
    }

    public function actualizar(Gato $gato, array $datos): Gato
    {
        if (isset($datos['imagen']) && $datos['imagen'] instanceof UploadedFile) {
            if ($gato->imagen && Storage::disk('public')->exists($gato->imagen)) {
                Storage::disk('public')->delete($gato->imagen);
            }
            $datos['imagen'] = $datos['imagen']->store('gatos', 'public');
        }

        $gato->update($datos);
        return $gato;
    }

    public function eliminar(Gato $gato): void
    {
        // Eliminar adopciones asociadas si existen para evitar error de llave foránea
        $gato->adopciones()->delete();

        if ($gato->imagen && Storage::disk('public')->exists($gato->imagen)) {
            Storage::disk('public')->delete($gato->imagen);
        }

        $gato->delete();
    }
}
