# Phase 03 — Public website & PWA

**Status:** Not started · **Milestone:** M2 · **Depends on:** Phase 02, decision D1 (brand)

## Goal

Build the public corporate website and make the whole site installable as a Progressive Web App on supported phones.

## Sources

SPEC §2.A, §3, §16 · MOU §3.1, §3.2, §4.1, §4.2 · PROP §3.A

## Design reference

Follow [reference/design-concept.md](reference/design-concept.md): audience segment tabs (D15: Individual and Corporate), two-row header with segment mega-menu, hero card with accent bar, link lists, icon rows, breadcrumb, back-to-top and 4-column footer. **Concept only:** our own brand colour (not red), open font, own imagery and copy. No UBS identity.

## Tasks

### Segment navigation (D15: two segments — Individual, Corporate)
- [ ] Route groups `/individual/*` and `/corporate/*` with `meta.segment`; `/` defaults to Individual
- [ ] `SegmentTabs` (active underline; dropdown on mobile)
- [ ] `MainNav` per segment (mega-menu on desktop, accordion on mobile)
- [ ] Header utility links: language, Security, Help and contact, Login

### Public pages (PROP §3.A, SPEC §2.A, MOU §4.1)

All text is **client-approved content** (PROP §3.A). Until it arrives, pages use clearly marked placeholder text.

| # | Page | Route | Segment | Content (source) |
|---|---|---|---|---|
| 1 | **Homepage** | `/` → Individual home | Individual (default) | Hero card + CTA "Open an account", link list, icon feature row, services teaser for both segments, how account opening works (stepper), security note (PROP §3.A, SPEC §2.A) |
| 2 | **Individual home** | `/individual` | Individual | Private client services overview, account information, CTAs Open an account / Login (PROP §3.A "private client services") |
| 3 | **Corporate home** | `/corporate` | Corporate | Corporate client services overview, account information, CTAs (PROP §3.A "corporate client services") |
| 4 | **Financial services and solutions — Individual** | `/individual/services` (+ one page per service) | Individual | Individual account products, features, required documents (PROP §3.A, SPEC §2.A "services and account information") |
| 5 | **Financial services and solutions — Corporate** | `/corporate/services` (+ one page per service) | Corporate | Corporate account products, features, required corporate documents |
| 6 | **How to open an account** | `/individual/open-account`, `/corporate/open-account` | Both | Steps, documents needed, review time (2–3 business days, SPEC §8), button into the pre-check wizard |
| 7 | **About the Company** | `/about` | Shared | Company profile and business information (PROP §3.A) |
| 8 | **Contact and support** | `/contact` | Shared | Enquiry form (stored + emailed to support), support email, phone, office address (PROP §3.A, MOU §4.1) |
| 9 | **FAQs** | `/faq` | Shared | Questions grouped by Individual / Corporate / Security / Deposits (PROP §3.A) |
| 10 | **Security** | `/security` | Shared | How we protect accounts, passkeys, how to spot phishing (header "Security" button, SPEC §15) |
| 11 | **Customer login** | `/login` | Shared | Login form (Phase 04) (PROP §3.A) |
| 12 | **Apply / Open an Account** | `/apply` → choose Individual or Corporate → pre-check wizard | Both | Entry to Phase 05 flow (PROP §3.A) |
| 13 | **Privacy policy** | `/privacy` | Shared | Client-approved text (PROP §3.A) |
| 14 | **Terms and conditions** | `/terms` | Shared | Client-approved text (PROP §3.A) |
| 15 | **Install the app** | `/install` | Shared | How to add the PWA to the home screen on Android and iPhone (SPEC §3) |
| 16 | **404 / offline** | catch-all, service-worker fallback | Shared | Not-found and offline pages |

### Shared page parts
- [ ] Header: logo, segment tabs, language, Security, Help and contact, Login, main menu per segment
- [ ] Footer: 4 columns (Help · Individual · Corporate · Company), legal links (Privacy, Terms), **company disclosure** (legal name and what the company is; not presented as a licensed bank unless it is: MOU §5.2, §22)
- [ ] Calls to action on every page: Open an account, Login, Contact (PROP §3.A)
- [ ] Responsive navigation and mobile-friendly layouts on desktop, tablet and phone (PROP §3.A)
- [ ] Original visual identity: client brand, no UBS elements (PROP §3.A, MOU §3.2)

### Search-engine-friendly structure (PROP §3.A "basic")
- [ ] One `<h1>` per page, semantic sections, readable URLs
- [ ] Per-route `<title>`, meta description, canonical and Open Graph tags. The Laravel catch-all route fills them **server-side** from a route-meta map, so crawlers see them without running JavaScript; Vue Router updates them on navigation
- [ ] `sitemap.xml` and `robots.txt` (portal and admin routes disallowed)
- [ ] Portal, application and admin pages are `noindex`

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
