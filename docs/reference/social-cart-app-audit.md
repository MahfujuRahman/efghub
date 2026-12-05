# Audit — `social-cart-app` (packages, coding style, component style)

**Audited:** 2026-12-02 · **Project path:** `~/Project/social-cart-app` · **Last commit:** `5b00b57`
**Purpose:** learn the house conventions and decide which to reuse in this financial platform.
Read-only audit: nothing in `social-cart-app` was changed. Tests were not run.
**Second pass 2026-12-03:** migrations, seeders, the role and permission system, the API layer, Blade layout and sidebar, table partials, and all Vue code (router, guards, stores, services, mixins, components). See section 8 for the layer-by-layer code pattern.

---

## 1. Summary

`social-cart-app` is a large, mature Laravel 13 project (910 PHP files, 141 repositories, 112 models, 55 DataTables, 330 Blade views, 151 test files). It serves a Blade admin panel and a `/api/v1` REST API for a separate Next.js site.

**Overall:** the security and money-handling parts are strong and worth copying: the immutable audit log, the single-writer coin ledger with idempotency and row locks, encrypted casts, admin MFA and IP allow-list, and per-route permissions. The everyday CRUD layering is weaker. Repositories are static, return UI response arrays (routes, flash types, delays), and send raw exception messages to the browser. Services are mostly pass-through. 32 state-changing admin actions use `GET`.

| Area | Grade | One-line verdict |
|---|---|---|
| Packages | Good | Sensible, well-known packages; frontend mixes jQuery, DataTables and Vue |
| Backend architecture | Fair | Clear 3-layer rule, but the layers are inverted in CRUD code |
| Security / audit | Very good | Immutable audit log, MFA, IP allow-list, encrypted fields, rate limits |
| Money handling | Mixed | Excellent coin ledger; decimal columns but 301 `(float)` casts |
| Blade components | Good | Consistent `x-form.*`, `x-detail.*`, `x-sidebar.*` library |
| JavaScript | Fair | 28 global helper files + Vue islands; 110 inline `onclick` handlers |
| Tests | Very good | 151 PHPUnit feature tests, ownership-scoping helpers |
| Documentation | Very good | `PROJECT_OVERVIEW.md` + living `docs/PROJECT_STATUS.md` |

---

## 2. Packages

### PHP (`composer.json`)

| Package | Constraint | Used for | Reuse here? |
|---|---|---|---|
| `laravel/framework` | ^13.39 | Framework | Yes (we have ^13.17) |
| `laravel/sanctum` | ^4.3 | API auth: cookie for web, bearer for mobile | Only if we build a separate SPA/API (decision D2) |
| `spatie/laravel-permission` | ^8.3 | Roles and permissions, `permission:` route middleware | **Yes** — fits Phase 02 |
| `yajra/laravel-datatables` (+ buttons) | ^13.0 | Every admin list screen | **Yes** for the admin portal, if we use Blade admin |
| `barryvdh/laravel-dompdf` | ^3.1 | Invoice PDFs | **Yes** — statements and signed agreements |
| `bacon/bacon-qr-code` | ^3.1 | QR for TOTP MFA setup | **Yes** — admin MFA |
| `tightenco/ziggy` | ^2.6 | Laravel routes in JS | Only with Vue/Inertia |
| `laravel/socialite` | ^5.29 | Social login | No |
| `kreait/firebase-php`, `firebase/php-jwt` | ^8.3 / ^7.1 | Push notifications, Apple sign-in | No |
| `pusher/pusher-php-server` | ^7.2 | Realtime chat | No |
| Dev: `phpunit/phpunit` ^12.5, `laravel/pint`, `pail`, `pao`, `mockery` | | Testing and style | We use **Pest** instead (already installed) |

Custom TOTP lives in `app/Support/Totp.php`, and the PHP MFA works without an extra package.

### JavaScript (`package.json`)

| Package | Used for | Reuse here? |
|---|---|---|
| `vue` ^3.5, `vue-router` ^4.6, `pinia` ^3 + persisted state | Small Vue "islands" mounted into Blade pages (only role create/edit, login, dashboard) | Depends on D2 |
| `jquery` ^4, `datatables.net-dt` ^2.3 | DataTables front end | Only with Yajra |
| `axios` | Generic `.axios_form` submit handler | Yes |
| `sweetalert2`, `izitoast` | Confirm dialogs, toasts | Optional (pick one) |
| `@fortawesome/fontawesome-free` | Icons | Optional (inline SVG is used too) |
| `tailwindcss` ^4, `@tailwindcss/vite`, `vite` ^8 | Styling and build | **Yes** (same as ours) |

---

## 3. Backend coding style

### 3.1 Layering — Controller → Service → Repository

The documented rule (`PROJECT_OVERVIEW.md`, `README.md`): controllers are thin, services hold business rules, and repositories are the only layer that touches Eloquent.

**What the code actually does** (traced through Brand, KYC review and coin ledger):

- **Controllers** inject the service, call one method, and pass the returned array to `responseReturn()`. The same 8-line `responseReturn(...)` block is repeated in every action (`Admin/Manage/BrandController.php`).
- **Services** are often pure pass-through. `BrandService::store()` is just `return BrandRepository::storeByRequest($request);` (`app/Services/Admin/Manage/BrandService.php`).
- **Repositories** are **all-static** classes (820 static methods) extending an abstract `Repository` with `static model()`. They hold the real logic: DB transactions, file storage, **and the HTTP response shape** (`'route' => route('admin.brand.index')`, `'flashType'`, `'delay'`). 16 of 141 repositories build `route()` responses.
- The rule is broken in places. For example, `KycReviewController::show()` queries `KycVerification::query()` directly (`app/Http/Controllers/Admin/Manage/KycReviewController.php:28`). 8 controller files call `Model::query()`.

