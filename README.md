# Descodes Uganda Holdings — CMS (Laravel Edition)

A full rebuild of the Descodes Uganda CMS on **Laravel 11** — Eloquent models,
migrations, Blade views, resource controllers, and route-model binding — instead
of the earlier plain-PHP/mysqli version. Same brand, same content model, same
admin capabilities, now in proper MVC/OOP form.

## Stack
- **Laravel 11** (PHP 8.2+), Eloquent ORM, Blade templates
- **MySQL** (configurable to any Laravel-supported DB)
- Hand-written CSS/JS in `public/css` & `public/js` (no build step required —
  Vite is present from the skeleton but not required for this app to run)

## What's different from the plain-PHP version
| Plain PHP version | Laravel version |
|---|---|
| `config.php` with global `$conn` (mysqli) | Eloquent models + `.env` DB config |
| Hand-rolled routing via `index.php?p=slug` | `routes/web.php` with named routes & route-model binding |
| Raw SQL with manual escaping | Eloquent query builder + `$request->validate()` |
| Session-based custom login | Laravel's built-in `Auth` facade + `is_admin` flag middleware |
| PHP includes for partials | Blade `@extends` / `@include` |
| `sql/descodes_cms.sql` seed file | `database/migrations/*` + `database/seeders/DescodesSeeder.php` |

The **content model is identical**: Pages → Sections → SectionItems, plus
SiteSettings, Media, and ContactMessages — so the admin capabilities (manage
pages, sections, repeatable cards, media library, messages, settings) are the same.

## Folder structure (Laravel-standard, only the custom parts listed)
```
app/
├── Models/                 Page, Section, SectionItem, SiteSetting, Media, ContactMessage, User
├── Http/Controllers/
│   ├── PageController.php       Public frontend (show + contact form)
│   └── Admin/                   AuthController, DashboardController, PageController,
│                                 SectionController, SectionItemController,
│                                 MediaController, MessageController, SettingController
├── Http/Middleware/EnsureUserIsAdmin.php   "admin" middleware alias
└── Support/IconLibrary.php      Shared inline-SVG icon set (no external icon library)

database/
├── migrations/              pages, sections, section_items, site_settings, media,
│                             contact_messages tables + is_admin column on users
└── seeders/DescodesSeeder.php   All real Descodes Uganda content, pre-seeded

resources/views/
├── layouts/frontend.blade.php, layouts/admin.blade.php
├── frontend/page.blade.php + frontend/sections/*.blade.php  (one partial per section type)
└── admin/**                 Dashboard, Pages, Sections, Items, Media, Messages, Settings, Auth

routes/web.php                All public + /admin routes
public/css/site.css, public/js/site.js       Frontend brand styling (Navy/Teal/Gold)
public/css/admin.css, public/js/admin.js     Admin dashboard styling
```

## Setup
> **Note:** this project was assembled in a sandboxed environment without access to
> Packagist, so `vendor/` is **not** included and `composer install` has not been run
> here. Run it yourself in an environment with normal internet access:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

1. Create a MySQL database (matches `.env`: `descodes_cms` by default) and update
   `DB_*` values in `.env` if needed.
2. Run migrations and seed all the real company content:
   ```bash
   php artisan migrate --seed
   ```
3. Link the public storage disk (for uploaded logo/media files):
   ```bash
   php artisan storage:link
   ```
4. Serve it:
   ```bash
   php artisan serve
   ```
5. Visit `http://localhost:8000/` for the public site and
   `http://localhost:8000/admin/login` for the dashboard.

### Default admin login
```
Email: admin@descodesuganda.org
Password: Descodes@2025
```
**Change this immediately** from Settings → Change Admin Password after first login.

## Content model (same as before, now Eloquent-backed)
- **Page** — a public page (`home`, `about`, `programs`, `impact`, `contact`).
  `hasMany` Sections. Toggle `show_in_menu` / `is_published`, set `menu_order`.
- **Section** — an ordered content block on a page. `section_type` maps 1:1 to a
  Blade partial in `resources/views/frontend/sections/` (hero, about_stats,
  richtext, two_col, card_grid, columns, timeline, promise, cta, contact).
- **SectionItem** — repeatable cards/rows inside a section (values, verticals,
  support pillars, growth steps, impact cards...). Add/reorder/hide/delete freely.
- **SiteSetting** — key/value store (logo, brand colors, tagline, contact info,
  socials), cached for 1 hour via `SiteSetting::allCached()`.
- **Media** — uploaded image library backed by the `storage/app/public` disk.
- **ContactMessage** — every Contact-page submission, viewable under Messages.

## New: PHPMailer, Dompdf & PHP Office (PhpSpreadsheet) integrations

Since you're using **VSCode + Composer** with **PHPMailer**, **Dompdf**, and **PHP
Office**, these are wired directly into the app (via Composer, not Laravel's own
Mail/PDF wrappers):

| Library | Where it's used |
|---|---|
| **phpmailer/phpmailer** | `app/Services/MailerService.php` sends an admin notification + an auto-reply whenever the Contact form is submitted (`PageController::storeContactMessage`). Configured from `.env` `MAIL_*` values via `config/phpmailer.php`. |
| **dompdf/dompdf** | `app/Http/Controllers/Admin/ExportController.php` — `pagePdf()` exports any single page's content as a branded PDF; `companyProfilePdf()` combines every published page into one "Company Profile" PDF (a digital rebuild of the original Word/PowerPoint profile). Public download link: `/company-profile.pdf`; admin per-page download: Pages → **PDF**. |
| **phpoffice/phpspreadsheet** ("PHP Office") | Same `ExportController::messagesExcel()` — exports all Contact Messages to a formatted `.xlsx` file. Button: Messages → **Export to Excel**. |

