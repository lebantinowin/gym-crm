# Gym CRM on Laravel

The Laravel migration currently covers member sign-in, daily check-in, attendance history, the admin attendance roster, profile editing, password changes, workouts, journal, nutrition, and admin member management, payments, and reports.

## Local setup

From the `laravel` directory, install the packages and copy the environment template.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Create a separate database named `gym_crm_laravel` in MySQL or MariaDB. Set the database connection and gym timezone in `.env`, then run the migrations and create accounts.

```powershell
php artisan migrate
php artisan gym:create-user --admin
php artisan gym:create-user
```

The local XAMPP site runs at `http://localhost:8080/gym-crm/`. Its Apache directory contains the public rewrite rules, stylesheet, and a PHP entry point that loads this checkout's `public/index.php`. Keep the application, Composer dependencies, database configuration, and storage outside the web root. Refresh the Apache copy of `app.css` when the source stylesheet changes. The legacy XAMPP tree is backed up under `work/xampp-legacy-backup/gym-crm`.

## Legacy import

For an import rehearsal, use a backup or a separate copy of the legacy database on the same server. The destination must have the Laravel migrations applied and empty destination tables for the selected features. Run the import before creating accounts.

```powershell
php artisan gym:import-attendance gym_crm --with-workouts --with-journal-nutrition --with-payments
```

The command reads the source and writes the selected tables in one transaction. It preserves keys, attendance status, and workout history, including legacy exercise details. Omit `--with-workouts` for a source without workouts. The journal import uses `mood_checkins` and `journal` when available. A `journal` record takes precedence when both tables contain the same user and date. Legacy payment records keep the original amount, payment date, and method. It disables inherited admin accounts' legacy default password and reports how many were affected. Create a new administrator with `gym:create-user --admin` after the import if needed.

## Member management

Run `php artisan gym:create-user --admin` to create the first administrator. The command prompts for credentials. Signed-in admins can open **Members** to create member accounts, edit names and emails, change roles, or deactivate and restore other accounts. Deactivation revokes existing sessions and keeps gym records available.

## Payments and reports

An admin can record a member payment, filter the payment history by month, and download the selected month as CSV. Payment entry records transactions already received and retains the legacy dollar display.

Monthly reports use the configured gym timezone. The member check-in rate measures members with at least one present check-in in the month against members registered by month-end.

## Tests

```powershell
composer test
```

The feature tests use an in-memory SQLite database. They cover sign-in, sign-out, duplicate check-ins, admin date filtering, attendance access, profile updates, password changes, workout ownership, journal edits and privacy, nutrition totals, admin authorization, report calculations, payment CSV export, and member access changes.
