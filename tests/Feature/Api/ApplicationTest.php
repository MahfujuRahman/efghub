<?php

use App\Enums\ApplicationStatusEnum;
use App\Enums\PageStatusEnum;
use App\Mail\ApplicationSubmittedMail;
use App\Models\AccountApplication;
use App\Models\ApplicationDocument;
use App\Models\ApplicationSignature;
use App\Models\Page;
use App\Models\User;
use App\Repositories\KycFileRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;

/**
 * The customer's own application: steps, encrypted KYC files, sign and submit.
 */
beforeEach(function (): void {
    Storage::fake(KycFileRepository::DISK);
    Storage::fake('public');
    Mail::fake();
    Page::factory()->create(['slug' => 'account-agreement', 'title' => 'Account agreement', 'content' => '<p>Agreement text</p>', 'status' => PageStatusEnum::Published]);
});

function signaturePng(): string
{
    $image = imagecreatetruecolor(40, 20);
    ob_start();
    imagepng($image);

    return 'data:image/png;base64,'.base64_encode((string) ob_get_clean());
}

function uploadDocument(AccountApplication $application, string $type, ?UploadedFile $file = null): TestResponse
{
    return test()->post("/api/v1/applications/{$application->id}/documents", [
        'document_type' => $type,
        'file' => $file ?? UploadedFile::fake()->image($type.'.jpg'),
    ], ['Accept' => 'application/json']);
}

function submitPayload(array $overrides = []): array
{
    return [
        'agreement_version' => Page::query()->where('slug', 'account-agreement')->sole()->updated_at->format('Y-m-d H:i:s'),
        'agreement_read' => true,
        'consent' => true,
        'signer_name' => 'Alex Example',
        'signature' => signaturePng(),
        ...$overrides,
    ];
}

it('returns no application before one is started, and starts one from the pre-check', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user, 'web');

    $this->getJson('/api/v1/applications/current')->assertOk()->assertJsonPath('data', null);

    $this->postJson('/api/v1/applications', ['account_type' => 'corporate', 'precheck' => [
        'country_of_incorporation' => 'DE', 'legal_form' => 'limited_company', 'held_by_company' => 'no', 'is_registered' => true,
    ]])->assertCreated()->assertJsonPath('data.type', 'corporate')->assertJsonPath('data.steps.0', 'company');

    $this->postJson('/api/v1/applications', ['account_type' => 'individual', 'precheck' => ['country_of_residence' => 'GB', 'nationality' => 'GB', 'is_adult' => true]])
        ->assertUnprocessable()->assertJsonValidationErrors(['account_type']);
});

it('saves a step, keeps only its own fields and moves on to the next step', function (): void {
    $application = AccountApplication::factory()->create();
    $this->actingAs($application->user, 'web');

    $this->putJson("/api/v1/applications/{$application->id}/steps/personal", [
        'full_name' => 'Alex Example', 'date_of_birth' => '1990-04-01', 'nationality' => 'GB', 'country_of_residence' => 'GB',
        'mobile' => '+44 20 0000 0000', 'occupation' => 'Engineer', 'is_admin' => true,
    ])->assertOk()->assertJsonPath('data.current_step', 'address');

    $application->refresh();
    expect($application->section('personal'))->toHaveKey('full_name', 'Alex Example')->not->toHaveKey('is_admin');
});

it('keeps the furthest step reached when an earlier step is edited again', function (): void {
    $application = AccountApplication::factory()->completed()->create();
    $this->actingAs($application->user, 'web');

    $this->putJson("/api/v1/applications/{$application->id}/steps/personal", [
        'full_name' => 'Alex Changed', 'date_of_birth' => '1990-04-01', 'nationality' => 'GB', 'country_of_residence' => 'GB',
        'mobile' => '+44 20 0000 0000', 'occupation' => 'Engineer',
    ])->assertOk()->assertJsonPath('data.current_step', 'review');

    expect($application->refresh()->section('personal'))->toHaveKey('full_name', 'Alex Changed');
});

it('validates each step', function (): void {
    $application = AccountApplication::factory()->create();
    $this->actingAs($application->user, 'web');

    $this->putJson("/api/v1/applications/{$application->id}/steps/personal", ['full_name' => '', 'date_of_birth' => now()->subYears(10)->toDateString()])
        ->assertUnprocessable()->assertJsonValidationErrors(['full_name', 'date_of_birth', 'nationality']);
    $this->putJson("/api/v1/applications/{$application->id}/steps/company", [])->assertNotFound();
});

