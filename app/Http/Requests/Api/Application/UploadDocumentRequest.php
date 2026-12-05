<?php

namespace App\Http\Requests\Api\Application;

use App\Enums\ApplicationDocumentTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * One KYC file: JPG, PNG or PDF (the selfie only JPG or PNG), at most 10 MB.
 */
class UploadDocumentRequest extends FormRequest
{
    public const MAX_KB = 10240;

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
            'document_type' => ['required', Rule::enum(ApplicationDocumentTypeEnum::class)],
            'file' => $this->input('document_type') === ApplicationDocumentTypeEnum::Selfie->value
                ? ['required', 'file', 'mimes:jpg,jpeg,png', 'max:'.self::MAX_KB]
                : ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:'.self::MAX_KB],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.mimes' => $this->input('document_type') === ApplicationDocumentTypeEnum::Selfie->value
                ? __('Please choose a JPG or PNG photo.')
                : __('Please choose a JPG, PNG or PDF file.'),
            'file.max' => __('This file is larger than 10 MB. Please choose a smaller one.'),
        ];
    }
}
