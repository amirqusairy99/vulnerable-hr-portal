# Insecure Direct Object Reference — Claims & Payslips

**Class:** IDOR / broken object-level authorization (CWE-639)
**Surface:** `GET /claims/{claim}`, `GET /payslips/{payslip}` — any authenticated user.

## The mistake

The detail actions fetch records by route-model binding and return them directly. The ownership policy checks that existed in the secure version were removed, so no comparison is made between the record's owner and the logged-in user.

## Conceptual exploitation method

1. Note that the detail URLs contain a sequential numeric identifier.
2. Open a record you own and observe its identifier and the data shown.
3. Change the identifier to a nearby value and request the page again.
4. If a different person's record renders, the application is authorizing on authentication only, not on ownership.

Enumerating a range of identifiers will reveal every record of that type. The technique works because the object reference is predictable and the server performs no per-object access decision.

## Why it matters here

Payslips contain salary figures and expense claims contain financial details. Cross-employee access exposes confidential compensation data.

## Remediation

Reinstate the policy check, or scope the lookup to the authenticated user's own records before returning the view.
