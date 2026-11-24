# kinaku-backend

API Kinaku. Laravel 12, PHP 8.2, Sanctum (cookie sesi), MySQL.

Repositori ini hanya memakai branch `main`. Antarmuka ada di [kinaku-frontend](https://github.com/tansu317/kinaku-frontend).

## Lokal

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

API lokal: http://localhost:8000/api/v1/health

Jangan mengunggah `.env`. Di produksi, `APP_URL` adalah `https://api.kinaku.id` dan document root subdomain mengarah ke folder `public`.
