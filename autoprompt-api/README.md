# autoprompt-api

Backend PROMPTLAB: REST API Laravel untuk autentikasi user dan pengelolaan koleksi prompt AI. Frontend-nya ada di [`../autoprompt-frontend`](../autoprompt-frontend).

## Tech Stack

- Laravel 12, PHP 8.2+
- Laravel Sanctum (token autentikasi)
- PostgreSQL
- Pest (testing), Laravel Pint (code style)

## Prasyarat

- PHP 8.2+ dengan ekstensi `pdo_pgsql`
- Composer
- PostgreSQL

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=promptlab
DB_USERNAME=postgres
DB_PASSWORD=your_password

# URL frontend, dipakai untuk link reset password di email
FRONTEND_URL=http://localhost:5173
```

Buat database `promptlab`, lalu:

```bash
php artisan migrate
php artisan serve
```

API berjalan di `http://127.0.0.1:8000`. Kalau memakai Laravel Herd, API bisa diakses di `http://autoprompt-api.test`.

> Pencarian prompt memakai operator `ILIKE`, jadi database harus PostgreSQL.

### Email reset password

Secara default `MAIL_MAILER=log`, jadi email reset password tidak benar-benar dikirim. Isinya, termasuk link reset, ditulis ke `storage/logs/laravel.log`. Isi konfigurasi SMTP di `.env` kalau ingin mengirim email sungguhan.

## Struktur Kode

Alur request: **Route, lalu Controller, lalu Service, lalu Model**. Validasi ada di Form Request, format output ada di Resource.

```
app/
├── Http/
│   ├── Controllers/   # AuthController, ProfileController, PromptController
│   ├── Requests/      # Validasi input + pesan error (Bahasa Indonesia)
│   └── Resources/     # PromptResource, UserResource
├── Models/            # User, Prompt
├── Providers/         # URL reset password diarahkan ke FRONTEND_URL
└── Services/          # Business logic: Login, Register, Logout, ForgotPassword, ResetPassword, Prompt
database/migrations/   # users, prompts, personal_access_tokens, password_reset_tokens
routes/api.php         # Semua endpoint API
```

## Autentikasi

Login dan register mengembalikan token Sanctum:

```json
{
  "status": "success",
  "message": "login successful",
  "data": {
    "user": { "id": 1, "name": "...", "email": "..." },
    "token": "1|xxxxxxxx"
  }
}
```

Kirim token di setiap request yang butuh login:

```
Authorization: Bearer <token>
Accept: application/json
```

## Endpoint

Semua endpoint diawali `/api`.

### Public

| Method | Endpoint           | Body |
|--------|--------------------|------|
| POST   | `/register`        | `name`, `email`, `password`, `password_confirmation` |
| POST   | `/login`           | `email`, `password` |
| POST   | `/forgot-password` | `email` |
| POST   | `/reset-password`  | `token`, `email`, `password`, `password_confirmation` |

### Butuh token

| Method | Endpoint                       | Keterangan |
|--------|--------------------------------|------------|
| GET    | `/user`                        | Data user yang login |
| POST   | `/logout`                      | Hapus token aktif |
| PUT    | `/profile`                     | Body: `name`, `email` |
| PUT    | `/profile/password`            | Body: `current_password`, `password`, `password_confirmation` |
| GET    | `/prompts`                     | List prompt milik user, 25 per halaman. Query opsional: `search`, `kategori`, `page` |
| POST   | `/prompts`                     | Buat prompt |
| GET    | `/prompts/{id}`                | Detail prompt |
| PUT    | `/prompts/{id}`                | Update prompt |
| DELETE | `/prompts/{id}`                | Hapus prompt |
| PATCH  | `/prompts/{id}/toggleFavorite` | Toggle favorit |
| POST   | `/prompts/{id}/use`            | Tambah `usage_count` sebanyak 1 |

User hanya bisa melihat dan mengubah prompt miliknya sendiri.

### Body prompt (POST / PUT)

| Field      | Aturan |
|------------|--------|
| `title`    | wajib, string, maks 500 karakter |
| `content`  | wajib, string, maks 5000 karakter |
| `kategori` | wajib, string |
| `tags`     | opsional, array of string |

Contoh:

```json
{
  "title": "Ringkas artikel",
  "content": "Ringkas artikel berikut menjadi 5 poin...",
  "kategori": "AI Writing",
  "tags": ["ringkasan", "artikel"]
}
```

### Data prompt

```json
{
  "id": 1,
  "title": "Ringkas artikel",
  "content": "Ringkas artikel berikut menjadi 5 poin...",
  "kategori": "AI Writing",
  "tags": ["ringkasan", "artikel"],
  "is_favorite": false,
  "usage_count": 0,
  "created_at": "2026-02-11T06:30:09.000000Z"
}
```

`GET /prompts` mengurutkan prompt favorit di atas, lalu dari yang terbaru. Pencarian `search` mencocokkan judul, isi, kategori, dan tags, tanpa membedakan huruf besar/kecil.

## Testing & Code Style

```bash
php artisan test
composer lint
```
