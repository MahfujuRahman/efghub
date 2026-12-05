# Phase 03 — Public website & PWA

**Status:** Done (2026-12-04; real content waits for the client, D1) · **Milestone:** M2 · **Depends on:** Phase 02, decision D1 (brand)

## Goal

Build the public corporate website and make the whole site installable as a Progressive Web App on supported phones.

## Sources

SPEC §2.A, §3, §16 · MOU §3.1, §3.2, §4.1, §4.2 · PROP §3.A

## Design reference

Follow [reference/design-concept.md](reference/design-concept.md): audience segment tabs (D15: Individual and Corporate), two-row header with segment mega-menu, hero card with accent bar, link lists, icon rows, breadcrumb, back-to-top and 4-column footer. **Concept only:** our own brand colour (not red), open font, own imagery and copy. No UBS identity.

## Tasks

### Segment navigation (D15: two segments — Individual, Corporate)
- [x] Route groups `/individual/*` and `/corporate/*` with `meta.segment`; `/` defaults to Individual
- [x] `SegmentTabs` (active underline; dropdown on mobile)
- [x] `MainNav` per segment (plain menu links on desktop, hamburger list on mobile; mega-menu panels not built)
- [x] Header utility links: Security, Help and contact, Login (no language switch: the site is English only)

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
| 8 | **Contact and support** | `/contact` | Shared | Enquiry form (stored and listed in Admin → Contact messages; email to support waits for SMTP, D12), support email, phone, office address (PROP §3.A, MOU §4.1) |
| 9 | **FAQs** | `/faq` | Shared | Questions grouped by Individual / Corporate / Security / Deposits (PROP §3.A) |
| 10 | **Security** | `/security` | Shared | How we protect accounts, passkeys, how to spot phishing (header "Security" button, SPEC §15) |
| 11 | **Customer login** | `/login` | Shared | Login form (Phase 04) (PROP §3.A) |
| 12 | **Apply / Open an Account** | `/apply` → choose Individual or Corporate → pre-check wizard | Both | Entry to the Phase 04 account-opening flow (PROP §3.A) |
| 13 | **Privacy policy** | `/privacy` | Shared | Client-approved text (PROP §3.A) |
| 14 | **Terms and conditions** | `/terms` | Shared | Client-approved text (PROP §3.A) |
| 15 | **Install the app** | `/install` | Shared | How to add the PWA to the home screen on Android and iPhone (SPEC §3) |
| 16 | **404 / offline** | catch-all, service-worker fallback | Shared | Not-found and offline pages |

### Dynamic content — admin CMS (user requirement 2026-12-04)

Every text, image and link on the public website is edited in the admin panel; the Vue SPA reads it from `/api/v1` (social-cart-app CMS pattern: `Admin/Cms/*Controller` → `*Service` → `*Repository`, DataTable lists, `Api/V1/CmsController` + Resources). Copied from social-cart-app:

| CMS module (admin) | Social-cart source | Feeds on the website |
|---|---|---|
| **Branding settings** (site name, logo, favicon) | `BrandingSettingRepository`, `Setting` (group/key/value, cached), `Media` | Header, footer, PWA icons, page titles |
| **General settings** (contact email, phone, address, company disclosure text, social links) | `SettingRepository` group | Contact page, footer |
| **Pages** (title, slug, rich-text content, status) | `Page`, `PageController`, Quill editor | About, Services, How to open an account, Security, Privacy, Terms, Install the app |
| **FAQ** (question, answer, category, order, status) | `Faq`, `FaqController` | FAQ page, grouped Individual / Corporate / Security / Deposits |
| **Banners** (title, image, link, position, order, start/end dates, status) | `Banner`, `BannerController` | Home and segment hero cards (`position` = hero) and feature rows (`position` = feature) |
| **SEO meta** (title, description, canonical per page key) | `SeoMeta`, `SeoSettingController` | `<title>` / meta tags rendered server-side in the SPA shell |
| **Contact messages** (list, view, mark handled) | — new, small | Contact form submissions |

