# Financial Platform — Project Documentation

This folder tracks the build of the client's financial platform, phase by phase.
Each phase has its own file with a task checklist, acceptance criteria and a progress log.
**After every phase is finished, its file and the tracker below are updated.**

## Sources

| Short name | Document |
|---|---|
| **SPEC** | Client Financial Platform — Complete Developer Functional & Technical Specification (pasted text, sections 1–20) |
| **MOU** | MOU (sections 3–22) |
| **PROP** | Final Technical Development Proposal — S. M. Mahfujur Rahman (sections 2–14) |

References in the phase files use the form `SPEC §10`, `MOU §5.1`, `PROP §3.F`.

## Project summary

One responsive website, installable as a PWA, with four parts that share one Laravel backend and one MySQL database:

1. **Public website** — homepage, about, services, contact, login, apply, terms and privacy.
2. **Customer portal (PWA)** — registration, login, account applications, KYC, selfie, e-signature, dashboard, balances, transactions, statements, notifications.
3. **Admin portal** — separate secured interface: customers, applications, KYC review, account controls, deposits, ledger, reconciliation, reports, staff and roles, audit logs.
4. **Financial backend** — double-entry ledger, deposit recording and matching, reconciliation, balances, reports.

**No bank API.** All financial data lives in our own database. Deposits are recorded by finance staff from the company's real bank statement (manual entry or CSV import), matched to customers, approved, then posted to the ledger.

## Tech stack (decided 2026-12-02)

| Part | Technology |
|---|---|
| **Public website + customer portal (PWA)** | **Vue 3.5 single-page app (SPA)** inside this Laravel project, built with Vite from `resources/js`. Vue Router, Pinia, axios. Styled with **Tailwind CSS 4**. |
| **Admin panel** | **Laravel Blade**, component based (`x-form.*`, `x-detail.*`, `x-sidebar.*`), Yajra DataTables. Styled with **Tailwind CSS 4**. |
| Backend | Laravel 13, PHP 8.4, MySQL |
| SPA ↔ backend | `/api/v1` JSON API, Sanctum cookie (session) authentication |
| Admin roles | Spatie Laravel Permission, one `permission:` check on every admin route |
| Tests | Pest |
| Server | Ubuntu VPS, Nginx |

**Code pattern:** every layer (migration, model, enum, repository, service, controller, form request, routes and permissions, DataTable, Blade view, Vue file) follows the `social-cart-app` pattern, with the fixes in section 8 of [reference/social-cart-app-audit.md](reference/social-cart-app-audit.md).

## Branding and domain

- The platform uses the **client's own name, logo and design**. A neutral working name is used until the client confirms one.
- **No UBS name, logo, trademark or look-alike design** is used anywhere (MOU §3.2, §8.5).
- The production domain is **not confirmed**. The domain named in MOU §8 requires legal clearance first (MOU §8.5); until then nothing is configured for it.

## Phase tracker

Status values: `Not started` · `In progress` · `Done` · `Blocked` · `Merged` (tasks moved to other phases; number kept)

| # | Phase | Milestone | Status | Completed |
|---|---|---|---|---|
| 01 | [Discovery, architecture & database design](phase-01-discovery-architecture.md) | M1 | Not started | — |
| 02 | [Foundation: auth guards, roles, audit log](phase-02-foundation.md) | M2 | Done | 2026-12-03 |
| 03 | [Public website & PWA](phase-03-public-website-pwa.md) | M2 | Done | 2026-12-04 |
| 04 | [Online account opening: registration, application, KYC & e-signature](phase-04-account-opening.md) | M2 | Done | 2026-12-05 |
| 05 | [Passkeys & active sessions](phase-05-passkeys-sessions.md) | M2 | Not started | — |
| 06 | [KYC documents, selfie & e-signature](phase-06-kyc-esignature.md) — merged into 04 and 07 | M2 | Merged | 2026-12-05 |
| 07 | [Application review & account activation](phase-07-review-activation.md) | M3 | Not started | — |
| 08 | [Financial ledger & accounts](phase-08-ledger.md) | M3 | Not started | — |
| 09 | [Deposits & reconciliation](phase-09-deposits-reconciliation.md) | M3 | Not started | — |
| 10 | [Customer dashboard, statements & notifications](phase-10-customer-dashboard.md) | M3 | Not started | — |
| 11 | [Admin portal modules & reports](phase-11-admin-portal.md) | M3 | Not started | — |
| 12 | [Security hardening, backups & monitoring](phase-12-security-backups.md) | M4 | Not started | — |
| 13 | [Testing, deployment & handover](phase-13-testing-handover.md) | M4 | Not started | — |

### Milestones (SPEC §19)

| Milestone | Phases | Content |
|---|---|---|
| M1 — Discovery and design | 01 | Requirements, architecture, wireframes, database design |
| M2 — Website and customer portal | 02–06 | Website, PWA, account opening (registration, application, KYC, signature, submit), passkeys and sessions |
| M3 — Admin and financial backend | 07–11 | Admin portal, account management, deposits, ledger, reconciliation, reports, audit logs |
| M4 — Testing and handover | 12–13 | Functional and security testing, UAT, deployment, handover |

## Non-negotiable rules

These apply to every phase. Each must be covered by tests.

