# Deployment

Production host: **118.27.149.128** (Ubuntu 24.04, nginx, PHP 8.4 FPM, MySQL 8).

| Item        | Value |
|-------------|-------|
| Site        | <https://cgamyanmar.org> |
| App path    | `/var/www/cgamyanmar` |
| PHP socket  | `/run/php/php8.4-fpm.sock` |
| Database    | `cgamyanmar` (user `cga`, local only) |
| Web server  | `/etc/nginx/sites-available/cgamyanmar.conf` |
| TLS         | Let's Encrypt, managed by Certbot (auto-renew) |
| CPD system  | <https://cpd.cgamyanmar.org> — separate app in `/var/www/cpd` |

The site is served by its own nginx server block; the CPD app has its own
(`cpd.conf`). They share PHP-FPM and MySQL but nothing else.

## Deploy an update

```bash
cd /var/www/cgamyanmar
git pull --ff-only

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

If `public/build` changed (CSS/JS), commit the rebuilt assets from your machine
first — the server has no Node.js:

```bash
npm run build
git add public/build
git commit -m "Rebuild assets"
git push
```

## First-time setup

1. Clone the repository to `/var/www/cgamyanmar`.
2. Create the database and user.
3. Copy `.env.example` to `.env`, set `APP_ENV=production`, `APP_DEBUG=false`,
   `APP_URL=https://cgamyanmar.org`, the database credentials and a unique
   `CGA_ADMIN_PASSWORD`, then run `php artisan key:generate`.
4. Run `php artisan migrate --force --seed` — `CgaSeeder` loads the association
   facts and `SiteContentSeeder` the 2026 annual report content.
5. Install `deploy/nginx-cgamyanmar.conf`, enable it and run
   `certbot --nginx -d cgamyanmar.org`.
6. PHP limits for uploads: `upload_max_filesize=12M`, `post_max_size=16M`
   (`/etc/php/8.4/fpm/conf.d/99-cgamyanmar.ini`).

## Backup

The database and `storage/app/public` (uploaded images, annual reports) are the
only mutable data. Everything else comes from git.
