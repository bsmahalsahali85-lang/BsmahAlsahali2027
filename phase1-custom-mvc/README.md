# Phase 1 — Custom PHP MVC Library System

Pure PHP 8 + MySQL custom MVC application (no external libraries) for **SENG 494 — Phase 1 (CLO 2.1)**.

## Team
| Name | Student ID | Role |
|------|------------|------|
| Bsmah Alsahali | 202104315 | Team Leader |
| Shouq Mohammad | 202100775 | Member |
| Haya Omar | 202103749 | Member |

## Features
- MySQL schema (`database/schema.sql`): `users`, `books`, `borrowings` (FK to `books.id`)
- Custom MVC: front controller, Router, Model, Database (PDO prepared statements)
- Books CRUD and search
- Session authentication
- CSRF protection and output escaping

## Setup
1. Import the schema:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
2. Copy `config/database.example.php` to `config/database.php` and set credentials.
3. Run:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Open `http://localhost:8000/books`

## Demo Credentials
- Admin: `admin@library.test` / `password`
- User: `user@library.test` / `password`

## Structure
```
phase1-custom-mvc/
├── app/Controllers/
├── app/Core/
├── app/Models/
├── app/Views/
├── config/
├── database/
└── public/
```