Not copied (not needed for a bank site): blog, testimonials, currencies.

- [x] Copy the CMS modules above (migrations, models, repositories, services, admin controllers, DataTables, Blade views, permissions)
- [x] `CmsController` API: `/api/v1/branding`, `/settings/general`, `/pages/{slug}`, `/faqs`, `/banners?position=&segment=`, `POST /contact`
- [x] Banner needs 3 extra fields for our hero card: `subtitle`, `button_text`, `segment` (individual / corporate / both) — the only change to social-cart's model
- [x] Seeders with clearly marked placeholder content so every page renders before the client's text arrives
- [x] Menus stay fixed in Vue Router (they map to routes); their pages' content is in the CMS

### Shared page parts
- [x] Header: logo, segment tabs, Security, Help and contact, Login, main menu per segment
- [x] Footer: 4 columns (Help · Individual · Corporate · Company), legal links (Privacy, Terms), **company disclosure** (legal name and what the company is; not presented as a licensed bank unless it is: MOU §5.2, §22)
- [x] Calls to action on every page: Open an account, Login, Contact (PROP §3.A)
- [x] Responsive navigation and mobile-friendly layouts on desktop, tablet and phone (PROP §3.A)
- [x] Original visual identity: client brand, no UBS elements (PROP §3.A, MOU §3.2)

### Search-engine-friendly structure (PROP §3.A "basic")
- [x] One `<h1>` per page, semantic sections, readable URLs
- [x] Per-route `<title>`, meta description and canonical (no Open Graph tags yet). The Laravel catch-all route fills them **server-side** from a route-meta map, so crawlers see them without running JavaScript; Vue Router updates them on navigation
- [x] `sitemap.xml` and `robots.txt` (portal and admin routes disallowed)
- [x] Portal, application and admin pages are `noindex`

