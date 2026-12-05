# Website design concept (from client reference URLs)

**Studied:** 2026-12-03 · **Pages:** the three reference URLs the client sent (UBS private-clients sustainability page, private-banking page, corporate business-account apply flow), plus the three segment home pages they link to.
**Used for:** Phase 03 (public website + PWA), Phase 04 (account opening: registration, application, KYC, e-signature, submit).

## Ground rule — concept, not copy

We take the **structure, navigation model, flow and UX patterns**. We do **not** take UBS's identity. MOU §3.2 and §8.5 forbid anything that makes customers think UBS runs the platform.

| Take (generic banking UX) | Do not take (UBS identity) |
|---|---|
| Audience segments as top-level tabs | The UBS name, the three-keys logo, any "UBS" wording |
| Two-row header + mega-menu per segment | UBS red `#E60000` as the brand colour; we use our own accent (D1) |
| Hero with overlaid content card | The Frutiger typeface (UBS licence); we use an open font |
| One-question-per-screen pre-check wizard | Swiss Alps / Matterhorn imagery, bonsai illustration |
| Progress bar, sticky Next/Back bar, stepper summary | Their copy text, product names (KeyClub, Wealth Way, etc.) |
| Breadcrumb, back-to-top, 4-column footer | Any layout reproduced pixel-for-pixel |

---

## 1. The three tabs (audience segments)

**How it works:**
- The header's first row shows three links: **Private clients · Wealth Management clients · Corporate clients**.
- They are **not JavaScript tabs**. Each is a link to its own **segment home page** (`/services/private.html`, `/services/wealth-management.html`, `/services/corporates.html`).
- The current segment is shown by a thin coloured **underline** (CSS class `--active`). Every page inside a segment keeps that segment's tab active, e.g. the corporate apply page has "Corporate clients" underlined.
- Each segment has its own **second-row main menu** (mega-menu). For corporate it is: Founding and succession · Accounts and cards · Payment transactions · Mortgages and financing · Pension · Investing · Digital Banking · Guide. The active section is underlined in the same way.
- **Mobile:** the three tabs collapse into a **dropdown next to the logo** ("Wealth Management clients ⌄"), and the main menu moves behind a hamburger icon.

**Our version (Vue SPA) — decision D15, 2026-12-03: two segments.**
- **Individual clients** and **Corporate clients**, matching the two account products (SPEC §5). There is no Wealth segment.
- Vue Router route groups: `/individual/*` and `/corporate/*`. The site home `/` defaults to the Individual segment home.
- A `SegmentTabs` component reads the current route's `meta.segment` (`individual` | `corporate`) and underlines the active one. Clicking it is a normal `router-link` to the segment home.
- A `MainNav` component shows the menu for `meta.segment`, with mega-menu panels on desktop and an accordion on mobile. Menu items are only for what the platform offers, for example: Accounts, How to open an account, Deposits, Security, Help. Final items follow the client's approved content.
- Each segment's "Open an account" button starts that segment's pre-check wizard (§3).

**Website pages (PROP §3.A):** Homepage · Individual and Corporate homes · Financial services and solutions per segment · How to open an account · About the Company · Contact and support · FAQs · Security · Customer login · Apply / Open an Account · Privacy policy · Terms and conditions · Install the app · 404/offline. The full sitemap with routes is in [Phase 03](../phase-03-public-website-pwa.md).

### Main home page (reference: `/ch/en.html`, studied 2026-12-04)

Top to bottom:
1. **Header**: logo + country label · language · Locations · Security (outlined) · Help and contact · Login (filled). Second row: the segment tabs, plus "More".
2. **Promo hero**: a full-width coloured band with a large graphic on the right and a **white card on the left** (thin accent bar, title, one line of text, filled CTA button "Benefit now ›").
3. **"How can we help?"**: a grid of **topic tiles** (3 per row on desktop), each a white bordered box with a small line icon, a label and a chevron. Topics: Accounts and cards · Payment transactions · Mortgages · Pension · Investing · Digital banking.
4. **"Advice and products"**: **3 columns, one per segment** (title, short paragraph, "Overview ›" link).
5. **Feature rows**: alternating **image + text blocks** on a warm grey or white background (heading, paragraph, outlined button "Read now ›").
6. **"About us"**: a large photo with a text block and a list of company links.
7. **Fraud warning**: a short "Be aware of fraudsters!" notice with advice.
8. **Footer**: 4-column links on warm grey, then legal links.

