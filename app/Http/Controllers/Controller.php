<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    protected function sendSuccessResponse($data = null, int $status = 200): JsonResponse
    {
        if ($data instanceof Responsable) {
            return $data->toResponse(request())->setStatusCode($status);
        }

        return response()->json($data, $status);
    }

    protected function sendNoContentResponse(): JsonResponse
    {
        return response()->json(null, 204);
    }
}
