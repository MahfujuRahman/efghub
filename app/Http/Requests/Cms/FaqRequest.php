<?php

namespace App\Http\Requests\Cms;

use App\Enums\FaqCategoryEnum;
use App\Enums\StatusEnum;
use App\Support\AdminPermissions;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Create and edit an FAQ (same rules for both).
 */
class FaqRequest extends FormRequest
{
    /**
     * The admin needs the permission this route asks for (AdminPermissions::forRoute()).
     */
    public function authorize(): bool
    {
        $permission = AdminPermissions::forRoute($this->route()?->getName());

        return $permission !== null && ($this->user('admin')?->can($permission) ?? false);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'category' => ['required', Rule::enum(FaqCategoryEnum::class)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::enum(StatusEnum::class)],
        ];
    }
}
