<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\AccountTypeEnum;
use App\Enums\ApplicationDocumentTypeEnum;
use App\Http\Requests\Api\Application\StartApplicationRequest;
use App\Http\Requests\Api\Application\SubmitApplicationRequest;
use App\Http\Requests\Api\Application\UploadDocumentRequest;
use App\Services\Api\V1\ApplicationService;
use App\Support\ApplicationForm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

/**
 * The signed-in customer's account application (docs/api/applications.md).
 */
class ApplicationController extends ApiController
{
    public function __construct(private readonly ApplicationService $applicationService) {}

    public function current(Request $request): JsonResponse
    {
        return $this->respondOk($this->applicationService->current($request->user())?->resolve($request));
    }

    public function store(StartApplicationRequest $request): JsonResponse
    {
        $application = $this->applicationService->start($request->user(), AccountTypeEnum::from($request->string('account_type')->toString()), (array) $request->input('precheck'));

        return $this->respondCreated($application->resolve($request), __('Your application is started.'));
    }

    public function saveStep(Request $request, int $id, string $step): JsonResponse
    {
        $application = $this->applicationService->findDraft($request->user(), $id);

        if (! in_array($step, ApplicationForm::dataSteps($application->type), true)) {
            abort(404);
        }

        $answers = $request->validate(ApplicationForm::stepRules($application->type, $step));

        return $this->respondOk($this->applicationService->saveStep($application, $step, $answers)->resolve($request));
    }

    public function uploadDocument(UploadDocumentRequest $request, int $id): JsonResponse
    {
        $application = $this->applicationService->findDraft($request->user(), $id);
        $type = ApplicationDocumentTypeEnum::from($request->string('document_type')->toString());

        if (! in_array($type->value, ApplicationForm::allowedDocumentTypes($application->type), true)) {
            throw ValidationException::withMessages(['document_type' => [__('This document is not part of this application.')]]);
        }

        return $this->respondOk($this->applicationService->uploadDocument($request->user(), $application, $type, $request->file('file'))->resolve($request), __('Document uploaded.'));
    }

    public function deleteDocument(Request $request, int $id, int $documentId): JsonResponse
    {
        $application = $this->applicationService->findDraft($request->user(), $id);

        return $this->respondOk($this->applicationService->deleteDocument($request->user(), $application, $documentId)->resolve($request), __('Document removed.'));
    }

    /**
     * Streams one of the customer's own files, decrypted; never cached by the browser.
     */
    public function documentFile(Request $request, int $id, int $documentId): Response
    {
        return $this->fileResponse($this->applicationService->documentFile($request->user(), $id, $documentId), inline: true);
    }

    public function agreement(Request $request, int $id): JsonResponse
    {
        $this->applicationService->findDraft($request->user(), $id);

        return $this->respondOk($this->applicationService->agreement());
    }

    public function submit(SubmitApplicationRequest $request, int $id): JsonResponse
    {
        $application = $this->applicationService->findDraft($request->user(), $id);

        return $this->respondOk($this->applicationService->submit($request, $request->user(), $application)->resolve($request), __('Thank you. Your application is submitted.'));
    }

    public function signedCopy(Request $request, int $id): Response
    {
        return $this->fileResponse($this->applicationService->signedCopy($request->user(), $id), inline: false);
    }

    /**
     * @param  array{content: string, mime: string, name: string}  $file
     */
    private function fileResponse(array $file, bool $inline): Response
    {
        $disposition = ($inline ? 'inline' : 'attachment').'; filename="'.preg_replace('/[^A-Za-z0-9._ -]/', '_', basename($file['name'])).'"';

        return response($file['content'], 200, [
            'Content-Type' => $file['mime'],
            'Content-Disposition' => $disposition,
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
