<?php

namespace App\Services\Admin\Cms;

use App\Enums\StatusEnum;
use App\Repositories\FaqRepository;
use App\Support\SafeHtml;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class FaqService
{
    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function store(Request $request): array
    {
        $faq = FaqRepository::create([
            'question' => $request->question,
            'answer' => SafeHtml::clean($request->answer),
            'category' => $request->category,
            'sort_order' => $request->sort_order ?? 0,
            'status' => $request->status ?? StatusEnum::Active->value,
        ]);

        return ['type' => 'created', 'flashType' => 'success', 'message' => __('FAQ created successfully'), 'route' => route('admin.faq.index'), 'data' => $faq, 'delay' => 1000];
    }

    public function find(int $id): Model
    {
        return FaqRepository::findOrFail($id);
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function update(Request $request, int $id): array
    {
        $faq = FaqRepository::findOrFail($id);

        $faq = FaqRepository::update($faq, [
            'question' => $request->question,
            'answer' => SafeHtml::clean($request->answer),
            'category' => $request->category,
            'sort_order' => $request->sort_order ?? $faq->sort_order,
            'status' => $request->status ?? $faq->status,
        ]);

        return ['type' => 'updated', 'flashType' => 'success', 'message' => __('FAQ updated successfully'), 'route' => route('admin.faq.index'), 'data' => $faq, 'delay' => 1000];
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function changeStatus(int $id): array
    {
        $faq = FaqRepository::findOrFail($id);

        FaqRepository::update($faq, [
            'status' => $faq->status === StatusEnum::Active ? StatusEnum::Inactive : StatusEnum::Active,
        ]);

        return ['type' => 'change', 'flashType' => 'success', 'message' => __('FAQ status changed successfully'), 'route' => '', 'data' => null, 'delay' => 1000];
    }

    public function destroy(int $id): void
    {
        FaqRepository::findOrFail($id)->delete();
    }
}
