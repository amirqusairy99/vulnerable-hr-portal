# Northwind HR Portal — Session Handoff

Feed this file to a new AI session so it can resume without losing context. It records the project spec, exact environment, phase history, and current state.

## Objective

Build a deliberately vulnerable Laravel HR portal for **local security training**, with:
- 11 hidden, realistic-looking flaws (no labels, comments, route names, or docs hinting at them).
- A separate secure version with all 11 fixed.
- Strict local-only operation and fake data.

Work is done in **phases**. Stop for Manuel's confirmation after each phase.

## Environment (exact)

- Project: `D:\vulnerable-hr-portal` (the old `C:\laragon\www\northwind-hr` copy is obsolete; do not work there).
- Laravel `12.74.0`, PHP `8.3.30`, MySQL `8.4.3`, Tailwind/Vite, Sanctum `4.5.0`.
- Run: `php artisan serve --host=127.0.0.1 --port=8000` (started from `D:\vulnerable-hr-portal`). No Docker, no Nginx.
- DB: `northwind_hr`, local user `nw_hr` / `NwLocal2024!`, grants only to that DB via `localhost` and `127.0.0.1`.
- `.env`: `APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://127.0.0.1:8000`. `.env` is untracked — never commit it.
- Reset data: `php artisan migrate:fresh --seed --force`.
- Seeded password for all 37 users: `Spring2024!` (stored plaintext after Phase 4).
- Key accounts: admin `olivia.chen@northwind.test`, HR `siti.rahman@northwind.test`, manager `mark.tan@northwind.test`, employee `alexandra.soo@northwind.test`.
- Git remote: `https://github.com/amirqusairy99/vulnerable-hr-portal`, branch `master`. Commit frequently with fine-grained commits. Push only after explicit confirmation.

## Fixed requirements

- Roles: `employee`, `manager`, `hr`, `admin`.
- Features: auth + password reset, dashboards, directory, leave, claims, payslips, reports/exports, admin, token-authenticated JSON API under `/api`.
- Realistic fake Malaysian HR data, all `@northwind.test` emails. Fake data only — no real passwords anywhere.
- Enterprise UI: fixed left sidebar, slim top bar, breadcrumb/title, light theme, `#F5F6F8` canvas, white panels, `#E3E6EA` borders, primary `#2F5D9E`, Inter/system-ui 14px, 4–6px radius, 8px grid, reusable Blade components, no gradients/emoji/glass/dark mode.
- README disclaimer exact text: "Intentionally vulnerable training application. Run locally only. Contains fake data. Do not deploy to the internet or a shared network. Never enter a real password."
- Exactly 11 hidden flaws. All flaw details live **only** in `FLAW_REGISTER.md`. No comments, names, routes or README text hinting at them.
- No exploit scripts or walkthroughs in the repo.

## Phase history

- **Phase 1 — complete.** Skeleton, auth, roles, seed data (37 users), UI component system. Committed and pushed.
- **Phase 2 — complete.** Leave, claims, payslips, approvals, directory, policies, dashboards. Committed and pushed.
- **Phase 3 — complete.** Admin user management, settings, holiday import, webhook test, reports with CSV/PDF export, Sanctum token API. Committed and pushed. All secure at the time.
- **Phase 4 — complete.** Introduced the 11 flaws, wrote `FLAW_REGISTER.md` and `summary.md`. Committed and pushed.
- **Phase 5 — cancelled.** Manuel decided the secure version is not needed.
- **UI refactor — complete.** Enterprise split-screen guest portal, navy sidebar shell, 52px top bar, structured page headers, dense tables/badges/cards/forms, password toggle. Tailwind v4 CSS `@theme` is the config (no `tailwind.config.js`). Added `table` and `modal` Blade components.
- **CI + docs — in progress.** GitHub Actions workflow (`.github/workflows/ci.yml`), feature test suite (16 tests), and `docs/vulnerabilities/` with one folder per flaw and conceptual exploitation methods (no runnable exploit scripts). Not yet committed.

## Current Phase 4 edits (applied, not committed)

