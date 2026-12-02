# Phase 05 — Account applications (individual & corporate)

**Status:** Not started · **Milestone:** M2 · **Depends on:** Phase 04, decision D9 (fields and documents)

## Goal

Multi-step application forms for individual and corporate accounts that customers can save and resume.

## Sources

SPEC §5, §8 · MOU §4.3 · PROP §3.C

## Design reference

Flow and layout follow section 3 of [reference/design-concept.md](reference/design-concept.md):
1. A **pre-check wizard** with one question per screen and a progress bar (corporate: country of incorporation, legal form, held by another company, register entry; final list D16).
2. A **stepper summary card**.
3. **Email + confirmation code** (Phase 04).
4. The **application shell**: own header with Help, progress bar, grey canvas, white cards, sticky Next/Back bar with Next disabled until valid, save and resume.

No video identification: KYC is a document + selfie upload with manual review (Phase 06).

## Tasks

### Pre-check wizard
- [ ] Corporate pre-check questions (D16), answers stored on the draft application
- [ ] Individual pre-check questions (D16)
- [ ] "Not eligible / come back later" outcome with an info box
- [ ] Stepper summary card before registration

### Individual application
- [ ] Full legal name, date of birth, nationality, country of residence, residential address, contact details
- [ ] Identification details (ID type, number, issuing country, expiry)
- [ ] Legal declarations (client-approved)

### Corporate application
- [ ] Registered company name, registration number, country of incorporation, registered address, business activity
- [ ] Authorised representatives (add multiple)
- [ ] Beneficial owners (add multiple, ownership %)
- [ ] Required corporate documents list (links to Phase 06 upload)

### Workflow
- [ ] Multi-step form with progress indicator, mobile friendly
- [ ] Save draft and resume later
- [ ] Review page before submit
- [ ] Unique application reference generated on submit
- [ ] Application statuses: Draft, Submitted, Under review, More information required, Resubmitted, Approved, Declined, On hold
- [ ] Allowed status transitions enforced in one place (state machine)
- [ ] Status history recorded (who, when, from → to, note)
- [ ] Customer sees status and responds to "More information required"
- [ ] Customer cannot edit a submitted application except when more information is requested

## Acceptance criteria

- Individual and corporate applications can be drafted, resumed and submitted (SPEC §17.5).
- Invalid status transitions are rejected (tests).
- A customer cannot view or edit another customer's application (tests).

## Out of scope

Document upload and signature (Phase 06), admin review (Phase 07).

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
