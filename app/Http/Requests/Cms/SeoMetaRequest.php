<?php

namespace App\Http\Requests\Cms;

use App\Support\AdminPermissions;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Create and edit the SEO meta of one website route (same rules for both).
 */
class SeoMetaRequest extends FormRequest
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
            'page_key' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('seo_metas', 'page_key')->ignore($this->route('id'))],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'page_key.regex' => __('Use small letters, numbers and dashes only, e.g. home or open-account.'),
        ];
    }
}