### PWA
- [x] Web app manifest: name, short name, icons (all sizes), theme colour, `display: standalone`, start URL
- [x] Apple touch icon (iOS splash screens not added)
- [x] Service worker: caches static assets only — **never caches authenticated or financial pages/data**
- [x] Offline fallback page
- [x] Install prompt / "Add to Home Screen" help page for Android and iPhone
- [ ] HTTPS — set up on the server in Phase 13 (Chrome allows the service worker on localhost for testing)
- [x] Wording never presents the PWA as an App Store / Google Play app (SPEC §3)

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
| 2026-12-04 | Repositories rewritten in the `AdminRepository` style (user rule): CMS repositories (`Page`, `Faq`, `Banner`, `SeoMeta`, `ContactMessage`) are now query-only (`findPublishedBySlug`, `findBySlugs`, `slugExists`, `activeList`, `liveList`, `findWithMedia`, `findByPageKey`, `findWithHandler`, `markHandled`); `Setting`, `Media`, `AuditLog`, `LoginAttempt` repositories use `self::query()`/`self::create()` and `Model` types. Request mapping, SafeHtml, slug generation and result arrays moved to the services; controllers unchanged. Pest 160 pass. |
| 2026-12-04 | **Phase 03 built.** Admin CMS copied from social-cart-app (Branding + General settings incl. fraud notice, Media, SafeHtml, Pages with Quill, FAQ, Banners + subtitle/button_text/segment, SEO meta, Contact messages; DataTables, permissions, sidebar "Website"/"Settings"), public CMS API per `docs/api/cms.md`, Vue website (16 pages, two-segment header, footer, hero, help tiles, segment columns, feature rows, fraud notice, FAQ accordion, contact form; all content from the CMS), PWA (`ManifestController`, placeholder icons, `public/sw.js` caching only `/build`, `/icons` and the offline page, `public/offline.html`), server-side SEO in the SPA shell (`SpaController` + `App\Support\PublicPages`), `robots.txt`, `sitemap.xml`. Font switched to Inter (has a true light weight). Built by two parallel agents (CMS+API, Vue website), integrated and reviewed by a third. |
| 2026-12-04 | **Review fixes:** (1) HIGH — the Quill editor dropped bullet lists when a page/FAQ was opened for editing and saved the damaged HTML; now loads through `quill.clipboard.convert` (checked in Chrome: lists kept). (2) Admin list column sorting did nothing (fixed `orderBy`/`latest` in `query()` overrode clicks); default order moved to `html()->orderBy()`. (3) Array query params (`?position[]=x`) gave 500 on the public API and admin filters; now ignored. (4) Banner image ✕ hidden unless a delete route exists (it only cleared the preview). (5) `SmartLink` treats `/\host` as external-unsafe. (6) `db:seed` only adds placeholder CMS content while the site has no pages. Tests added: SEO tags in the shell (incl. escaping and noindex), robots, sitemap, manifest, array params, sorting, seeder guard. **Pest 175 pass**, build passes. **Browser check** (Chrome desktop + 375px mobile): all pages, segment tabs, mobile menu, contact form (errors, saved, toast, CSRF), service worker registered + manifest; admin: lists, FAQ status toggle reflected on the website at once, page editor, settings, banner form. **Not done / noted:** banner image cannot be removed on its own (same as social-cart); canonical/noindex not updated on in-app navigation; mega-menus, language switch, OG tags and iOS splash screens not built; contact emails wait for D12. |
| 2026-12-04 | **Admin shell upgrade (social-cart-app parity):** topbar with global search (admin screens + pages, FAQs, banners, messages — each group only for admins who may open it), live clock, light/dark theme (saved per browser, follows the system on first visit; `public/assets/admin/js/admin-theme.js` applies it before paint, no inline script), alerts bell (messages to answer, draft pages; polled each minute) and account menu; collapsible icon-rail sidebar; page edit form simplified; "Home page headings" settings (4 headings editable in General settings). Dashboard now shows real data: content figures, messages-per-day chart (plain SVG, no chart library), needs-attention list, recent messages, recent admin activity and sign-ins (the last two appear once the `audit-log.view` / `login-attempt.view` permissions exist — Super Administrator sees them now). New: `HeaderController`/`HeaderService`, `AdminPageIndex`, `DashboardService`, repository query methods (`countWithStatus`, `search`, `countUnhandled`, `dailyCountsSince`, `latest`, `recent`, `recentAdminAttempts`), `header` added to the open permission groups. Tests: `HeaderTest`, `DashboardTest`. **Pest 186 pass**, build passes; checked in browser in light and dark. |
| 2026-12-04 | **Home page polish (reference-site comparison):** taller hero, card-style help tiles, image cards for the two segments, larger feature rows; original built-in artwork (`public/images/hero-*.svg`, `feature-*.svg`) shown until real images are uploaded in Banners; sidebar icon tiles lighter; admin sign-in page shows the Branding logo. **New "Advice and products" section:** three text columns from banners with the new `card` position (migration `add_card_position_to_banners_table`; heading editable in General settings → "Products heading"; seeded with three placeholder columns). Tests: card banners API; seeder count 7. **Pest 187 pass**. Real photography and client wording still to come from the client. |
| 2026-12-05 | **Admin → Website → Home page (one place for the home page):** new screen with Individual / Corporate tabs listing every home section in page order — 1 Hero banner, 2 "How can we help?" heading, 3 Advice and products (heading + cards), 4 "Services for every client" heading, 5 Feature rows, 6 Fraud notice (heading, text, link label). Banners show with picture, status, "Both home pages" and schedule, with edit / on-off / delete; "Add hero/card/feature" opens the banner form with position and segment preselected and returns to the Home page tab after saving. Home texts moved out of General settings (now contact, company disclosure and social links only); stored in the same settings, so the public API is unchanged. New: `HomePageController`, `HomePageService`, `HomePageUpdateRequest`, `BannerRepository::adminList`, `GeneralSettingRepository::SITE_FIELDS` / `HOME_FIELDS` / `updateHome`, permissions `home-page.view` / `home-page.update`. Also: form selects and the DataTable page-length select get a custom chevron; image upload box restyled; banner form laid out image-left like social-cart; profile menu trimmed to sign-out; sidebar uses toggle groups. Tests: `HomePageAdminTest`. **Pest 193 pass**, build passes, checked in Chrome. Help tiles, segment-column links and the top menu are still fixed in `resources/js/route/siteNavigation.js`. |
| 2026-12-05 | **Admin → Website → Menus:** every website link is now edited in the admin — header menu (Individual / Corporate; also feeds the first three links of the home "Services for every client" columns), "How can we help?" tiles (with icon), the four footer columns and the legal links. One screen lists the nine locations in website order with add / edit / on-off / delete; "Add link" preselects the location; "Link to" suggests the site's pages and only accepts a site path or an https / mailto / tel link (no `javascript:`, `//host`). An empty location is hidden on the website. New: `menu_items` table (`MenuLocationEnum`, `MenuItem`, factory, `MenuItemRepository`), `MenuSeeder` (the previous built-in links; `DatabaseSeeder` runs it only while there are no links), `MenuItemController` / `MenuItemService` / `MenuItemRequest`, permissions `menu-item.*`, public `GET /api/v1/menus` (docs/api/cms.md). Website: `siteStore` loads the menus with branding and settings; `useMenu()` / `useIsActiveLink()`; MainNav, MobileNav, HelpTiles, SegmentColumns and SiteFooter use `SmartLink` with the CMS URLs; `siteNavigation.js` keeps the same links only as a fallback if the menus request fails. Home page screen links to the matching Menus groups. Tests: `MenuItemAdminTest`, menus API, seeder. **Pest 206 pass**, build passes; checked in Chrome (admin screens; website header, tiles, columns and footer follow the database). Footer column titles and the two segment names stay fixed in code. |
| 2026-12-05 | **Demo photos:** seven free-licence Unsplash photos (Unsplash licence: commercial use, no attribution needed; sources listed in `CmsSeeder::demoImage()`) saved in `public/images/demo/` (1.2 MB) — two heroes, three "Advice and products" cards, two feature rows. `CmsSeeder` copies each to the public disk as banner media like an admin upload (only when the banner has no image yet, so running it again adds no duplicates); dev banners updated the same way. "Advice and products" cards now show their image above the text. Test: seeder attaches 7 images, 7 files after two runs. **Pest 206 pass**; checked in Chrome on `/` and `/corporate`. Placeholders only — the client approves or replaces them in Website → Home page. The "Services for every client" column pictures are still the built-in drawings. |
| 2026-12-05 | **Placeholder logo and favicon (D1 still open):** an original mark made for this project (navy rounded tile, three rising teal bars and a dot — no likeness to any bank's logo) in `public/images/brand/logo.png` and `favicon.png`; `BrandingSeeder` (run by `DatabaseSeeder`) sets them in Branding only while no logo / favicon is uploaded, keeping the site name. The same mark replaces the built-in defaults `public/favicon.ico` and the PWA icons in `public/icons/` (32, 180, 192, 512, maskable 512). Website header and admin sign-in page now show the logo next to the site name. Test: `BrandingSeederTest`. **Pest 208 pass**; checked in Chrome (website header, admin sidebar, favicon links on both). |
| 2026-12-05 | **Responsive check:** website (`/`, `/corporate`, `/contact`, `/faq`, `/individual/services`, `/apply`) and admin (dashboard, Home page, Menus, banner list and form, page form, settings, FAQ, contact messages) checked at 375 px phone and 768 px tablet: no page wider than the screen, mobile menu and admin drawer open and close. Fixes: website header shows only the logo on phones when a logo is set (name returns from `sm`); Home page banner rows and Menus rows wrap their actions onto a second line on phones. Data tables scroll sideways inside their card on phones by design. **Pest 208 pass**. |
