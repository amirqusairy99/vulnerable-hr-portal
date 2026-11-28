<div align="center">

# Northwind HR Portal

**A deliberately vulnerable Laravel HR portal for hands-on security training — realistic Malaysian HR data, 11 documented flaws, one local dev server.**

[![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL 8](https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Local only](https://img.shields.io/badge/Deployment-local%20only-orange?style=for-the-badge)](README.md)
[![Version](https://img.shields.io/badge/version-1.0.0-blue?style=for-the-badge)](README.md)

<img src="docs/images/dashboard-overview.png" alt="Northwind HR dashboard showing workforce metrics and pending approvals" width="100%">

</div>

> [!WARNING]
> Intentionally vulnerable training application. Run locally only. Contains fake data. Do not deploy to the internet or a shared network. Never enter a real password.

---

## What's inside

| | |
|:---|:---|
| **Role-based workspaces** | Employee, manager, HR and admin dashboards with leave, claims, payslips and approvals. |
| **Employee directory** | Searchable, sortable people directory with 37 fake Malaysian profiles. |
| **Reports & exports** | HR reporting with CSV/PDF export and a Sanctum JSON API under `/api`. |
| **11 documented flaws** | One folder per vulnerability with the mistake, exploitation method, impact and fix — see [docs/vulnerabilities](docs/vulnerabilities). |

## Visual showcase

<table>
  <tr>
    <td width="50%" valign="top">
      <a href="docs/images/employee-directory.png"><img src="docs/images/employee-directory.png" alt="Employee directory" width="100%"></a>
      <p align="center"><b>Employee directory</b><br>Searchable, sortable staff records</p>
    </td>
    <td width="50%" valign="top">
      <a href="docs/images/reports-analytics.png"><img src="docs/images/reports-analytics.png" alt="Reports" width="100%"></a>
      <p align="center"><b>Reports</b><br>Export-ready HR datasets</p>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <a href="docs/images/dashboard-mobile.png"><img src="docs/images/dashboard-mobile.png" alt="Mobile dashboard" width="260"></a>
      <p><b>Responsive layout</b> — the enterprise UI adapts down to a mobile viewport</p>
    </td>
  </tr>
</table>

## Quick start

```powershell
# 1. Install dependencies
composer install
npm install
npm run build

# 2. Environment + app key
copy .env.example .env
php artisan key:generate

# 3. Create the local database (run as a MySQL administrator)
#    CREATE DATABASE northwind_hr CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
#    CREATE USER 'nw_hr'@'localhost' IDENTIFIED BY 'NwLocal2024!';
#    GRANT ALL PRIVILEGES ON northwind_hr.* TO 'nw_hr'@'localhost';
#    FLUSH PRIVILEGES;

# 4. Migrate, seed, and serve
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

Open **http://127.0.0.1:8000/login** and sign in with any account below. Always bind to `127.0.0.1` — never `--host=0.0.0.0`.

### Seeded accounts

All 37 accounts share the throwaway password `Spring2024!` and use `@northwind.test` addresses.

| Role | Email |
|---|---|
| Admin | `olivia.chen@northwind.test` |
| HR | `siti.rahman@northwind.test`, `daniel.wong@northwind.test` |
| Manager | `mark.tan@northwind.test`, `priya.nair@northwind.test`, `john.lee@northwind.test`, `ameer.hussain@northwind.test` |
| Employee | `alexandra.soo@northwind.test`, `wei.ling.koh@northwind.test` |

## Tech stack

- **Laravel 12** — PHP 8.3 application framework
- **MySQL 8** — local relational database
- **Tailwind CSS v4** — utility-first styling via `@theme`
- **Laravel Sanctum** — SPA token authentication for the JSON API
- **Blade components** — reusable enterprise UI kit
- **PHPUnit** — feature test suite (SQLite in-memory)

## Documentation

- [FLAW_REGISTER.md](FLAW_REGISTER.md) — authoritative register of all 11 flaws and their fixes
- [docs/vulnerabilities](docs/vulnerabilities) — per-vulnerability folders with conceptual exploitation methods
- [summary.md](summary.md) — session handoff and project notes
