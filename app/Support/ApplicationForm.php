<?php

namespace App\Support;

use App\Enums\AccountTypeEnum;
use App\Enums\ApplicationDocumentTypeEnum;
use App\Models\AccountApplication;

/**
 * The account-opening form in one place: the steps of each account type, the rules of
 * each step and which KYC documents are required.
 *
 * The questions, fields and documents are PLACEHOLDERS until the client's compliance
 * advisers confirm them (decisions D9 and D16). Change them here, and in the Vue
 * steps under resources/js/views/application.
 */
class ApplicationForm
{
    public const COUNTRY_RULE = 'regex:/^[A-Z]{2}$/';

    public const ID_TYPES = ['passport', 'national_id', 'driving_licence'];

    public const LEGAL_FORMS = ['sole_proprietorship', 'limited_company', 'public_company', 'partnership', 'foundation', 'other'];

    public const SOURCES_OF_FUNDS = ['salary', 'business_income', 'savings', 'inheritance', 'investments', 'sale_of_property', 'other'];

    /**
     * Steps in the order the customer goes through them. "review" saves nothing; the last
     * step, "signature", signs and submits.
     *
     * @return array<int, string>
     */
    public static function steps(AccountTypeEnum $type): array
    {
        return $type === AccountTypeEnum::Individual
            ? ['personal', 'address', 'documents', 'declarations', 'review', 'signature']
            : ['company', 'address', 'people', 'documents', 'declarations', 'review', 'signature'];
    }

    /**
     * Steps whose answers are saved with PUT .../steps/{step}.
     *
     * @return array<int, string>
     */
    public static function dataSteps(AccountTypeEnum $type): array
    {
        return array_values(array_diff(self::steps($type), ['review', 'signature']));
    }

    /**
     * Pre-check answers, asked before the customer has a login.
     *
     * @return array<string, array<int, mixed>>
     */
    public static function precheckRules(AccountTypeEnum $type): array
    {
        if ($type === AccountTypeEnum::Individual) {
            return [
                'precheck.country_of_residence' => ['required', self::COUNTRY_RULE],
                'precheck.nationality' => ['required', self::COUNTRY_RULE],
                'precheck.is_adult' => ['required', 'accepted'],
            ];
        }

        return [
            'precheck.country_of_incorporation' => ['required', self::COUNTRY_RULE],
            'precheck.legal_form' => ['required', 'in:'.implode(',', self::LEGAL_FORMS)],
            'precheck.held_by_company' => ['required', 'in:yes,no'],
            'precheck.is_registered' => ['required', 'accepted'],
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public static function stepRules(AccountTypeEnum $type, string $step): array
    {
        return match ($step) {
            'personal' => [
                'full_name' => ['required', 'string', 'max:150'],
                'date_of_birth' => ['required', 'date', 'before_or_equal:'.now()->subYears(18)->toDateString(), 'after:1900-01-01'],
                'nationality' => ['required', self::COUNTRY_RULE],
                'country_of_residence' => ['required', self::COUNTRY_RULE],
                'mobile' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]{6,30}$/'],
                'occupation' => ['required', 'string', 'max:120'],
            ],
            'company' => [
                'company_name' => ['required', 'string', 'max:200'],
                'registration_number' => ['required', 'string', 'max:60'],
                'country_of_incorporation' => ['required', self::COUNTRY_RULE],
                'incorporation_date' => ['required', 'date', 'before_or_equal:today'],
                'legal_form' => ['required', 'in:'.implode(',', self::LEGAL_FORMS)],
                'business_activity' => ['required', 'string', 'max:1000'],
                'website' => ['nullable', 'url:https,http', 'max:200'],
                'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]{6,30}$/'],
            ],
            'address' => [
                'line1' => ['required', 'string', 'max:150'],
                'line2' => ['nullable', 'string', 'max:150'],
                'city' => ['required', 'string', 'max:100'],
                'postal_code' => ['required', 'string', 'max:20'],
                'country' => ['required', self::COUNTRY_RULE],
            ],
            'people' => [
                'representatives' => ['required', 'array', 'min:1', 'max:10'],
                'representatives.*.full_name' => ['required', 'string', 'max:150'],
                'representatives.*.role' => ['required', 'string', 'max:100'],
                'representatives.*.date_of_birth' => ['required', 'date', 'before_or_equal:'.now()->subYears(18)->toDateString()],
                'representatives.*.nationality' => ['required', self::COUNTRY_RULE],
                'representatives.*.email' => ['required', 'email', 'max:150'],
                'owners' => ['required', 'array', 'min:1', 'max:10'],
                'owners.*.full_name' => ['required', 'string', 'max:150'],
                'owners.*.ownership_percent' => ['required', 'numeric', 'min:0.01', 'max:100'],
                'owners.*.date_of_birth' => ['required', 'date', 'before:today'],
                'owners.*.nationality' => ['required', self::COUNTRY_RULE],
            ],
            'documents' => [
                'id_type' => ['required', 'in:'.implode(',', self::ID_TYPES)],
                'id_number' => ['required', 'string', 'max:60'],
                'id_issuing_country' => ['required', self::COUNTRY_RULE],
                'id_expiry_date' => ['required', 'date', 'after:today'],
            ],
            'declarations' => [
                'source_of_funds' => ['required', 'in:'.implode(',', self::SOURCES_OF_FUNDS)],
                'expected_monthly_deposits' => ['required', 'in:under_10k,10k_50k,50k_250k,over_250k'],
                'is_pep' => ['required', 'in:yes,no'],
                'tax_residence' => ['required', self::COUNTRY_RULE],
                'confirm_true' => ['required', 'accepted'],
            ],
            default => [],
        };
    }