**Assessment:** the layer names are clear, but responsibilities are upside down. Business logic and UI concerns sit in the data layer, and the service layer adds nothing. Static repositories can't be swapped or mocked through the container.

### 3.2 Admin JSON response protocol

Admin forms post through AJAX and get back `Controller::responseReturn()` (`app/Http/Controllers/Controller.php:16`):
`{ status, type, flash_type, message, description, data, id, slug, redirect_to, redirect_class, delay }`.

- Repositories return `type` values such as `created`, `updated` and `destroy`, but the `switch` only handles `create`, `update`, `delete`, `change` and `error` (`Controller.php:34`, `BrandRepository.php:40`, `:176`). So most responses fall through to `default`. It works by accident, because the message string is truthy.
- There are three response helpers with three different shapes: `responseReturn`, `responseWithSuccess` and `responseWithError`.

### 3.3 API layer (good)

`app/Http/Controllers/Api/V1/ApiController.php` has one envelope, `{ success, message, data, meta.pagination }`, with `respondOk`, `respondCreated`, `respondError` and `respondPaginated`. It supports offset and cursor pagination through `meta.pagination.type`, and 40 API Resources. This is clean and consistent.

### 3.4 Routes

- Admin routes use `Route::controller(X::class)->prefix(...)->group()` with string action names, and **every route has its own `->middleware('permission:x.y')`** (`routes/admin.php`). Permission naming: `brand.view|create|update|destroy`.
- Admin group middleware: `['auth:admin', 'admin', RecordAdminAudit::class]`.
- **32 state-changing actions use `GET`**: approve, suspend, ban, KYC approve, status toggle, withdraw approve and others (for example `routes/admin.php:193-203`, `:242`, `:340`). A link or image tag can trigger them, and only the same-site cookie protects against CSRF.

### 3.5 Validation (FormRequests)

- 116 FormRequests, grouped by feature folder. Rules use array syntax with `Rule::exists(Model::class, 'id')`.
- 114 of 116 have `authorize(): return true`. Authorisation relies on route middleware only.
- Status rules hard-code values, e.g. `Rule::in(['active','inactive'])`, instead of the enum.
- Store and update rules drift apart: `BrandStoreRequest` allows `max:5048` and `BrandUpdateRequest` allows `max:2048`, while the message says "20mb". `svg` uploads are allowed, which is an XSS risk if the file is served inline.

### 3.6 Models and enums

- Laravel 13 **PHP attributes** `#[Fillable([...])]` and `#[Guarded(['id'])]` instead of `$fillable` properties. The `casts()` method is used.
- **Encrypted casts** for secrets: `'bank_details' => 'encrypted:array'`, `'legal_ids' => 'encrypted:array'`, with masking helpers such as `maskedBank()` (`app/Models/KycVerification.php`).
- **Immutable models** throw in `updating`/`deleting` hooks (`app/Models/AuditLog.php`).
- 65 backed string enums, usually with `label()`, `options()` and `getValuesForMigration()`. Case naming is mixed: 60 use TitleCase (`Pending`) and 5 use UPPER (`StatusEnum::ACTIVE`, `UserTypeEnum::SUPPER_ADMIN` — note the typo).

### 3.7 Type safety and style

- 122 of 717 public controller methods have no return type, and route ids are untyped (`edit($id)`).
- There is no `pint.json`, so Pint runs with the default Laravel preset.
- `app/Helpers/Helper.php` is autoloaded and holds global functions: `money()`, `admin_time()`, `generateCrudTitle()`, `getMedia()` and others.
- `app/Support/` holds focused helper classes: `Money`, `Totp`, `SafeHtml`, `PhoneNumber`, `AdminPermissions` and `KycRequirements`. This is a good pattern.

### 3.8 Error handling

- **78 places return `$e->getMessage()` to the browser** inside `catch (Throwable $e)` blocks (for example `PageRepository.php:40`, `WithdrawRequestRepository.php:135`). Users then see SQL errors and internal details, and the exception is never logged.
- Manual `DB::beginTransaction()`/`commit()`/`rollBack()` with early `return` inside the transaction, instead of `DB::transaction(fn () => ...)`.

### 3.9 Money

- Migrations use `decimal` columns (88; no float or double columns), and models cast to `decimal:2`. **Good.**
- But the code has **301 `(float)` casts**. `Money::format()` converts every amount to float (`app/Support/Money.php:22`). Float maths on money is fine for display but not for calculations.
- **The coin ledger is the best code in the project** (`app/Repositories/CoinLedgerRepository.php`). It has a single writer (`apply()`), `DB::transaction`, `lockForUpdate()` on the balance row, an idempotency key checked before and again under the lock, a unique constraint, no negative balances, an immutable ledger row with `balance_before`/`balance_after`, reversals linked by `reverses_ledger_id`, and the acting admin recorded. A test enforces that nothing else writes the balance column. It's single-entry with integer coins, but it's the right model to grow into our double-entry ledger.

### 3.10 Security features worth noting

