<?php

namespace App\Http\Requests\Cms;

use App\Enums\PageStatusEnum;
use App\Support\AdminPermissions;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Create and edit a CMS page (same rules for both).
 */
class PageRequest extends FormRequest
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
     * The address must be free: a taken one used to become "privacy-2" silently, which the website never finds.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('pages', 'slug')->ignore($this->route('id'))->whereNull('deleted_at')],
            'content' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(PageStatusEnum::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.regex' => __('Use small letters, numbers and dashes only, e.g. privacy-policy.'),
            'slug.unique' => __('Another page already uses this address.'),
        ];
    }
}
