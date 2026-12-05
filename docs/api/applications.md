# Account application API — `/api/v1/applications`

The signed-in customer's own account application (Phase 04): step answers, KYC documents, e-signature and submit.
Every route needs a customer session (see [auth.md](auth.md)); another customer's application id answers `404`.
Same envelope as [cms.md](cms.md). Changes are only allowed while the status is `draft`; otherwise `409`
"This application has been submitted and can no longer be changed."

The questions, fields and documents are **placeholders** until the client's compliance advisers confirm them (decisions D9 and D16).
They live in one place: `App\Support\ApplicationForm` (backend) and `resources/js/views/application` (Vue).

## The application object (`AccountApplicationResource`)

```json
{
  "id": 12,
  "reference": null,
  "type": "individual",
  "type_label": "Individual account",
  "status": "draft",
  "status_label": "Draft",
  "editable": true,
  "steps": ["personal", "address", "documents", "declarations", "review", "signature"],
  "current_step": "address",
  "data": { "precheck": { … }, "personal": { … } },
  "documents": [
    { "id": 3, "document_type": "id_front", "label": "ID document — front", "status": "pending", "status_label": "Pending",
      "name": "passport.jpg", "size": 512000, "mime": "image/jpeg", "uploaded_at": "2026-12-05T09:00:00+00:00" }
  ],
  "required_documents": [ { "type": "id_front", "label": "ID document — front" } ],
  "missing": ["address", "document:selfie"],
  "signature": null,
  "submitted_at": null,
  "created_at": "2026-12-05T09:00:00+00:00"
}
```

- Steps — individual: `personal`, `address`, `documents`, `declarations`, `review`, `signature`.
  Corporate: `company`, `address`, `people`, `documents`, `declarations`, `review`, `signature`.
- `current_step` is the next step to do (moved on after each save; `null` once submitted).
- `data` is stored encrypted (`encrypted:array`).
- `missing` lists empty steps and `document:<type>` for required files not uploaded; empty when not a draft.
- Required documents: ID front, ID back (not for a passport), selfie, then proof of address (individual) or
  company registration, articles and company proof of address (corporate).
- After signing, `signature` is `{ "signer_name", "signed_at", "agreement_version", "has_pdf" }`.
- Statuses: `draft` · `submitted` · `under_review` · `more_information_required` · `resubmitted` · `approved` · `declined` · `on_hold`
  (moves are allowed only by `ApplicationStatusEnum::nextStatuses()`; every move is written to `application_status_histories`).

## GET `/applications/current`
The customer's latest application, or `data: null`.

## POST `/applications`
For a signed-in customer starting from `/apply` (a new customer gets the draft from `POST /auth/register`).
Body: `account_type` (`individual` · `corporate`), `precheck` (rules in `ApplicationForm::precheckRules()`).
`201` → the application. `422` on `account_type` when the customer already has an open application.

## PUT `/applications/{id}/steps/{step}`
Saves one step's answers; only keys the step's rules allow are kept. `step` must be a data step of that account type, else `404`.
Rules per step: `ApplicationForm::stepRules()`. The `documents` step also checks every required file is uploaded
(`422` on `documents` and `missing`). `200` → the application, with `current_step` moved on (no toast message).

## POST `/applications/{id}/documents` — `throttle:uploads` (30 per minute)
Multipart: `document_type`, `file`. JPG, PNG or PDF up to 10 MB; a selfie must be JPG or PNG.
The file is encrypted on the private `kyc` disk. A new file of the same type replaces the old one, except `other` (up to 5).
`422` on `document_type` when the type does not belong to this account type. `200` → the application.

## DELETE `/applications/{id}/documents/{documentId}`
Removes the file. `200` → the application.

## GET `/applications/{id}/documents/{documentId}`
The customer's own file, decrypted, `inline`, with `Cache-Control: no-store, private` and `X-Content-Type-Options: nosniff`.
Allowed in any status (used for previews).

## GET `/applications/{id}/agreement`
The agreement to read before signing: the CMS page `account-agreement` (placeholder text until the client provides it, decision D10).
```json
{ "title": "Account agreement", "content": "<p>…</p>", "version": "2026-12-05 09:16:38", "consent_text": "I have read the account agreement. …" }
```
`version` is the page's last change. `503` when the page is missing or inactive.

## POST `/applications/{id}/submit`
Signs and submits in one call; nothing is submitted unsigned, and nothing is signed while a step or document is missing.
Body: `agreement_version` (from the agreement call), `agreement_read` (accepted), `consent` (accepted), `signer_name` (≤150),
`signature` (PNG data URL from the signature pad, `data:image/png;base64,…`).

- `422` on `missing` when steps or documents are missing.
- `422` on `agreement_version` when the agreement changed while the customer was reading.
- `422` on `signature` when it is not a real PNG.

On success, in one transaction: the signature evidence (agreement text, SHA-256 hash and version, signer name, drawn signature,
consent text, IP, user agent, time), status `draft → submitted`, reference `APP-YYYY-000123` (placeholder format, decision D11)
and a signed PDF stored encrypted. Then a confirmation email is queued. `200` → the application.

## GET `/applications/{id}/signed-copy`
The signed agreement PDF, decrypted, as an `attachment`, with `Cache-Control: no-store, private`. `404` before signing.
