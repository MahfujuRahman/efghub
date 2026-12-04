<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\SeoMetaDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\SeoMetaRequest;
use App\Services\Admin\SeoMetaService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * SEO title, description and canonical per website route (page_key) — thin HTTP
 * layer, business logic lives in SeoMetaService.
 */
class SeoMetaController extends Controller
{
    public function __construct(private readonly SeoMetaService $seoMetaService) {}

    public function index(SeoMetaDataTable $dataTable): JsonResponse|View|Response
    {
        return $dataTable->render('admin.cms.seo-meta.index', ['title' => 'SEO']);
    }

    public function create(): View
    {
        return view('admin.cms.seo-meta.create', ['title' => 'Create SEO meta']);
    }

    public function store(SeoMetaRequest $request): JsonResponse
    {
        $result = $this->seoMetaService->store($request);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function edit(int $id): View
    {
        $seoMeta = $this->seoMetaService->find($id);

        return view('admin.cms.seo-meta.edit', ['title' => 'Edit SEO meta', 'seoMeta' => $seoMeta]);
    }

    public function update(SeoMetaRequest $request, int $id): JsonResponse
    {
        $result = $this->seoMetaService->update($request, $id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->seoMetaService->destroy($id);

        return $this->responseReturn(type: 'deleted', flashType: 'success', res: 'SEO meta deleted successfully', route: route('admin.seo-meta.index'), data: null, delay: 800);
    }
}
