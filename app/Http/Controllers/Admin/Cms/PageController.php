<?php

namespace App\Http\Controllers\Admin\Cms;

use App\DataTables\Admin\PageDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\PageRequest;
use App\Services\Admin\Cms\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PageController extends Controller
{
    public function __construct(private readonly PageService $pageService) {}

    public function index(PageDataTable $dataTable): JsonResponse|View|Response
    {
        return $dataTable->render('admin.cms.page.index', ['title' => 'Pages']);
    }

    public function create(): View
    {
        return view('admin.cms.page.create', ['title' => 'Create Page', 'websitePages' => $this->pageService->websitePages()]);
    }

    public function store(PageRequest $request): JsonResponse
    {
        $result = $this->pageService->store($request);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function edit(int $id): View
    {
        $page = $this->pageService->find($id);

        return view('admin.cms.page.edit', ['title' => 'Edit Page', 'page' => $page, 'websitePages' => $this->pageService->websitePages()]);
    }

    public function update(PageRequest $request, int $id): JsonResponse
    {
        $result = $this->pageService->update($request, $id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function statusUpdate(int $id): JsonResponse
    {
        $result = $this->pageService->changeStatus($id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->pageService->destroy($id);

        return $this->responseReturn(type: 'deleted', flashType: 'success', res: 'Page deleted successfully', route: route('admin.page.index'), data: null, delay: 800);
    }
}
