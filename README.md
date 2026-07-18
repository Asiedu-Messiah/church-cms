# Grace Chapel — Church/Community Management System

A full-stack church/community management system built with **Laravel 12**, **Blade**, and **Bootstrap 5**, tailored for a Ghanaian church context (GH₵ currency, MTN MoMo / Vodafone Cash / AirtelTigo Money giving, +233 phone formats).

This repository contains hand-written application code (migrations, models, controllers, form requests, seeders, factories, tests, and Blade views). It was generated outside a live Laravel environment, so before running it you need to scaffold a fresh Laravel 12 project and drop these files in — see below.

## What's included

**Core (from the original spec):**
- 13 migrations: branches, groups, families, members, contributions, pledges, events, event_rsvps, attendance, announcements, settings, activity_logs, plus a `users` table patch for `branch_id`
- Eloquent models with relationships, casts, scopes, and accessors (e.g. `formatted_amount`, `progress_percent`, `total_giving`)
- Role-based access control via **Spatie Laravel-Permission** (`super-admin`, `admin`, `group-leader`, `member`)
- Resource controllers + Form Request validation for every module
- A demo data seeder with **3 branches, 55+ members with Ghanaian names, 6 months of contribution history, 12 events, and 15 pledges**
- Bootstrap 5 + Blade views: admin dashboard, member management, contribution recording, pledge tracking, event management, announcements, filterable reports, member self-service portal, and a public landing page
- Custom deep-purple/gold branding — see `public/css/app.css`

**Added on request ("add everything"):**
- **PDF receipts & reports** via `barryvdh/laravel-dompdf` — every giving receipt and the filterable report can be downloaded as a PDF, not just printed/CSV
- **QR-code attendance check-in** via `simplesoftwareio/simple-qrcode` — staff generate a time-limited (24hr) signed QR code per event; members scan it with their own phone, find themselves by phone number, and self-check-in at a kiosk page with no staff involvement or app install required
- **Soft deletes + trash/restore** for members and contributions, so accidental deletions aren't permanent — a "Trash" view lets admins restore or permanently delete
- **CSV bulk member import** with a downloadable template and per-row validation (bad rows are skipped and reported, not fatal)
- **Activity log / audit trail** — every create/update/delete/restore on members, contributions, pledges, events, and announcements is logged with who/when, visible to super-admins
- **Church settings page** (super-admin only) — editable church name, service times, contact email, and giving MoMo number, without touching code
- **Dashboard giving trend chart** (Chart.js) and an **upcoming birthdays widget** — small pastoral-care touches not in the original spec
- **Database factories** for Branch, Member, Contribution, Event, and Pledge
- **A real Pest test suite** (`tests/Feature`, `tests/Unit`) covering member CRUD, RBAC/authorization boundaries, contribution recording, RSVP flows, and model accessors
- **GitHub Actions CI** (`.github/workflows/tests.yml`) that spins up MySQL and runs the test suite on every push/PR
- `.gitignore` for a standard Laravel project

## 1. Scaffold the Laravel project

```bash
composer create-project laravel/laravel:^12.0 grace-chapel-cms
cd grace-chapel-cms
```

## 2. Install required packages

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade --pest
composer require spatie/laravel-permission
composer require barryvdh/laravel-dompdf
composer require simplesoftwareio/simple-qrcode
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

