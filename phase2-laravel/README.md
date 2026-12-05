# Phase 2 — Laravel Library Management System

Laravel 11 application for **SENG 494 — Phase 2 (CLO 2.2)**.

## Team
| Name | Student ID | Role |
|------|------------|------|
| Bsmah Alsahali | 202104315 | Team Leader |
| Shouq Mohammad | 202100775 | Member |
| Haya Omar | 202103749 | Member |

## Features
- Migrations, seeders, Eloquent relationships (`hasMany` / `belongsTo`)
- Resource controllers and Form Request validation
- Pagination for books and borrowings
- Blade layout and reusable components
- Authentication and admin role middleware
- Book cover image upload
- AJAX live search for books

## Setup
```bash
cd phase2-laravel
composer install
copy .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve --port=8001
```
Open `http://127.0.0.1:8001`.

Default database is SQLite. MySQL can be configured in `.env` if needed.

## Demo Credentials
- Admin: `admin@library.test` / `password`
- User: `user@library.test` / `password`
