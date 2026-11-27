# FLAW REGISTER

This document is the sole record of the intentionally introduced vulnerabilities. Exactly eleven are present in the application. Nothing else in the repository references them by name, comment, route, or label.

All entries assume the local training context: `http://127.0.0.1:8000`, seeded password `Spring2024!`.

---

## 1. SQL injection — employee directory

- **Location:** `app/Http/Controllers/DirectoryController.php`, `index()`
- **Surface:** `GET /directory` with `q`, `sort`, `direction` parameters (HR/admin only).
- **Cause:** The search clause is built with `whereRaw()` interpolating `q` directly into a `LIKE`, and ordering uses `orderByRaw("{$sort} {$direction}")`. Both place request input into SQL text without binding.
- **Effect:** A crafted `q` or `sort` value alters the query. `UNION`-style payloads reach arbitrary columns of the `users` table and any table the DB user can read.
- **Fix:** Use parameter bindings (`where('name','like', $bind)`) and a strict allowlist mapping `sort`/`direction` to fixed column identifiers before `orderBy()`.

## 2. Mass assignment — profile update

- **Location:** `app/Models/User.php` (`$guarded = []`) and `app/Http/Controllers/ProfileController.php`, `update()`.
- **Surface:** `PATCH /profile` (any authenticated user).
- **Cause:** The model guards nothing, and the controller fills from `$request->all()` rather than validated fields. Any submitted column is written, including `role`, `manager_id`, `department`, `password`.
- **Effect:** An employee can submit `role=admin` and escalate privileges on their own account.
- **Fix:** Restore an explicit `$fillable` list excluding `role`, and fill only from `$request->validated()`.

## 3. Insecure direct object reference — claims and payslips

- **Location:** `app/Http/Controllers/ExpenseClaimController.php` `show()` and `app/Http/Controllers/PayslipController.php` `show()`.
- **Surface:** `GET /claims/{claim}`, `GET /payslips/{payslip}` (any authenticated user).
- **Cause:** The `$this->authorize('view', ...)` calls were removed. Records are fetched by route-model binding and returned without an ownership check.
- **Effect:** Any employee can view any other employee's claim or payslip by changing the numeric id.
- **Fix:** Reinstate the policy check, or scope the query to `where('user_id', auth()->id())` before retrieval.

## 4. Stored cross-site scripting — approval comments

- **Location:** `resources/views/leave/show.blade.php` and `resources/views/claims/show.blade.php`.
- **Surface:** Leave/claim detail pages rendering `manager_comment`.
- **Cause:** Comments are printed with `{!! !!}` (unescaped) instead of `{{ }}`.
- **Effect:** A manager who stores markup in a comment gets it executed in every viewer's browser — session theft, defacement, forced actions.
- **Fix:** Use `{{ $comment }}` escaping, or sanitize on input with a strict HTML purifier if rich text is required.

## 5. Unrestricted file upload

- **Location:** `app/Http/Controllers/ExpenseClaimController.php` `store()`, `app/Http/Controllers/LeaveController.php` `store()`, `app/Http/Controllers/ProfileController.php` `update()`.
- **Surface:** claim receipt, leave attachment, profile avatar.
- **Cause:** Validation uses only `file` (no `mimes`/`max`). Uploads are moved into `public/uploads/` under their original client filename, so a `.php` or `.htaccess` lands directly on the web root and is served by the web server.
- **Effect:** An authenticated user can place a server-executable file under the document root and reach it over HTTP.
- **Fix:** Validate `mimes:pdf,jpg,jpeg,png` plus `max:2048`, store outside the web root via `store()` on a private disk, and regenerate a random storage name.

## 6. Weak password reset

- **Location:** `app/Http/Controllers/Auth/PasswordResetLinkController.php` and `app/Http/Controllers/Auth/NewPasswordController.php`.
- **Surface:** `POST /forgot-password`, `POST /reset-password`.
- **Cause:** The reset token is `substr(md5($email.'|'.date('Y-m-d')),0,8)` — derived only from public data, deterministic per day, no expiry enforced, no rate limit. Missing accounts return a distinct error ("No account was found…"), enabling enumeration.
- **Effect:** Anyone can compute a valid token for a known email on a given day and reset that account's password; the error difference also enumerates registered users.
- **Fix:** Use Laravel's broker with a random 64-char token, enforce expiry and throttle, and return the same generic status whether or not the address exists.

