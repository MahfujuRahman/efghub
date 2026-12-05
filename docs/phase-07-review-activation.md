# Phase 07 — Application review & account activation

**Status:** Not started · **Milestone:** M3 · **Depends on:** Phase 04

## Goal

Admins review applications and KYC documents, decide, and activate approved accounts.

## Sources

SPEC §6, §8, §13.C · MOU §4.4, §4.7 · PROP §3.E

## Tasks

### Review
- [ ] Application queue with filters (status, type, assigned reviewer, date)
- [ ] Assign reviewer
- [ ] View application data, documents and selfie side by side
- [ ] Accept / reject each document with reason
- [ ] Request corrected or additional documents (customer notified)
- [ ] Internal review notes (never shown to customer)
- [ ] Full review history on the application
- [ ] Review-time indicator vs 2–3 business-day target (service target only)

### Customer follow-up (moved here from Phases 05 and 06)
- [ ] Customer sees "More information required" with the staff message and which documents to replace
- [ ] Customer replaces documents / corrects requested fields and resubmits (status Resubmitted)
- [ ] Otherwise the submitted application stays read-only for the customer

### Decision
- [ ] Approve / Decline / Put on hold — reason required
- [ ] Only users with `applications.approve` permission can approve
- [ ] All decisions audited

### Activation (on approval)
- [ ] Approval recorded
- [ ] Account created: unique account number, type, currency, opening date, status Active, unique payment reference (for deposits)
- [ ] Customer notified (email + in-app)
- [ ] Customer gains access to the account dashboard

## Acceptance criteria

- Full review → approve → account active → customer sees dashboard (SPEC §17.8).
- KYC-only admin cannot approve if not permitted (tests).
- Declined application creates no account (tests).

## Out of scope

Financial features.

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
| 2026-12-05 | Depends on Phase 04 now (applications, KYC and signature are submitted there). Took over the customer's "More information required" → replace / resubmit loop from the former Phases 05 and 06. |
