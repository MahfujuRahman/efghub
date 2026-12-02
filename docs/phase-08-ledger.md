# Phase 08 — Financial ledger & accounts

**Status:** Not started · **Milestone:** M3 · **Depends on:** Phase 07, decisions D4 (money format), D5 (chart of accounts), D6 (currencies)

## Goal

A traceable double-entry ledger that is the single source of truth for every balance.

## Sources

SPEC §12 · MOU §5, §5.2, §7 · PROP §3.F

## Tasks

### Chart of accounts
- [ ] Ledger accounts: e.g. company bank account (asset), customer liability per account, suspense/unmatched, adjustments
- [ ] Final chart approved by client's finance advisers (D5) before production

### Posting engine
- [ ] One service posts journals: `journal_entries` + `journal_lines` (debit/credit, amount, currency, ledger account, customer account)
- [ ] Rejects any journal where debits ≠ credits (per currency)
- [ ] Fixed-precision amounts — no floats anywhere (D4)
- [ ] Runs inside a DB transaction with row locks
- [ ] Idempotency key so the same source can't post twice
- [ ] Every journal links to its source (deposit, adjustment, reversal) and posting reference
- [ ] Each journal records who posted and who approved

### Immutability and corrections
- [ ] Posted journals and lines cannot be updated or deleted (enforced in model + tested)
- [ ] Reversal = new journal with opposite lines, linked to the original
- [ ] Adjustment = new journal with mandatory reason, linked reference

### Balances
- [ ] Balances calculated from journal lines only — no editable balance column
- [ ] Available, pending and held balances (holds reduce available, PROP §3.F)
- [ ] Optional cached balance rebuilt from the ledger and verified by a check command

### Holds
- [ ] Place hold (amount, reason), release hold — permission + audit

## Acceptance criteria

- Unbalanced journal is rejected (tests).
- Editing/deleting a posted entry fails (tests).
- Reversal returns balance to the previous value (tests).
- Balances equal sum of ledger lines (SPEC §17.11).

## Out of scope

Deposit intake and matching (Phase 09).

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
