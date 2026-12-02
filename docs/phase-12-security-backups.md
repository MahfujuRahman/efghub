# Phase 12 — Security hardening, backups & monitoring

**Status:** Not started · **Milestone:** M4 · **Depends on:** Phases 02–11

## Goal

Check and harden the whole platform against the security baseline, and set up backups and monitoring.

## Sources

SPEC §14, §15 · MOU §9, §17 · PROP §3.H, §6

## Tasks

### Security review
- [ ] HTTPS/TLS only, HSTS
- [ ] Password hashing (bcrypt/argon2) confirmed
- [ ] Admin MFA enforced
- [ ] RBAC checked on every admin route (automated test listing all routes)
- [ ] Session security, CSRF, rate limiting, brute-force protection
- [ ] Input validation on every endpoint (form requests)
- [ ] SQL injection / XSS / file-upload checks
- [ ] Sensitive fields encrypted (e.g. ID numbers), documents encrypted
- [ ] Secrets only in server env / secrets manager, never in repo
- [ ] Dependency vulnerability scan (`composer audit`, `npm audit`)
- [ ] No hidden accounts, debug routes or backdoors — route list reviewed and documented
- [ ] `APP_DEBUG=false` in production

### Carried over from the Phase 02 review
- [ ] Trusted proxies set for the production load balancer / TLS terminator (correct client IP and HTTPS detection)
- [ ] `SESSION_SECURE_COOKIE=true` on production; consider `SESSION_ENCRYPT=true`
- [ ] Per-account sign-in failure cap across IP addresses, with an alert (no hard lock-out of real admins)
- [ ] Admin portal on its own cookie/subdomain so an admin and a customer session in one browser never share a session (audit actor accuracy, sign-out side effects)
- [ ] Production DB user cannot TRUNCATE/DROP `audit_logs`; confirm `CREATE TRIGGER` works on the managed MySQL (binary logging)

### Backups
- [ ] Scheduled database backup (daily) + private document backup
- [ ] Off-server backup copy
- [ ] **Restore test performed and documented** (SPEC §15, MOU §9)

### Monitoring
- [ ] Error logging and alerting
- [ ] Failed-login spike alert
- [ ] Uptime monitoring
- [ ] Queue/failed-job monitoring

## Acceptance criteria

- Security checklist completed with evidence (SPEC §17.16).
- Successful restore from backup documented.

## Out of scope

Formal third-party penetration test (unless agreed).

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
