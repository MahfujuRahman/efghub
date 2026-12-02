<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeController extends ApiController
{
    /**
     * The signed-in customer, for the SPA's auth store and route guards.
     */
    public function show(Request $request): JsonResponse
    {
        return $this->respondOk((new UserResource($request->user()))->resolve($request));
    }
}