1. **Customers cannot move money out.** No withdrawal, external transfer, customer-to-customer transfer, payment-out, balance edit or edit of posted records. Enforced in the backend: the routes and actions do not exist for customers (SPEC §11, MOU §6).
2. **Fixed-precision money.** Never use floats for amounts (SPEC §12).
3. **Double-entry ledger.** Every posted journal has balanced debits and credits (SPEC §12).
4. **Posted entries are immutable.** Corrections only through linked reversal or adjustment entries (SPEC §12, MOU §5.2).
5. **A customer receipt is not proof.** A deposit is confirmed only after staff verify it against the bank statement (SPEC §10, MOU §5.1).
6. **No duplicate credits.** One bank transaction can credit a customer only once (SPEC §10).
7. **Bank-verified deposits are labelled separately from manual admin adjustments** (MOU §5.1, PROP §3.F).
8. **Every sensitive admin action needs permission, a reason and an audit record** (SPEC §13.D, MOU §7).
9. **No hidden admin accounts, undocumented routes or backdoors** (SPEC §15, MOU §7).
10. **Private, encrypted document storage.** KYC files are never in a public folder (SPEC §15, MOU §9).
11. **No real customer data in development or testing** (SPEC §17, MOU §17).
12. **No biometric data stored.** Fingerprint and Face ID go through the device's passkey mechanism only (SPEC §4).

## Open decisions

Each must be answered before the phase that depends on it starts.

| # | Decision | Needed by | Owner | Status |
|---|---|---|---|---|
| D1 | Client brand name, logo, colours and production domain (not UBS) | Phase 03 | Client / EFG | Open |
| D2a | Admin portal frontend | Phase 01 | Developer | **Decided 2026-12-02:** Blade + Tailwind 4 + Yajra DataTables, following the `social-cart-app` component style (see [audit](reference/social-cart-app-audit.md)) |
| D2b | Public website + customer portal / PWA frontend | Phase 01 | Developer | **Decided 2026-12-02:** Vue 3.5 SPA (vue-router, Pinia, axios, Tailwind 4) inside this Laravel app, talking to a `/api/v1` JSON API with Sanctum cookie auth. Same code and component patterns as `social-cart-app` |
| D3 | Packages to add (dependencies need approval) | Phase 01 | Developer + client approval | **Installed 2026-12-03** — see [dependencies.md](dependencies.md). Still to choose: passkey library (Phase 05), PWA tooling (Phase 03) |
| D4 | Money storage format (DECIMAL columns with fixed scale, or integer minor units) | Phase 01 | Developer | Open |
| D5 | Chart of accounts and accounting treatment | Phase 08 | Client's finance advisers | Open |
| D6 | Supported currencies | Phase 08 | Client | Open |
| D7 | Second-person approval (maker–checker) for deposits, adjustments and reversals — recommended | Phase 09 | Client | Open |
| D8 | Bank statement CSV format for import (or manual entry only) | Phase 09 | Client / bank | Open |
| D9 | Exact individual and corporate application fields and required documents | Phase 04 | Client's compliance advisers | Open |
| D10 | Agreement text(s) to be e-signed, with version numbers | Phase 04 | Client | Open |
| D11 | Account number / customer ID / payment reference formats | Phase 04 (customer ID, application reference), Phase 07 (account number, payment reference) | Developer + client | Open |
| D12 | SMTP / email provider | Phase 04 | Client | Open |
| D13 | VPS, repository and hosting accounts under client ownership | Phase 13 | Client / EFG | Open |
| D14 | Written confirmation of price and timeline for the expanded scope (SPEC §19, §20.10) | Before Phase 02 | Developer + client | Open |
| D15 | Website audience segments | Phase 03 | Client | **Decided 2026-12-03:** two segments, **Individual** and **Corporate**, matching the two account products. No Wealth segment |
| D16 | Pre-check questions for corporate and individual applicants (country, legal form, ownership, register entry) and which answers stop the application | Phase 04 | Client's compliance advisers | Open |

## Conflicts between the documents

| Topic | SPEC | MOU | PROP | Working position |
|---|---|---|---|---|
| Bank connectivity | Required (§10, §14) | Excluded (§5) | Excluded (§10) | **No bank API.** Manual entry and optional CSV statement import. |
| Customer deposits | Full deposit workflow (§10) | Verified deposits via controlled reconciliation (§5.1) | Excluded (§10) | Deposit workflow built on manual reconciliation. |
| PWA, passkeys, biometrics | Required (§3, §4) | PWA required (§4.2) | Not mentioned | Included. |
| Double-entry ledger & reconciliation | Required (§12) | "Where included" (§5.2) | Admin credit records only (§3.F) | Double-entry ledger included. |
| Statements | Required (§9) | Required (§3.1) | Not mentioned | Included (PDF download). |
| Second-person approval | Not mentioned | "Where included" (§7) | Not mentioned | Recommended — decision D7. |
| Price / timeline | USD 2,000 / 6–8 weeks, must be re-confirmed (§19) | 6–8 weeks (§12) | 7–8 weeks | Decision D14. |

## Exclusions (current release)

- Bank API, host-to-host, live bank feeds (MOU §5).
- Automated identity verification, facial matching, liveness detection, external KYC providers (SPEC §6, MOU §4.4).
- SMS OTP and SMS notifications (SPEC §4, PROP §3.G).
- Certified digital signatures or paid signature platforms (SPEC §7, MOU §4.5).
- Native Android / iOS apps and store releases (SPEC §1, MOU §4.2).
- Any customer-initiated money movement (SPEC §11, MOU §6).
- Regulatory licensing, legal advice, compliance certification (PROP §10, MOU §22).

## How these docs are updated

- When a task is finished, tick it (`- [x]`) in the phase file.
- When a phase is finished: set its **Status** to `Done`, fill in the date, add a short entry to its **Progress log** (what was built, tests added, deviations), and update the tracker table above.
- Any deviation from the specification is recorded in the phase's log and here under **Open decisions** (MOU §14 requires deviations in writing).
