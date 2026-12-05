<?php

namespace App\Http\Requests\Api\Application;

use App\Enums\AccountTypeEnum;
use App\Support\ApplicationForm;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A signed-in customer starting an application from /apply.
 */
class StartApplicationRequest extends FormRequest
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
            'account_type' => ['required', Rule::enum(AccountTypeEnum::class)],
            'precheck' => ['required', 'array'],
            ...ApplicationForm::precheckRules($type),
        ];
    }
}
