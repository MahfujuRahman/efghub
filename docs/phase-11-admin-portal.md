# Phase 11 — Admin portal modules & reports

**Status:** Not started · **Milestone:** M3 · **Depends on:** Phases 07–10

## Goal

Complete the admin portal: overview dashboard, customer and account management, financial views, reports, staff management and audit log viewer.

## Sources

SPEC §13 (A–H) · MOU §4.7, §7 · PROP §3.E, §5

## Approach

Blade + Tailwind 4 + Yajra DataTables (decision D2a). Reuse the `social-cart-app` style: `x-form.*` / `x-detail.*` components, one DataTable class per list with partial-rendered cells, `permission:` middleware on every route. Apply the audit fixes: POST for every state change, no inline JS handlers, no raw error messages shown. See [audit](reference/social-cart-app-audit.md).

## Tasks

### A. Main dashboard
- [ ] Total customers, pending applications, under review, approved accounts, suspended accounts
- [ ] Pending deposits, unmatched bank transactions
- [ ] Financial activity summary (period totals)

### B. Customer management
- [ ] Search by name, email, customer ID, account number
- [ ] Customer profile with applications, documents, accounts, activity

### D. Account management
- [ ] Activate, restrict, suspend, close (where authorised)
- [ ] Place and release holds
- [ ] Every action requires permission + reason + audit record
- [ ] Restricted/suspended account effects on customer access defined and tested

### F. Financial management
- [ ] Ledger entries viewer (by account, journal, date)
- [ ] Transaction history
- [ ] Authorised reversals and adjustments (through Phase 08 services)

### Reports
- [ ] Customers and applications report
- [ ] Deposits report (by status, period)
- [ ] Ledger / trial balance
- [ ] Daily reconciliation report (Phase 09)
- [ ] CSV / PDF export

### G. User and role management
- [ ] Create admin accounts, assign roles/permissions
- [ ] Disable staff accounts
- [ ] Admin MFA enforced (TOTP) — admins cannot use the portal without it
- [ ] Access review page: who has which permission, last login

### H. Audit logs
- [ ] Viewer with filters: actor, action, customer, date
- [ ] Covers logins, status changes, approvals, deposit approvals, postings, reversals/adjustments, admin activity
- [ ] Export

## Acceptance criteria

- Permission controls work per role (SPEC §17.14, tests).
- Audit log shows all listed event types (SPEC §17.15).
- Admin cannot log in without MFA (tests).

## Out of scope

—

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
