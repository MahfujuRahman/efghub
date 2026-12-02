# Phase 03 — Public website & PWA

**Status:** Not started · **Milestone:** M2 · **Depends on:** Phase 02, decision D1 (brand)

## Goal

Build the public corporate website and make the whole site installable as a Progressive Web App on supported phones.

## Sources

SPEC §2.A, §3, §16 · MOU §3.1, §3.2, §4.1, §4.2 · PROP §3.A

## Tasks

### Public pages
- [ ] Homepage
- [ ] About the company
- [ ] Services and account information (individual and corporate)
- [ ] Contact and support (enquiry form, stored and emailed)
- [ ] FAQs
- [ ] Customer login and "Open an account" entry points
- [ ] Terms and conditions, privacy policy (client-approved text)
- [ ] Clear company disclosure in footer (legal name, status — not presented as a licensed bank unless it is: MOU §5.2, §22)
- [ ] Responsive navigation (desktop, tablet, phone)
- [ ] SEO basics: titles, meta descriptions, sitemap

### PWA
- [ ] Web app manifest: name, short name, icons (all sizes), theme colour, `display: standalone`, start URL
- [ ] Apple touch icons and iOS splash screens
- [ ] Service worker: caches static assets only — **never caches authenticated or financial pages/data**
- [ ] Offline fallback page
- [ ] Install prompt / "Add to Home Screen" help page for Android and iPhone
- [ ] HTTPS required (local: valid dev certificate for testing)
- [ ] Wording never presents the PWA as an App Store / Google Play app (SPEC §3)

## Acceptance criteria

- All pages render correctly on desktop, tablet and phone sizes.
- Lighthouse "installable" check passes.
- Installs on Android Chrome and iPhone Safari (Add to Home Screen) and opens standalone (SPEC §17.1–2).
- Same account works in browser and installed PWA.
- Platform limitations documented (MOU §4.2), e.g. iOS install is manual from the Share menu.

## Out of scope

Customer portal features.

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
