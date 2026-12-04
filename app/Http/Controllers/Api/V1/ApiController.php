<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Base controller of the customer API (/api/v1), social-cart-app pattern. Every
 * answer uses one envelope:
 *   success → { success: true,  message, data }
 *   failure → { success: false, message, errors }
 */
abstract class ApiController extends Controller
{
    protected function respondOk(mixed $data = null, string $message = '', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function respondCreated(mixed $data = null, string $message = ''): JsonResponse
    {
        return $this->respondOk($data, $message, 201);
    }

    /**
     * @param  array<string, mixed>  $errors
     */
    protected function respondError(string $message, int $status = 400, array $errors = []): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => (object) $errors,
        ], $status);
    }
}