Model/auth layer:
- `app/Models/User.php`: `$guarded = []`, removed `password => hashed` cast.
- `app/Providers/PlaintextUserProvider.php` + `app/Providers/AuthProvider.php` new; registered in `bootstrap/app.php` via `withProviders`; `config/auth.php` driver `plaintext`. Provider's `rehashPasswordIfRequired()` is a no-op so logins don't convert plaintext to bcrypt.
- `database/seeders/UserSeeder.php`: raw `Spring2024!`.
- `Api/TokenController.php`, `Admin/UserController.php`, `Auth/NewPasswordController.php`: plaintext compare/store.
- `PasswordResetLinkController.php` + `NewPasswordController.php`: predictable daily token, enumeration error, no expiry.

Data/access:
- `DirectoryController.php`: `whereRaw()` on `q`, `orderByRaw()` on `sort`/`direction`.
- `ExpenseClaimController.php` + `PayslipController.php`: `show()` authorization removed.
- `resources/views/leave/show.blade.php`, `claims/show.blade.php`: comments via `{!! !!}`.
- Uploads in claim/leave/profile controllers validated with `file` only, moved into `public/uploads/` under original filename; profile form now multipart with avatar field.

Other:
- `ReportController.php` `export()`: `report_name` concatenated into `exec('echo ... > ...')`; form field added.
- `Api/ApiController.php` `payrollSummary()`: role gate removed.
- `.env` `APP_DEBUG=true`; `public/backup_2024_04.sql` contains plaintext credentials.

Verified so far: login with `Spring2024!` works and stays plaintext across repeated logins (the custom provider's no-op rehash prevents Laravel converting it to bcrypt). Full smoke test passed — every web page across all four roles returns 200. Confirmed flaw behaviors: IDOR payslips/1 and claims/1 return 200 for another user's records; backup dump served at 200; employee API token gets 200 on payroll summary with salary totals. `FLAW_REGISTER.md` + `summary.md` written. Not yet committed.

## CI and tests

- `.github/workflows/ci.yml`: PHP 8.3, Node 20, Composer install, `npm ci`, `npm run build`, Pint style check, `php artisan test`. Runs on push and PR to `master`. Uses SQLite in-memory (set in `phpunit.xml`), so tests never touch the developer's MySQL data.
- Test suite: `tests/Feature/` — GuestPagesTest, DashboardTest, ModulePagesTest, ApiTest, SmokeTest; plus default ExampleTest updated to expect the login redirect. 16 tests, 77 assertions, all passing locally.
- `phpunit.xml` pins SQLite `:memory:` with `RefreshDatabase`; local MySQL DB is unaffected by test runs.
- Codebase was made Pint-clean; CI enforces `pint --test`.
- `docs/vulnerabilities/`: 11 folders (`01-sql-injection` … `11-plaintext-passwords`), each with a conceptual `README.md` — class, the mistake, exploitation method at technique level, impact and remediation. No runnable exploit scripts or payloads.

## Critical constraints for the next session

1. Do not lose `FLAW_REGISTER.md`. It is the only record of the 11 flaws. Never add flaw hints elsewhere.
2. Keep work at `D:\vulnerable-hr-portal`. Ignore the old C: copy.
3. Do not commit/push without Manuel's say-so (push is irreversible). Many small commits are wanted.
4. Phase 5 must fix exactly these 11, add a rehash migration so seeded plaintext credentials become bcrypt/argon2 hashes, and write `FIXES.md` mapping each fix. `.env` and the backup dump must be handled: `APP_DEBUG=false` in the secure version, dump removed.
5. Stop for confirmation after each phase.
6. README disclaimer must stay exactly as specified.

## How to verify Phase 4 is healthy

- `php artisan config:clear; php artisan view:clear`
- Login as each seeded account with `Spring2024!`; dashboard returns 200.
- All web pages (leave, claims, payslips, directory, approvals, admin, reports) render without 500s.
- API token issue works; own-data endpoints 200; payroll summary returns data (no 403 now — that is the flaw).
- Confirm exactly 11 flaws per `FLAW_REGISTER.md`; no extra changes.
