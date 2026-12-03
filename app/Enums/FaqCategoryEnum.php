<?php

namespace App\Enums;

enum FaqCategoryEnum: string
{
    case Individual = 'individual';
    case Corporate = 'corporate';
    case Security = 'security';
    case Deposits = 'deposits';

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
            self::Individual => 'Individual',
            self::Corporate => 'Corporate',
            self::Security => 'Security',
            self::Deposits => 'Deposits',
        };
    }
}
