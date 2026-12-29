# BPR Nusamba CMS

Company website and CMS for BPR Nusamba, built with Laravel 13 and Filament 4. Pages are Blade views; their content comes from the database.

## Requirements

- PHP 8.4 or newer with `pdo_mysql`, `gd`, `intl`, `mbstring`, `zip`, `fileinfo`
- Composer 2
- Node.js 22 or newer
- MySQL 8 or MariaDB in production; SQLite is enough for local work

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

The site runs at http://localhost:8000 and the admin at http://localhost:8000/admin. The first login uses `ADMIN_USERNAME` and `ADMIN_PASSWORD` from `.env`; the password must be changed at first login.

To use MySQL locally, run `docker compose up -d` and set the `DB_*` values in `.env`.

`APP_URL` must match the address you open, or uploaded files link to the wrong host.

## Commands

| Command | Purpose |
| --- | --- |
| `php artisan test` | Run the tests (in-memory SQLite) |
| `npm run build` | Build CSS and JavaScript |
| `php artisan cms:create-admin` | Create an admin, or reset one by email |
| `php artisan cms:role <username> <role>` | Change a user's role |
| `php artisan cms:sync-blocks` | Write the general blocks to the Block Library |
| `php artisan cms:register-media` | Add existing post images to the media library |
| `php artisan cms:scope-css` | Rebuild `public/css/pages/scoped` after editing `public/css/pages` |
| `php artisan cms:purge-core-css` | Rebuild `public/css/core.css` after adding views with new classes |

## Roles

| Role | Access |
| --- | --- |
| `super_admin` | Everything, including users |
| `admin` | Everything except users, unless there is no active super admin |
| `developer` | All content, and writing blocks in Pustaka Blok |
| `editor` | All content, and reading contact messages |
| `author` | Own draft posts and media uploads |

Abilities are defined in `app/Enums/Role.php` and enforced by `app/Policies`.

## Structure

- `resources/views/sections`: one Blade view per section, filled from `sections.content`
- `app/Support`: page drafts, blocks, media usage and previews
- `app/Filament`: admin screens
- `database/seeders/data/site.json`: initial content

## Documentation

- [Deployment](docs/DEPLOYMENT.md)
