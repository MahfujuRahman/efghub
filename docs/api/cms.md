# CMS API (public website) — `/api/v1`

Contract between the admin CMS (backend) and the Vue SPA (Phase 03). No sign-in needed; all routes use `throttle:api`.
Every answer uses the `ApiController` envelope:

```jsonc
// success
{ "success": true, "message": "", "data": … }
// failure
{ "success": false, "message": "…", "errors": {} }
// validation (422, Laravel default)
{ "message": "…", "errors": { "field": ["…"] } }
```

Image URLs are absolute (`asset()`/`Storage::url()`), or `null` when nothing is uploaded.

## GET `/api/v1/branding`
```json
{ "site_name": "…", "logo_url": "https://…/logo.png", "favicon_url": null }
```

## GET `/api/v1/settings/general`
Public contact and company details for the header, footer and contact page.
```json
{
  "contact_email": "support@example.com",
  "contact_phone": "+41 00 000 00 00",
  "address": "Street 1, 8000 City, Country",
  "office_hours": "Mon–Fri 09:00–17:00",
  "company_disclosure": "Company legal name … is not a bank …",
  "fraud_notice": "We will never ask for your password, PIN or one-time code … (plain text, may contain line breaks)",
  "help_heading": null, "products_heading": null, "services_heading": null, "fraud_heading": null, "fraud_link_label": null,
  "social_links": { "linkedin": "https://…", "x": null, "facebook": null }
}
```

## GET `/api/v1/menus`
Active website links (Admin → Website → Menus), grouped by location and ordered by `sort_order`. Every location key is always present (an empty list hides that menu). `url` is a site path (`/faq`) or an `https:`, `mailto:` or `tel:` link; `icon` is set only on the help tiles.
Locations: `individual_main` · `corporate_main` (header menu, also the home "Services for every client" columns) · `individual_help` · `corporate_help` ("How can we help?" tiles) · `footer_help` · `footer_individual` · `footer_corporate` · `footer_company` · `footer_legal`.
```json
{
  "individual_main": [ { "label": "Overview", "url": "/individual", "icon": null } ],
  "individual_help": [ { "label": "Open an account", "url": "/apply", "icon": "user" } ],
  "footer_legal": [ { "label": "Privacy policy", "url": "/privacy", "icon": null } ]
}
```

## GET `/api/v1/pages/{slug}`
Active page only; `404` envelope otherwise. `content` is HTML already sanitised on save (`App\Support\SafeHtml`), safe for `v-html`.
```json
{ "id": 1, "title": "About the company", "slug": "about", "content": "<p>…</p>", "updated_at": "2026-12-04T10:00:00Z" }
```
Slugs seeded: `about`, `individual-services`, `corporate-services`, `individual-open-account`, `corporate-open-account`, `security`, `privacy`, `terms`, `install-app`.

## GET `/api/v1/faqs?category=`
Active FAQs ordered by `sort_order`. `category` (optional): `individual` · `corporate` · `security` · `deposits`.
```json
[ { "id": 1, "question": "…", "answer": "<p>…</p>", "category": "individual" } ]
```

## GET `/api/v1/banners?position=&segment=`
Active banners inside their start/end dates, ordered by `sort_order`.
`position`: `hero` · `feature` · `card` (the text columns of "Advice and products"). `segment` (optional): `individual` · `corporate` — returns banners for that segment **and** `both`.
```json
[
  {
    "id": 1, "title": "…", "subtitle": "…", "button_text": "Open an account", "link_url": "/apply",
    "image_url": "https://…/banner.jpg", "position": "hero", "segment": "both", "sort_order": 1
  }
]
```

## GET `/api/v1/seo-meta/{pageKey}`
SEO for one public route (`home`, `individual`, `corporate`, `about`, `contact`, `faq`, …). `404` when none is set (the SPA then uses its defaults).
```json
{ "page_key": "home", "meta_title": "…", "meta_description": "…", "canonical_url": null }
```

## POST `/api/v1/contact`
Contact form. `throttle:contact` (5 per minute per IP). Stored as a contact message for the admin panel.
Body: `name` (required, ≤120), `email` (required, email), `phone` (optional, ≤30), `subject` (required, ≤150), `message` (required, ≤5000).
`201` → `{ "success": true, "message": "Thank you. We will get back to you shortly.", "data": null }`
