# Northwind HR Portal

Intentionally vulnerable training application. Run locally only. Contains fake data. Do not deploy to the internet or a shared network. Never enter a real password.

Local HR portal for the fictional Northwind Holdings Sdn Bhd. Built with Laravel 12 and PHP 8.3, backed by a local MySQL 8 instance.

## Local setup

1. Install dependencies:

   ```powershell
   composer install
   npm install
   npm run build
   ```

2. Copy `.env.example` to `.env`, then generate the application key:

   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```

3. Create the database and a user that only owns it (run as a MySQL administrator):

   ```sql
   CREATE DATABASE northwind_hr CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'nw_hr'@'localhost' IDENTIFIED BY 'NwLocal2024!';
   GRANT ALL PRIVILEGES ON northwind_hr.* TO 'nw_hr'@'localhost';
   FLUSH PRIVILEGES;
   ```

   The bundled `.env.example` uses `127.0.0.1` with the throwaway user above. Change both values if you use a different account.

4. Run migrations and seeders:

   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Start the development server:

   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```

   Always bind to `127.0.0.1`. Never use `--host=0.0.0.0`.

Open `http://127.0.0.1:8000/login`.

## Seeded accounts

All seeded accounts use the same throwaway password: `Spring2024!`

| Role | Email |
|---|---|
| Admin | `olivia.chen@northwind.test` |
| HR | `siti.rahman@northwind.test` |
| HR | `daniel.wong@northwind.test` |
| Manager | `mark.tan@northwind.test` |
| Manager | `priya.nair@northwind.test` |
| Manager | `john.lee@northwind.test` |
| Manager | `ameer.hussain@northwind.test` |
| Employee | `alexandra.soo@northwind.test` |
| Employee | `wei.ling.koh@northwind.test` |

All 37 seeded user records use `@northwind.test` addresses. Their names appear in the employee directory after seeding.
