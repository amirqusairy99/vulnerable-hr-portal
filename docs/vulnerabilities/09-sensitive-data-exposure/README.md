# Sensitive Data Exposure — Debug Mode & Backup File

**Class:** Information exposure (CWE-200)
**Surface:** Application error pages; `GET /backup_2024_04.sql`.

## The mistake

`APP_DEBUG` is enabled, so unhandled exceptions render detailed error pages containing stack traces, file paths and query details. Separately, a database dump named `backup_2024_04.sql` sits in the public document root and is served as a static file.

## Conceptual exploitation method

1. Trigger an application error and observe whether the response contains framework diagnostics, absolute paths, SQL text or configuration values rather than a generic error page.
2. Enumerate the public document root for backup or archive files with predictable names — `backup.sql`, `*.sql`, `*.zip`, dated dumps.
3. Request any discovered file directly. If a database dump is returned, its contents are readable without authentication.

Both issues are discovery-first: debug output reveals internals that help map the application, and a public backup exposes data in bulk with no interaction with application logic at all.

## Why it matters here

The dump contains the `users` table including password values. Anyone who can reach the local server can retrieve the full account list directly, bypassing every application control.

## Remediation

Set `APP_DEBUG=false` outside development, serve generic error pages, keep backups out of the document root, and restrict access to any exported data.
