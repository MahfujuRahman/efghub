# Phase 06 — KYC documents, selfie & e-signature

**Status:** Not started · **Milestone:** M2 · **Depends on:** Phase 05, decision D10 (agreement texts)

## Goal

Let customers upload identity documents and a selfie securely, and sign the account agreement electronically with full evidence kept.

## Sources

SPEC §6, §7 · MOU §4.3, §4.5, §9 · PROP §3.C

## Tasks

### Document upload
- [ ] Passport or national ID upload
- [ ] Front and back where applicable
- [ ] Camera capture on phone (`capture` attribute / camera API) or file upload
- [ ] Selfie capture or upload
- [ ] Proof of address and other supporting documents
- [ ] Preview before submit, retake and replace
- [ ] Validation: allowed types (JPG, PNG, PDF), max size
- [ ] Stored on private disk, encrypted, random file names
- [ ] Served only through an authorised controller (customer owner or permitted admin), never a public URL
- [ ] Document statuses: Pending, Accepted, Rejected, Replacement requested

### Electronic signature
- [ ] Show the agreement (versioned text)
- [ ] Customer must open/scroll the document and tick consent
- [ ] Signature captured (typed name and/or drawn signature)
- [ ] Evidence stored: customer ID, application reference, document version, document hash, signature image/text, consent text, timestamp, IP, user agent
- [ ] Signed copy (PDF) generated and stored privately
- [ ] Customer can download their signed copy

## Acceptance criteria

- KYC documents and selfie submit from phone and desktop (SPEC §17.6).
- Signature evidence record complete (SPEC §17.7).
- Unauthenticated or other-customer access to a document returns 403/404 (tests).

## Out of scope

Automated ID verification, facial matching, liveness, external KYC providers, certified digital signatures.

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
