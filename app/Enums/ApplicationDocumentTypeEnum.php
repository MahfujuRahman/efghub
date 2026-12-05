<?php

namespace App\Enums;

/**
 * KYC documents an applicant uploads. Placeholder list until the client's
 * compliance advisers confirm it (decision D9).
 */
enum ApplicationDocumentTypeEnum: string
{
    case IdFront = 'id_front';
    case IdBack = 'id_back';
    case Selfie = 'selfie';
    case ProofOfAddress = 'proof_of_address';
    case CompanyRegistration = 'company_registration';
    case CompanyArticles = 'company_articles';
    case CompanyProofOfAddress = 'company_proof_of_address';
    case Other = 'other';

    /**
     * @return array<int, string>
     */
    public static function getValuesForMigration(): array
    {
        return array_map(fn (self $case): string => $case->value, self::cases());
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_column(
            array_map(fn (self $case): array => [$case->value, $case->label()], self::cases()),
            1,
            0,
        );
    }

    public function label(): string
    {
        return match ($this) {
            self::IdFront => 'ID document — front',
            self::IdBack => 'ID document — back',
            self::Selfie => 'Selfie',
            self::ProofOfAddress => 'Proof of address',
            self::CompanyRegistration => 'Certificate of incorporation / register extract',
            self::CompanyArticles => 'Articles of association',
            self::CompanyProofOfAddress => 'Proof of company address',
            self::Other => 'Other supporting document',
        };
    }

    public function isImageOnly(): bool
    {
        return $this === self::Selfie;
    }
}
