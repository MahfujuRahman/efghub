<?php

namespace App\Services\Admin;

use App\Repositories\SeoMetaRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SeoMetaService
{
    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function store(Request $request): array
    {
        $seoMeta = SeoMetaRepository::create($this->data($request));

        return ['type' => 'created', 'flashType' => 'success', 'message' => __('SEO settings saved.'), 'route' => route('admin.seo-meta.index'), 'data' => $seoMeta, 'delay' => 1000];
    }

    public function find(int $id): Model
    {
        return SeoMetaRepository::findOrFail($id);
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function update(Request $request, int $id): array
    {
        $seoMeta = SeoMetaRepository::update(SeoMetaRepository::findOrFail($id), $this->data($request));

        return ['type' => 'updated', 'flashType' => 'success', 'message' => __('SEO settings saved.'), 'route' => route('admin.seo-meta.index'), 'data' => $seoMeta, 'delay' => 1000];
    }

    public function destroy(int $id): void
    {
        SeoMetaRepository::findOrFail($id)->delete();
    }

    /**
     * @return array{page_key: mixed, meta_title: mixed, meta_description: mixed, meta_keywords: mixed, canonical_url: mixed}
     */
    private function data(Request $request): array
    {
        return [
            'page_key' => $request->page_key,
            'meta_title' => $request->meta_title ?: null,
            'meta_description' => $request->meta_description ?: null,
            'meta_keywords' => $request->meta_keywords ?: null,
            'canonical_url' => $request->canonical_url ?: null,
        ];
    }
}
