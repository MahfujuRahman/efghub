<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class AdminLoginRequest extends FormRequest
{
    /**
     * The sign-in form is open to anyone who can reach it; the address check,
     * the lock and the credentials are checked by AuthService.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * No "is this email registered" rule: a wrong email gets the same answer as a wrong password.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', Password::min(6)],
        ];
    }
}
