# Broken API Authorization — Payroll Summary

**Class:** Missing authorization (CWE-862)
**Surface:** `GET /api/payroll/summary` — any valid Sanctum token.

## The mistake

The payroll summary endpoint checks only that the caller is authenticated. The role gate that restricted it to HR callers was removed, so every token holder receives the aggregated payroll figures.

## Conceptual exploitation method

1. Obtain a valid API token through the normal token-issuance endpoint using any account's credentials.
2. Enumerate authenticated API endpoints and call each one with the token.
3. Note which endpoints return sensitive aggregate data despite the caller's role being an ordinary employee.

This is an authorization gap rather than an authentication failure: the caller is legitimately logged in, but the endpoint never asks whether that caller is permitted to see the data.

## Why it matters here

Payroll totals are organization-wide financial data. An employee token is easy to obtain in this environment because all seeded accounts share the same published training password.

## Remediation

Restore the HR/admin role check at the route or controller level and return 403 for other roles. Treat aggregate financial endpoints as privileged by default.