- Separate `admin` guard and `admins` table; `AdminMiddleware` enforces inactive-account logout, a 2-hour idle timeout, a maximum session age, an **IP allow-list** and **forced TOTP MFA** (`app/Http/Middleware/AdminMiddleware.php`).
- `RecordAdminAudit` middleware writes an audit row for every non-read admin action. It masks secrets in the input (`AuditLogRepository::sanitize`) and skips requests where the controller already wrote a richer before/after entry.
- `Gate::before` gives Super Admin every permission.
- Named rate limiters (`api`, `feed`, `auth`, `coupon-redeem`) are turned off only on staging during load tests (`AppServiceProvider.php:127`).
- Commands for backup, **backup-restore testing**, re-encryption, KYC document purge and staging anonymisation.
- **Bug:** the intended-URL-after-login is stored under one **global** cache key, `Cache::put('intended_url', ...)` (`AdminMiddleware.php:89`, `:102`). It's shared by every admin and visitor, so one admin can be redirected to another admin's last URL.

---

## 4. Frontend and component style

### 4.1 Admin panel = Blade + Tailwind 4 + Yajra DataTables

The project overview states that the admin panel is **not Vue**. Typical page structure (`resources/views/admin/manage/brand/`):

- `index.blade.php` — `@extends('admin.layout.master')`, `<x-breadcrumb>`, filter toggle, `@can('brand.create') <x-add-button>`, `<x-filter-panel>`, a card holding `{{ $dataTable->table() }}`, and `@push('scripts') {{ $dataTable->scripts() }}`.
- `create.blade.php` / `edit.blade.php` — a `<form class="axios_form">` using `x-form.*` components in a 12-column grid.
- `partials/` — `action`, `status` and `media` cells rendered by the DataTable class.

**DataTable classes** (`app/DataTables/Admin/*DataTable.php`) render cells with `view('…partials.action')`, filter with `when(request('status'))`, and use a shared Tailwind `dom` layout.

### 4.2 Blade component library (47 anonymous components)

| Group | Components |
|---|---|
| `x-form.*` | `input`, `select`, `select2`, `textarea`, `checkbox`, `toggle`, `switch`, `status`, `date-picker`, `media-selector`, `category-picker` |
| `x-detail.*` | `card`, `header`, `info`, `tile`, `strip`, `figure`, `timeline`, `password-history` |
| `x-sidebar.*` | `group`, `link`, `icon` |
| `x-modal.*` | `document-view-modal`, `image-view-modal`, `modal-button` |
| `x-filter.*`, misc | `filter-panel`, `breadcrumb`, `add-button`, `back-button`, `submit-button`, `flash`, `status`, `input-error` |

**Props convention:** `name`, `label`, `req`, `col` (grid classes, default `col-span-12 md:col-span-6 lg:col-span-4`), `placeholder` and `value` (defaults to `old($name)`), with `$attributes->merge(['class' => ...])`. Theme tokens are semantic Tailwind classes: `bg-card`, `bg-field`, `border-line`, `text-heading`, `text-body`, `text-muted`, `bg-chip`.

**Issues in components:**
- `x-form.input`'s `<label for="{{ $name }}">` ignores `inputId` (`resources/views/components/form/input.blade.php:26`), so the label points at the wrong element when an id is passed. The project already hit this kind of duplicate-id bug (see its overview).
- Labels are printed unescaped with `{!! $label !!}`.
- **Confirmed bug:** the Brand create form sends `name="parent_id"` (`resources/views/admin/manage/brand/create.blade.php:46`), but `BrandStoreRequest` and `BrandRepository::storeByRequest` read `category_id`. **The category chosen when creating a brand is silently dropped.** Edit uses `category_id` correctly.

### 4.3 JavaScript

- `resources/js/app.js` imports **28 global helper files** (`helpers/*.js`) on every admin page. Each one attaches its own document listeners.
- `helpers/core.js` holds the generic `.axios_form` handler: AJAX submit, loading button, validation errors placed under fields (422), toast, then redirect with a delay.
- Vue 3 is used only as islands: `mixins/backendComponent.js` mounts a component onto any element whose `id` matches, passing `data-*` attributes as props, with Pinia, router and global components attached. Only a few Vue views exist (login, dashboard, role create/edit).
- **110 inline `onclick=""` handlers** and 5 inline `<script>` blocks in Blade. The project itself notes that this blocks adding a Content-Security-Policy header.

---

## 5. Tests

- PHPUnit 12, class-based (`class CoinLedgerTest extends TestCase`), with `test_snake_case_names` and `RefreshDatabase`.
- 147 feature tests and 4 unit tests. They cover ownership scoping, rate limits, the security suite, encryption at rest, backup restore, N+1 checks, admin page smoke tests and an inline-script guard.
- Reusable test traits in `tests/Concerns/`: `ActsAsAdmin`, `AssertsOwnershipScoping`, `CreatesLifecycleOrders`.
- Tests are named after spec points ("V4-2 (points 20, 32…)"), which gives traceability from requirement to test. Worth copying.

---

## 6. Findings list

