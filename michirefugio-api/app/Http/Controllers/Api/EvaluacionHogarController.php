<?php

namespace App\Http\Controllers\Api;

use App\Contracts\EvaluacionHogarServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\EvaluacionHogarRequest;
use App\Http\Resources\EvaluacionHogarCollection;
use App\Http\Resources\EvaluacionHogarResource;
use App\Http\Responses\ApiResponse;
use App\Models\EvaluacionHogar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EvaluacionHogarController extends Controller
{
    public function __construct(
        private readonly EvaluacionHogarServiceInterface $evaluacionService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $porPagina = (int) $request->query('per_page', 10);
        $evaluaciones = $this->evaluacionService->listar($porPagina);

        return ApiResponse::success(
            new EvaluacionHogarCollection($evaluaciones),
            'Lista de evaluaciones de hogar obtenida correctamente'
        );
    }

    public function store(EvaluacionHogarRequest $request): JsonResponse
    {
        $evaluacion = $this->evaluacionService->crear($request->validated());

        return ApiResponse::created(
            new EvaluacionHogarResource($evaluacion),
            'Evaluación de hogar registrada correctamente'
        );
    }

    public function show(EvaluacionHogar $evaluacion): JsonResponse
    {
        $evaluacion = $this->evaluacionService->obtener($evaluacion);

        return ApiResponse::success(
            new EvaluacionHogarResource($evaluacion),
            'Detalle de la evaluación obtenido correctamente'
        );
    }

    public function update(EvaluacionHogarRequest $request, EvaluacionHogar $evaluacion): JsonResponse
    {
        $evaluacion = $this->evaluacionService->actualizar($evaluacion, $request->validated());

        return ApiResponse::success(
            new EvaluacionHogarResource($evaluacion),
            'Evaluación de hogar actualizada correctamente'
        );
    }

    public function destroy(EvaluacionHogar $evaluacion): JsonResponse
    {
        $this->evaluacionService->eliminar($evaluacion);

        return ApiResponse::success(null, 'Evaluación de hogar eliminada correctamente');
    }
}
