<?php

namespace App\Http\Resources;

use App\Models\Page;
use App\Support\SafeHtml;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Page
 */
class PageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            // Admin-written HTML; cleaned on save and again here because the website renders it as HTML.
            'content' => SafeHtml::clean($this->content),
            'updated_at' => $this->updated_at?->toIso8601ZuluString(),
        ];
    }
}
