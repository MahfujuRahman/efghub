<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\Auth\ForgotPasswordRequest;
use App\Http\Requests\Api\Auth\ResetPasswordRequest;
use App\Http\Requests\Api\Auth\VerifyCodeRequest;
use App\Services\Api\V1\Auth\PasswordResetService;
use Illuminate\Http\JsonResponse;

class PasswordResetController extends ApiController
{
    public function __construct(private readonly PasswordResetService $passwordResetService) {}

    /**
     * Same answer whether or not the email has an account.
     */
    public function forgot(ForgotPasswordRequest $request): JsonResponse
    {
        $code = $this->passwordResetService->forgot($request->string('email')->toString());

        return $this->respondOk(app()->environment('local') && $code ? ['dev_code' => $code] : null, __('If this email has an account, we have sent it a 6-digit code.'));
    }

    public function verify(VerifyCodeRequest $request): JsonResponse
    {
        return $this->respondOk($this->passwordResetService->verify($request->string('email')->toString(), $request->string('code')->toString()));
    }

    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        $this->passwordResetService->reset($request);

        return $this->respondOk(null, __('Your password is changed. Please log in.'));
    }
}
