<?php

namespace App\Http\Controllers\Api;

use App\Contracts\AdopcionServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\ConfirmarAdopcionRequest;
use App\Http\Requests\StoreAdopcionRequest;
use App\Http\Resources\AdopcionCollection;
use App\Http\Resources\AdopcionResource;
use App\Http\Responses\ApiResponse;
use App\Models\Adopcion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdopcionController extends Controller
{
    public function __construct(
        private readonly AdopcionServiceInterface $adopcionService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $porPagina = (int) $request->query('per_page', 10);
        $adopciones = $this->adopcionService->listar($porPagina, $request->user());

        return ApiResponse::success(
            new AdopcionCollection($adopciones),
            'Lista de adopciones obtenida correctamente'
        );
    }

    public function store(StoreAdopcionRequest $request): JsonResponse
    {
        $adopcion = $this->adopcionService->registrar($request->validated());

        return ApiResponse::created(
            new AdopcionResource($adopcion),
            'Solicitud de adopción registrada correctamente'
        );
    }

    public function show(Adopcion $adopcion): JsonResponse
    {
        $adopcion = $this->adopcionService->obtener($adopcion);

        return ApiResponse::success(
            new AdopcionResource($adopcion),
            'Detalle de la adopción obtenido correctamente'
        );
    }

    public function confirmar(ConfirmarAdopcionRequest $request, Adopcion $adopcion): JsonResponse
    {
        $adopcion = $this->adopcionService->confirmar($adopcion, $request->validated());

        return ApiResponse::success(
            new AdopcionResource($adopcion),
            'Adopción confirmada y gato marcado como adoptado'
        );
    }

    public function destroy(Adopcion $adopcion): JsonResponse
    {
        $this->adopcionService->eliminar($adopcion);

        return ApiResponse::success(null, 'Solicitud de adopción cancelada correctamente');
    }
}
