<?php

namespace App\Http\Requests\Cms;

use App\Support\AdminPermissions;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class HomePageUpdateRequest extends FormRequest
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
            'help_heading' => ['nullable', 'string', 'max:120'],
            'products_heading' => ['nullable', 'string', 'max:120'],
            'services_heading' => ['nullable', 'string', 'max:120'],
            'fraud_heading' => ['nullable', 'string', 'max:120'],
            'fraud_notice' => ['nullable', 'string', 'max:1000'],
            'fraud_link_label' => ['nullable', 'string', 'max:60'],
        ];
    }
}
