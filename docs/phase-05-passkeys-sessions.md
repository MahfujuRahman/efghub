# Phase 05 — Passkeys & active sessions

**Status:** Not started · **Milestone:** M2 · **Depends on:** Phase 04, decision D3 (passkey library — new dependency needs approval)

## Goal

Let customers add an optional passkey so they can log in with the device's fingerprint / Face ID, and see and end their active sessions.

## Sources

SPEC §4, §15 · MOU §4.3, §9 · PROP §3.B

## Tasks

### Passkeys (optional for the customer)
- [ ] Choose and get approval for the passkey (WebAuthn) library (D3)
- [ ] Register a passkey from the customer's security settings
- [ ] Log in with a passkey (device fingerprint / Face ID through the OS)
- [ ] Rename and remove passkeys
- [ ] No raw biometric data is ever sent to or stored on the server
- [ ] Passkey added / removed is recorded and the customer is notified by email

### Active sessions
- [ ] List active sessions / devices (browser, IP, last activity)
- [ ] Log out one session or all other sessions

## Acceptance criteria

- Passkey login works on a supported phone and desktop.
- Removing a passkey stops it from logging in (tests).
- Logging out other sessions ends them (tests).

## Out of scope

SMS OTP (SPEC §4 — excluded unless approved).

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created (as "Account applications"). |
| 2026-12-05 | **Re-scoped (client request):** the application flow moved into Phase 04. This phase now holds passkeys and the active-sessions list, moved out of Phase 04. |