    /**
     * Documents the customer must upload. The back of the ID is needed for every ID
     * type except a passport.
     *
     * @return array<int, ApplicationDocumentTypeEnum>
     */
    public static function requiredDocuments(AccountApplication $application): array
    {
        $documents = [ApplicationDocumentTypeEnum::IdFront];

        if (($application->section('documents')['id_type'] ?? null) !== 'passport') {
            $documents[] = ApplicationDocumentTypeEnum::IdBack;
        }

        $documents[] = ApplicationDocumentTypeEnum::Selfie;

        if ($application->type === AccountTypeEnum::Individual) {
            $documents[] = ApplicationDocumentTypeEnum::ProofOfAddress;

            return $documents;
        }

        return [
            ApplicationDocumentTypeEnum::CompanyRegistration,
            ApplicationDocumentTypeEnum::CompanyArticles,
            ApplicationDocumentTypeEnum::CompanyProofOfAddress,
            ...$documents,
        ];
    }

    /**
     * Document types this account type may upload: the required ones plus "other".
     *
     * @return array<int, string>
     */
    public static function allowedDocumentTypes(AccountTypeEnum $type): array
    {
        $common = ['id_front', 'id_back', 'selfie', 'other'];

        return $type === AccountTypeEnum::Individual
            ? [...$common, 'proof_of_address']
            : [...$common, 'company_registration', 'company_articles', 'company_proof_of_address'];
    }

    /**
     * What is still missing before the application can be signed and submitted.
     *
     * @return array<int, string>
     */
    public static function missing(AccountApplication $application): array
    {
        $missing = [];

        foreach (self::dataSteps($application->type) as $step) {
            if ($application->section($step) === []) {
                $missing[] = $step;
            }
        }

        $uploaded = $application->documents->map(fn ($document): string => $document->document_type->value)->all();

        foreach (self::requiredDocuments($application) as $document) {
            if (! in_array($document->value, $uploaded, true)) {
                $missing[] = 'document:'.$document->value;
            }
        }

        return $missing;
    }
}
