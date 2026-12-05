<?php

namespace App\Services\Api\V1;

use App\Enums\AccountTypeEnum;
use App\Enums\ApplicationDocumentTypeEnum;
use App\Enums\ApplicationStatusEnum;
use App\Enums\MediaTypeEnum;
use App\Http\Resources\AccountApplicationResource;
use App\Mail\ApplicationSubmittedMail;
use App\Models\AccountApplication;
use App\Models\ApplicationDocument;
use App\Models\User;
use App\Repositories\AccountApplicationRepository;
use App\Repositories\ApplicationDocumentRepository;
use App\Repositories\AuditLogRepository;
use App\Repositories\BrandingSettingRepository;
use App\Repositories\KycFileRepository;
use App\Repositories\PageRepository;
use App\Support\ApplicationForm;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * The customer's own account application (Phase 04): pre-check answers, step answers,
 * KYC documents, e-signature and submit. Every method takes the signed-in customer and
 * only ever reaches their own application; another customer's id is "not found".
 */
class ApplicationService
{
    /**
     * CMS page holding the agreement the customer signs (decision D10: placeholder text).
     */
    public const AGREEMENT_SLUG = 'account-agreement';

    public const CONSENT_TEXT = 'I have read the account agreement. I confirm that the information and documents I gave are true and complete, and I sign this agreement electronically.';

    public const MAX_OTHER_DOCUMENTS = 5;

    public function current(User $user): ?AccountApplicationResource
    {
        $application = AccountApplicationRepository::latestFor($user);

        return $application ? new AccountApplicationResource($application) : null;
    }

    /**
     * A signed-in customer starting from /apply: one open application at a time.
     */
    public function start(User $user, AccountTypeEnum $type, array $precheck): AccountApplicationResource
    {
        if (AccountApplicationRepository::hasOpenApplication($user)) {
            throw ValidationException::withMessages(['account_type' => [__('You already have an application. Please continue that one.')]]);
        }

        $application = DB::transaction(function () use ($user, $type, $precheck): AccountApplication {
            $application = AccountApplicationRepository::create([
                'user_id' => $user->id,
                'type' => $type,
                'status' => ApplicationStatusEnum::Draft,
                'data' => ['precheck' => $precheck],
            ]);
            $application->statusHistories()->create(['to_status' => ApplicationStatusEnum::Draft, 'actor_type' => 'user', 'actor_id' => $user->id]);

            return $application;
        });

        AuditLogRepository::recordUser('application.started', $user, $application, ['account_type' => $type->value]);

        return new AccountApplicationResource($application->load(['documents.media', 'signature']));
    }

    public function findDraft(User $user, int $id): AccountApplication
    {
        $application = $this->find($user, $id);

        if (! $application->isDraft()) {
            throw new HttpException(409, __('This application has been submitted and can no longer be changed.'));
        }

        return $application;
    }

    /**
     * Saves one step's answers (only the keys its rules allow) and remembers the next step.
     * The remembered step only moves forward, so editing an earlier step from Review does
     * not make the customer go through the later steps again.
     *
     * @param  array<string, mixed>  $answers
     */
    public function saveStep(AccountApplication $application, string $step, array $answers): AccountApplicationResource
    {
        $allowed = array_unique(array_map(fn (string $key): string => explode('.', $key)[0], array_keys(ApplicationForm::stepRules($application->type, $step))));
        $steps = ApplicationForm::steps($application->type);
        $reached = (int) array_search($application->current_step, $steps, true);
        $next = $steps[max($reached, array_search($step, $steps, true) + 1)] ?? $step;

        $data = (array) $application->data;
        $data[$step] = Arr::only($answers, $allowed);

        if ($step === 'documents') {
            $this->ensureDocumentsUploaded($application, $data);
        }

        AccountApplicationRepository::update($application, ['data' => $data, 'current_step' => $next]);

        return new AccountApplicationResource($application->load(['documents.media', 'signature']));
    }

    /**
     * Stores an encrypted KYC file. A new file of the same type replaces the old one,
     * except "other", which may hold a few files.
     */
    public function uploadDocument(User $user, AccountApplication $application, ApplicationDocumentTypeEnum $type, UploadedFile $file): AccountApplicationResource
    {
        if ($type === ApplicationDocumentTypeEnum::Other) {
            if ($application->documents->where('document_type', $type)->count() >= self::MAX_OTHER_DOCUMENTS) {
                throw ValidationException::withMessages(['file' => [__('You can add up to :count other documents.', ['count' => self::MAX_OTHER_DOCUMENTS])]]);
            }
        } elseif ($old = ApplicationDocumentRepository::findByType($application->id, $type->value)) {
            $this->removeDocument($old);
        }

        $media = KycFileRepository::store($file);
        $document = $application->documents()->create(['media_id' => $media->id, 'document_type' => $type]);

        AuditLogRepository::recordUser('application.document_uploaded', $user, $document, ['document_type' => $type->value]);

        return new AccountApplicationResource($application->load(['documents.media', 'signature']));
    }

    public function deleteDocument(User $user, AccountApplication $application, int $documentId): AccountApplicationResource
    {
        $document = ApplicationDocumentRepository::findForApplication($application->id, $documentId) ?? throw new NotFoundHttpException;

        $this->removeDocument($document);
        AuditLogRepository::recordUser('application.document_removed', $user, $application, ['document_type' => $document->document_type->value]);

        return new AccountApplicationResource($application->load(['documents.media', 'signature']));
    }

