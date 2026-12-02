# Phase 02 — Foundation: auth guards, roles, audit log

**Status:** Not started · **Milestone:** M2 · **Depends on:** Phase 01

## Goal

Set up the shared base every later phase uses: installed packages, base layouts, two separate login areas, role-based permissions and a central audit log.

## Sources

SPEC §13.G, §13.H, §14, §15 · MOU §4.7, §7, §9 · PROP §3.H, §5

## Tasks

### Setup
- [ ] Install approved packages (Phase 01, D3)
- [ ] Configure MySQL, queues, mail, private storage disk
- [ ] Base layouts: public, customer portal, admin portal (responsive)
- [ ] Pest test setup, factories, Pint

### Authentication separation
- [ ] `customer` guard → `users` table
- [ ] `admin` guard → `admins` table, separate login page and route area
- [ ] Customers can never reach admin routes, and the reverse (tested)

### Roles and permissions (PROP §5)
- [ ] Roles: Super Administrator, KYC Administrator, Account Administrator, Finance Administrator (final list agreed in Phase 01)
- [ ] Permissions per action (e.g. `applications.approve`, `accounts.suspend`, `deposits.post`, `ledger.reverse`)
- [ ] Policies / gates enforce permissions on every admin route — backend, not just hidden buttons
- [ ] First Super Administrator created by a documented artisan command (no hidden seeded accounts)

### Audit log
- [ ] `audit_logs`: actor, action, subject, customer/account, reason, before/after values, IP, user agent, timestamp
- [ ] Audit logs are append-only (no update/delete in app code)
- [ ] Helper/service to record an audit entry from any action
- [ ] Login history for customers and admins (success and failure)

### Base security
- [ ] Rate limiting on login, registration, password reset
- [ ] Secure session config (HTTP-only, secure, same-site cookies)
- [ ] Security headers middleware

## Acceptance criteria

- Separate customer and admin login areas work; cross-access is denied (tests).
- An admin without a permission gets 403 on the route (tests).
- Audit records are written for login and test actions (tests).

## Out of scope

Feature screens.

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
