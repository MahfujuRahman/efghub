<?php

namespace Database\Seeders;

use App\Enums\MenuLocationEnum;
use App\Enums\StatusEnum;
use App\Repositories\MenuItemRepository;
use Illuminate\Database\Seeder;

/**
 * The website's starting menus (the links it had built in before Admin → Website → Menus).
 * DatabaseSeeder only runs it while there are no menu links, so an admin's menus are kept.
 */
class MenuSeeder extends Seeder
{
    /**
     * @var array<string, array<int, array{0: string, 1: string, 2?: string}>>
     */
    private const MENUS = [
        'individual_main' => [
            ['Overview', '/individual'],
            ['Services and accounts', '/individual/services'],
            ['How to open an account', '/individual/open-account'],
            ['Security', '/security'],
            ['FAQs', '/faq'],
            ['About us', '/about'],
        ],
        'corporate_main' => [
            ['Overview', '/corporate'],
            ['Services and accounts', '/corporate/services'],
            ['How to open an account', '/corporate/open-account'],
            ['Security', '/security'],
            ['FAQs', '/faq'],
            ['About us', '/about'],
        ],
        'individual_help' => [
            ['Open an account', '/apply', 'user'],
            ['Services and accounts', '/individual/services', 'card'],
            ['How to open an account', '/individual/open-account', 'document'],
            ['Security', '/security', 'shield'],
            ['FAQs', '/faq', 'question'],
            ['Contact and support', '/contact', 'envelope'],
        ],
        'corporate_help' => [
            ['Open a business account', '/apply', 'building'],
            ['Services and accounts', '/corporate/services', 'card'],
            ['How to open an account', '/corporate/open-account', 'document'],
            ['Security', '/security', 'shield'],
            ['FAQs', '/faq', 'question'],
            ['Contact and support', '/contact', 'envelope'],
        ],
        'footer_help' => [
            ['Contact and support', '/contact'],
            ['FAQs', '/faq'],
            ['Security', '/security'],
            ['Install the app', '/install'],
        ],
        'footer_individual' => [
            ['Overview', '/individual'],
            ['Services and accounts', '/individual/services'],
            ['How to open an account', '/individual/open-account'],
        ],
        'footer_corporate' => [
            ['Overview', '/corporate'],
            ['Services and accounts', '/corporate/services'],
            ['How to open an account', '/corporate/open-account'],
        ],
        'footer_company' => [
            ['About us', '/about'],
            ['Open an account', '/apply'],
            ['Login', '/login'],
        ],
        'footer_legal' => [
            ['Privacy policy', '/privacy'],
            ['Terms and conditions', '/terms'],
        ],
    ];

    public function run(): void
    {
        foreach (self::MENUS as $location => $links) {
            foreach ($links as $index => $link) {
                MenuItemRepository::create([
                    'location' => MenuLocationEnum::from($location),
                    'label' => $link[0],
                    'url' => $link[1],
                    'icon' => $link[2] ?? null,
                    'sort_order' => ($index + 1) * 10,
                    'status' => StatusEnum::Active,
                ]);
            }
        }
    }
}