> `--pest` on the Breeze install matches the test suite included here, which is written in Pest syntax (Laravel 12's default).

### Register the `role` middleware alias (Laravel 12)

Laravel 12 configures middleware in `bootstrap/app.php` rather than a `Kernel.php`. Open `bootstrap/app.php` and add the alias inside `->withMiddleware(function (Middleware $middleware) { ... })`:

```php
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => RoleMiddleware::class,
        'permission' => PermissionMiddleware::class,
        'role_or_permission' => RoleOrPermissionMiddleware::class,
    ]);
})
```

This is required for the `role:super-admin|admin` style middleware used in `routes/web.php` to work.

## 3. Copy in this project's files

Copy the contents of this bundle over your fresh project, **overwriting** where paths match:

- `app/Models/*` → `app/Models/`
- `app/Http/Controllers/*` (including the `Admin/` subfolder) → `app/Http/Controllers/`
- `app/Http/Requests/*` → `app/Http/Requests/`
- `app/Observers/*` → `app/Observers/`
- `app/Providers/AppServiceProvider.php` → `app/Providers/AppServiceProvider.php` (replace — it registers the activity-log observer and shares church settings with every view)
- `database/migrations/*` → `database/migrations/` (keep Breeze's default migrations too — ours are timestamped to run after them)
- `database/seeders/*` → `database/seeders/`
- `database/factories/*` → `database/factories/`
- `resources/views/*` → `resources/views/` (adds to, doesn't replace, Breeze's `auth/` views)
- `routes/web.php` → `routes/web.php` (replace)
- `public/css/app.css` → `public/css/app.css`
- `tests/Feature/*`, `tests/Unit/*`, `tests/Pest.php` → same paths (replace `tests/Pest.php`)
- `.gitignore`, `.github/workflows/tests.yml` → project root

> Note: `routes/web.php` references `App\Http\Controllers\ProfileController`, which Breeze's installer creates automatically — no changes needed there.

## 4. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your MySQL credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grace_chapel_cms
DB_USERNAME=root
DB_PASSWORD=
```

Create the database:

```sql
CREATE DATABASE grace_chapel_cms;
```

## 5. Migrate and seed

```bash
php artisan migrate:fresh --seed
```

This runs `DatabaseSeeder`, which calls `RolePermissionSeeder` (creates the 4 roles + permissions) and `DemoDataSeeder` (creates branches, members, contributions, pledges, events, and demo login accounts).

## 6. Demo login accounts

All demo accounts use the password: **`password`**

| Role | Email | Access |
|---|---|---|
| Super Admin | `superadmin@gracechapel.gh` | Everything, all branches, settings, activity log |
| Admin/Pastor | `admin.kumasi@gracechapel.gh` | Kumasi branch management |
| Group Leader | `leader.choir@gracechapel.gh` | Events & announcements |
| Member | `member@gracechapel.gh` | Self-service portal |

## 7. Storage link (for member photos)

```bash
php artisan storage:link
```

## 8. Serve

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000` for the public landing page, or `/login` to sign in to the dashboard.

## 9. Run the test suite

```bash
php artisan test
```

Uses an in-memory SQLite connection is *not* configured by default — the tests use `RefreshDatabase` against whatever `DB_CONNECTION` your `.env` points to. For faster local test runs, add a `.env.testing` with `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`.

## Trying out the new features

- **PDF receipts**: record a contribution → on the receipt page, click "Download PDF".
- **PDF/CSV reports**: Reports → set a date range → the CSV and PDF icons next to "Apply".
- **QR check-in**: as admin/group-leader, open any event → "Check-In QR Code" → scan it with a phone (or open the link directly) to see the self check-in kiosk flow.
- **CSV import**: Members → "Import CSV" → download the sample template, fill it in, upload.
- **Trash/restore**: Members → the trash-can icon next to "Import CSV" → restore or permanently delete.
- **Activity log & Settings**: visible in the sidebar only when logged in as `superadmin@gracechapel.gh`.

## Project structure notes

- **Roles**: `super-admin` (full access), `admin` (branch-level: members, contributions, pledges, events, reports), `group-leader` (events + announcements), `member` (self-service portal: `/portal/*`).
- **Authorization**: controllers call `$this->authorize('manage members', ...)` etc. Spatie's `PermissionServiceProvider` registers a `Gate::before` hook that resolves these ability checks directly against the user's permissions, so no separate Policy classes are required — this keeps the authorization logic in one place (`RolePermissionSeeder`) rather than duplicated across Policy files.
- **Money**: all amounts are stored as `decimal(12,2)` and formatted via `Contribution::formatted_amount` / `Pledge::balance` accessors as `GH₵ X,XXX.XX`.
- **QR check-in security**: the kiosk link is a Laravel signed URL that expires after 24 hours (`URL::temporarySignedRoute`), so old QR codes/screenshots stop working automatically.
- **Soft deletes**: `members` and `contributions` use `SoftDeletes`. Deleted records are recoverable from the Trash view within your DB's retention (they're never auto-purged by this app — add a scheduled `php artisan model:prune` job if you want that).

## Known follow-ups for a production deployment

- Add email verification enforcement (Breeze ships with `MustVerifyEmail` support — uncomment in `User` model if desired).
- Consider per-branch data scoping at the query level (currently `admin`/`group-leader` see all branches' data unless you add `->where('branch_id', auth()->user()->branch_id)` scoping — the dashboard already does this, but member/contribution/event lists currently don't filter by the logged-in admin's branch).
- Add a `laravel/sanctum`-based read-only API if you want a companion mobile app.
- Queue contribution/receipt emails and PDF generation via `php artisan queue:work` in production (dompdf rendering is synchronous by default here).
- Rotate the `APP_KEY` and review `config/session.php` cookie settings before going live.

