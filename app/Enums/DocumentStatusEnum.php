<?php

namespace App\Enums;

/**
 * A KYC document starts Pending; staff set the other statuses in Phase 07.
 */
enum DocumentStatusEnum: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case ReplacementRequested = 'replacement_requested';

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
            self::Pending => 'Pending',
            self::Accepted => 'Accepted',
            self::Rejected => 'Rejected',
            self::ReplacementRequested => 'Replacement requested',
        };
    }
}
