<?php

namespace App\Enums;

/**
 * Where a website menu link is shown (Admin → Website → Menus). The website reads them
 * all from GET /api/v1/menus, grouped by this value.
 */
enum MenuLocationEnum: string
{
    case IndividualMain = 'individual_main';
    case CorporateMain = 'corporate_main';
    case IndividualHelp = 'individual_help';
    case CorporateHelp = 'corporate_help';
    case FooterHelp = 'footer_help';
    case FooterIndividual = 'footer_individual';
    case FooterCorporate = 'footer_corporate';
    case FooterCompany = 'footer_company';
    case FooterLegal = 'footer_legal';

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
            self::IndividualMain => 'Individual — header menu',
            self::CorporateMain => 'Corporate — header menu',
            self::IndividualHelp => 'Individual — “How can we help?” tiles',
            self::CorporateHelp => 'Corporate — “How can we help?” tiles',
            self::FooterHelp => 'Footer — Help column',
            self::FooterIndividual => 'Footer — Individual clients column',
            self::FooterCorporate => 'Footer — Corporate clients column',
            self::FooterCompany => 'Footer — Company column',
            self::FooterLegal => 'Footer — legal links (bottom line)',
        };
    }

    /** Where on the website the links appear, for the admin screen. */
    public function hint(): string
    {
        return match ($this) {
            self::IndividualMain, self::CorporateMain => 'Second header row and mobile menu; also the links in the home page “Services for every client” column.',
            self::IndividualHelp, self::CorporateHelp => 'Icon tiles under the home page hero. Pick an icon for each.',
            self::FooterLegal => 'Small links next to the copyright line.',
            default => 'A link column in the website footer.',
        };
    }

    /** Only the help tiles show an icon. */
    public function hasIcon(): bool
    {
        return in_array($this, [self::IndividualHelp, self::CorporateHelp], true);
    }
}
