# HRM SaaS

HRM SaaS is a web-based human resources and workforce management application. It combines employee administration, HR workflows, recruitment, payroll, and organization settings in one application. It also includes public landing and careers pages and SaaS-oriented company, plan, and billing features.

## What the application does

The available modules include:

- **Organization and people:** companies, users, branches, departments, designations, employees, and organization charts.
- **Attendance and leave:** shifts, attendance policies and records, leave types, leave balances, holidays, regularization, and time entries.
- **Payroll:** salary components, employee salaries, payroll runs, and payslips.
- **Recruitment:** job postings, candidates, interviews, assessments, offers, and onboarding checklists.
- **Performance and learning:** goals, reviews, review cycles, training programs, sessions, and employee training.
- **HR operations:** assets, announcements, complaints, transfers, contracts, HR documents, meetings, and action items.
- **Administration and SaaS:** roles and permissions, plans, plan requests and orders, currencies, coupons, referrals, and company settings.
- **Public-facing features:** the landing page, custom pages, career listings and applications, contact forms, and newsletter subscriptions.
- **Integrations:** payment gateway adapters, email templates, webhooks, and optional services configured by the application.

The features available to a signed-in user depend on their role, permissions, company context, and (where enabled) plan access.

## Technology

- **Backend:** PHP 8.2+, Laravel 12, Composer
- **Frontend:** React 19, TypeScript, Inertia.js, Vite, Tailwind CSS
- **Database:** SQLite or MySQL (configured through `.env`)
- **Tests:** PHPUnit/Pest

This is a PHP and JavaScript project; it does not use Python, a `requirements.txt`, or a Python `.venv`.

## How it works

1. A browser requests a page or submits a form to a Laravel route in `routes/web.php` or `routes/auth.php`.
2. Laravel middleware checks concerns such as installation state, authentication, email verification, roles/permissions, and plan access.
3. A controller validates the request and reads or changes application data through Eloquent models.
4. Laravel persists data in the configured database and returns either a redirect or an Inertia response.
5. Inertia passes the response and page props to the matching React component in `resources/js/pages/`; React renders the interface without requiring a separate frontend API server.
6. Vite serves frontend assets during development and creates production assets in `public/build/`.

Database tables are defined by the migrations in `database/migrations/`. Seeders in `database/seeders/` create initial roles, permissions, plans, and application data. The default seeder can also create initial user accounts; review and change any seeded passwords before using a deployed environment.

## Requirements

Install these tools before setup:

- PHP 8.2 or newer and Composer
- Node.js and npm
- A database: SQLite for a simple local setup, or a running MySQL server
- PHP extensions required by Laravel and the locked Composer packages, including `openssl`, `pdo` plus the selected database driver (`pdo_sqlite` or `pdo_mysql`), `mbstring`, `tokenizer`, `curl`, `fileinfo`, `gd`, `zip`, `xml`, `dom`, and `exif`

## Local setup (Windows / PowerShell)

Run commands from the project root.

### 1. Install dependencies

```powershell
composer install
npm ci
```

### 2. Configure the environment

The current project archive does not include an `.env.example`. If `.env` already exists, keep it and update only the settings needed for your local environment. Do not overwrite or share real credentials.

For SQLite, configure these values in `.env`:

```dotenv
APP_NAME="HRM SaaS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

If `APP_KEY` is empty, generate one once:

```powershell
php artisan key:generate
```

Create the SQLite file if it does not already exist:

```powershell
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite | Out-Null
}
```

For MySQL instead, set `DB_CONNECTION=mysql` and configure `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` for a MySQL server that is running and reachable.

### 3. Create the schema and initial records

On a new local database, run:

```powershell
php artisan migrate --seed
```

This applies schema migrations and runs the default seeders. Run this during initial setup; do not repeatedly seed a database that already contains data.

### 4. Start the development services

```powershell
composer run dev
```

The Composer development script starts the Laravel server, queue listener, log viewer, and Vite frontend server. Open the URL printed by Laravel, normally:

```text
http://127.0.0.1:8000
```

The public landing page is `/`; the sign-in page is `/login`.

## Useful commands

| Command | Purpose |
| --- | --- |
| `composer run dev` | Start the local Laravel, queue, log, and Vite processes |
| `php artisan migrate` | Apply any new migrations |
| `php artisan migrate:status` | Show which migrations have run |
| `php artisan test` | Run the PHP test suite |
| `npm run build` | Build frontend assets for production |
| `npm run types` | Check TypeScript types |
| `npm run format:check` | Check formatting in `resources/` |
| `php artisan optimize:clear` | Clear Laravel's cached configuration, routes, and views |

`php artisan migrate:fresh --seed` drops and recreates every table. Use it only when you intentionally want to erase the local database.

## Project layout

| Path | Contents |
| --- | --- |
| `app/Http/Controllers/` | Request handling and application workflows |
| `app/Models/` | Eloquent models and database relationships |
| `app/Http/Middleware/` | Authentication, installation, permissions, plan, and request checks |
| `routes/` | Web, authentication, and console routes |
| `resources/js/pages/` | Inertia/React pages |
| `resources/js/components/` | Shared React components |
| `resources/css/` | Application styles |
| `database/migrations/` | Database schema changes |
| `database/seeders/` | Initial roles, permissions, and records |
| `public/` | Web entry point and built assets |
| `storage/` | Logs, generated files, and framework runtime data |
| `tests/` | Automated tests |

## Before deploying

Use a production database and HTTPS, set `APP_DEBUG=false`, keep secrets in the deployment environment, configure a persistent queue worker and storage, and replace or reset any seeded credentials. Configure payment, mail, and other external integrations with valid credentials before enabling them.
