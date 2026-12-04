# Phase 04 — Customer registration & login

**Status:** Not started · **Milestone:** M2 · **Depends on:** Phase 02, decision D12 (email provider)

## Goal

Secure, simple customer registration and login, including passkeys for device fingerprint / Face ID.

## Sources

SPEC §4, §15 · MOU §4.3, §9 · PROP §3.B

## Tasks

### Registration
- [ ] Fields: full legal name, email, mobile number, country of residence, residential address, account type (individual/corporate), password
- [ ] Accept terms and privacy notice (stored with version and timestamp)
- [ ] Strong password rules
- [ ] Unique customer ID generated (format per D11)
- [ ] Email verification required before applying
- [ ] After login, redirect to the account application flow (Phase 05)

### Login
- [ ] Email (or username) + password
- [ ] Show/hide password toggle
- [ ] Forgot password → secure reset link (single use, expires)
- [ ] Rate limiting and lockout against brute force
- [ ] Login history recorded (Phase 02)

### Passkeys (optional for the customer)
- [ ] Register a passkey from security settings
- [ ] Log in with passkey (uses device fingerprint / Face ID via the OS)
- [ ] Remove passkeys
- [ ] No raw biometric data is ever sent to or stored on the server

### Sessions
- [ ] List active sessions/devices
- [ ] Log out one or all other sessions
- [ ] Session timeout on inactivity

## Acceptance criteria

- Register → verify email → log in → reach application flow (SPEC §17.3).
- Password recovery works end to end (SPEC §17.4).
- Passkey login works on a supported phone and desktop.
- Too many failed logins are throttled (test).

## Out of scope

SMS OTP (SPEC §4 — excluded unless approved).

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
