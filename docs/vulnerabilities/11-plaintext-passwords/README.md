# Plaintext Password Storage

**Class:** Cleartext storage of sensitive information (CWE-312)
**Surface:** Authentication stack; `users.password` column.

## The mistake

The `hashed` cast was removed from the `User` model, a custom auth provider compares submitted passwords directly to stored values, and its rehash hook is a no-op so successful logins do not convert stored values to hashes. Every write path — seed, admin create, password reset — stores the raw password string.

## Conceptual exploitation method

1. Find any route that exposes stored credential data: a database dump, an injection point, a verbose error, or direct database access.
2. Observe that the `password` column contains human-readable values rather than a hash prefix.
3. Recognize that such values are immediately reused as credentials on other accounts or systems, unlike a hash which would require cracking.

The impact of every disclosure flaw in this application is amplified by this one: leaking the database leaks usable passwords, not just hashes.

## Why it matters here

All 37 accounts share a published training password stored in cleartext. Anyone who reads the `users` table obtains working credentials for every role, including admin.

## Remediation

Restore the `hashed` cast, use `Hash::make()` and `Hash::check()` on every write and comparison path, remove the custom provider, revert the auth driver to `eloquent`, and rehash all existing stored credentials through a migration.
