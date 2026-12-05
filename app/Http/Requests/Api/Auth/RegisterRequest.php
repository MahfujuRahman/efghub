<?php

namespace App\Http\Requests\Api\Auth;

use App\Enums\AccountTypeEnum;
use App\Support\ApplicationForm;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Sign-up step 3: name, password, terms, and the pre-check answers for the draft application.
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $type = AccountTypeEnum::tryFrom((string) $this->input('account_type')) ?? AccountTypeEnum::Individual;

        return [
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'verify_token' => ['required', 'string', 'size:64'],
            'name' => ['required', 'string', 'max:150'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers()->symbols()],
            'accept_terms' => ['required', 'accepted'],
            'account_type' => ['required', Rule::enum(AccountTypeEnum::class)],
            'precheck' => ['required', 'array'],
            ...ApplicationForm::precheckRules($type),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => __('This email already has a login. Please log in instead.'),
            'password.confirmed' => __('The two passwords do not match.'),
        ];
    }
}