    /**
     * One of the customer's own files, decrypted.
     *
     * @return array{content: string, mime: string, name: string}
     */
    public function documentFile(User $user, int $applicationId, int $documentId): array
    {
        $application = $this->find($user, $applicationId);
        $document = ApplicationDocumentRepository::findForApplication($application->id, $documentId);
        $content = $document?->media ? KycFileRepository::contents($document->media) : null;

        if ($content === null) {
            throw new NotFoundHttpException;
        }

        return ['content' => $content, 'mime' => KycFileRepository::mime($document->media), 'name' => (string) $document->media->original_file];
    }

    /**
     * The agreement text to read before signing.
     *
     * @return array{title: string, content: string, version: string, consent_text: string}
     */
    public function agreement(): array
    {
        $page = PageRepository::findPublishedBySlug(self::AGREEMENT_SLUG);

        if (! $page) {
            throw new HttpException(503, __('The account agreement is not available at the moment. Please try again later.'));
        }

        return [
            'title' => $page->title,
            'content' => (string) $page->content,
            'version' => $page->updated_at->format('Y-m-d H:i:s'),
            'consent_text' => self::CONSENT_TEXT,
        ];
    }

    /**
     * Signs the agreement and submits the application in one go: nothing is submitted
     * unsigned, and nothing is signed while a step or document is missing.
     */
    public function submit(Request $request, User $user, AccountApplication $application): AccountApplicationResource
    {
        $missing = ApplicationForm::missing($application);

        if ($missing !== []) {
            throw ValidationException::withMessages(['missing' => $missing]);
        }

        $agreement = $this->agreement();

        if ($request->string('agreement_version')->toString() !== $agreement['version']) {
            throw ValidationException::withMessages(['agreement_version' => [__('The agreement was updated while you were reading it. Please read it again before signing.')]]);
        }

        $signaturePng = $this->decodeSignature($request->string('signature')->toString());

        DB::transaction(function () use ($request, $user, $application, $agreement, $signaturePng): void {
            $signatureMedia = KycFileRepository::storeContent($signaturePng, 'signature.png', 'image/png', MediaTypeEnum::Image, 'signatures');

            $signature = $application->signature()->create([
                'user_id' => $user->id,
                'agreement_version' => $agreement['version'],
                'agreement_hash' => hash('sha256', $agreement['content']),
                'agreement_text' => $agreement['content'],
                'signer_name' => $request->string('signer_name')->squish()->toString(),
                'signature_media_id' => $signatureMedia->id,
                'consent_text' => self::CONSENT_TEXT,
                'signed_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
            ]);

            AccountApplicationRepository::moveTo($application, ApplicationStatusEnum::Submitted, 'user', $user->id, extra: [
                'reference' => 'APP-'.now()->format('Y').'-'.str_pad((string) $application->id, 6, '0', STR_PAD_LEFT),
                'submitted_at' => now(),
                'current_step' => null,
            ]);

            // Font subsetting keeps the PDF small (the whole font would add about 1 MB).
            $pdf = Pdf::setOption(['enable_font_subsetting' => true])->loadView('pdf.signed-agreement', [
                'siteName' => BrandingSettingRepository::config()['site_name'],
                'application' => $application,
                'user' => $user,
                'signature' => $signature,
                'agreementTitle' => $agreement['title'],
                'signatureImage' => 'data:image/png;base64,'.base64_encode($signaturePng),
            ])->output();

            $pdfMedia = KycFileRepository::storeContent($pdf, 'signed-agreement-'.$application->reference.'.pdf', 'application/pdf', MediaTypeEnum::Pdf, 'signed');
            $signature->update(['pdf_media_id' => $pdfMedia->id]);
        });

        AuditLogRepository::recordUser('application.signed_and_submitted', $user, $application, ['reference' => $application->reference, 'agreement_version' => $agreement['version']]);
        Mail::to($user->email)->queue(new ApplicationSubmittedMail($user->name, (string) $application->reference, $application->type->label()));

        return new AccountApplicationResource($application->load(['documents.media', 'signature']));
    }

    /**
     * The customer's signed copy (PDF), decrypted.
     *
     * @return array{content: string, mime: string, name: string}
     */
    public function signedCopy(User $user, int $applicationId): array
    {
        $media = $this->find($user, $applicationId)->signature?->pdfMedia;
        $content = $media ? KycFileRepository::contents($media) : null;

        if ($content === null) {
            throw new NotFoundHttpException;
        }

        return ['content' => $content, 'mime' => 'application/pdf', 'name' => (string) $media->original_file];
    }

    public function find(User $user, int $id): AccountApplication
    {
        return AccountApplicationRepository::findOwned($user, $id) ?? throw new NotFoundHttpException;
    }

    /**
     * The documents step is only complete once every required file is uploaded (which
     * files depends on the ID type just chosen).
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureDocumentsUploaded(AccountApplication $application, array $data): void
    {
        $preview = $application->replicate()->forceFill(['data' => $data])->setRelation('documents', $application->documents);
        $missing = array_values(array_filter(ApplicationForm::missing($preview), fn (string $item): bool => str_starts_with($item, 'document:')));

        if ($missing !== []) {
            throw ValidationException::withMessages(['documents' => [__('Please upload every required document.')], 'missing' => $missing]);
        }
    }

    private function removeDocument(ApplicationDocument $document): void
    {
        $media = $document->media;
        $document->delete();

        if ($media) {
            KycFileRepository::delete($media);
        }
    }

    /**
     * The drawn signature, sent as a PNG data URL by the signature pad.
     */
    private function decodeSignature(string $dataUrl): string
    {
        $png = base64_decode(substr($dataUrl, strlen('data:image/png;base64,')), true);
        $info = $png ? @getimagesizefromstring($png) : false;

        if (! $info || $info['mime'] !== 'image/png') {
            throw ValidationException::withMessages(['signature' => [__('Please draw your signature again.')]]);
        }

        return $png;
    }
}
