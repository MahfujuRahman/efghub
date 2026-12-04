<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\HeaderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Backs the topbar's live pieces: the alert bell and the global search box.
 */
class HeaderController extends Controller
{
    public function __construct(private readonly HeaderService $headerService) {}

    public function alerts(): JsonResponse
    {
        return response()->json($this->headerService->alerts());
    }

    public function search(Request $request): JsonResponse
    {
        return response()->json(['groups' => $this->headerService->search($request)]);
    }
}