it('keeps the answers encrypted in the database', function (): void {
    $application = AccountApplication::factory()->completed()->create();

    $raw = DB::table('account_applications')->where('id', $application->id)->value('data');

    expect($raw)->not->toContain('Alex Example')->not->toContain('X1234567');
});

it('stores KYC files encrypted on the private disk and serves them only to their owner', function (): void {
    $application = AccountApplication::factory()->create();
    $this->actingAs($application->user, 'web');

    uploadDocument($application, 'id_front', UploadedFile::fake()->createWithContent('passport.jpg', 'RAW-ID-IMAGE'))->assertOk();

    $document = ApplicationDocument::query()->with('media')->sole();
    $stored = Storage::disk('kyc')->get($document->media->src);
    expect($document->media->storage)->toBe('kyc')
        ->and($stored)->not->toContain('RAW-ID-IMAGE')
        ->and(Storage::disk('public')->allFiles())->toBe([]);

    $this->get("/api/v1/applications/{$application->id}/documents/{$document->id}")
        ->assertOk()->assertHeader('Cache-Control', 'no-store, private');
    expect($this->get("/api/v1/applications/{$application->id}/documents/{$document->id}")->getContent())->toBe('RAW-ID-IMAGE');

    $this->app['auth']->forgetGuards();
    $this->actingAs(User::factory()->create(), 'web')
        ->getJson("/api/v1/applications/{$application->id}/documents/{$document->id}")->assertNotFound();

    $this->app['auth']->forgetGuards();
    auth('web')->logout();
    $this->getJson("/api/v1/applications/{$application->id}/documents/{$document->id}")->assertUnauthorized();
});

it('replaces a document of the same type and refuses wrong file types', function (): void {
    $application = AccountApplication::factory()->create();
    $this->actingAs($application->user, 'web');

    uploadDocument($application, 'selfie')->assertOk();
    uploadDocument($application, 'selfie')->assertOk();
    expect(ApplicationDocument::query()->count())->toBe(1)
        ->and(Storage::disk('kyc')->allFiles())->toHaveCount(1);

    uploadDocument($application, 'selfie', UploadedFile::fake()->create('selfie.pdf', 10, 'application/pdf'))
        ->assertUnprocessable()->assertJsonValidationErrors(['file' => 'Please choose a JPG or PNG photo.']);
    uploadDocument($application, 'id_front', UploadedFile::fake()->create('id.exe', 10, 'application/x-msdownload'))
        ->assertUnprocessable()->assertJsonValidationErrors(['file' => 'Please choose a JPG, PNG or PDF file.']);
    uploadDocument($application, 'company_registration')->assertUnprocessable()->assertJsonValidationErrors(['document_type']);
});

it('does not finish the documents step until the required files are uploaded', function (): void {
    $application = AccountApplication::factory()->create();
    $this->actingAs($application->user, 'web');
    $idDetails = ['id_type' => 'national_id', 'id_number' => 'N123', 'id_issuing_country' => 'FR', 'id_expiry_date' => now()->addYear()->toDateString()];

    $this->putJson("/api/v1/applications/{$application->id}/steps/documents", $idDetails)
        ->assertUnprocessable()->assertJsonValidationErrors(['documents']);

    foreach (['id_front', 'id_back', 'selfie', 'proof_of_address'] as $type) {
        uploadDocument($application, $type)->assertOk();
    }

    $this->putJson("/api/v1/applications/{$application->id}/steps/documents", $idDetails)->assertOk();
});

