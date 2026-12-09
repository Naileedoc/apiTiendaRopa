<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiResponse
{
    public static function success(string $message = '', int $statusCode = 200, mixed $data = []): JsonResponse
    {
        return self::respuesta($message, $statusCode, false, $data);
    }

    public static function error(string $message = '', int $statusCode = 500, mixed $data = []): JsonResponse
    {
        return self::respuesta($message, $statusCode, true, $data);
    }

    public static function paginated(string $message, LengthAwarePaginator $p, string $resource): JsonResponse
    {
        return self::success($message, 200, [
            'items' => $resource::collection($p->items())->resolve(),
            'pagination' => [
                'current_page' => $p->currentPage(),
                'last_page' => $p->lastPage(),
                'per_page' => $p->perPage(),
                'total' => $p->total(),
            ],
        ]);
    }

    private static function respuesta(string $message, int $statusCode, bool $error, mixed $data): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'statusCode' => $statusCode,
            'error' => $error,
            'data' => $data,
        ], $statusCode, [], JSON_UNESCAPED_UNICODE);
    }
}