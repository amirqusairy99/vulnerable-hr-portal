# Weak Password Reset

**Class:** Weak password recovery mechanism (CWE-640)
**Surface:** `POST /forgot-password`, `POST /reset-password`.

## The mistake

The reset token is derived from the email address and the current date via a short hash, with no random secret, no expiry enforcement and no rate limiting. The "no account found" error is distinct from the success response, which enumerates valid addresses.

## Conceptual exploitation method

1. Submit the forgot-password form with an address that exists and one that does not; compare the responses. A difference confirms account enumeration.
2. For a known address, recognize that the token depends only on public inputs (the email and today's date). An attacker who knows the construction can derive the same value without receiving the email.
3. Use the derived token with the reset endpoint to set a new password for that account.

The core problem is that the token is predictable. A reset secret must be unpredictable, single-use and time-limited; deriving it from public data collapses all three properties.

## Why it matters here

Any known employee email is enough to take over the account on a given day. With password reset unauthenticated by design, this is reachable without any prior access.

## Remediation

Use the framework's reset broker with a random token, enforce expiry and throttling, invalidate tokens after use, and return an identical generic response regardless of whether the address exists.
