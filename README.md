# Reservations Demo (Laravel + Vue + MySQL)

Full-stack demo app for managing venue reservations with role-based access, conflict prevention, and async notifications.

## Features (Option B)
- Laravel API + Vue 3 SPA
- Auth (Sanctum)
- Roles: admin / manager
- Venues + Reservations CRUD
- Double-booking prevention (transaction + overlap check)
- Admin dashboard with filters + pagination
- Queue-based confirmation notifications + notification logs
- Policies + Form Requests (clean architecture)

## Repo Structure
- `backend/` Laravel API
- `frontend/` Vue 3 SPA
- `docs/` screenshots/diagrams

## Quick Start (Local)
### Backend
```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8000