it('signs and submits: reference, status history, evidence, signed PDF and email', function (): void {
    $application = AccountApplication::factory()->completed()->create();
    $this->actingAs($application->user, 'web');
    foreach (['id_front', 'selfie', 'proof_of_address'] as $type) {
        uploadDocument($application, $type)->assertOk();
    }

    $this->getJson("/api/v1/applications/{$application->id}/agreement")->assertOk()->assertJsonPath('data.content', '<p>Agreement text</p>');

    $this->postJson("/api/v1/applications/{$application->id}/submit", submitPayload())
        ->assertOk()
        ->assertJsonPath('data.status', 'submitted')
        ->assertJsonPath('data.editable', false);

    $application->refresh();
    expect($application->status)->toBe(ApplicationStatusEnum::Submitted)
        ->and($application->reference)->toStartWith('APP-')
        ->and($application->statusHistories()->pluck('to_status')->map->value->all())->toBe(['submitted']);

    $signature = $application->signature;
    expect($signature->agreement_hash)->toBe(hash('sha256', '<p>Agreement text</p>'))
        ->and($signature->signer_name)->toBe('Alex Example')
        ->and($signature->ip_address)->not->toBeEmpty()
        ->and($signature->pdf_media_id)->not->toBeNull();

    $pdf = $this->get("/api/v1/applications/{$application->id}/signed-copy")->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect($pdf->getContent())->toStartWith('%PDF');

    Mail::assertQueued(ApplicationSubmittedMail::class, fn (ApplicationSubmittedMail $mail): bool => $mail->reference === $application->reference);

    $this->putJson("/api/v1/applications/{$application->id}/steps/personal", [])->assertConflict();
    uploadDocument($application, 'selfie')->assertConflict();
});

it('names the company the representative signs for in the corporate signed copy', function (): void {
    $application = AccountApplication::factory()->corporate()->create([
        'reference' => 'APP-2026-000009',
        'data' => ['company' => ['company_name' => 'Demo Trading Ltd', 'registration_number' => 'CHE-123.456.789']],
    ]);
    $signature = new ApplicationSignature([
        'signer_name' => 'Robin Example', 'agreement_version' => '2026-12-05 09:00:00', 'agreement_hash' => str_repeat('a', 64),
        'agreement_text' => '<p>Agreement text</p>', 'consent_text' => 'I agree.', 'signed_at' => now(), 'ip_address' => '127.0.0.1', 'user_agent' => 'Test',
    ]);

    $html = view('pdf.signed-agreement', [
        'siteName' => 'Site', 'application' => $application, 'user' => $application->user, 'signature' => $signature,
        'agreementTitle' => 'Account agreement', 'signatureImage' => signaturePng(),
    ])->render();

    expect($html)->toContain('Robin Example, on behalf of Demo Trading Ltd')->toContain('CHE-123.456.789');
});

it('refuses to submit while a step or document is missing, or unsigned', function (): void {
    $application = AccountApplication::factory()->completed()->create();
    $this->actingAs($application->user, 'web');

    $this->postJson("/api/v1/applications/{$application->id}/submit", submitPayload())
        ->assertUnprocessable()->assertJsonValidationErrors(['missing']);

    foreach (['id_front', 'selfie', 'proof_of_address'] as $type) {
        uploadDocument($application, $type)->assertOk();
    }

    $this->postJson("/api/v1/applications/{$application->id}/submit", submitPayload(['consent' => false, 'signature' => '']))
        ->assertUnprocessable()->assertJsonValidationErrors(['consent', 'signature']);
    $this->postJson("/api/v1/applications/{$application->id}/submit", submitPayload(['signature' => 'data:image/png;base64,bm90IGFuIGltYWdl']))
        ->assertUnprocessable()->assertJsonValidationErrors(['signature']);
    $this->postJson("/api/v1/applications/{$application->id}/submit", submitPayload(['agreement_version' => '2000-01-01 00:00:00']))
        ->assertUnprocessable()->assertJsonValidationErrors(['agreement_version']);

    expect($application->refresh()->status)->toBe(ApplicationStatusEnum::Draft);
});

it('never shows or changes another customer\'s application', function (): void {
    $application = AccountApplication::factory()->completed()->create();
    $this->actingAs(User::factory()->create(), 'web');

    $this->putJson("/api/v1/applications/{$application->id}/steps/personal", [])->assertNotFound();
    $this->postJson("/api/v1/applications/{$application->id}/submit", submitPayload())->assertNotFound();
    $this->getJson("/api/v1/applications/{$application->id}/signed-copy")->assertNotFound();
    $this->getJson('/api/v1/applications/current')->assertJsonPath('data', null);
});

it('allows only the moves the status rules list', function (): void {
    expect(ApplicationStatusEnum::Draft->canMoveTo(ApplicationStatusEnum::Submitted))->toBeTrue()
        ->and(ApplicationStatusEnum::Draft->canMoveTo(ApplicationStatusEnum::Approved))->toBeFalse()
        ->and(ApplicationStatusEnum::Declined->nextStatuses())->toBe([]);
});