Install them with the rest of your dependencies:
```bash
composer install
```
(`phpmailer/phpmailer`, `dompdf/dompdf`, and `phpoffice/phpspreadsheet` are already
listed in `composer.json`.)

### Mail configuration
Update these in `.env` to point at your SMTP provider (or set
`MAIL_USE_PHP_MAIL=true` to use PHP's built-in `mail()` for quick local testing):
```
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@descodesuganda.org
MAIL_FROM_NAME="Descodes Uganda Holdings"
ADMIN_NOTIFY_EMAIL=info@descodesuganda.org
```
Email templates live in `resources/views/emails/`.

### PDF export notes
`dompdf` doesn't support CSS Grid/Flexbox, so the PDF views
(`resources/views/pdf/*.blade.php`) use simple tables/blocks instead of the
site's normal grid CSS — this keeps the exported documents rendering cleanly.

## Email Settings & AI Integrations (DB-managed)

Two more admin sections, both fully database-backed (not just `.env`):

- **Admin → Email Settings** — SMTP host/port/user/password/encryption/from-address,
  stored in the `email_settings` table (password stored **encrypted** via Laravel's
  `encrypted` cast). Takes priority over `.env` `MAIL_*` values whenever an active
  row exists (`MailerService` checks the DB first, falls back to `.env`). Includes
  a "Send Test Email" button.
- **Admin → AI Integrations** — add any number of AI provider credentials (OpenAI,
  Anthropic/Claude, Google Gemini, or a custom OpenAI-compatible endpoint), each with
  its own label, API key (**encrypted** at rest), endpoint override, and model name.
  Only one integration can be marked "active" at a time — `AiIntegration::active()`
  is how future AI-powered features would look up which one to use. Includes a
  "Test Connection" button that pings the provider's `/models` endpoint to confirm
  the key/endpoint actually work, without spending meaningful tokens.

Run the two new migrations along with everything else:
```bash
php artisan migrate
```

⚠️ Security note: credentials in both tables are stored using Laravel's `encrypted`
Eloquent cast, which encrypts using your app's `APP_KEY`. Losing/rotating `APP_KEY`
will make previously-saved passwords/API keys unreadable — you'd need to re-enter them.

## Ventures, Investors/Donors, Cohorts & Mentors (Portal + Admin)

A full multi-role layer on top of the CMS:

### Public self-service portal (new)
- **`/register`** — choose Venture/Startup or Donor/Investor
- **`/register/venture`** — venture signup (creates a `User` with `role=venture` +
  a linked `Venture` profile, status `pending`)
- **`/register/investor`** — donor/investor signup (creates a `User` with
  `role=investor` + a linked `Investor` profile, status `pending`)
- **`/login`** — portal login for ventures & investors (separate from `/admin/login`;
  same `users` table, distinguished by `role`)
- **`/dashboard`** — role-aware dashboard:
  - **Ventures** see their status (pending/approved/rejected), assigned cohort, and
    can edit their own profile
  - **Investors/Donors** see their status, can browse the *approved* venture
    pipeline, and edit their own profile

New/changed auth pieces:
- `users.role` column (`admin` | `venture` | `investor`) alongside the existing
  `is_admin` flag
- `App\Http\Middleware\EnsurePortalRole` (`role:venture,investor` middleware alias)
  protects `/dashboard`
- `bootstrap/app.php` now routes unauthenticated guests to the *right* login page
  (`admin.login` for `/admin/*`, `portal.login` everywhere else) via
  `redirectGuestsTo()`, since there are two separate login routes

### Admin management (new sidebar sections)
- **Ventures** — list/filter by status, approve/reject, edit, assign to a cohort,
  or add one manually
- **Cohorts** — create/edit cohorts (name, dates, status), see venture counts
- **Donors / Investors** — list/filter by status, approve/reject, edit, or add manually
- **Mentors** — full CRUD; admin-managed only (mentors don't get a public
  self-signup form — admin grants portal access). See below for details.

### Mentor portal access (new)
Mentors *can* log in and use the same `/dashboard` and `/login` as ventures/investors,
but there's no public mentor registration page — admin grants access from
**Admin → Mentors → Edit**:
- Check **"Grant this mentor portal login access"** (creates a `users` row with
  `role=mentor`, linked via `mentors.user_id`) and optionally set a password
  (auto-generated if left blank — you'd need to relay it to the mentor manually,
  e.g. via the Email Settings/PHPMailer integration, since there's no
  forgot-password flow built yet)
- **Assign ventures** to a mentor via the checkbox list on the same form
  (`venture_mentor` pivot table)
- Mentors can later have their password reset or login access revoked from the
  same edit screen

**Mentor dashboard** (`/dashboard` when logged in as a mentor) shows:
- All ventures assigned to them (with cohort/sector/stage)
- A "Log a mentorship activity" form per venture (title, date, notes) —
  stored in `mentor_activities`
- A recent activity log table across all their assigned ventures

Ventures also see their assigned mentors listed on their own dashboard.

Run the new migrations along with everything else:
```bash
php artisan migrate
```

## Notes

- All admin routes are behind `auth` + a custom `admin` middleware (checks the
  `is_admin` flag on the `users` table) — see `bootstrap/app.php` for the alias
  registration and `routes/web.php` for the route group.
- All forms use Laravel's CSRF protection (`@csrf`) and validated input
  (`$request->validate()` / `Validator::make()`).
- Uploaded files are stored via the `public` filesystem disk
  (`storage/app/public/uploads`) and served through the `storage:link` symlink.
- The icon set is a single PHP class (`App\Support\IconLibrary`) rendering inline
  SVG — no external icon library, no extra HTTP requests.
