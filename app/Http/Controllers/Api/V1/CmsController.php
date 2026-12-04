<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\ContactStoreRequest;
use App\Http\Resources\BannerResource;
use App\Http\Resources\FaqResource;
use App\Http\Resources\PageResource;
use App\Http\Resources\SeoMetaResource;
use App\Services\Api\V1\CmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Public website content (docs/api/cms.md): pages, FAQs, banners, menus, SEO meta and the contact form.
 */
class CmsController extends ApiController
{
    public function __construct(private readonly CmsService $cmsService) {}

    public function page(Request $request, string $slug): JsonResponse
    {
        $page = $this->cmsService->page($slug);

        if (! $page) {
            return $this->respondError(__('Page not found.'), 404);
        }

        return $this->respondOk((new PageResource($page))->resolve($request));
    }

    public function faqs(Request $request): JsonResponse
    {
        return $this->respondOk(FaqResource::collection($this->cmsService->faqs($request))->resolve($request));
    }

    public function banners(Request $request): JsonResponse
    {
        return $this->respondOk(BannerResource::collection($this->cmsService->banners($request))->resolve($request));
    }

    public function menus(): JsonResponse
    {
        return $this->respondOk($this->cmsService->menus());
    }

    public function seoMeta(Request $request, string $pageKey): JsonResponse
    {
        $seoMeta = $this->cmsService->seoMeta($pageKey);

        if (! $seoMeta) {
            return $this->respondError(__('SEO meta not found.'), 404);
        }

        return $this->respondOk((new SeoMetaResource($seoMeta))->resolve($request));
    }

    public function contact(ContactStoreRequest $request): JsonResponse
    {
        $this->cmsService->storeContactMessage($request);

        return $this->respondCreated(null, __('Thank you. We will get back to you shortly.'));
    }
}
