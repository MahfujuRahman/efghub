<?php

namespace App\Http\Requests\Api\Application;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Sign and submit: the agreement was read, consent given, name typed and signature drawn.
 */
class SubmitApplicationRequest extends FormRequest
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
        return [
            'agreement_version' => ['required', 'string', 'max:40'],
            'agreement_read' => ['required', 'accepted'],
            'consent' => ['required', 'accepted'],
            'signer_name' => ['required', 'string', 'max:150'],
            'signature' => ['required', 'string', 'starts_with:data:image/png;base64,', 'max:700000'],
        ];
    }
}