| # | Severity | Finding | Where |
|---|---|---|---|
| 1 | High | Brand create sends `parent_id`, backend reads `category_id`; category lost on create | `views/admin/manage/brand/create.blade.php:46` |
| 2 | High | 78 `catch` blocks return `$e->getMessage()` to the browser and don't log | e.g. `Repositories/PageRepository.php:40` |
| 3 | High | 32 state-changing admin actions (approve, ban, suspend, KYC approve, withdraw approve) use `GET` | `routes/admin.php:193-203, 242, 340` |
| 4 | Medium | Global `intended_url` cache key shared across all users | `Middleware/AdminMiddleware.php:89, 102` |
| 5 | Medium | 301 `(float)` casts on money; `Money::format` uses float | `Support/Money.php:22` |
| 6 | Medium | Repositories build HTTP responses (routes, flash, delay); services are pass-through | `Repositories/BrandRepository.php` |
| 7 | Medium | SVG uploads allowed for brand images | `Requests/Brand/BrandStoreRequest.php:30` |
| 8 | Low | Response `type` values don't match the `switch` in `responseReturn` | `Controller.php:34` vs `BrandRepository.php:40` |
| 9 | Low | Store/update upload limits differ (5048 vs 2048 KB), message says 20 MB | `Requests/Brand/*` |
| 10 | Low | `x-form.input` label `for` ignores `inputId`; label printed unescaped | `components/form/input.blade.php:26` |
| 11 | Low | 122 controller methods with no return type; untyped `$id` params | `app/Http/Controllers` |
| 12 | Low | Mixed enum case style (`ACTIVE` vs `Pending`); typo `SUPPER_ADMIN` | `app/Enums` |
| 13 | Low | Business rule "repositories only" broken in 8 controller files | e.g. `KycReviewController.php:28` |
| 14 | Low | 110 inline `onclick` handlers prevent a CSP header | `resources/views` |
| 15 | Medium | Admin auth store persisted to `localStorage` (`persist: true`) and logged with `console.log` | `resources/js/stores/authStore.js` |
| 16 | Medium | Permission actions too coarse for finance: approve, reject and toggle all map to `.update` | `app/Support/AdminPermissions.php` `action()` |
| 17 | Low | jQuery loaded twice: `public/assets/.../jquery-3.7.1.min.js` and npm `jquery ^4` | `admin/layout/partials/scripts.blade.php` |
| 18 | Low | `brands.created_by` / `updated_by` columns exist but the repository never fills them | `create_brands_table`, `BrandRepository` |
| 19 | Low | Some API controllers skip the service and call the repository directly | `Api/V1/BuyerKycController.php` |
| 20 | Low | Brand colour `#FE2C55` hard-coded across Vue and Blade instead of a theme token | `views/admin/role/Create.vue`, `components/sidebar/link.blade.php` |
| 21 | Medium | Base `Repository::update()` returns `bool`, but 4 repositories assign it back to the model variable (`$brand = self::update($brand, $data)`) and return it as `data`, so the caller gets `true` instead of the record | `BrandRepository.php:78`, `CategoryRepository.php:82`, `CategoryAttributeRepository.php:84`, `LocationRepository.php:91` |
| 22 | Low | Base `Repository::countAll()` calls `static::model()::getAll()`, which doesn't exist on an Eloquent model; it would throw if called (currently unused) | `app/Repositories/Repository.php` |
| 24 | **High** | Admin login page prints the seeded admin email and password in a "Dev credentials / Autofill" box whenever `APP_ENV=local`, and the project overview says the **live server runs with `APP_ENV=local`**. If that seeded password was never changed, anyone can open the live admin login and sign in | `resources/views/admin/auth/login.blade.php:484-500` |
| 25 | Medium | Admin logout is a `GET` route, so any page or image link can sign an admin out (CSRF logout) | `routes/admin.php` `admin-logout` |
| 26 | Low | Admin login always uses "remember me" (`login($admin, true)`) and returns the whole admin model as `data` | `Services/Admin/AuthService.php` |
| 23 | Low | Only 80 of 141 repositories extend the base `Repository`; the other 61 are plain static helper classes. `model()` has no return type in any of the 81 that define it | `app/Repositories` |

---

## 7. What to reuse in this financial platform

### Adopt as-is (or nearly)
1. **Separate `admin` guard + `admins` table + `AdminMiddleware`** (idle timeout, max session age, IP allow-list, forced MFA) → Phase 02 / 11.
2. **`spatie/laravel-permission` with `->middleware('permission:x.y')` on every admin route** → Phase 02.
3. **Immutable `AuditLog` model + `AuditLogRepository::record()` + `RecordAdminAudit` middleware** with secret masking and before/after values → Phase 02.
4. **The coin-ledger write pattern** (one writer, `DB::transaction`, `lockForUpdate`, idempotency key re-checked under the lock, unique constraint, immutable rows, linked reversals, acting admin) → extend to double-entry journals in Phase 08.
5. **`encrypted:array` casts + masking helpers** for ID numbers and bank details → Phase 04 (KYC).
6. **Blade component library** (`x-form.*`, `x-detail.*`, `x-breadcrumb`, `x-filter-panel`) and semantic Tailwind theme tokens → admin portal.
7. **Yajra DataTable classes** with partial-rendered action/status cells → admin lists.
8. **`ApiController` envelope** (only if we build an API).
9. **Backup + restore-test commands** and **KYC retention/purge command** → Phase 12.
10. **Test traits for ownership scoping** and tests named after spec points → every phase.
11. **TitleCase enums with `label()` and `options()`** (our CLAUDE.md requires TitleCase too).

