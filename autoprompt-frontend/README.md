# autoprompt-frontend

Frontend PROMPTLAB: SPA Vue 3 untuk menyimpan dan mengelola koleksi prompt AI. Aplikasi ini mengambil data dari backend Laravel di [`../autoprompt-api`](../autoprompt-api).

## Tech Stack

- Vue 3 + TypeScript
- Vite
- Pinia (state management)
- Vue Router
- Tailwind CSS 4
- Axios
- SweetAlert2 (dialog dan notifikasi)
- Heroicons

## Prasyarat

- Node.js 20.19+ atau 22.12+
- Backend `autoprompt-api` sudah berjalan

## Menjalankan Project

```sh
npm install
npm run dev
```

Build untuk production (dengan type-check):

```sh
npm run build
npm run preview
```

## Konfigurasi API

URL backend ditulis di [`src/services/api.ts`](src/services/api.ts):

```ts
baseURL: 'http://autoprompt-api.test/api',
```

Nilai default di atas untuk domain Laravel Herd/Valet. Kalau backend dijalankan dengan `php artisan serve`, ganti menjadi `http://127.0.0.1:8000/api`.

## Autentikasi

- Setelah login atau register, token Sanctum disimpan di `localStorage` dengan key `token`.
- Interceptor Axios menambahkan header `Authorization: Bearer <token>` ke setiap request.
- Route di bawah `/app` memakai `meta.requireAuth`. User yang belum login diarahkan ke `/login`.

## Struktur Folder

```
src/
├── assets/            # Logo, ikon AI, CSS global
├── components/
│   ├── landing/       # Section landing page (Hero, Features, HowItWorks, dll.)
│   ├── layout/        # AppLayout, AppSidebar, AuthLayout, navbar & footer
│   ├── prompt/        # PromptCard, PromptDetailModal
│   ├── search/        # SearchOverlay
│   └── ui/dropdown/   # AIDropdown, CategoryDropdown
├── constants/         # Daftar kategori prompt
├── router/            # Definisi route + auth guard
├── services/api.ts    # Instance Axios
├── stores/            # Pinia: auth, prompt
├── types/             # Tipe TypeScript (Prompt)
└── views/
    ├── public/        # Landing page
    ├── auth/          # Login, Register, Forgot Password
    └── dashboard/     # Home, daftar prompt, buat/edit prompt, akun
```

## Halaman

| Path                    | Halaman              | Login |
|-------------------------|----------------------|-------|
| `/`                     | Landing page         | Tidak |
| `/login`                | Login                | Tidak |
| `/register`             | Register             | Tidak |
| `/forgot-password`      | Lupa password        | Tidak |
| `/app`                  | Dashboard            | Ya    |
| `/app/prompts`          | Daftar prompt        | Ya    |
| `/app/create`           | Buat prompt          | Ya    |
| `/app/prompts/:id/edit` | Edit prompt          | Ya    |
| `/app/account`          | Pengaturan akun      | Ya    |

## Rekomendasi IDE

[VS Code](https://code.visualstudio.com/) + ekstensi [Vue (Official)](https://marketplace.visualstudio.com/items?itemName=Vue.volar).
