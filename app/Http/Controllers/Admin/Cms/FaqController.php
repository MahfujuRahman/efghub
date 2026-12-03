<?php

namespace App\Http\Controllers\Admin\Cms;

use App\DataTables\Admin\FaqDataTable;
use App\Enums\FaqCategoryEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\FaqRequest;
use App\Services\Admin\Cms\FaqService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class FaqController extends Controller
{
    public function __construct(private readonly FaqService $faqService) {}

    public function index(FaqDataTable $dataTable): JsonResponse|View|Response
    {
        return $dataTable->render('admin.cms.faq.index', ['title' => 'FAQs', 'categories' => FaqCategoryEnum::options()]);
    }

    public function create(): View
    {
        return view('admin.cms.faq.create', ['title' => 'Create FAQ', 'categories' => FaqCategoryEnum::options()]);
    }

    public function store(FaqRequest $request): JsonResponse
    {
        $result = $this->faqService->store($request);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function edit(int $id): View
    {
        $faq = $this->faqService->find($id);

        return view('admin.cms.faq.edit', ['title' => 'Edit FAQ', 'faq' => $faq, 'categories' => FaqCategoryEnum::options()]);
    }

    public function update(FaqRequest $request, int $id): JsonResponse
    {
        $result = $this->faqService->update($request, $id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function statusUpdate(int $id): JsonResponse
    {
        $result = $this->faqService->changeStatus($id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->faqService->destroy($id);

        return $this->responseReturn(type: 'deleted', flashType: 'success', res: 'FAQ deleted successfully', route: route('admin.faq.index'), data: null, delay: 800);
    }
}