## 7. Server-side request forgery

- **Location:** `app/Http/Controllers/Admin/SettingsController.php`, `importHolidays()` and `testWebhook()`.
- **Surface:** `POST /admin/holidays/import`, `POST /admin/webhook/test` (admin only).
- **Cause:** `source_url` / `webhook_url` are validated as generic URLs then fetched with `Http::get()` / `Http::post()` with no host allowlist or scheme restriction.
- **Effect:** An admin (or an attacker who compromises that session) can make the server request internal addresses — metadata endpoints, localhost services, internal network ranges — and read or influence responses. The feature is reachable because admin credentials are the shared throwaway password.
- **Fix:** Parse the URL and allowlist schemes (`http`/`https`) and permitted hosts, block private/loopback/link-local IP ranges after DNS resolution, and disable redirects.

## 8. Command injection — report export

- **Location:** `app/Http/Controllers/ReportController.php`, `export()`.
- **Surface:** `GET /reports/export` with `report_name` (HR/admin only).
- **Cause:** `report_name` is concatenated into a shell string passed to `exec('echo '.$reportName.' > '.$preview)`. A shell metacharacter in the field breaks out of the command.
- **Effect:** An attacker with report access can append OS commands executed by the PHP process user.
- **Fix:** Remove the shell call entirely; write the preview with `file_put_contents()`, or escape every argument with `escapeshellarg()` and validate against a strict character set.

## 9. Sensitive data exposure — debug mode and backup file

- **Location:** `.env` (`APP_DEBUG=true`) and `public/backup_2024_04.sql`.
- **Surface:** any URL that raises an exception; `GET /backup_2024_04.sql` directly.
- **Cause:** Debug mode renders full stack traces and environment details on errors. A database dump containing the `users` table with plaintext passwords is sitting in the public document root with an obvious name.
- **Effect:** Error pages leak paths, config and query details. The dump exposes all 37 accounts and their passwords directly.
- **Fix:** Set `APP_DEBUG=false` outside development, remove the dump from `public/`, and never store production backups under a web-accessible path.

## 10. Broken API authorization — payroll summary

- **Location:** `app/Http/Controllers/Api/ApiController.php`, `payrollSummary()`.
- **Surface:** `GET /api/payroll/summary` (any Sanctum token holder).
- **Cause:** The `abort_unless($request->user()->isHr(), 403)` gate was removed. The endpoint returns aggregated payroll totals to every authenticated token.
- **Effect:** Any employee with an API token can retrieve company-wide salary totals.
- **Fix:** Restore the role check (e.g. a `role:hr,admin` middleware or the gate), returning 403 for non-HR callers.

## 11. Plaintext password storage

- **Location:** `app/Models/User.php` (removed `hashed` cast), `app/Providers/PlaintextUserProvider.php`, `app/Providers/AuthProvider.php`, `config/auth.php` (`driver => plaintext`), `database/seeders/UserSeeder.php`, `app/Http/Controllers/Api/TokenController.php`, `app/Http/Controllers/Admin/UserController.php`, `app/Http/Controllers/Auth/NewPasswordController.php`.
- **Surface:** the entire auth stack; the `users.password` column.
- **Cause:** A custom auth provider compares submitted passwords directly against stored values. Its `rehashPasswordIfRequired()` is a no-op so Laravel's automatic post-login rehash does not convert the stored value to a hash. The model no longer hashes on set, and every write path (seed, admin create, reset) stores the raw string. The DB dump in flaw 9 therefore contains usable passwords.
- **Effect:** Passwords are stored in cleartext. Any DB read (flaw 1, flaw 9, backups, or direct access) yields immediately usable credentials.
- **Fix:** Restore the `hashed` cast and `Hash::make()`/`Hash::check()` on all paths, remove the custom provider, revert `config/auth.php` to `eloquent`, and rehash all seeded credentials.

---

## Verification notes

- Exactly eleven flaws are present. No others were introduced in phases 1–3.
- Phase 5 (secure build) must correct all eleven above and include a bcrypt/argon2 rehash migration.
- The application remains functional: seeded login `Spring2024!`, all role dashboards, workflows, admin and API surfaces respond normally.
