<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Requests\Api\Auth\SendCodeRequest;
use App\Http\Requests\Api\Auth\VerifyCodeRequest;
use App\Services\Api\V1\Auth\RegistrationService;
use Illuminate\Http\JsonResponse;

/**
 * Account opening, email first: send code → check code → name, password and terms.
 */
class RegistrationController extends ApiController
{
    public function __construct(private readonly RegistrationService $registrationService) {}

    public function sendCode(SendCodeRequest $request): JsonResponse
    {
        $code = $this->registrationService->sendCode($request->string('email')->toString());

        // On a local dev machine the code is also shown, so sign-up works without a mail server.
        return $this->respondOk(app()->environment('local') ? ['dev_code' => $code] : null, __('We have sent a 6-digit code to your email.'));
    }

    public function verifyCode(VerifyCodeRequest $request): JsonResponse
    {
        return $this->respondOk($this->registrationService->verifyCode($request->string('email')->toString(), $request->string('code')->toString()), __('Your email is confirmed.'));
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        return $this->respondCreated($this->registrationService->register($request), __('Your login is ready. Let us continue with your application.'));
    }
}
