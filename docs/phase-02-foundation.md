# Phase 02 — Foundation: auth guards, roles, audit log

**Status:** Done (2026-12-03; mail waits for D12) · **Milestone:** M2 · **Depends on:** Phase 01

## Goal

Set up the shared base every later phase uses: installed packages, base layouts, two separate login areas, role-based permissions and a central audit log.

## Sources

SPEC §13.G, §13.H, §14, §15 · MOU §4.7, §7, §9 · PROP §3.H, §5

## Tasks

### Setup
- [x] Install approved packages (Phase 01, D3) — see [dependencies.md](dependencies.md)
- [x] Configure MySQL and the private storage disk (default `local` disk = `storage/app/private`); migrations run on local MySQL
- [x] Queues: `database` driver (skeleton default), used from Phase 04 for email
- [ ] Mail provider — waits for decision D12 (client SMTP); `log` mailer until then
- [x] Base layouts: Vue SPA shell (`resources/views/app.blade.php` + `SiteLayout.vue`), admin portal (`admin/layout/master` + sidebar + header), standalone admin sign-in page — all responsive
- [x] Admin sign-in page in a sober corporate-bank style: slim header (name, "Administration", secure-connection note), compact form (square inputs, password eye, Caps Lock warning, navy button), security notice beside it, legal footer. No marketing copy, no credentials box, no inline scripts or styles
- [x] Two Vite entries: `app.js` (SPA) and `admin.js` (admin); shared `bootstrap.js` sets axios, `window.$toast` (iziToast, HTML-escaped) and `window.Swal` once
- [x] Pest set up (`RefreshDatabase` for feature tests, `adminWithPermissions()` / `superAdmin()` / `adminPath()` helpers), `AdminFactory`, Pint

### Authentication separation
- [x] `web` guard → `users` table (customers; used by Sanctum for `/api/v1`)
- [x] `admin` guard → `admins` table; routes copied from social-cart-app: `/admin-login`, `admin-authenticate`, `admin-logout`, the `{segment}` redirect (`/ad`, `/adm`, `/admi`, `/admin` → sign-in) and the panel under `/admin/*`
- [x] Customers can never reach admin routes, and admins never authenticate on `/api/v1` (tested)

### Roles and permissions (PROP §5)
- [x] Roles: Super Administrator, KYC Administrator, Account Administrator, Finance Administrator (defaults in `AdminPermissions::ROLE_DEFAULT_RESOURCES`; final list to agree with the client)
- [x] Permissions worked out from route names (`AdminPermissions`), with explicit finance/account actions (`approve`, `post`, `reverse`, `suspend`, …) instead of folding them into `update`
- [x] `permission:` middleware on every signed-in admin route; a test checks every route under `/admin` or named `admin.*`, and that admin GET routes only read or show a create/edit form
- [x] Super Administrator passes every check through `Gate::before`
- [x] `RolePermissionSyncService` + `AdminRolesSeeder` keep permissions and roles in line with the routes (safe on every deploy)
- [x] First Super Administrator on staging/production only through `php artisan admin:create-super-admin` (strong password, runs once, audited)
- [x] Demo Super Administrator for local development (social-cart-app `AdminSeeder`): `admin@example.com` / `12345678`, seeded and shown on the sign-in page with an Autofill button **only when `APP_ENV=local`**

### Audit log
- [x] `audit_logs`: admin, customer, actor type, action, subject, reason, before/after values, meta, method, route, path, IP, user agent, timestamp
- [x] Append-only: the model refuses update/delete **and** database triggers refuse UPDATE/DELETE (MySQL and SQLite)
- [x] `AuditLogRepository::record()` / `recordUser()` / `sanitize()` (passwords, tokens, codes, account numbers masked)
- [x] `RecordAdminAudit` middleware records every admin POST/PUT/PATCH/DELETE, once per request
- [x] Login history: `login_attempts` table (guard, email, admin/user, outcome, IP, browser). Admin sign-in writes it now; customer sign-in writes it from Phase 04

### Base security
- [x] Admin sign-in (social-cart `AuthService`): lock per account + IP after 5 wrong tries for 15 minutes (`MAX_FAILED_ATTEMPTS`, `LOCK_SECONDS`), same answer and same timing for unknown emails (fixed bcrypt dummy hash), inactive accounts refused, session regenerated, no remember-me
- [x] Admin session limits: idle timeout 30 min and maximum age 12 h (`AdminMiddleware` constants)
- [x] Rate limiter: `api` (registration and password-reset limiters come with those endpoints in Phase 04); the admin sign-in is limited by `AuthService`'s lock, as in social-cart
- [x] Sign-out: GET `admin-logout` link, as in social-cart
- [x] Secure session config: HTTP-only and same-site `lax` (framework defaults); `SESSION_SECURE_COOKIE=true` documented for production in `.env.example`
- [x] Security headers middleware (nosniff, frame deny, referrer policy, permissions policy with camera for KYC capture, COOP, HSTS on HTTPS, noindex on admin). No inline scripts anywhere, ready for a CSP in Phase 12

## Acceptance criteria

- Separate customer and admin login areas work; cross-access is denied (tests).
- An admin without a permission gets 403 on the route (tests).
- Audit records are written for login and test actions (tests).

## Deviations (recorded per MOU §14)

