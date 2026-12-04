<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Schema;

/**
 * Public contact and company details for the website header, footer and contact
 * page (Admin → Settings → General). Same generic-settings shape as
 * BrandingSettingRepository.
 */
class GeneralSettingRepository
{
    private const GROUP = 'general';

    /** Site-wide text fields (Admin → Settings → General). */
    public const SITE_FIELDS = ['contact_email', 'contact_phone', 'address', 'office_hours', 'company_disclosure'];

    /** Home page section texts (Admin → Website → Home page). */
    public const HOME_FIELDS = ['help_heading', 'products_heading', 'services_heading', 'fraud_heading', 'fraud_notice', 'fraud_link_label'];

    /** Every text field, in the order the public API returns them. */
    public const FIELDS = ['contact_email', 'contact_phone', 'address', 'office_hours', 'company_disclosure', 'fraud_notice', 'help_heading', 'products_heading', 'services_heading', 'fraud_heading', 'fraud_link_label'];

    /** Multi-line fields, stored with the `text` type hint. */
    private const TEXT_FIELDS = ['address', 'company_disclosure', 'fraud_notice'];

    /** Social networks shown in the footer. */
    public const SOCIAL_NETWORKS = ['linkedin', 'x', 'facebook'];

    /**
     * @return array{contact_email: ?string, contact_phone: ?string, address: ?string, office_hours: ?string, company_disclosure: ?string, fraud_notice: ?string, help_heading: ?string, products_heading: ?string, services_heading: ?string, fraud_heading: ?string, fraud_link_label: ?string, social_links: array{linkedin: ?string, x: ?string, facebook: ?string}}
     */
    public static function config(): array
    {
        $config = array_fill_keys(self::FIELDS, null);
        $config['social_links'] = array_fill_keys(self::SOCIAL_NETWORKS, null);

        if (! Schema::hasTable('settings')) {
            return $config;
        }

        foreach (self::FIELDS as $field) {
            $config[$field] = SettingRepository::get(self::GROUP, $field) ?: null;
        }

        foreach (self::SOCIAL_NETWORKS as $network) {
            $config['social_links'][$network] = SettingRepository::get(self::GROUP, 'social_'.$network) ?: null;
        }

        return $config;
    }

    /**
     * Saves the site-wide fields and social links; the home page texts are left as they are.
     *
     * @param  array<string, mixed>  $data
     */
    public static function update(array $data): void
    {
        $values = self::textValues(self::SITE_FIELDS, $data);

        foreach (self::SOCIAL_NETWORKS as $network) {
            $values['social_'.$network] = ['value' => $data['social_links'][$network] ?? null, 'is_public' => true];
        }

        SettingRepository::setMany(self::GROUP, $values);
    }

    /**
     * Saves the home page section texts only.
     *
     * @param  array<string, mixed>  $data
     */
    public static function updateHome(array $data): void
    {
        SettingRepository::setMany(self::GROUP, self::textValues(self::HOME_FIELDS, $data));
    }

    /**
     * @param  array<int, string>  $fields
     * @param  array<string, mixed>  $data
     * @return array<string, array{value: mixed, type: string, is_public: bool}>
     */
    private static function textValues(array $fields, array $data): array
    {
        $values = [];

        foreach ($fields as $field) {
            $values[$field] = ['value' => $data[$field] ?? null, 'type' => in_array($field, self::TEXT_FIELDS, true) ? 'text' : 'string', 'is_public' => true];
        }

        return $values;
    }
}
