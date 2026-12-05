<?php

namespace App\Enums;

/**
 * Account application statuses (SPEC §8). The customer moves a draft to Submitted
 * (Phase 04); every other move is made by staff in Phase 07.
 */
enum ApplicationStatusEnum: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case MoreInformationRequired = 'more_information_required';
    case Resubmitted = 'resubmitted';
    case Approved = 'approved';
    case Declined = 'declined';
    case OnHold = 'on_hold';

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
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::UnderReview => 'Under review',
            self::MoreInformationRequired => 'More information required',
            self::Resubmitted => 'Resubmitted',
            self::Approved => 'Approved',
            self::Declined => 'Declined',
            self::OnHold => 'On hold',
        };
    }

    /**
     * The statuses this one may move to. The one place the allowed moves are written down.
     *
     * @return array<int, self>
     */
    public function nextStatuses(): array
    {
        return match ($this) {
            self::Draft => [self::Submitted],
            self::Submitted, self::Resubmitted => [self::UnderReview],
            self::UnderReview => [self::MoreInformationRequired, self::Approved, self::Declined, self::OnHold],
            self::MoreInformationRequired => [self::Resubmitted],
            self::OnHold => [self::UnderReview, self::Declined],
            self::Approved, self::Declined => [],
        };
    }

    public function canMoveTo(self $status): bool
    {
        return in_array($status, $this->nextStatuses(), true);
    }
}
