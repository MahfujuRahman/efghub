# Customer auth API — `/api/v1`

Contract between the customer auth backend (Phase 04) and the Vue SPA. Same envelope as [cms.md](cms.md):
`{ "success", "message", "data" }` on success, Laravel's `{ "message", "errors" }` on a 422.

**Session, not tokens.** The SPA uses Sanctum's stateful cookie auth: call `GET /sanctum/csrf-cookie` once, then send
`X-XSRF-TOKEN` with every POST. A successful register or login starts a web-guard session (the session id is regenerated).
All `/auth/*` routes except logout use `throttle:auth` (10 per minute per IP).

**Codes.** 6 digits, stored hashed, valid 10 minutes, a new one only after 60 seconds, 5 wrong tries then a new code is needed.
On a `local` environment the answer also carries `dev_code`, so sign-up works without a mail server. Never in other environments.

## Registration (email → code → name and password)

The customer answers the pre-check questions first (see [applications.md](applications.md)); the last call sends those answers
and opens the draft application.

### POST `/auth/register/send-code`
Body: `email` (required, must not have an account yet).
`200` → `{ "message": "We have sent a 6-digit code to your email.", "data": { "dev_code": "123456" } }` (`data` is `null` outside local).
`422` on `email` when the email has an account or a code was sent less than a minute ago.

### POST `/auth/register/verify-code`
Body: `email`, `code` (6 digits).
`200` → `{ "message": "Your email is confirmed.", "data": { "verify_token": "<64 chars>" } }` — valid 30 minutes.
`422` on `code`: "This code is wrong or has expired." / "Too many wrong codes. Please ask for a new code."

### POST `/auth/register`
Body:

| Field | Rules |
|---|---|
| `email` | required, no account yet |
| `verify_token` | required, 64 chars, from verify-code |
| `name` | required, ≤150 |
| `password`, `password_confirmation` | required, ≥10, upper and lower case letters, a number and a symbol |
| `accept_terms` | required, accepted |
| `account_type` | `individual` · `corporate` |
| `precheck` | the pre-check answers, rules in `App\Support\ApplicationForm::precheckRules()` |

`201` → signed in, with the new customer and their draft application:
```json
{
  "success": true,
  "message": "Your login is ready. Let us continue with your application.",
  "data": {
    "user": { "id": 7, "customer_number": "C000007", "name": "…", "email": "…", "email_verified": true },
    "application_id": 12
  }
}
```
The customer's terms version (the `terms` page's last change) and acceptance time are stored. `422` on `email` when the verify token is wrong or expired.

## Login and logout

### POST `/auth/login`
Body: `email`, `password`.
`200` → `{ "message": "You are logged in.", "data": { "user": { … } } }`
`422` on `email`: "The email or password is wrong." (same answer for an unknown email).
Lock: 5 wrong passwords for one account from one IP lock it for 15 minutes ("Too many failed attempts. Try again in 15 minutes.").
Every try is written to `login_attempts` (guard `web`).

### POST `/auth/logout` — signed in
Ends the session and renews the CSRF token. `200` → `{ "message": "You are logged out.", "data": null }`

### GET `/me` — signed in
The signed-in customer (`UserResource`), or `401`.

## Forgot password (email → code → new password)

### POST `/auth/password/forgot`
Body: `email`. Always `200` with "If this email has an account, we have sent it a 6-digit code." so it never tells whether an email has an account.
`data.dev_code` on local only, and only when a code was sent.

### POST `/auth/password/verify`
Body: `email`, `code`. `200` → `{ "data": { "reset_token": "<64 chars>" } }` — valid 15 minutes. Same `422` messages as verify-code.

### POST `/auth/password/reset`
Body: `email`, `reset_token`, `password`, `password_confirmation` (same password rules as register).
`200` → "Your password is changed. Please log in." Every session of that customer is ended. `422` on `reset_token` when it is wrong or expired.
