# Server-Side Request Forgery

**Class:** SSRF (CWE-918)
**Surface:** `POST /admin/holidays/import`, `POST /admin/webhook/test` — admin only.

## The mistake

The holiday import and webhook test accept a URL, validate it only as a generic well-formed URL, and then make a server-side HTTP request to it with no host allowlist, no scheme restriction and no check for internal address ranges.

## Conceptual exploitation method

1. Find a feature where the server fetches or posts to a URL supplied by the user.
2. Supply an address that points somewhere other than a public external service — a loopback address, an internal network address, or a cloud metadata endpoint.
3. Observe the response, timing or error behavior. If the server reaches the internal destination, the user-controlled URL is being followed without restriction.

The technique turns the application into a network proxy positioned inside the server's network. It can reach services that are not exposed to the outside world, and response content may be reflected back to the caller.

## Why it matters here

The server sits on the internal network. A feature that fetches arbitrary URLs can be pointed at internal services or metadata endpoints that the caller cannot reach directly. The shared throwaway admin credential makes the feature reachable in the training environment.

## Remediation

Parse and allowlist schemes and permitted hosts, resolve DNS and reject private, loopback and link-local ranges, disable redirects, and set short timeouts.
