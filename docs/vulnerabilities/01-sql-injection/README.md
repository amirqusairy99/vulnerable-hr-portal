# SQL Injection — Employee Directory

**Class:** SQL injection (CWE-89)
**Surface:** `GET /directory` — HR/admin only.

## The mistake

The directory builds its search clause by interpolating the `q` parameter into a raw `LIKE` string, and orders results by interpolating `sort` and `direction` into `orderByRaw()`. Request data reaches SQL text without parameter binding.

## Conceptual exploitation method

Any input field that is concatenated into a SQL statement is a candidate. The general approach:

1. Identify a parameter that changes the query's structure rather than just its data (search terms, sort columns, direction).
2. Submit input containing SQL syntax instead of expected text and observe whether the query errors, changes row count, or changes ordering.
3. If the database reports a syntax error on the injected fragment, the input is reaching the SQL parser. From there, an attacker can use `UNION`-style constructs to read other columns or tables that the application's database user can access.

Because this is a search endpoint, the injected condition is usually placed inside a `WHERE` or `ORDER BY` clause. Error messages and result ordering are the two most common signals that injection is present.

## Why it matters here

The application's database user has access to the full HR schema, including the `users` table and credential data. A structural injection in a read query can therefore expose far more than the directory was intended to show.

## Remediation

Bind user values as parameters, and map sort/direction through a strict allowlist so only known column identifiers ever reach `ORDER BY`.
