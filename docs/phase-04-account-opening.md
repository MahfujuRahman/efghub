# Phase 04 — Online account opening: registration, application, KYC & e-signature

**Status:** Done (content still placeholder until D9, D10, D11, D12, D16) · **Milestone:** M2 · **Depends on:** Phase 03, decisions D9 (fields and documents), D10 (agreement text), D11 (ID formats), D12 (email provider), D16 (pre-check questions)

## Goal

From the website's **Open an account** page, a customer follows the whole account-opening journey on their own and submits it: pre-check questions → email and code → password → application → KYC documents and selfie → declarations → review → e-signature → **submit**. The phase ends when the application is submitted and shows "Under review". Staff review and account activation are Phase 07.

Registration happens **inside** this flow (email first, as in the reference flow); there is no separate "Register" form.

## Sources

SPEC §4, §5, §6, §7, §8, §15 · MOU §4.3, §4.5, §9 · PROP §3.B, §3.C

## Design reference

Flow and layout follow section 3 of [reference/design-concept.md](reference/design-concept.md) (studied from the client's reference corporate apply page — flow and UX only, no UBS name, logo, colours, wording or images):
1. **Pre-check wizard** — one question per screen, progress bar, Next / Back.
2. **Summary card with a stepper** — what the customer will do.
3. **Email → confirmation code → password** — creates the login.
4. **Application shell** — own header with Help link, progress bar, grey canvas, white cards, sticky Next / Back bar (Next disabled until valid), save and resume.

No video identification and no automatic ID or face checks (SPEC §6, MOU §4.4): KYC is a document and selfie upload that staff check by hand in Phase 07.

## The journey

| # | Step | Individual | Corporate |
|---|---|---|---|
| 1 | Choose account type | `/apply` → **Individual account** | `/apply` → **Corporate account** |
| 2 | Pre-check (no login yet) | Country of residence, nationality | Country of incorporation, legal form, held by another company?, in the commercial register? |
| 3 | Summary stepper | ① Your details ② Documents and selfie ③ Sign ④ Review by our team (2–3 business days) | Same, with company details |
| 4 | Email + code + password | Creates the customer login; pre-check answers carried into the draft | Same |
| 5 | Details | Full legal name, date of birth, nationality, country of residence, mobile | Company name, registration number, country of incorporation, business activity |
| 6 | Address | Residential address | Registered address |
| 7 | People | — | Authorised representatives (several), beneficial owners (several, ownership %) |
| 8 | KYC documents | Passport or national ID (front / back), selfie, proof of address | Company documents, representative's ID (front / back) and selfie, proof of address |
| 9 | Declarations | Client-approved legal declarations | Same |
| 10 | Review | Every answer and file on one page, with "Edit" per section | Same |
| 11 | E-signature | Read the agreement, tick consent, sign | Same (signed by the representative) |
| 12 | Submit | Status **Under review**, reference shown, confirmation email | Same |

## Tasks

### Start and pre-check
- [x] `/apply` cards start the Individual or Corporate pre-check
- [x] Pre-check questions, one per screen, progress bar (placeholder questions until D16)
- [x] "Not eligible / come back later" outcome with an info box
- [x] Summary card with stepper

### Registration (email first)
- [x] Email → one-time confirmation code (expires, limited attempts, rate limited)
- [x] Set password — strong password rules, show / hide toggle
- [x] Accept terms and privacy notice (stored with version and timestamp)
- [x] Unique customer ID generated (format per D11; temporary format until then)
- [x] Pre-check answers saved on the draft application

### Login and password
- [x] Login with email + password, show / hide toggle
- [x] Forgot password → emailed 6-digit code, then a reset token (single use, expires) — the social-cart pattern instead of a link
- [x] Rate limiting and lockout against brute force
- [x] Login history recorded (`login_attempts`, Phase 02)
- [x] Session timeout on inactivity — Laravel session lifetime, idle-based (`SESSION_LIFETIME`, now 120 minutes; a shorter value for production is a Phase 12 decision)
- [x] After login, a customer with an unfinished application returns to where they stopped

### Application
- [x] Individual steps: details, address, declarations
- [x] Corporate steps: company details, registered address, business activity, representatives, beneficial owners, declarations
- [x] Field list per D9 (placeholder fields until then)
- [x] Save draft automatically per step; resume later on any device
- [x] Review page before signing, with edit links

### KYC documents and selfie
- [x] Passport or national ID, front and back where applicable
- [x] Selfie
- [x] Proof of address and other supporting / corporate documents (list per D9)
- [x] Camera capture on phone (`capture` attribute) or file upload
- [x] Preview before submit, retake and replace while in draft
- [x] Validation: allowed types (JPG, PNG, PDF), max size
- [x] Stored on a private disk, encrypted, random file names
- [x] Served only through an authorised controller, never a public URL (owner customer now; admin access comes with Phase 07)
- [x] Each document starts as **Pending** (Accepted / Rejected / Replacement requested are set in Phase 07)

### E-signature (before submit)
- [x] Show the agreement (versioned text, D10; placeholder until then)
- [x] Customer must open / scroll the agreement and tick consent
- [x] Signature captured (typed name and / or drawn signature)
- [x] Evidence stored: customer ID, application reference, document version, document hash, signature image / text, consent text, timestamp, IP, user agent
- [x] Signed copy (PDF) generated and stored privately; customer can download it

### Submit
- [x] Submit only when every required step, document and the signature are complete
- [x] Unique application reference generated on submit
- [x] Statuses defined in one place: Draft, Submitted, Under review, More information required, Resubmitted, Approved, Declined, On hold; allowed transitions enforced (this phase uses Draft → Submitted)
- [x] Status history recorded (who, when, from → to, note)
- [x] After submit the application is read-only for the customer
- [x] Confirmation page and email: reference, "Under review", 2–3 business-day target
- [x] Customer area shows the application status

## Acceptance criteria

- Individual and corporate journeys go from `/apply` to submitted on phone and desktop (SPEC §17.3, §17.5, §17.6).
- A draft can be left and resumed after logging in again.
- Password recovery works end to end (SPEC §17.4).
- Too many failed logins or code attempts are throttled (tests).
- Signature evidence record is complete (SPEC §17.7).
- Submit is refused while a required document or the signature is missing (tests).
- A customer cannot view another customer's application or documents; unauthenticated document access returns 403 / 404 (tests).

## Out of scope

- Admin review, document decisions, "More information required" loop, approval and account activation (Phase 07).
- Passkeys (fingerprint / Face ID) and the active-sessions list (Phase 05).
- SMS OTP (SPEC §4 — excluded unless approved).
- Automated ID verification, facial matching, liveness, external KYC providers, certified digital signatures.

## Progress log

| Date | Note |
|---|---|
| 2026-12-02 | Phase file created. |
| 2026-12-05 | **Scope changed (client request):** this phase now covers the whole customer journey from `/apply` to a submitted application — registration (email + code + password), application, KYC documents and selfie, e-signature **before** submit. It takes in the customer side of the former Phases 05 and 06. Passkeys and the active-sessions list moved to Phase 05. Admin review stays in Phase 07. |
| 2026-12-05 | **Built.** Backend: migrations (customer fields on `users`, `email_verification_otps`, `password_reset_otps`, `account_applications` with encrypted answers, `application_documents`, `application_signatures`, `application_status_histories`); enums for account type, application status (one-place move rules), document type and document status; `App\Support\ApplicationForm` holds the steps, rules and required documents of both account types; registration, login (5 wrong passwords per account and IP lock it for 15 minutes, recorded in `login_attempts`), forgot password and application services; KYC files encrypted on the private `kyc` disk and served only to their owner with `no-store`; sign and submit in one transaction (agreement text, hash and version, signer name, drawn signature, consent text, IP, user agent), signed PDF made with dompdf and stored encrypted, confirmation email queued. API contract: [api/auth.md](api/auth.md), [api/applications.md](api/applications.md). SPA: pre-check wizard and summary stepper, sign-up (email, code, password), login, forgot password, application shell with all steps (camera capture on phones, previews, replace and remove, signature pad), "My account" page with status and signed PDF download; header shows "My account" when signed in. **Pest 239 pass.** Checked in the browser: individual and corporate journeys from `/apply` to "Under review" (APP-2026-000001 and -000002), wrong and right password, forgot password end to end, resume after login, editing an earlier step returns to the furthest step reached, phone width (375 px) for pre-check, sign-up and the application shell. **Deviations:** password reset uses an emailed code instead of a link (social-cart pattern); the agreement is the CMS page `account-agreement`, its version is the page's last change. **Still placeholders:** questions, fields and documents (D9, D16), agreement text (D10), `C000123` / `APP-YYYY-000123` formats (D11), mail goes through the configured mailer until the provider is chosen (D12). Not tested on a real phone camera. |
| 2026-12-06 | **Second, wider test round (browser).** Phone (375 px) journey submitted end to end with a national ID card (front and back), "Take photo" inputs (selfie uses the front camera), a PDF proof of address, remove and re-upload, edit from Review, and a signature drawn with touch-type pointer events (APP-2026-000003). Checked: Next stays disabled until required files are in; wrong file type and files over 10 MB refused with a message on the card; with a long agreement, Sign and submit stays disabled until it is scrolled to the end; changing the agreement while the customer reads refuses the submit and asks them to read it again; a submitted application is read-only (409) and `/application` goes to My account; login lock after 5 wrong passwords (also refuses the right password, other accounts unaffected, every try in `login_attempts`); code limits (wait a minute before a new code, 5 wrong codes block the code, a new code works); sign-up page without the pre-check goes back to it; signed out every application route answers 401, signed in another customer's application or file answers 404 (same as an unknown id). All queued emails sent through the log mailer and read; corporate and long signed PDFs read page by page. **Fixes:** corporate signed PDF now names the company and its registration number ("…, on behalf of …"); a changed agreement also clears the consent tick; both code fields limited to 6 characters; plain messages for an email that already has a login, passwords that do not match and wrong file types; clearer screen-reader label on the documents "Edit" button. **Pest 240 pass.** Not covered: a real phone camera and real finger input (simulated only), real email delivery (log mailer until D12). |
| 2026-12-06 | **Date picker from social-cart-app.** The five date fields (date of birth, representative and owner dates of birth, incorporation date, ID valid until) now use social-cart's `DatePicker` (jQuery UI date picker with month and year menus) instead of the browser's own date field. Copied `components/form/DatePicker.vue` with the same props and jQuery UI options, and social-cart's jQuery UI 1.13.2 build and theme (`public/assets/admin/js/jquery-ui.min.js`, `datepicker/jquery-ui.css`) into `resources/js/assets/admin/public/datepicker/`, the path the component imports from; jQuery is the project's existing `jquery` package made global. Changes from social-cart: dates kept as `yyyy-mm-dd` (the API format), a date typed by hand is kept, no phone keyboard over the calendar, the site's input style and icon, dates of birth and incorporation block the future, ID expiry blocks the past. The application page now loads on demand so jQuery UI is not in the website bundle (website JS 212 KB). Also fixed: after saving a step from `/application` the address bar now moves to the next step. Checked in the browser on desktop and 375 px phone (personal and documents steps). **Pest 240 pass.** |
| 2026-12-06 | **My account page redesigned.** `/account` now has its own customer-area frame like the application pages (logo, "Customer area", customer name and number, Help, Log out; slim footer with Security, Privacy and Terms) instead of the website menus. The page shows: a plain submitted notice; the application with its status as text and a four-stage tracker (submitted, review by our team, decision, account opened); key facts (started, account type, submitted, expected decision); the signed agreement with a Download PDF link; the documents as a table (document, file, uploaded, status); and a side column with the customer's details, the contact phone, email and hours from the CMS settings, and a fraud reminder. Checked in the browser on desktop and 375 px phone (no sideways scroll). **Pest 240 pass.** |
| 2026-12-06 | **Login and account-opening pages restyled to match.** New `SecureLayout` (route meta `layout: 'Secure'`, label from `frameLabel`): a plain frame with logo, a label ("Login", "Account opening", "Customer area"), Help, the signed-in customer's name and number with Log out (or a Log in link), and a slim footer with Security, Privacy and Terms; no website menus or breadcrumb. Used by `/apply`, the pre-check, sign-up, `/login`, `/forgot-password` and `/account` (the account page now uses it instead of its own header). Pages restyled as plain white cards on the grey background: login and password reset as one centred card with the next link underneath and the security tips as small print; sign-up with Email / Confirm / Login details tabs; account type choice as two cards listing what you need; pre-check questions in a card with the progress line, Back and Next in a footer row; the ready-to-start summary with a "What you need" panel. The application page header now shows the logo, name and the application type like the frame. Account page wording for a draft fixed ("Complete and submit", no reference line). Checked in the browser on desktop and 375 px phone: account type choice, pre-check including the under-18 stop, summary, sign-up steps 1–2, login, password reset, login of a draft customer into the application, account page for a draft and a submitted application. **Pest 240 pass.** |
| 2026-12-06 | **Code entry redesigned.** New `components/form/CodeInput.vue`: the 6-digit code as six boxes. Typing moves to the next box, Backspace and the arrow keys move back, a pasted code (spaces ignored) or one filled in by the phone fills every box, and a click on a later box goes to the first empty one. It sends the code as soon as all six digits are in; a wrong code shows the message under the boxes, empties them and starts again in the first box. Used for the code step of password reset and of sign-up. That step now reads "Check your email" with the email address, a "Use another email" / "Change email" link, and "No email? Check your spam folder, or send a new code" with a 60-second countdown matching the server's one-code-a-minute rule. The local development code is a small line under the boxes. Each password reset step has its own heading. Checked in the browser on desktop and 375 px phone (password reset): typing, wrong code, Backspace, paste, phone-style fill, countdown. **Pest 240 pass.** |
| 2026-12-06 | **Three-step progress line.** New `components/site/StepProgress.vue`: numbered circles joined by a line with a label under each; done steps are filled with a tick, the current step is outlined in the accent colour, later steps are grey, and the line fills up to the current step. Screen readers hear each step with "completed" or "current step". Shown at the top of the card on password reset (Your email, Code, New password) and sign-up (Your email, Confirm email, Login details; replaces the plain tabs). Checked in the browser on desktop and 375 px phone: reset steps 1–2, sign-up steps 1–3 including the code step (pasted code moves on to step 3). **Pest 240 pass.** |
| 2026-12-06 | **Login, password reset and sign-up as a split screen.** New `components/site/AuthSplit.vue`: the form on a white page on the left, and on the right a navy panel "Your security comes first" (check the address, we never ask for your password, the 5-try lock), the contact phone and hours from the CMS settings, and a link to the security page; on phones the panel comes after the form. Replaces the small card on grey. `StepProgress` changed from circles to a slim three-part bar with "Step x of 3 · name" above it and the step names under it (names hidden on phones). Password reset has a "Back to login" link above the bar; the main buttons are no longer greyed out before the fields are filled (the server checks them); no "Log in" link in the header on the login pages; `SecureLayout`'s main area now fills the screen height. Checked in the browser at 800 px, 1280 px and 375 px phone: login, password reset steps 1–2, the account type choice and pre-check still full width. **Pest 240 pass.** |
| 2026-12-06 | **Code boxes fixed and code step tidied.** Bug: typing a digit by hand did not move to the next box. The box's "fill from the left" check read the page's copy of the code, which arrives one render later, so focus was sent back. `CodeInput` now keeps its own copy of the code, so focus moves to the next box straight away. Boxes are now a fixed size (instead of stretched) and turn darker once filled. Code step: the email on its own line with a "Change" link, a row "No email? Check your spam folder." with "Resend code" (or "Resend code in 0:59"), and "Remembered your password? Log in" at the bottom of password reset instead of the arrow link at the top. Header label shows a lock. Checked in the browser on desktop and 375 px phone by typing one digit at a time: focus moves on, a wrong code empties the boxes, the right code goes to step 3. **Pest 240 pass.** |
| 2026-12-06 | **Code step: expiry countdown and clearer wording.** New shared `components/form/EmailCodeStep.vue` used by password reset and sign-up. It shows the email in a box with an envelope icon and an "Edit" link, the code boxes, and "Code expires in 9:59" counting down the 10 minutes (orange in the last minute). When the code expires it shows "This code has expired" in red, Continue is disabled and the link reads "Send a new code". "Resend in 0:59" becomes "Resend code", and both timers restart when a new code is sent. A spam-folder hint sits under the button. The wrong-code error now clears as soon as the customer types again. The server message for a wrong or expired code now reads "That code did not work. Check the code in the email, or send a new one." It is still the same message for both cases, so password reset does not reveal which emails have a login. Fixed on the way: with the shared step, a full code typed by hand did not submit on its own, because the boxes now pass the finished code along. Checked in the browser: typing one digit at a time on reset and sign-up goes to step 3, a wrong code clears on typing, the expired state (page clock moved forward), Send a new code restarts the timers, and the 375 px phone layout. **Pest 240 pass.** |
