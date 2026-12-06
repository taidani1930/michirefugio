<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'Operación exitosa', int $statusCode = 200): JsonResponse
    {
        return self::build($message, $statusCode, false, $data);
    }

    public static function created(mixed $data = null, string $message = 'Registro creado correctamente'): JsonResponse
    {
        return self::build($message, 201, false, $data);
    }

    public static function error(string $message, int $statusCode = 400, mixed $data = null): JsonResponse
    {
        return self::build($message, $statusCode, true, $data);
    }

    private static function build(string $message, int $statusCode, bool $error, mixed $data): JsonResponse
    {
        if ($data instanceof JsonResource) {
            $data = $data->resolve(request());
        }

        return response()->json([
            'message' => $message,
            'statusCode' => $statusCode,
            'error' => $error,
            'data' => $data,
        ], $statusCode);
    }
}
