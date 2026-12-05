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
use App\Repositories\MediaRepository;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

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
            'account-agreement' => 'Account agreement',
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
                'image' => 'hero-individual',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Open an account',
                'link_url' => '/apply',
                'position' => BannerPositionEnum::Hero,
                'segment' => BannerSegmentEnum::Individual,
                'sort_order' => 1,
            ],
            [
                'title' => 'Banking for companies',
                'image' => 'hero-corporate',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Open a corporate account',
                'link_url' => '/apply',
                'position' => BannerPositionEnum::Hero,
                'segment' => BannerSegmentEnum::Corporate,
                'sort_order' => 1,
            ],
            [
                'title' => 'Open your account online',
                'image' => 'feature-account',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'How it works',
                'link_url' => '/individual/open-account',
                'position' => BannerPositionEnum::Feature,
                'segment' => BannerSegmentEnum::Both,
                'sort_order' => 1,
            ],
            [
                'title' => 'Your security comes first',
                'image' => 'feature-security',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Read more',
                'link_url' => '/security',
                'position' => BannerPositionEnum::Feature,
                'segment' => BannerSegmentEnum::Both,
                'sort_order' => 2,
            ],
            [
                'title' => 'Individual clients',
                'image' => 'card-savings',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Overview',
                'link_url' => '/individual',
                'position' => BannerPositionEnum::Card,
                'segment' => BannerSegmentEnum::Both,
                'sort_order' => 1,
            ],
            [
                'title' => 'Corporate clients',
                'image' => 'card-advice',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Overview',
                'link_url' => '/corporate',
                'position' => BannerPositionEnum::Card,
                'segment' => BannerSegmentEnum::Both,
                'sort_order' => 2,
            ],
            [
                'title' => 'Help and support',
                'image' => 'card-payments',
                'subtitle' => self::PLACEHOLDER,
                'button_text' => 'Overview',
                'link_url' => '/contact',
                'position' => BannerPositionEnum::Card,
                'segment' => BannerSegmentEnum::Both,
                'sort_order' => 3,
            ],
        ];

        foreach ($banners as $banner) {
            $image = $banner['image'];
            unset($banner['image']);

            $existing = Banner::query()->where('title', $banner['title'])->where('position', $banner['position']->value)->first();

            Banner::query()->updateOrCreate(
                ['title' => $banner['title'], 'position' => $banner['position']->value],
                $banner + ['media_id' => $existing?->media_id ?? $this->demoImage($image), 'starts_at' => null, 'ends_at' => null, 'status' => StatusEnum::Active],
            );
        }
    }

    /**
     * A demo photo from public/images/demo copied to the public disk like an admin upload, so the client
     * sees real pictures until they upload their own in Website → Home page. Free Unsplash licence
     * (https://unsplash.com/license), photos unsplash.com/photos/…: hero-individual 1JnN9QhmTGU,
     * hero-corporate _4tpElFQemQ, card-savings jpqyfK7GB4w, card-advice YR4zsA7QwRk,
     * card-payments Q59HmzK38eQ, feature-account TR6GDzFR0WE, feature-security C5pXRFEjq3w.
     */
    private function demoImage(string $name): ?int
    {
        $source = public_path("images/demo/{$name}.jpg");

        if (! is_file($source)) {
            return null;
        }

        return MediaRepository::storeByRequest(new UploadedFile($source, "{$name}.jpg", 'image/jpeg', null, true), 'media/banner')->id;
    }

    /**
     * Only fills the general settings and home page texts that are still empty, so an admin's real details are kept.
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

        $homeTexts = array_intersect_key($current, array_flip(GeneralSettingRepository::HOME_FIELDS));
        $homeTexts['fraud_notice'] = $current['fraud_notice'] ?? $values['fraud_notice'];
        GeneralSettingRepository::updateHome($homeTexts);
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
