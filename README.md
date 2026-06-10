# FOSE - Football of Sleman

FOSE is a modern Laravel migration of the existing Football Sleman website. The goal is to turn the old native PHP site into a production-ready portfolio project with a polished public portal, custom admin dashboard, role-based access, PostgreSQL-backed data, and CI/CD-ready workflow.

## Project Direction

- Public information platform for Sleman football news, clubs, fields, testimonials, and contact messages.
- Public authentication for community users.
- Separate custom admin panel for content and operational management.
- Blade + Tailwind implementation based on the HTML designs in `desain fose/`.
- PostgreSQL as the target production database.
- GitHub Actions for continuous integration.

## Tech Stack

- Laravel 12
- PHP 8.2+
- PostgreSQL
- Blade
- Tailwind CSS 4
- Vite
- PHPUnit
- GitHub Actions

Laravel 12 is used because the current local PHP version is 8.2. Laravel 13 can be considered later after upgrading PHP to 8.3+.

## Planned Modules

- Public pages: home, news, news detail, clubs, club detail, fields, field detail, testimonials, contact.
- Public auth: login, register, logout, profile-ready foundation.
- Admin auth: separated by route and role middleware.
- Admin dashboard: content totals, recent activity, unread messages.
- News management: CRUD, category, tags, publish/draft, featured image.
- Club management: CRUD, logo, district, contacts, social links.
- Field management: CRUD, photos, facilities, address, capacity, manager contact.
- Testimonial moderation: pending, approved, rejected.
- Contact inbox: read status, replies, archive/delete.
- Statistics: internal metrics and content performance.

## Local Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
npm run build
```

Configure PostgreSQL in `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=fose
DB_USERNAME=postgres
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate
composer run dev
```

## Development Workflow

- `main`: production-ready branch.
- `develop`: integration branch.
- `feature/*`: individual feature work.
- `hotfix/*`: urgent production fixes.

Recommended flow:

```text
feature/public-layout -> develop -> main
feature/admin-news-crud -> develop -> main
```

## CI

GitHub Actions runs:

- Composer install
- npm install
- asset build
- Laravel migrations against PostgreSQL service
- Laravel test suite

## Design References

The original HTML design references are kept in:

```text
desain fose/
```

These files are used as the source of truth for the Blade implementation.