**Our home page** keeps that order, with our own content and the two segments:
- hero card with "Open an account";
- "How can we help?" tiles: Open an account · Accounts · Deposits · Security · Help;
- two segment columns, Individual and Corporate;
- 1–2 feature rows: how account opening works, our security;
- About the company;
- a fraud/security notice;
- the footer with the company disclosure.

---

## 2. Header, page and footer layout

**Header, row 1:** logo · segment tabs (left) · language switch · Locations · **Security** (outlined button with shield icon) · **Help and contact** (outlined button) · **Login** (filled accent button).
**Header, row 2:** segment main menu with an underline on the active item · search icon on the right. A thin hairline separates the header from the content.

**Segment home and content pages:**
- **Hero:** full-width photo with a **white content card overlaid** on it. The card has a short coloured **vertical accent bar** on its left edge, a large light-weight title (48px, weight 300) and a one-line subtitle. Some cards contain a **link list**: rows separated by hairlines, each with a chevron `›` on the right ("Your dreams and goals ›").
- **Icon feature row:** three items, each with a line icon (with an accent detail) and a short label ("At your side, worldwide").
- **Sections:** white and **warm light-grey** backgrounds alternate. Headings are light-weight and large, with lots of whitespace.
- **Buttons:** rectangular with almost no rounding. Primary is filled with the accent and white bold text; secondary is outlined with dark text.
- **Bottom of page:** a "You are here:" breadcrumb on the left and "Back to top ˄" on the right.
- **Footer:** warm grey background with 4 columns (Help · Products · Sections · About us), then legal links.

