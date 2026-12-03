<?php

namespace Database\Seeders;

use App\Enums\BannerPositionEnum;
use App\Enums\BannerSegmentEnum;
use App\Enums\FaqCategoryEnum;
use App\Enums\PageStatusEnum;
use App\Enums\StatusEnum;
use App\Models\Banner;
use App\Models\Faq;
use App\Models\Page;
use App\Models\SeoMeta;
use App\Repositories\GeneralSettingRepository;
use Illuminate\Database\Seeder;

/**
 * Placeholder website content (Phase 03), so every page of the Vue website renders before the
 * client's approved text arrives. Every text says it is a placeholder. Safe to run again
 * (updateOrCreate): it resets the seeded rows to the placeholder text, so run it on a fresh
 * install only once real content exists.
 */
class CmsSeeder extends Seeder
{
    public const PLACEHOLDER = 'Placeholder — replace with client-approved text.';

    public function run(): void
    {
        $this->pages();
        $this->faqs();
        $this->banners();
        $this->generalSettings();
        $this->seoMeta();
    }

    private function pages(): void
    {
        $pages = [
            'about' => 'About the company',
            'individual-services' => 'Services for individuals',
            'corporate-services' => 'Services for companies',
            'individual-open-account' => 'How to open an individual account',
            'corporate-open-account' => 'How to open a corporate account',
            'security' => 'Security',
            'privacy' => 'Privacy policy',
            'terms' => 'Terms and conditions',
            'install-app' => 'Install the app',
        ];

        foreach ($pages as $slug => $title) {
            Page::query()->updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'content' => '<p><strong>'.e(self::PLACEHOLDER).'</strong></p>'
                    .'<h2>'.e($title).'</h2>'
                    .'<p>The text of this page is supplied and approved by the client.</p>',
                'status' => PageStatusEnum::Published,
            ]);
        }
    }

    private function faqs(): void
    {
        $faqs = [
            [FaqCategoryEnum::Individual, 'Who can open an individual account?'],
            [FaqCategoryEnum::Individual, 'Which documents do I need to open an individual account?'],
            [FaqCategoryEnum::Corporate, 'Which companies can open a corporate account?'],
            [FaqCategoryEnum::Corporate, 'Which company documents do I need?'],
            [FaqCategoryEnum::Security, 'How do you protect my account?'],
            [FaqCategoryEnum::Security, 'What should I do if I receive a suspicious message?'],
            [FaqCategoryEnum::Deposits, 'How do I make a deposit?'],
            [FaqCategoryEnum::Deposits, 'How long does it take until a deposit shows in my account?'],
        ];

        foreach ($faqs as $index => [$category, $question]) {
            Faq::query()->updateOrCreate(['question' => $question], [
                'answer' => '<p>'.e(self::PLACEHOLDER).'</p>',
                'category' => $category,
                'sort_order' => $index + 1,
                'status' => StatusEnum::Active,
            ]);
        }
    }

    private function banners(): void
    {
        $banners = [
            [
                'title' => 'Banking for individuals',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Open an account',
                'link_url' => '/apply',
                'position' => BannerPositionEnum::Hero,
                'segment' => BannerSegmentEnum::Individual,
                'sort_order' => 1,
            ],
            [
                'title' => 'Banking for companies',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Open a corporate account',
                'link_url' => '/apply',
                'position' => BannerPositionEnum::Hero,
                'segment' => BannerSegmentEnum::Corporate,
                'sort_order' => 1,
            ],
            [
                'title' => 'Open your account online',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'How it works',
                'link_url' => '/individual/open-account',
                'position' => BannerPositionEnum::Feature,
                'segment' => BannerSegmentEnum::Both,
                'sort_order' => 1,
            ],
            [
                'title' => 'Your security comes first',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Read more',
                'link_url' => '/security',
                'position' => BannerPositionEnum::Feature,
                'segment' => BannerSegmentEnum::Both,
                'sort_order' => 2,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::query()->updateOrCreate(
                ['title' => $banner['title'], 'position' => $banner['position']->value],
                $banner + ['media_id' => null, 'starts_at' => null, 'ends_at' => null, 'status' => StatusEnum::Active],
            );
        }
    }

    /**
     * Only fills the general settings that are still empty, so an admin's real details are kept.
     */
    private function generalSettings(): void
    {
        $current = GeneralSettingRepository::config();

        $defaults = [
            'contact_email' => 'support@example.com',
            'contact_phone' => '+00 000 000 00 00',
            'address' => 'Placeholder address — replace with the client\'s office address',
            'office_hours' => 'Mon–Fri 09:00–17:00',
            'company_disclosure' => 'Placeholder — replace with client-approved text: the company\'s legal name, registered address and what the company is.',
            'fraud_notice' => 'We will never ask for your password, PIN or one-time code by email, phone or chat. If in doubt, contact us on the official number.',
        ];

        $values = [];
        foreach ($defaults as $key => $value) {
            $values[$key] = $current[$key] ?? $value;
        }
        $values['social_links'] = $current['social_links'];

        GeneralSettingRepository::update($values);
    }

    private function seoMeta(): void
    {
        $seo = [
            'home' => 'Online banking',
            'individual' => 'Banking for individuals',
            'corporate' => 'Banking for companies',
            'about' => 'About the company',
            'contact' => 'Contact and support',
            'faq' => 'Frequently asked questions',
        ];

        foreach ($seo as $pageKey => $title) {
            SeoMeta::query()->updateOrCreate(['page_key' => $pageKey], [
                'meta_title' => $title,
                'meta_description' => self::PLACEHOLDER,
            ]);
        }
    }
}
