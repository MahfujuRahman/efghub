<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminLoginRequest;
use App\Services\Admin\AuthService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function index(): View
    {
        return view('admin.auth.login');
    }

    public function authenticate(AdminLoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated(), (string) $request->ip(), $request->userAgent());
        if ($result['type'] === 'success') {
            $request->session()->regenerate();
        }

        $response = $this->responseReturn(
            type: $result['type'],
            flashType: '',
            res: $result['message'],
            route: $result['route'],
            data: $result['data'],
            delay: 1000
        );

        if (! empty($result['locked'])) {
            $response->setStatusCode(429)->header('Retry-After', (string) $result['retry_after']);
        }

        return $response;
    }

    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        $result = $this->authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // The header's Sign out is a plain link, so a browser visit goes straight to the sign-in page.
        if (! $request->expectsJson()) {
            return redirect($result['route']);
        }

        return $this->responseReturn(
            type: $result['type'],
            flashType: '',
            res: $result['message'],
            route: $result['route'],
            data: $result['data'],
            delay: 1000
        );
    }
}