### Change when we copy
1. **Layering:** keep Controller → Service, but put business rules in **services** (or small action classes). Use normal injected classes, not static repositories, and never build routes or flash messages below the controller.
2. **Errors:** throw domain exceptions, log them, and show a generic message. Never return `$e->getMessage()`.
3. **HTTP verbs:** every state change uses `POST`/`PATCH`/`DELETE`. This matters for approve, activate, suspend, post-deposit and reverse.
4. **Money:** no `(float)` anywhere in financial code. Use `decimal` columns plus string/BCMath maths, or a money library (decision D4).
5. **Authorisation in FormRequests or policies** as well as route middleware, especially for customer-owned records.
6. **One response helper** with matching `type` values, or plain redirects with flash for Blade forms.
7. **No inline JS handlers**, so a CSP header can be enabled from day one (banking site).
8. **Return types on every method; typed route parameters** (our CLAUDE.md requires them).
9. **Pest, not PHPUnit classes** (this project already has Pest installed).
10. **Pick one frontend approach** (decision D2). `social-cart-app` mixes Blade, jQuery, DataTables and Vue islands. For us, either Blade admin plus a Vue/Inertia customer portal, or Inertia for both. Avoid three stacks in one app.

---

## 8. Code pattern reference (layer by layer)

How each layer is written in `social-cart-app`, and the version this project follows. The rule: **same folders, names, shapes and components; the audit fixes applied.**

### 8.1 Folder map

| Layer | social-cart-app | This project |
|---|---|---|
| Admin controller | `app/Http/Controllers/Admin/<Module>/XController.php` | Same |
| API controller | `app/Http/Controllers/Api/V1/XController.php` extends `ApiController` | Same (serves the Vue SPA) |
| Form request | `app/Http/Requests/<Module>/XStoreRequest.php`, `XUpdateRequest.php`; API ones in `Requests/Api/` | Same |
| Service | `app/Services/Admin/<Module>/XService.php`, `app/Services/Api/V1/XService.php` | Same, **but services hold the business rules** |
| Repository | `app/Repositories/XRepository.php` (static, extends `Repository`) | Same location; **queries only**, no routes, flash or messages |
| Model | `app/Models/X.php` with `#[Fillable]`, `#[Guarded(['id'])]`, `casts()` | Same |
| Enum | `app/Enums/XStatusEnum.php` with `label()`, `options()`, `getValuesForMigration()` | Same, **TitleCase cases only** |
| DataTable | `app/DataTables/Admin/XDataTable.php` | Same |
| API resource | `app/Http/Resources/XResource.php` extends `ApiResource` | Same |
| Support classes | `app/Support/*` (`AdminPermissions`, `Money`, `Totp`, …) | Same |
| Admin views | `resources/views/admin/<module>/<resource>/{index,create,edit,show}.blade.php` + `partials/{action,status}` | Same |
| Blade components | `resources/views/components/{form,detail,sidebar,modal,filter}/…` | Same |
| Admin JS | `resources/js/helpers/*.js` imported by `app.js` | `resources/js/admin/…` with its **own Vite entry** (`admin.js`) |
| Vue SPA | `resources/js/{App.vue, route, stores, services, mixins, plugin, components, views}` | Same structure, for the customer website and portal (`app.js` entry) |

**Why two Vite entries here:** social-cart loads all 28 admin helpers, jQuery and DataTables on every page. Our customer SPA and PWA must stay small and must not load admin code. So we use `resources/js/app.js` for the customer SPA and `resources/js/admin.js` for admin helpers and Vue islands.

### 8.2 Migration

social-cart style, kept: `foreignIdFor(Model::class)`, enum columns from `XEnum::getValuesForMigration()` with a `->comment()`, `created_by`/`updated_by` FKs to `admins`, `softDeletes()` on normal records, and a class-level docblock that names the requirement.

```php
Schema::create('accounts', function (Blueprint $table) {
    $table->id();
    $table->foreignIdFor(User::class)->constrained()->restrictOnDelete();
    $table->string('account_number', 34)->unique();
    $table->enum('status', AccountStatusEnum::getValuesForMigration())->default(AccountStatusEnum::Active->value);
    $table->char('currency', 3);
    $table->foreignIdFor(Admin::class, 'created_by')->nullable()->constrained('admins')->nullOnDelete();
    $table->foreignIdFor(Admin::class, 'updated_by')->nullable()->constrained('admins')->nullOnDelete();
    $table->timestamps();
    $table->softDeletes();
});
```

Financial tables follow the coin-ledger migration: **no `softDeletes`, no `updated_at`**, `CHECK (amount > 0)` on MySQL, a unique idempotency key, and a separate migration adding **database triggers that block UPDATE/DELETE** (`add_immutability_triggers_to_coin_ledger.php`). Amounts are `decimal(20, 4)` (decision D4), never integer coins.
**Fix:** always fill `created_by`/`updated_by` (social-cart leaves them empty).

### 8.3 Model

```php
#[Fillable(['user_id', 'account_number', 'status', 'currency', 'created_by', 'updated_by'])]
#[Guarded(['id'])]
class Account extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'status' => AccountStatusEnum::class,
            'id_number' => 'encrypted',            // secrets encrypted at rest
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

Immutable models (audit log, journal entries) throw `LogicException` in `static::updating` and `static::deleting`, as `AuditLog` does. Masking helpers such as `maskedBank()` live on the model.

### 8.4 Enum

```php
enum AccountStatusEnum: string
{
    case Active = 'active';
    case Restricted = 'restricted';
    case Suspended = 'suspended';

    public static function getValuesForMigration(): array
    {
        return array_map(fn (self $status): string => $status->value, self::cases());
    }

