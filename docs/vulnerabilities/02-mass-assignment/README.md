# Mass Assignment — Profile Update

**Class:** Mass assignment / improper authorization (CWE-915)
**Surface:** `PATCH /profile` — any authenticated user.

## The mistake

The `User` model uses `$guarded = []`, so every column is mass-assignable. The profile controller fills the model from `$request->all()` rather than a validated field list, so any extra submitted column is written.

## Conceptual exploitation method

1. Open the profile edit form and observe which fields it submits normally.
2. Add an extra field to the request body whose name matches a database column that the form does not expose — for example a role or manager identifier.
3. Submit and check whether the value persisted, typically by observing changed behavior or a changed value on another page.

The technique relies on the framework copying every submitted key into the model. Any privileged column left mass-assignable becomes writable by the user.

## Why it matters here

`role` is a column on `users`. If it can be set through the profile endpoint, an ordinary employee can assign themselves an administrative role without any administrator involvement.

## Remediation

Use an explicit `$fillable` list that excludes privileged columns, and fill only from `$request->validated()`.
