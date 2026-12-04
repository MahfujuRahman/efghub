<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Admin portal permissions (social-cart-app pattern). Every admin page is guarded by
 * `<resource>.<action>`, worked out from the route name `admin.<resource>.<rest>`:
 *
 *   view     opens or reads something (index, show, list, a page of its own)
 *   create   adds something (create form, store)
 *   update   changes something (edit, update and anything not listed)
 *   destroy  removes something (delete, destroy)
 *
 * Financial and account decisions get their own action instead of `update`, so a
 * role can be allowed to record something without being allowed to approve it
 * (second-person approval, MOU §7): see EXPLICIT_ACTIONS.
 *
 * routes/admin.php carries the permission on each route as `->middleware('permission:…')`;
 * a test keeps those lines identical to what this class works out.
 */
final class AdminPermissions
{
    public const GUARD = 'admin';

    /** Route-name endings that are their own permission action. */
    public const EXPLICIT_ACTIONS = [
        'approve', 'reject', 'assign', 'request-info',
        'activate', 'restrict', 'suspend', 'close', 'hold', 'release',
        'post', 'reverse', 'adjust', 'reconcile', 'export',
    ];

    /** Route groups every signed-in admin may open (sign-in, sign-out, own profile and security). */
    public const OPEN_GROUPS = ['login', 'authenticate', 'logout', 'header', 'profile', 'two-factor', 'partial'];

    /**
     * What each built-in role is given by default, by resource (PROP §5). Only applied when the role is
     * first created and to permissions added later; what a Super Administrator removes stays removed.
     * Final role permissions are agreed with the client (Phase 01).
     *
     * @var array<string, array<int, string>>
     */
    public const ROLE_DEFAULT_RESOURCES = [
        'KYC Administrator' => ['dashboard', 'customer', 'application', 'kyc-document'],
        'Account Administrator' => ['dashboard', 'customer', 'account', 'account-hold'],
        'Finance Administrator' => ['dashboard', 'deposit', 'bank-transaction', 'ledger', 'reconciliation', 'report'],
    ];

    /**
     * How the role screen groups resources (same order as the menu).
     *
     * @var array<string, array<int, string>>
     */
    public const SECTIONS = [
        'Overview' => ['dashboard'],
        'Customers' => ['customer', 'application', 'kyc-document'],
        'Accounts' => ['account', 'account-hold'],
        'Finance' => ['deposit', 'bank-transaction', 'ledger', 'reconciliation', 'report'],
        'Website' => ['home-page', 'menu-item', 'page', 'banner', 'faq', 'seo-meta', 'contact-message', 'branding', 'general-setting'],
        'Staff & security' => ['admin-user', 'role', 'audit-log', 'login-attempt'],
    ];

    /** The permission a route needs, or null when any signed-in admin may open it. */
    public static function forRoute(?string $name): ?string
    {
        if ($name === null || ! str_starts_with($name, 'admin.')) {
            return null;
        }

        $parts = explode('.', $name);
        $resource = $parts[1] ?? '';

        if ($resource === '' || in_array($resource, self::OPEN_GROUPS, true)) {
            return null;
        }

        return $resource.'.'.self::action(implode('.', array_slice($parts, 2)));
    }

    /** The action a route-name remainder stands for ('' is the resource's own page, e.g. admin.dashboard). */
    public static function action(string $rest): string
    {
        $last = $rest === '' ? '' : (string) last(explode('.', $rest));

        return match (true) {
            in_array($last, self::EXPLICIT_ACTIONS, true) => $last,
            in_array($last, ['delete', 'destroy'], true) => 'destroy',
            in_array($last, ['create', 'store'], true) => 'create',
            in_array($last, ['', 'index', 'show', 'list'], true) => 'view',
            default => 'update',
        };
    }

    /**
     * Every permission the admin routes ask for, as [name => [resource, action]], from the live route table.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function all(): array
    {
        $found = [];

        foreach (Route::getRoutes()->getRoutes() as $route) {
            $permission = self::forRoute($route->getName());

            if ($permission !== null) {
                [$resource, $action] = explode('.', $permission, 2);
                $found[$permission] = [$resource, $action];
            }
        }

        ksort($found);

        return $found;
    }

    public static function label(string $resource): string
    {
        return ucfirst(str_replace(['-', '_'], ' ', $resource));
    }
}
