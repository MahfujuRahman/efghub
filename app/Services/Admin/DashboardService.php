<?php

namespace App\Services\Admin;

use App\Enums\PageStatusEnum;
use App\Enums\StatusEnum;
use App\Models\Admin;
use App\Models\LoginAttempt;
use App\Repositories\AuditLogRepository;
use App\Repositories\BannerRepository;
use App\Repositories\ContactMessageRepository;
use App\Repositories\FaqRepository;
use App\Repositories\LoginAttemptRepository;
use App\Repositories\PageRepository;
use Illuminate\Support\Str;

class DashboardService
{
    /** Days shown in the messages chart. */
    private const CHART_DAYS = 14;

    /** Route-name endings and the wording they get in the activity list. */
    private const ACTION_VERBS = [
        'store' => 'Created',
        'update' => 'Updated',
        'delete' => 'Deleted',
        'status.update' => 'Changed the status of',
        'mark-handled' => 'Marked handled',
        'remove-logo' => 'Removed the logo of',
        'remove-favicon' => 'Removed the favicon of',
    ];

    /** Resource names that are not just the route segment in lower case. */
    private const RESOURCE_NAMES = [
        'faq' => 'FAQ',
        'seo-meta' => 'SEO meta',
    ];

    public function __construct(private readonly HeaderService $headerService) {}

    /**
     * Each block is shown only to an admin who may open the screen behind it, so the
     * dashboard never exposes counts or rows a role could not reach another way.
     *
     * @return array<string, mixed>
     */
    public function viewData(?Admin $admin): array
    {
        $can = fn (string $permission): bool => $admin?->can($permission) ?? false;

        return [
            'cards' => $this->cards($can),
            'chart' => $can('contact-message.view') ? $this->messagesChart() : null,
            'alerts' => $this->headerService->alerts(),
            'recentMessages' => $can('contact-message.view') ? ContactMessageRepository::latest(6) : collect(),
            'canViewMessages' => $can('contact-message.view'),
            'activities' => $can('audit-log.view') ? $this->activities() : null,
            'signIns' => $can('login-attempt.view') ? $this->signIns() : null,
        ];
    }

    /**
     * @param  callable(string): bool  $can
     * @return array<int, array{label: string, value: int, hint: string, icon: string, tone: string, url: string}>
     */
    private function cards(callable $can): array
    {
        $cards = [];

        if ($can('page.view')) {
            $published = PageRepository::countWithStatus(PageStatusEnum::Published);
            $drafts = PageRepository::countWithStatus(PageStatusEnum::Draft);
            $cards[] = [
                'label' => __('Published pages'),
                'value' => $published,
                'hint' => trans_choice(':count draft|:count drafts', $drafts),
                'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'tone' => 'accent',
                'url' => route('admin.page.index'),
            ];
        }

        if ($can('faq.view')) {
            $cards[] = [
                'label' => __('Active FAQs'),
                'value' => FaqRepository::countWithStatus(StatusEnum::Active),
                'hint' => __(':count inactive', ['count' => FaqRepository::countWithStatus(StatusEnum::Inactive)]),
                'icon' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                'tone' => 'info',
                'url' => route('admin.faq.index'),
            ];
        }

        if ($can('banner.view')) {
            $cards[] = [
                'label' => __('Active banners'),
                'value' => BannerRepository::countWithStatus(StatusEnum::Active),
                'hint' => __(':count inactive', ['count' => BannerRepository::countWithStatus(StatusEnum::Inactive)]),
                'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                'tone' => 'success',
                'url' => route('admin.banner.index'),
            ];
        }

        if ($can('contact-message.view')) {
            $cards[] = [
                'label' => __('Messages to answer'),
                'value' => ContactMessageRepository::countUnhandled(),
                'hint' => __(':count in the last :days days', ['count' => ContactMessageRepository::countSince(now()->subDays(self::CHART_DAYS)->startOfDay()), 'days' => self::CHART_DAYS]),
                'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                'tone' => 'warning',
                'url' => route('admin.contact-message.index'),
            ];
        }

        return $cards;
    }

    /**
     * Messages received per day, with each bar's height as a share of the busiest day.
     *
     * @return array{days: array<int, array{label: string, count: int, share: int}>, total: int, busiest: int}
     */
    private function messagesChart(): array
    {
        $since = now()->subDays(self::CHART_DAYS - 1)->startOfDay();
        $counts = ContactMessageRepository::dailyCountsSince($since);
        $days = [];

        for ($i = 0; $i < self::CHART_DAYS; $i++) {
            $day = $since->copy()->addDays($i);
            $days[] = ['label' => $day->translatedFormat('D j M'), 'count' => (int) ($counts[$day->toDateString()] ?? 0)];
        }

        $busiest = max(array_column($days, 'count'));

        return [
            'days' => array_map(fn (array $day): array => $day + ['share' => $busiest > 0 ? (int) round($day['count'] / $busiest * 100) : 0], $days),
            'total' => array_sum(array_column($days, 'count')),
            'busiest' => $busiest,
        ];
    }

    /**
     * @return array<int, array{who: string, what: string, when: string}>
     */
    private function activities(): array
    {
        return AuditLogRepository::recent(8)->map(fn ($log): array => [
            'who' => $log->admin?->name ?? __('System'),
            'what' => $this->describe((string) $log->action),
            'when' => $log->created_at->diffForHumans(),
        ])->all();
    }

    /**
     * @return array<int, array{email: string, outcome: string, succeeded: bool, ip: string, browser: string, when: string}>
     */
    private function signIns(): array
    {
        return LoginAttemptRepository::recentAdminAttempts(8)->map(fn ($attempt): array => [
            'email' => $attempt->email,
            'outcome' => __(LoginAttempt::OUTCOMES[$attempt->outcome] ?? Str::headline($attempt->outcome)),
            'succeeded' => $attempt->outcome === LoginAttempt::SUCCESS,
            'ip' => (string) $attempt->ip_address,
            'browser' => $this->browser((string) $attempt->user_agent),
            'when' => $attempt->created_at->diffForHumans(),
        ])->all();
    }

    /**
     * "admin.page.update" becomes "Updated page"; anything not in the verb list is just made readable.
     */
    private function describe(string $action): string
    {
        if (! str_starts_with($action, 'admin.')) {
            return Str::headline($action);
        }

        $parts = explode('.', Str::after($action, 'admin.'), 2);
        $verb = self::ACTION_VERBS[$parts[1] ?? ''] ?? null;

        return $verb === null
            ? Str::headline(str_replace('.', ' ', Str::after($action, 'admin.')))
            : __($verb).' '.__(self::RESOURCE_NAMES[$parts[0]] ?? Str::of($parts[0])->replace('-', ' ')->lower()->toString());
    }

    private function browser(string $userAgent): string
    {
        return match (true) {
            str_contains($userAgent, 'Edg/') => 'Edge',
            str_contains($userAgent, 'OPR/') => 'Opera',
            str_contains($userAgent, 'Firefox/') => 'Firefox',
            str_contains($userAgent, 'Chrome/') => 'Chrome',
            str_contains($userAgent, 'Safari/') => 'Safari',
            default => '—',
        };
    }
}
