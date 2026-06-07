<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/// Trait for standardized API responses
trait ApiResponseTrait
{
    // Standardized success response
    protected function successResponse(
        string $message = 'Success',
        mixed $data = [],
        int $status = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    // Standardized error response
    protected function errorResponse(
        string $message = 'Error',
        mixed $errors = [],
        int $status = 500
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $status);
    }
}