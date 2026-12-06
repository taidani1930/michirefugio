<?php

namespace App\Http\Controllers\Api;

use App\Contracts\AdoptanteServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdoptanteRequest;
use App\Http\Resources\AdoptanteCollection;
use App\Http\Resources\AdoptanteResource;
use App\Http\Responses\ApiResponse;
use App\Models\Adoptante;
use App\Models\EvaluacionHogar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdoptanteController extends Controller
{
    public function __construct(
        private readonly AdoptanteServiceInterface $adoptanteService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $porPagina = (int) $request->query('per_page', 10);
        $adoptantes = $this->adoptanteService->listar($porPagina);

        return ApiResponse::success(
            new AdoptanteCollection($adoptantes),
            'Lista de adoptantes obtenida correctamente'
        );
    }

    public function miPerfil(Request $request): JsonResponse
    {
        $adoptante = Adoptante::where('correo', $request->user()->email)->first();

        if (! $adoptante) {
            return ApiResponse::success(null, 'Perfil de adoptante aún no registrado');
        }

        $evaluacion = EvaluacionHogar::where('adoptante_id', $adoptante->id)->first();

        $datos = (new AdoptanteResource($adoptante))->resolve($request);
        $datos['evaluacion_hogar'] = $evaluacion;

        return ApiResponse::success(
            $datos,
            'Perfil de adoptante consultado correctamente'
        );
    }

    public function store(AdoptanteRequest $request): JsonResponse
    {
        $adoptante = $this->adoptanteService->crear($request->validated());

        return ApiResponse::created(
            new AdoptanteResource($adoptante),
            'Adoptante registrado correctamente'
        );
    }

    public function show(Adoptante $adoptante): JsonResponse
    {
        $adoptante = $this->adoptanteService->obtener($adoptante);

        return ApiResponse::success(
            new AdoptanteResource($adoptante),
            'Detalle del adoptante obtenido correctamente'
        );
    }

    public function update(AdoptanteRequest $request, Adoptante $adoptante): JsonResponse
    {
        $adoptante = $this->adoptanteService->actualizar($adoptante, $request->validated());

        return ApiResponse::success(
            new AdoptanteResource($adoptante),
            'Adoptante actualizado correctamente'
        );
    }

    public function destroy(Adoptante $adoptante): JsonResponse
    {
        $this->adoptanteService->eliminar($adoptante);

        return ApiResponse::success(null, 'Adoptante eliminado correctamente');
    }
}
