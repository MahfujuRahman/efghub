# Phase 10 — Customer dashboard, statements & notifications

**Status:** Not started · **Milestone:** M3 · **Depends on:** Phases 08, 09

## Goal

A professional, read-only customer dashboard built from ledger data, with statements and notifications.

## Sources

SPEC §2.B, §9, §11 · MOU §4.6, §6 · PROP §3.D, §3.G

## Tasks

### Dashboard
- [ ] Customer name, account status, masked account number, account type, currency
- [ ] Available, pending and held balances — from the ledger only
- [ ] Latest confirmed deposits
- [ ] Recent activity
- [ ] Application and KYC status (before activation)
- [ ] Mobile-first layout for PWA

### Transactions
- [ ] Transaction history: reference, description, type, amount, date, status
- [ ] Clear badges for Confirmed, Pending and Reversed
- [ ] Filters by date and type; pagination

### Statements
- [ ] Monthly / date-range statement as PDF (opening balance, entries, closing balance)
- [ ] Download from portal; generated from ledger

### Notifications
- [ ] In-app notification centre + email
- [ ] Events: registration, email verification, application submitted, documents requested, document decision, application approved/declined, account activated, deposit confirmed, account status change

### Profile and security
- [ ] Edit contact details (sensitive changes audited)
- [ ] Change password; links to passkeys and active sessions (built in Phase 05)

### Read-only enforcement (SPEC §11)
- [ ] No customer routes or actions exist for withdrawal, transfer, payment-out, balance edit or posted-record edit
- [ ] Route-list test confirms no such customer endpoints exist

## Acceptance criteria

- Dashboard balances match the ledger (SPEC §17.11).
- Statement generated correctly (SPEC §17.12).
- Withdrawal/transfer attempts are impossible from the backend (SPEC §17.13, tests).

## Out of scope

Any customer-initiated money movement.

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
