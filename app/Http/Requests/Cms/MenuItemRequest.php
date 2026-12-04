<?php

namespace App\Http\Requests\Cms;

use App\Enums\MenuLocationEnum;
use App\Enums\StatusEnum;
use App\Models\MenuItem;
use App\Support\AdminPermissions;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuItemRequest extends FormRequest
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
     * A site path ("/faq", not "//host"), or an https, mailto or tel link — nothing a browser could run.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'location' => ['required', Rule::enum(MenuLocationEnum::class)],
            'label' => ['required', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:255', 'regex:~^(/(?![/\\\\])\S*|https?://\S+|mailto:\S+|tel:[+\d\s()-]+)$~i'],
            'icon' => ['nullable', Rule::in(MenuItem::ICONS)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::enum(StatusEnum::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'url.regex' => __('Use a website path such as /faq, or a full https://, mailto: or tel: link.'),
        ];
    }
}
