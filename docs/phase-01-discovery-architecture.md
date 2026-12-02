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
- [ ] Vue 3 + Inertia (or Sanctum for SPA)
- [ ] Roles and permissions package
- [ ] Passkey / WebAuthn support
- [ ] Admin MFA (TOTP)
- [ ] PDF generation for statements
- [ ] PWA tooling (manifest + service worker)
- [ ] Third-party dependency and licence list started (SPEC §18)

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