| Item | Deviation | Why |
|---|---|---|
| Admin two-factor (TOTP) | Columns and `hasTwoFactor()` exist; the setup screen and sign-in step come in **Phase 11** (SPEC §13.G "Enforce administrator MFA") | Keeps Phase 02 to the foundation; Phase 11 owns user and role management |
| Admin sign-in JS | Uses the shared `.axios_form` handler instead of social-cart's separate `login.js` | One form handler for all admin forms; the two-factor step is added to it in Phase 11 |
| Lock key | Keyed by the admin account + IP when the email exists (social-cart: email + IP) | MySQL's collation matches `stäff@` to `staff@`, so the email text could be varied to dodge the lock (found in review) |
| Admin IP allow-list | Moved to **Phase 11** admin-security settings (where social-cart has it) | Keep Phase 02 free of extra config; user decision 2026-12-03 |
| Login history | One `login_attempts` table for both guards instead of social-cart's `admin_login_attempts` | Covers customer login history (SPEC §13.H) without a second table |

## Out of scope

Feature screens.

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
| 2026-12-03 | Built: config (`config/admin.php`, admin guard, Sanctum `statefulApi`, `/api/v1` prefix, route order so the SPA catch-all is last), base `Repository` (audit §8.5 fixes), `StatusEnum`, models/migrations for `admins`, `audit_logs` (with immutability triggers) and `login_attempts`, `AdminPermissions`, `RolePermissionSyncService`, `AdminRolesSeeder`, `admin:create-super-admin`, `RecordAdminAudit`, `AdminMiddleware`, `RedirectIfAdminLoggedIn`, `SecurityHeaders`, admin `AuthService`/`AuthController`/`DashboardController`, `/api/v1/me`, admin Blade layout and components, `admin.js` helpers. Vue SPA foundation (router, guard, stores, api/auth services, crud plugin, global components, layouts, SPA shell and catch-all) built by a parallel agent. Pest: 64 tests pass. Browser check on a throwaway SQLite database: sign-in page, validation errors, wrong password, show/hide password, sign-in, mobile menu, desktop layout, sign-out all work with no console errors. |
| 2026-12-03 | Removed `config/admin.php` (user decision): admin prefix is the fixed `/admin` like social-cart-app; lockout and session limits are class constants; the IP allow-list moves to Phase 11. Pest: 62 tests pass, Pint clean, build passes. |
| 2026-12-03 | **Matched social-cart-app exactly** (user rule): admin routes (`{segment}` redirect, `/admin-login`, `admin-authenticate`, GET `admin-logout`, `/admin/dashboard`), base `Controller::responseReturn()` + `responseWithSuccess/Error`, `app/Helpers/Helper.php` (`generateCrudTitle`), `AuthController`/`AuthService` result arrays, `updateLogin()`, login request rules, `last_activity` session key, plain sign-out link, `core.js` toast/redirect rules. Removed extras: `admin-login` route limiter, `Model::shouldBeStrict`, `data-method`/`data-confirm` form handling. |
| 2026-12-03 | **Review agent findings applied (small real-bug fixes only):** fixed bcrypt dummy hash (per-request `Hash::make` made unknown emails twice as slow — user enumeration); lock key by account (Unicode/collation lock bypass); role sync never wipes all permissions if no routes are found; audit masking covers `*_code`, `*_pin`, card/CVV, ID and passport numbers; SPA axios no longer forces JSON (would break KYC file uploads) or sends the XSRF token cross-origin, and redirects to `/login` on 401 (except the guard's `/api/v1/me` check); route-permission test now covers every admin route and allows GET create/edit form pages. Tests added: session regeneration on sign-in, one lock for email case/space variants, short-path redirects, JSON 401 from `AdminMiddleware`, `assertGuest` on max session age. **Deferred** to Phase 12/13 (deployment): trusted proxies, `SESSION_SECURE_COOKIE` default on production, per-account failure cap across IPs, audit actor when admin and customer share one browser session, MySQL trigger privileges on the production database. Pest: 70 tests pass, Pint clean, build passes; browser re-check on `/admin-login`, wrong password, sign-in, sign-out link all OK. |
| 2026-12-03 | New admin sign-in page (`resources/views/admin/auth/login.blade.php`) built from social-cart-app's login layout with corporate styling; `.login-grid` and `.animate-fade-up` added to `app.css`; `core.js` password eye now swaps icons and shows the Caps Lock warning (`data-caps-check`). Browser check on desktop (1440×900) and mobile (375×812): layout, validation errors, eye toggle, Caps Lock warning and sign-in all work. Pest: 70 tests pass, build passes. |
| 2026-12-03 | Admin sign-in redesigned after user feedback (the split brand-panel version looked like a SaaS marketing page): now a plain bank-style staff sign-in — header, form, security notice, legal footer; grid and fade CSS removed. Browser check desktop and mobile: layout, field errors and sign-in OK. Pest 70 pass, build passes. |
| 2026-12-03 | Added social-cart's demo login (user request): `AdminSeeder` creates the demo Super Administrator on `APP_ENV=local` only (called from `DatabaseSeeder`), and the sign-in page shows a "Demo login (local only)" box with Autofill (`data-action="fill-demo-login"`). Tests: seeder creates nothing on production/staging/testing, no duplicate, box hidden outside local. Seeded on local MySQL. Browser: Autofill fills the form and signs in as Super Administrator. Pest 78 pass. **Production must run `APP_ENV=production`** — on any other value the demo account and box would appear. |
