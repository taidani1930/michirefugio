<?php

namespace App\Http\Controllers\Api;

use App\Contracts\GatoServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\GatoRequest;
use App\Http\Resources\GatoCollection;
use App\Http\Resources\GatoResource;
use App\Http\Responses\ApiResponse;
use App\Models\Gato;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GatoController extends Controller
{
    public function __construct(
        private readonly GatoServiceInterface $gatoService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $porPagina = (int) $request->query('per_page', 10);
        $estado = $request->query('estado');
        $gatos = $this->gatoService->listar($porPagina, $estado);

        return ApiResponse::success(
            new GatoCollection($gatos),
            'Lista de gatos obtenida correctamente'
        );
    }

    public function store(GatoRequest $request): JsonResponse
    {
        $gato = $this->gatoService->crear($request->validated());

        return ApiResponse::created(
            new GatoResource($gato),
            'Gato registrado correctamente'
        );
    }

    public function show(Gato $gato): JsonResponse
    {
        $gato = $this->gatoService->obtener($gato);

        return ApiResponse::success(
            new GatoResource($gato),
            'Detalle del gato obtenido correctamente'
        );
    }

    public function update(GatoRequest $request, Gato $gato): JsonResponse
    {
        $gato = $this->gatoService->actualizar($gato, $request->validated());

        return ApiResponse::success(
            new GatoResource($gato),
            'Gato actualizado correctamente'
        );
    }

    public function destroy(Gato $gato): JsonResponse
    {
        $this->gatoService->eliminar($gato);

        return ApiResponse::success(null, 'Gato eliminado correctamente');
    }
}
