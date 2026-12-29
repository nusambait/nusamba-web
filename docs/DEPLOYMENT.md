# Deployment

## Server

- PHP 8.4 or newer, MySQL 8 or MariaDB (set `DB_CONNECTION=mariadb`), HTTPS.
- The web root must be the `public` folder. Code, `.env` and `storage` stay outside it.
- `storage/app/private` holds applicants' documents and must not be reachable from the web.
- Set `upload_max_filesize` and `post_max_size` to at least 100M if videos will be uploaded.

## Environment

| Variable | Value |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | A new key from `php artisan key:generate` |
| `APP_URL` | The official address with `https://`. Canonical URLs, the sitemap and `robots.txt` use it. |
| `DB_*` | Database credentials |
| `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_USERNAME` | The first admin account, set before seeding |
| `ADMIN_PASSWORD` | A strong temporary password in double quotes, set before seeding |

## First install

Build the assets before uploading if the server has no Node.js.

```bash
composer install --no-dev --optimize-autoloader
npm install && npm run build
php artisan migrate --seed --force
php artisan cms:sync-blocks
php artisan storage:link
php artisan filament:assets
php artisan optimize
php artisan cms:role <username> super_admin
```

If the package already contains `vendor` and `public/build`, skip the `composer` and `npm` lines.

## Admin account

Seeding creates one account from the `ADMIN_*` values. Replace the example values in `.env` first; they are the same in every copy of this package.

1. `cms:role` in the last install step makes the account a super admin. Use the value of `ADMIN_USERNAME`. Without it the account is an admin and cannot open **Pengguna** to add users.
2. Log in at `/admin`. The password must be changed at first login; the name, username and email can be changed on the same screen.
3. Add the other accounts in **Pengguna**.

After seeding:

- Changing `ADMIN_PASSWORD` does not change an existing password.
- To reset a lost password, run `php artisan cms:create-admin` and enter the email of the account. An unknown email creates a new admin.
- Do not seed again. If the email of the first account was changed, seeding creates another admin with the password from `.env`.

## Updates

1. Back up the database and `storage/app`.
2. Upload the new code and the built assets.
3. Run:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan cms:sync-blocks
php artisan optimize:clear
php artisan optimize
```

Do not add `--seed` to an update.

Migration `2026_12_22_034302_remove_nicepage_runtime_fields_and_map_selectors` rewrites section content and cannot be rolled back. Restoring a backup is the only way to undo it.

## After deploying

- Open the home page, a product page, the contact form and `/admin`.
- Check that uploaded images load.
- Redirect the other host form (`www` or non-`www`) to the official address.
