# Phase 13 — Testing, deployment & handover

**Status:** Not started · **Milestone:** M4 · **Depends on:** Phase 12, decisions D1 (domain), D13 (hosting)

## Goal

Prove every requirement works, deploy to production on the client's own infrastructure, and hand over everything.

## Sources

SPEC §17, §18, §20 · MOU §8, §13, §15, §16, §18 · PROP §6, §9, §12

## Tasks

### Testing (SPEC §17 / MOU §13)
- [ ] 1. Website access from desktop and smartphone
- [ ] 2. PWA install on Android and iPhone
- [ ] 3. Registration and login
- [ ] 4. Password recovery
- [ ] 5. Individual and corporate applications
- [ ] 6. KYC document and selfie submission
- [ ] 7. Electronic signature
- [ ] 8. Admin review and account approval
- [ ] 9. Deposit verification via reconciliation
- [ ] 10. Correct deposit posting
- [ ] 11. Correct balance calculation
- [ ] 12. Transaction history and statements
- [ ] 13. Withdrawal and transfer restrictions
- [ ] 14. Admin permission controls
- [ ] 15. Audit logs
- [ ] 16. Security and backup procedures
- [ ] Test data only — no real customers or fabricated production deposits
- [ ] Full Pest suite passing; test results report written

### Deployment (MOU §8.1)
- [ ] Ubuntu 24.04 VPS, Nginx, PHP, MySQL, queue worker, scheduler
- [ ] Domain confirmed and legally cleared (D1, MOU §8.5)
- [ ] DNS, SSL, HTTPS
- [ ] Admin portal on secured route/subdomain
- [ ] `APP_ENV=production` and `APP_DEBUG=false` on the live server (otherwise the local demo login box and demo admin appear); confirm no `admin@example.com` account exists on production
- [ ] Production smoke test through the domain

### Handover (SPEC §18, MOU §16)
- [ ] Repository owned by client (or full admin access)
- [ ] Database schema and migrations
- [ ] API documentation
- [ ] Deployment instructions
- [ ] Backup and restore documentation
- [ ] Administrator user guide
- [ ] Testing results
- [ ] Third-party dependency and licence list
- [ ] Credentials handed over securely; developer access removed after handover
- [ ] 30-day bug-fix support period starts at written acceptance (MOU §18)

## Acceptance criteria

- Written acceptance from EFG on behalf of the client (MOU §13).

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
