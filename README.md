# PROMPTLAB

Aplikasi web untuk menyimpan, mengelola, dan mencari koleksi prompt AI pribadi. Setiap user punya library prompt sendiri yang bisa dikelompokkan per kategori, diberi tag, ditandai favorit, dan dicatat berapa kali dipakai.

## Fitur

- Register, login, logout (token Laravel Sanctum)
- Lupa password dan reset password
- Edit profil dan ganti password
- CRUD prompt: judul, isi, kategori, tags
- Pencarian berdasarkan judul, isi, kategori, dan tag
- Filter berdasarkan kategori
- Tandai prompt sebagai favorit (favorit tampil paling atas)
- Hitung jumlah pemakaian prompt (`usage_count`)

Kategori yang tersedia: AI Writing, Programming, Marketing, Productivity, Business, Education, Design, Social Media, Content Creation, Career, Translation, Research.

## Tech Stack

| Bagian   | Teknologi |
|----------|-----------|
| Backend  | Laravel 12, PHP 8.2+, Laravel Sanctum |
| Database | PostgreSQL |
| Frontend | Vue 3, TypeScript, Vite, Pinia, Vue Router, Tailwind CSS 4, Axios, SweetAlert2 |

## Struktur Folder

```
PROMPTLAB/
├── autoprompt-api/        # Backend REST API (Laravel)
│   ├── app/Http/Controllers/
│   ├── app/Http/Requests/   # Validasi request
│   ├── app/Services/        # Business logic
│   ├── database/migrations/
│   └── routes/api.php
└── autoprompt-frontend/   # Frontend SPA (Vue 3)
    └── src/
        ├── views/           # Halaman: public, auth, dashboard
        ├── stores/          # Pinia store (auth, prompt)
        ├── services/api.ts  # Konfigurasi Axios
        └── router/
```

## Prasyarat

- PHP 8.2+ dan Composer
- Node.js 20.19+ atau 22.12+
- PostgreSQL

## Instalasi

### 1. Backend

```bash
cd autoprompt-api
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env`, isi koneksi database:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=promptlab
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Buat database `promptlab` di PostgreSQL, lalu jalankan migrasi dan server:

```bash
php artisan migrate
php artisan serve
```

> Pencarian prompt memakai operator `ILIKE`, jadi backend harus memakai PostgreSQL. SQLite dan MySQL tidak didukung.

### 2. Frontend

```bash
cd autoprompt-frontend
npm install
npm run dev
```

Frontend memanggil API di `http://autoprompt-api.test/api` (domain Laravel Herd/Valet). Kalau backend jalan dengan `php artisan serve`, ubah `baseURL` di `src/services/api.ts` menjadi:

```ts
baseURL: 'http://127.0.0.1:8000/api',
```

## API Endpoint

Semua endpoint diawali `/api`.

**Public**

| Method | Endpoint           | Keterangan |
|--------|--------------------|------------|
| POST   | `/register`        | Daftar user baru |
| POST   | `/login`           | Login, mengembalikan token |
| POST   | `/forgot-password` | Kirim link reset password |
| POST   | `/reset-password`  | Reset password |

**Butuh token** (header `Authorization: Bearer <token>`)

| Method | Endpoint                        | Keterangan |
|--------|---------------------------------|------------|
| GET    | `/user`                         | Data user yang login |
| POST   | `/logout`                       | Logout |
| PUT    | `/profile`                      | Update profil |
| PUT    | `/profile/password`             | Ganti password |
| GET    | `/prompts?search=&kategori=`    | List prompt (25 per halaman) |
| POST   | `/prompts`                      | Buat prompt |
| GET    | `/prompts/{id}`                 | Detail prompt |
| PUT    | `/prompts/{id}`                 | Update prompt |
| DELETE | `/prompts/{id}`                 | Hapus prompt |
| PATCH  | `/prompts/{id}/toggleFavorite`  | Toggle favorit |
| POST   | `/prompts/{id}/use`             | Tambah hitungan pemakaian |

## Halaman Frontend

| Path                   | Halaman |
|------------------------|---------|
| `/`                    | Landing page |
| `/login`, `/register`  | Autentikasi |
| `/forgot-password`     | Lupa password |
| `/app`                 | Dashboard |
| `/app/prompts`         | Daftar prompt |
| `/app/create`          | Buat prompt |
| `/app/prompts/:id/edit`| Edit prompt |
| `/app/account`         | Pengaturan akun |

Halaman di bawah `/app` hanya bisa dibuka setelah login.
