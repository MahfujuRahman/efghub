# Third-party dependencies and licences

Required for handover (SPEC §18, MOU §15). Update this file whenever a package is added, removed or upgraded a major version.

Last updated: 2026-12-03

## PHP (Composer) — runtime

| Package | Version | Licence | Used for |
|---|---|---|---|
| `laravel/framework` | 13.45.0 | MIT | Application framework |
| `laravel/sanctum` | 4.5.0 | MIT | Session-cookie authentication for the Vue SPA (`/api/v1`) |
| `spatie/laravel-permission` | 8.5.2 | MIT | Admin roles and permissions (`permission:` route middleware) |
| `yajra/laravel-datatables` | 13.0.0 | MIT | Server-side admin tables (complete package: oracle, html, buttons, export, editor, fractal) |
| `yajra/laravel-datatables-buttons` | 13.3.0 | MIT | `DataTable` service classes with `render()` |
| `barryvdh/laravel-dompdf` | 3.1.2 | MIT | PDF statements and signed agreement copies |
| `dompdf/dompdf` (via above) | 3.1.6 | **LGPL-2.1** | PDF engine. Used unmodified as a library, which LGPL allows |
| `bacon/bacon-qr-code` | 3.1.1 | BSD-2-Clause | QR code for admin authenticator-app (TOTP) setup |
| `tightenco/ziggy` | 2.7.0 | MIT | Laravel named routes in JavaScript (`route()`) |
| `laravel/tinker` | 3.2.0 | MIT | Console REPL (skeleton default) |

## PHP (Composer) — development only

| Package | Licence | Used for |
|---|---|---|
| `pestphp/pest`, `pestphp/pest-plugin-laravel` | MIT | Tests |
| `laravel/pint` | MIT | Code style |
| `laravel/boost`, `laravel/pail`, `laravel/pao` | MIT | Development tooling |
| `fakerphp/faker`, `mockery/mockery`, `nunomaduro/collision` | MIT / BSD-3-Clause / MIT | Test data, mocks, error output |

## JavaScript (npm) — runtime

Major versions match `social-cart-app` so its code patterns work unchanged.

| Package | Version | Licence | Used for |
|---|---|---|---|
| `vue` | 3.5.46 | MIT | Customer website / portal SPA, admin Vue islands |
| `vue-router` | 4.6.5 | MIT | SPA routing and auth guards |
| `pinia` | 3.0.4 | MIT | SPA state (auth, loading, validation stores) |
| `axios` | 1.21.1 | MIT | HTTP client (`services/api.js`, `.axios_form`) |
| `izitoast` | 1.4.0 | Apache-2.0 | Global toast: `window.$toast(message, type)` |
| `sweetalert2` | 11.26.26 | MIT | Confirm dialogs: `window.confirmSubmission()` |
| `ziggy-js` | 2.7.0 | MIT | `route()` helper in JS |
| `jquery` | 4.1.0 | MIT | Required by DataTables (admin only) |
| `datatables.net-dt` | 2.3.8 | MIT | Admin table front end (admin only) |
| `@fortawesome/fontawesome-free` | 6.7.2 | CC-BY-4.0 (icons), OFL-1.1 (fonts), MIT (code) | Icons |

## JavaScript (npm) — development / build

| Package | Licence | Used for |
|---|---|---|
| `vite`, `laravel-vite-plugin` | MIT | Build |
| `@vitejs/plugin-vue` 6.1.1 | MIT | Compile `.vue` files |
| `tailwindcss`, `@tailwindcss/vite` | MIT | Styling |
| `concurrently` | MIT | `composer run dev` |

## Not installed yet (planned)

| Need | Phase | Note |
|---|---|---|
| Passkey / WebAuthn library | 04 | Choose a Laravel 13-compatible package when Phase 04 starts; needs approval |
| PWA tooling (manifest + service worker) | 03 | Plugin or hand-written service worker; decide in Phase 03 |
