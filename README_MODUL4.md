# FlipPlay Modul 4 — Laravel REST API

Pengembangan dari FlipPlay Modul 3 (PHP OOP terminal/web) menjadi REST API Laravel 12.

## Requirements
- PHP 8.2+
- Composer
- MySQL (Laragon/XAMPP)
- Postman

## Setup
```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```
Buat database `flipplay`, lalu pastikan `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay
DB_USERNAME=root
DB_PASSWORD=
```

Lanjut:
```powershell
php artisan config:clear
php artisan migrate:fresh --seed
php artisan route:list
php artisan serve
```

Base URL: `http://127.0.0.1:8000`

## Endpoint demo
- GET `/api/media`
- GET `/api/media/{id}`
- POST `/api/media`
- PATCH `/api/media/{id}`
- DELETE `/api/media/{id}`
- GET `/api/members`
- GET `/api/members/{id}`
- POST `/api/members/{member}/collection/{media}` (attach)
- DELETE `/api/members/{member}/collection/{media}` (detach)
- GET `/api/media?title=one` (search)

## Body POST/PATCH
```json
{
  "title": "Attack on Titan",
  "type": "Anime",
  "genre": "Action",
  "description": "Anime tentang perjuangan manusia melawan titan.",
  "release_year": 2013
}
```

## Failure test
POST media dengan `title` kosong atau judul yang sudah ada -> HTTP 422.
Attach media yang sama ke member yang sama dua kali -> HTTP 422.
Detach media yang tidak ada di koleksi -> HTTP 404.