**Our version:** the same skeleton, built as Vue components with our own tokens (see §5). The footer must include the company disclosure line (legal name, what the company is and isn't; MOU §5.2, §22).

---

## 3. Corporate account application flow (observed step by step)

Tested 2026-12-03 in Chrome. I stopped at the first screen asking for personal data and entered nothing personal.

### Part A — Pre-check wizard (inside the normal site layout)

**One question per screen.** A thin **progress bar** at the top grows each step. Each screen has a large question as its heading, an optional helper text, one input, and **Next** (filled) + **Back** (outlined) buttons.

| Step | Question | Input | Notes |
|---|---|---|---|
| 1 | "Let's get started! Indicate the country of incorporation." | **Searchable select** (search box at the top of the list; home country listed first) | Helper: "If not yet incorporated, select the country where it will be established." No Back button on step 1 |
| 2 | "What legal form does or will the company have?" | Select: Sole proprietorship · GmbH (limited liability) · AG (public limited) · Other legal form | Floating label once a value is chosen |
| 3 | "Does or will another company hold the company?" | Radio: Yes / No | Asks about ownership structure early |
| 4 | "Is your company registered in the commercial register?" | Radio: Yes (entry confirmed) / No (no capital deposit account yet) | **Info box** (ⓘ icon, grey panel): "Waiting for confirmation? Come back once you have it." The answer decides the path |
| 5 | **Summary card:** "Open a new business account in a few steps" | Vertical **stepper** with circle markers: ① Enter your personal and company details ② Identity verification via video call ③ Contract signing in the banking app · full-width **Next** | Card on the left, illustration on the right, light-grey panel behind |

### Part B — Application shell (separate app look)

- After Next, a **dedicated application frame** opens inside the page: its own header bar (logo + product name "Account for existing companies" + **Help** link on the right), a **progress bar** under it, a **light-grey canvas** and **white input cards**.
- A **sticky bottom action bar** holds **Next** (disabled until the input is valid) and **Back**.
- **First screen:** "What is your email address? We will send you a confirmation code." So **email verification by one-time code comes first**, before any other data.

### Our flow (mapped to SPEC §4–§8, with our exclusions)

**Corporate:**
1. **Pre-check (no account needed):** country of incorporation → legal form → held by another company? → registered in the commercial register? Answers that make the company ineligible show an info box and stop. The final questions and options are approved by the client's compliance advisers (D9).
2. **Summary card with stepper:** ① Your and your company's details ② Documents and selfie (manual review) ③ Sign the agreement electronically ④ Review by our team (2–3 business days).
   - We have **no video-call identification**: automated and live identity checks are excluded (SPEC §6, MOU §4.4).
   - Signing happens **in our own e-signature step**, not in a separate app.
3. **Email first:** email → confirmation code → set password (creates the customer account, SPEC §4). The answers from the pre-check are carried into the draft application.
4. **Application shell:** company details → registered address → business activity → authorised representatives → beneficial owners → corporate documents → representative ID + selfie → review → e-signature → submit. Uses a progress bar, a sticky Next/Back bar and **save and resume** (SPEC §4, §5).

**Individual:** the same shell with personal pre-check questions (country of residence, nationality), then personal details → address → ID documents + selfie → declarations → review → e-signature → submit.

---

## 4. UX patterns to reuse

1. **One question per screen** for short eligibility questions; **grouped cards** for longer data entry.
2. **Progress bar** at the top of every wizard screen.
3. **Next disabled until the step is valid**; Back is always available (except on step 1).
4. **Sticky bottom action bar** inside the application shell, important on mobile/PWA.
5. **Searchable select** for long lists (countries), with the most likely option first.
6. **Floating labels** in inputs.
7. **Info box** (icon + grey panel) for guidance and "come back later" outcomes.
8. **Stepper summary** before a long process, so the user knows what's coming.
9. **Help link** always visible in the application header.
10. **Email verification by code** before collecting anything else.

---

## 5. Visual language (our own tokens)

The same feeling (calm, premium, lots of white space) with our own identity:

| Element | Concept from reference | Our choice |
|---|---|---|
| Accent colour | One strong colour for primary buttons, active underline, accent bars | Client brand colour (D1). **Not red.** Placeholder until D1: deep navy `#0B2545` + teal accent `#0F766E` |
| Background | White + warm light-grey sections | White + `#F5F5F2` warm grey |
| Typography | Light-weight large headings, simple sans-serif | Open-licence sans-serif (e.g. Inter or Instrument Sans, already in the Vite config); headings weight 300–400 |
| Buttons | Rectangular, almost no radius | `rounded-sm`; primary filled, secondary outlined |
| Lines | 1px hairline dividers | `border-line` token |
| Icons | Thin line icons with one accent detail | Font Awesome (installed) or our own SVG line set |
| Imagery | Large calm photos, simple line illustrations | Licensed stock or client-supplied photos; no Swiss mountains or bonsai |

The tokens live in `resources/css/app.css` as Tailwind theme variables (`--color-accent`, `--color-page`, `--color-card`, `--color-line`, `--color-heading`, `--color-body`, `--color-muted`), the same token approach as `social-cart-app`. The admin panel uses the same tokens.

---

## 6. Vue components to build (Phase 03–05)

| Component | Purpose |
|---|---|
| `layouts/SiteLayout.vue` | Two-row header + footer for public pages |
| `components/site/SegmentTabs.vue` | Three audience tabs, active underline, dropdown on mobile |
| `components/site/MainNav.vue` | Segment menu with mega-menu (desktop) and accordion (mobile) |
| `components/site/HeroCard.vue` | Background image + overlaid card with accent bar, title, subtitle, CTA or link list |
| `components/site/LinkList.vue` | Hairline rows with chevrons |
| `components/site/FeatureIcons.vue` | Icon + label row |
| `components/site/Breadcrumb.vue`, `BackToTop.vue`, `SiteFooter.vue` | Page footer area |
| `layouts/WizardLayout.vue` | Application shell: own header (logo, product name, Help), progress bar, grey canvas, sticky action bar |
| `components/wizard/WizardQuestion.vue` | Large question heading + helper + one input |
| `components/wizard/RadioCards.vue`, `SearchSelect.vue` | Yes/No and option inputs; searchable country list |
| `components/wizard/StepperSummary.vue` | Vertical stepper card |
| `components/ui/InfoBox.vue`, `Button.vue` (primary/secondary) | Shared UI |

The form components follow the `social-cart-app` pattern (`Input.vue`, `Button.vue`, `validationStore`, global registration).
