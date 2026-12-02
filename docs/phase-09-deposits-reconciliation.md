# Phase 09 — Deposits & reconciliation

**Status:** Not started · **Milestone:** M3 · **Depends on:** Phase 08, decisions D7 (maker–checker), D8 (CSV format)

## Goal

Record real bank transactions from the company's bank statement, match them to customers, and post confirmed deposits to the ledger. **No bank API** — data enters through admin entry or statement file import only.

## Sources

SPEC §10, §12 (reconciliation), §13.E · MOU §5, §5.1, §7 · PROP §3.F

## Tasks

### Customer side
- [ ] Deposit page shows the company beneficiary bank details and the customer's unique payment reference
- [ ] Customer can optionally say "I have paid" (amount, date) — creates an *Awaiting deposit / Pending bank confirmation* record only, **never a credit**
- [ ] Optional receipt upload, stored privately, clearly marked as *not proof* of payment

### Recording bank transactions (staff)
- [ ] Manual entry: bank transaction ID, amount, currency, value date, payer name, reference text
- [ ] CSV statement import (if D8 = yes): upload, preview, confirm; import history kept
- [ ] Bank transaction ID unique — a duplicate is rejected, never credited twice
- [ ] Every entry/import audited

### Matching
- [ ] Auto-match by payment reference (and amount/currency check)
- [ ] Unmatched queue: *Received but unmatched*
- [ ] Manual match to a customer account with reason
- [ ] Reject / mark not matched with reason

### Approval and posting
- [ ] Deposit statuses: Awaiting deposit, Pending bank confirmation, Received but unmatched, Under review, Confirmed and posted, Rejected or not matched, Reversed or returned
- [ ] Maker–checker (if D7): the user who records/matches cannot approve the same item
- [ ] On approval → ledger posting (Phase 08) → status *Confirmed and posted* → customer notified
- [ ] Posted deposits labelled "Bank-verified deposit"; manual adjustments labelled separately (MOU §5.1)

### Reversals and returns
- [ ] Reverse/return a posted deposit through a linked reversal journal with reason

### Reconciliation
- [ ] Daily reconciliation: bank statement total vs ledger bank account vs customer liabilities
- [ ] Differences listed for investigation
- [ ] Reconciliation approval by authorised user
- [ ] Daily reconciliation report (screen + export)

## Acceptance criteria

- A deposit is confirmed only after a staff-recorded bank transaction is matched and approved (SPEC §17.9–10).
- Duplicate bank transaction ID cannot create a second credit (tests).
- A customer receipt alone never changes any balance (tests).
- Same user cannot record and approve when maker–checker is on (tests).

## Out of scope

Bank API, host-to-host, live feeds (MOU §5).

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
