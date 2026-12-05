<?php

namespace App\Enums;

/**
 * The two account products (SPEC §5) and the two website segments (D15).
 */
enum AccountTypeEnum: string
{
    case Individual = 'individual';
    case Corporate = 'corporate';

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
            self::Individual => 'Individual account',
            self::Corporate => 'Corporate account',
        };
    }
}
