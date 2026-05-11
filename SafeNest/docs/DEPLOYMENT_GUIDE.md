# SafeNest Deployment Readiness Guide

## 1) Environment Configuration (`.env`)

1. Copy environment file:
   - `cp .env.example .env`
2. Generate app key:
   - `php artisan key:generate`
3. Configure core values:
   - `APP_NAME=SafeNest`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://your-domain.com`
   - `APP_FORCE_HTTPS=true`
4. Configure database:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=safenest`
   - `DB_USERNAME=your_user`
   - `DB_PASSWORD=your_password`
5. Configure mail/session/cache per hosting environment.

## 2) Database Setup Guide

1. Create MySQL database and user credentials.
2. Run migrations:
   - `php artisan migrate --force`
3. Seed baseline data (roles, permissions, demo where needed):
   - `php artisan db:seed --force`
4. Optional optimization:
   - Ensure production DB indexes are present from migrations.
   - Validate storage engine and charset (utf8mb4 recommended).

## 3) Laravel Deployment Steps

1. Install PHP dependencies:
   - `composer install --no-dev --optimize-autoloader`
2. Install/build frontend assets:
   - `npm install`
   - `npm run build`
3. Set secure filesystem permissions:
   - `storage/` and `bootstrap/cache/` writable by web server user.
4. Cache config/routes/views:
   - `php artisan config:cache`
   - `php artisan route:cache`
   - `php artisan view:cache`
5. Run queue worker/scheduler if used:
   - `php artisan queue:work`
   - Cron: `* * * * * php /path/to/artisan schedule:run`
6. Restart PHP-FPM / web service.

## 4) Pre-Launch Validation Checklist

- `APP_DEBUG=false` in production.
- HTTPS redirect and security headers confirmed.
- Login/register/checkout/admin/AI flows smoke-tested.
- Error pages (403/404/419/422/429/500/503) verified.
- Backup policy and database restore test confirmed.
- Monitoring/logging enabled and writable.
