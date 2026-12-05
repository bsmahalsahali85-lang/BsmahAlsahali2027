# Deployment and Demo Notes

**Submission Date:** 5 December 2026

## Demo credentials
- Admin: `admin@library.test` / `password`
- User: `user@library.test` / `password`

## Phase 1 (local)
```bash
cd phase1-custom-mvc
php -S localhost:8000 -t public
```
Import `database/schema.sql` and configure `config/database.php` from `config/database.example.php`.

## Phase 2 (local)
```bash
cd phase2-laravel
composer install
copy .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve --port=8001
```

## Screen recording
**File:** `docs/demo-screen-recording.webm`