    /** @return array<string, string> */
    public static function options(): array { /* value => label */ }

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Restricted => 'Restricted',
            self::Suspended => 'Suspended',
        };
    }
}
```

### 8.5 Repository (queries only)

social-cart: static class, `public static function model()`, base helpers `query()`, `find()`, `findOrFail()`, `create()`, `update()`, `delete()`. Read methods are named after their meaning: `forUser()`, `ownedBy($userId, $id)`, `latest()`.

```php
class AccountRepository extends Repository
{
    public static function model(): string
    {
        return Account::class;
    }

    public static function ownedBy(int $userId, int $accountId): ?Account
    {
        return static::query()->where('user_id', $userId)->find($accountId);
    }
}
```

**Fix:** no `try/catch`, no `DB::beginTransaction()`, no `route()`, no flash type or message in repositories. Those go in the service or controller.

**Base `Repository` for this project:** same static API as social-cart (`model()`, `query()`, `getAll()`, `first()`, `find()`, `findOrFail()`, `create()`, `update()`, `delete()`), with these corrections:

```php
abstract class Repository
{
    /** @return class-string<Model> */
    abstract public static function model(): string;

    public static function query(): Builder
    {
        return static::model()::query();
    }

    public static function countAll(): int
    {
        return static::query()->count();            // social-cart calls a non-existent getAll() on the model
    }

    public static function update(Model $model, array $data): Model
    {
        $model->update($data);

        return $model->refresh();                   // social-cart returns bool, then callers treat it as the model
    }

    // find(), findOrFail(), first(), getAll(), create(), delete() — same as social-cart, with return types
}
```

Financial repositories (journal entries, bank transactions) **do not get `update()` or `delete()`**: they override them to throw, matching the immutable models and database triggers.

**Project rule (user, 2026-12-04): every repository is written like `app/Repositories/AdminRepository.php`.**

```php
class AdminRepository extends Repository
{
    public static function model(): string
    {
        return Admin::class;
    }

    public static function findByEmail(string $email): ?Model
    {
        return self::query()->where('email', $email)->first();
    }

    public static function updateLogin(Model $admin): void
    {
        $admin->update(['last_login_at' => now(), 'last_login_ip' => request()->getClientIp()]);
    }
}
```

- `self::query()`, `self::create()` and `self::update()`, never `Admin::query()`.
- Generic `Model` / `?Model` / `Collection` types.
- Small static methods named by what they find or do.
- No `Request` parameters, no response arrays, no try/catch.
- The service maps the request to an array, calls the repository, and returns the `{type, flashType, message, route, data, delay}` result for `responseReturn()`.

### 8.6 Service (business rules)

```php
class AccountService
{
    public function suspend(Account $account, Admin $admin, string $reason): Account
    {
        return DB::transaction(function () use ($account, $admin, $reason): Account {
            $before = $account->only('status');
            AccountRepository::update($account, ['status' => AccountStatusEnum::Suspended, 'updated_by' => $admin->id]);
            AuditLogRepository::record('account.suspended', $account, $before, $account->only('status'), ['reason' => $reason], $admin);

            return $account;
        });
    }
}
```

`DB::transaction(fn () => …)` closures, typed parameters and return types. Domain errors are thrown as exceptions (like `InsufficientCoinsException`), not returned as `['type' => 'error', 'message' => $e->getMessage()]`.

### 8.7 Admin controller (Blade + axios JSON)

The **response shape stays the same**, so the shared `.axios_form` JS and Vue `crud.js` work unchanged: `{ status, type, flash_type, message, redirect_to, delay, data }` from `responseReturn()`. The controller builds it, not the repository.

```php
class AccountController extends Controller
{
    public function __construct(private readonly AccountService $accountService) {}

    public function index(AccountDataTable $dataTable): mixed
    {
        return $dataTable->render('admin.account.index', ['title' => __('Accounts')]);
    }

