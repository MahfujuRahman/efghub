# Phase 01 — Discovery, architecture & database design

**Status:** Not started · **Milestone:** M1 · **Depends on:** —

## Goal

Lock the requirements, choose the stack and packages, and design the full database before any feature code is written.

## Sources

SPEC §1, §2, §14, §16, §19 (M1) · MOU §3, §9, §12 · PROP §2, §4, §5

## Tasks

### Requirements
- [ ] Confirm final scope against SPEC, MOU and PROP (see conflicts table in [README](README.md))
- [ ] Get answers to open decisions D1, D2, D3, D4, D11, D14
- [ ] Written milestone schedule with dates (MOU §12)

### Architecture
- [x] Admin portal frontend (D2a): Blade + Tailwind 4 + Yajra DataTables, `social-cart-app` component style
- [x] Public website + customer portal / PWA frontend (D2b): Vue 3.5 SPA inside Laravel (vue-router, Pinia, axios, Tailwind 4), `/api/v1` JSON API, Sanctum cookie auth
- [ ] Separate **customer** and **admin** auth guards and route areas (admin on its own prefix or subdomain)
- [ ] Layered structure: controllers → form requests → actions/services → models; financial logic only in services
- [ ] Private disk for documents (`storage/app/private`), encrypted at rest
- [ ] Notification channel: email (queued) + in-app database notifications
- [ ] Document the logical architecture (SPEC §14): client → API → auth/permissions → customer & admin services → ledger → reconciliation

### Packages (need approval before install — D3)
- [x] Vue 3.5 SPA: `vue`, `vue-router` 4, `pinia` 3, `axios`, `@vitejs/plugin-vue`; Sanctum for SPA auth (`install:api` run)
- [x] Roles and permissions: `spatie/laravel-permission` (config and migration published)
- [ ] Passkey / WebAuthn support (choose in Phase 04)
- [x] Admin MFA (TOTP): `bacon/bacon-qr-code` for the QR; TOTP code itself written in-house like `social-cart-app`'s `Support/Totp.php`
- [x] PDF generation for statements: `barryvdh/laravel-dompdf`
- [x] Admin tables: `yajra/laravel-datatables` + buttons, `jquery`, `datatables.net-dt`
- [x] Toast and dialogs: `izitoast`, `sweetalert2`; icons `@fortawesome/fontawesome-free`; `tightenco/ziggy` + `ziggy-js`
- [ ] PWA tooling (manifest + service worker) (choose in Phase 03)
- [x] Third-party dependency and licence list started — [dependencies.md](dependencies.md) (SPEC §18)

### Database design
- [ ] `users` (customers) and `admins` (staff) — separate tables
- [ ] `customer_profiles` — unique customer ID
- [ ] `applications`, `application_status_histories`, corporate sub-tables (representatives, beneficial owners)
- [ ] `documents` (KYC files), `document_reviews`
- [ ] `signatures` / consent records
- [ ] `accounts` — account number, type, currency, status, opening date, payment reference
- [ ] `account_holds`, `account_status_changes`
- [ ] `ledger_accounts` (chart of accounts), `journal_entries`, `journal_lines`
- [ ] `bank_transactions` (unique bank transaction ID), `deposits`, `deposit_status_histories`
- [ ] `reconciliations`, `reconciliation_items`, `statement_imports`
- [ ] `approvals` (maker–checker, if D7 = yes)
- [ ] `statements`, `notifications`, `audit_logs`, `login_histories`
- [ ] ER diagram added to this folder
- [ ] Money format decided (D4) — never float

### Design
- [x] Study the client's reference URLs and write the design concept — [reference/design-concept.md](reference/design-concept.md)
- [ ] Wireframes: public site, customer portal (mobile first), admin portal
- [ ] Original visual identity using client brand (D1) — no UBS elements

## Acceptance criteria

- Architecture and database design documented and approved by the client.
- Package list approved.
- All decisions needed by Phases 02–04 answered.

## Out of scope

Feature code.

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
| 2026-12-02 | Decision D2a: admin portal uses Blade + Tailwind 4 + Yajra DataTables, reusing the `social-cart-app` patterns (component library, DataTable classes, permission per route, immutable audit log) with the fixes listed in the audit's "Change when we copy" section. |
| 2026-12-02 | Decision D2b: public website and customer portal are one Vue 3.5 SPA inside this Laravel app (Vite, vue-router, Pinia, axios, Tailwind 4), using a `/api/v1` API with the `social-cart-app` response envelope and Sanctum cookie (SPA) auth. Admin stays Blade (D2a). |
| 2026-12-03 | Packages installed (user approved). Composer: sanctum 4.5, spatie/laravel-permission 8.5, yajra/laravel-datatables 13 + buttons 13.3, barryvdh/laravel-dompdf 3.1, bacon/bacon-qr-code 3.1, tightenco/ziggy 2.7. npm: vue 3.5.46, vue-router 4.6, pinia 3.0, axios, izitoast, sweetalert2, ziggy-js, jquery 4, datatables.net-dt 2.3, fontawesome-free 6.7, @vitejs/plugin-vue 6.1. Major versions matched to `social-cart-app`. `php artisan install:api` created `routes/api.php`, `config/sanctum.php` and the personal-access-tokens migration; Spatie config and migration published. Migrations **not run** yet. `composer audit` and `npm audit`: no vulnerabilities. Build passes; Pest 2/2 pass. **Left for Phase 02:** `$middleware->statefulApi()` in `bootstrap/app.php`, Sanctum stateful domains, `vue()` plugin and the second `admin.js` entry in `vite.config.js`, remove the sample `/user` route from `routes/api.php`. |
| 2026-12-03 | Studied the client's three reference URLs (UBS) in the browser for **design concept only**. Wrote down the segment tabs, header and page layout, the corporate pre-check flow (4 questions → stepper summary → application shell starting with email + code), and the UX patterns. Wrote our own visual-language rules: no UBS name, logo, red, Frutiger font or imagery. Saved in [reference/design-concept.md](reference/design-concept.md). New decisions D15 (segments) and D16 (pre-check questions). |
| 2026-12-03 | Decision D15: the website has **two segments, Individual and Corporate**, matching the two account products. No Wealth segment. Routes `/individual/*` and `/corporate/*`; `/` defaults to Individual. |
| 2026-12-03 | Website sitemap written into Phase 03 from PROP §3.A + SPEC §2.A: 16 pages mapped onto the two segments, plus shared header/footer parts and the basic SEO approach (server-side meta tags in the SPA shell, sitemap.xml, robots.txt, noindex on portal and admin). |