    public function suspend(SuspendAccountRequest $request, int $id): JsonResponse
    {
        $account = $this->accountService->suspend(AccountRepository::findOrFail($id), $request->user('admin'), $request->validated('reason'));

        return $this->responseReturn(type: 'update', flashType: 'success', res: $account, route: route('admin.account.show', $id), extraUpdate: true);
    }
}
```

**Fixes:** matching `type` values (`create`, `update`, `delete`, `change`, `error`), a return type on every method, typed `int $id`, and unexpected exceptions left to Laravel's handler, which logs them and shows a generic message.

### 8.8 Routes and permissions

social-cart style, kept exactly: `Route::controller(X::class)->prefix('…')->group(fn () => …)`, string action names, and `->name('x.action')->middleware('permission:x.action')` on **every** route. The admin group middleware is `['auth:admin', 'admin', RecordAdminAudit::class]`. `AdminPermissions::forRoute()` works out each permission from the route name, `AdminRolesSeeder` syncs the permissions and roles, `Gate::before` lets Super Admin through, and the Vue role editor is mounted in Blade.

```php
Route::controller(AccountController::class)->prefix('account')->group(function () {
    Route::get('/list', 'index')->name('account.index')->middleware('permission:account.view');
    Route::get('/show/{id}', 'show')->name('account.show')->middleware('permission:account.view');
    Route::post('/suspend/{id}', 'suspend')->name('account.suspend')->middleware('permission:account.suspend');
});
```

**Fixes:**
- **POST for every state change** (social-cart uses GET for 32 of them).
- **Finer actions for money and accounts:** `AdminPermissions::action()` gets explicit actions such as `approve`, `post`, `reverse`, `suspend` and `activate`, instead of folding them into `update`. Maker–checker needs "can record a deposit" and "can approve it" to be separate permissions (decision D7).

### 8.9 Form request

```php
class SuspendAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('account.suspend') ?? false;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'max:500'],
        ];
    }
}
```

**Fixes:** `authorize()` really checks permission or ownership; enum fields use `Rule::enum(XEnum::class)`; store and update rules are shared, not copy-pasted; no SVG uploads.

### 8.10 DataTable

Kept as-is: an `EloquentDataTable` with `addIndexColumn()`, cells rendered from `view('admin.<module>.partials.action', compact('query'))`, `rawColumns(['status', 'action'])`, filters with `->when(request('status'), …)`, `minifiedAjax()`, and the shared Tailwind `dom` layout string.

### 8.11 Blade views and components

Kept as-is:
- `index.blade.php`: `@extends('admin.layout.master')` → `<x-breadcrumb>` → filter toggle → `@can('x.create') <x-add-button>` → `<x-filter-panel>` → a card with `{{ $dataTable->table() }}` → `@push('scripts') {{ $dataTable->scripts() }}`.
- `create`/`edit`: `<form class="axios_form">` + `@csrf` + `x-form.*` components with `name`, `label`, `req` and `col` props in a 12-column grid + `<x-submit-button>`.
- Table cells: `partials/action.blade.php` → `<x-action :can-edit=… :edit-route=… />`, `partials/status.blade.php` → `<x-status>`.
- Detail pages: `x-detail.card`, `header`, `info`, `tile`, `timeline`.
- Sidebar: `<x-sidebar.group>` / `<x-sidebar.link :href :title :icon :active>` inside `@can`.
- Theme: semantic tokens in `app.css` (`bg-page`, `bg-card`, `bg-field`, `border-line`, `text-heading`, `text-body`, `text-muted`, `bg-chip`) with dark mode through a `.dark` class.

**Fixes:**
- Label `for` uses the real input id.
- Labels are escaped.
- No inline `onclick`: buttons get `data-action` / `data-url` attributes, and `admin.js` uses event delegation.
- The brand colour is a theme token, not a hard-coded hex.
- jQuery is loaded once, from npm.

### 8.12 Vue SPA (customer website + portal)

social-cart's Vue code is small (an admin login, a dashboard and the role editor), but its structure is the template:

| File | Pattern |
|---|---|
| `App.vue` | `<component :is="layout"><RouterView/></component>`, layout picked from `route.meta.layout` |
| `route/index.js` | `createRouter(createWebHistory())`, routes with `meta: { layout, requiresAuth, guest }`, `router.beforeEach(authGuard)` |
| `route/guards.js` | `authGuard`: fetch user once (`auth.checked`), redirect by `requiresAuth` / `guest` |
| `services/api.js` | One axios instance: `withCredentials: true`, JSON headers, 401 interceptor → login |
| `services/<module>.js` | Plain objects of API calls (`auth.js`: `csrf()`, `login()`, `logout()`, `me()`) |
| `stores/*Store.js` | Pinia option stores: `authStore`, `loadingStore`, `validationStore` (`setErrors`, `getErrors`, `hasError`) |
| `mixins/crud.js` | Global `store(url, data)` / `update(url, id, data)`: loading on, clear errors, post, toast, redirect, put 422 errors into `validationStore` |
| `plugin/globalComponents.js` | Registers `Input`, `Button`, `Error` globally |
| `components/form/Input.vue` | `<script setup>`, `v-model`, props `title`, `field`, `req`, `col`, errors read from `validationStore` by field name |
| `components/form/Button.vue` | Shows a spinner from `loadingStore` |
| `plugin/toast.js` | `window.$toast(message, type)` (iziToast) |

**How the pieces are wired in social-cart (checked 2026-12-03):**
- **SPA shell:** `resources/views/admin/admin.blade.php` holds `<meta name="csrf-token">`, `@vite(['resources/css/app.css', 'resources/js/app.js'])` and `<div id="app"></div>`. The catch-all route `Route::view('/{any}', 'admin.admin')->where('any', '.*')` is **commented out** in `routes/web.php`, so the full SPA is not live there. Only the Vue islands (role editor) run. In this project the catch-all is enabled for the customer SPA.
- **Two ways Vue is used in `app.js`:** (1) `createApp(App)` + router + Pinia, mounted on `#app` only if that element exists; (2) `mountComponents()` from `mixins/backendComponent.js`, which mounts a component on any Blade `<div id="roleCreateComponent" data-store-url="…">` and passes the `data-*` attributes as props.
- **Globals, set once in `bootstrap.js`** (imported first by `app.js`): `window.axios` with the `X-CSRF-TOKEN` and `X-Requested-With` headers, `window.Swal` (SweetAlert2), `window.route` (Ziggy), `window.baseUrl`, and `import './plugin/toast.js'`.
- **Toaster:** **iziToast**. `plugin/toast.js` defines `window.$toast(message, type, title)` once (position `topCenter`, progress bar, pause on hover). It's used everywhere without imports: 44 calls in JS, 2 in Blade. Vue gets it as `app.config.globalProperties.$toast`.
- **Confirm dialogs:** **SweetAlert2**, through one shared `window.confirmSubmission(btnText, text)` in `helpers/core.js`, used by delete and status-change actions.

**Fixes for a banking portal:**
- **Do not persist the auth store** to `localStorage` (social-cart sets `persist: true`). Customer data must not stay on a shared phone or PC. Check the session with `/api/v1/me` on load.
- No `console.log` of API responses.
- The API envelope is `{ success, message, data, meta }` (`ApiController`), so the SPA's `crud.js` reads `success` / `message` / `data` instead of the admin `responseReturn` shape.
- Theme tokens are shared with the admin portal; no hard-coded colours.
- The service worker never caches API responses or authenticated pages (Phase 03).

### 8.13 Tests

social-cart uses PHPUnit classes. We follow the same **coverage style**: ownership-scoping helpers (`AssertsOwnershipScoping`), `ActsAsAdmin`, permission-per-route tests, immutability tests and spec-point names. We write them in **Pest** (already installed here):

```php
it('refuses to suspend an account without the permission', function (): void {
    $admin = actingAsAdminWithout('account.suspend');
    $account = Account::factory()->create();

    $this->post(route('admin.account.suspend', $account->id), ['reason' => 'Fraud check'])
        ->assertForbidden();
});
```

### 8.14 Admin login (checked 2026-12-03)

**How it's wired in social-cart:**

1. **Route file registration.** `routes/admin.php` is not in the default `withRouting(web: …)`. It's loaded in `bootstrap/app.php` → `withRouting(then: fn () => Route::middleware('web')->group(base_path('routes/admin.php')))`.
2. **Routes** (top of `routes/admin.php`):
   ```php
   // Typing /ad, /adm, /admi or /admin redirects to the login page
   Route::get('{segment}', static fn () => redirect()->route('admin.login'))
       ->where('segment', 'ad(min)?|adm(in)?|admi(n)?|admin?')->name('admin.partial');

   Route::controller(AuthController::class)->as('admin.')->group(function () {
       Route::get('/admin-login', 'index')->name('login')->middleware('admin.guest');
       Route::post('admin-authenticate', 'authenticate')->name('authenticate');
       Route::get('admin-logout', 'logout')->name('logout');
   });
   ```
3. **Middleware aliases** in `bootstrap/app.php`: `'admin' => AdminMiddleware`, `'admin.guest' => RedirectIfAdminLoggedIn` (a signed-in admin opening the login page goes to `admin.dashboard`), plus the Spatie `permission` / `role` aliases. `redirectGuestsTo(fn ($r) => $r->is('admin*') ? route('admin.login') : null)` sends signed-out admins to `admin.login`. Without it, Laravel looks for a `login` route that doesn't exist.
4. **Controller** `Admin/AuthController`: `index()` returns `view('admin.auth.login')`. `authenticate(AdminLoginRequest)` calls `AuthService::login($validated, $ip, $userAgent)`, regenerates the session on success, and returns `responseReturn()` JSON with status **403** (IP not allowed) or **429 + Retry-After** (locked). `logout()` signs out, invalidates the session and regenerates the CSRF token; it redirects for a normal browser visit and returns JSON for AJAX.
5. **Service** `Admin/AuthService::login()`, in this order:
   - IP allow-list check, then the lock check (`RateLimiter`, key = email + IP; 5 failures → 15-minute lock, configurable in Admin Security).
   - **Same-time password check for unknown emails** (`Hash::check` against a dummy hash).
   - Inactive account refused.
   - **Two-factor:** if the admin has TOTP and no code was sent, it answers `data.two_factor_required = true`. A wrong code counts as a failed attempt.
   - On success: clear the limiter, store `admin_login_at` in the session, `Auth::guard('admin')->login($admin, true)`, update last login, write a security log line and an `admin_login_attempts` row (success / wrong password / wrong code / locked / blocked address / inactive).
6. **View** `resources/views/admin/auth/login.blade.php` is a **standalone page** (not `admin.layout.master`) with its own `@vite`, theme script and branding. The form is `<form action="{{ route('admin.authenticate') }}" method="POST" class="login_form">`.
7. **JS** `resources/js/helpers/login.js` (imported once by `app.js`) catches `submit` on `.login_form`:
   - posts with axios and shows a loading button;
   - on success: toast, then redirect to `response.route` after 1 s;
   - if `response.data.two_factor_required`: un-hides `#twoFactorField` and focuses the code input, and the same form is sent again with `code`;
   - 422 errors go under each field (`#<name>Error`).
   - Also defines the show/hide password toggle.

**Our version:**
- Same registration through `withRouting(then:)`, the same route names (`admin.login`, `admin.authenticate`, `admin.logout`), `admin.guest` + `redirectGuestsTo`, the same controller → `AuthService` split, the same lock / dummy-hash / IP allow-list / TOTP-second-step logic, the `admin_login_attempts` table, a standalone login Blade page and `.login_form` JS.
- **Fixes:**
  - **No credentials on the login page in any environment.** The first Super Admin comes from a documented artisan command (Phase 02), and test admins come from seeders that print nothing on screen.
  - **Logout is `POST`.**
  - **No "remember me" for admins** (session limits from `AdminMiddleware` apply).
  - Return only `{ redirect }`, not the admin model.
  - **TOTP is required for every admin** (SPEC §15).
  - The login path is set in config, so production can use a non-obvious path or an admin subdomain (MOU §8.1.7 "appropriately secured access route"). The `{segment}` partial-path redirect is **not** copied, because it advertises where the admin login is.
