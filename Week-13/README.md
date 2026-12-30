# WEEK 13 — SPRINT 11: CORS & API INTEGRATION (STOKKOS.ID)

Integrasi full-stack antara frontend (`fetch()`, `FormData`, JWT `Bearer <token>`) dan REST API Laravel (`config/cors.php`, `JwtMiddleware`, `BarangController` dengan upload gambar).

## Cara Menjalankan

### 1. Demo Langsung di Google Chrome (Tanpa Server)
Buka `index.html` langsung di Chrome:
- **Task 01 (CORS):** Uji Same-Origin vs Cross-Origin (`:3000` -> `:8000`) dan toggle izin `config/cors.php` (Allow vs CORS Error).
- **Task 02 (Consume API):** Klik `GET /api/barangs` setelah login untuk melihat daftar barang dinamis (bukan hard-code).
- **Task 03 (CRUD + FormData + JWT):** Uji `Login`, `POST FormData` (termasuk upload foto), `PUT`, `DELETE`, dan periksa `Live Fetch() & Network Inspector`.

### 2. Menjalankan Full-Stack Nyata (Frontend `:3000` + Laravel `:8000`)
**Terminal 1 — Backend Laravel (`http://localhost:8000`):**
Salin isi `stokkos-laravel/` ke proyek Laravel Anda, lalu jalankan:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=8000
```

**Terminal 2 — Frontend Terpisah (`http://localhost:3000`):**
```bash
cd "C:\Users\ASUS VIVOBOOK\Downloads\Web\Week 13\frontend"
php -S localhost:3000
```
Buka `http://localhost:3000` di Chrome (atau aktifkan **Mode: Live Laravel (:8000)** pada `Week 13/index.html`). Akun login: `user@example.com` / `password`.

## Ringkasan 3 Task Sprint 11

| Task | Deskripsi | Berkas Utama |
|---|---|---|
| **Task 01** | Konfigurasi CORS (`allowed_origins`) | `stokkos-laravel/config/cors.php`, `stokkos-laravel/bootstrap/app.php` |
| **Task 02** | Konsumsi `GET /api/barangs` via `fetch()` | `frontend/app.js`, `index.html` |
| **Task 03** | Koneksi full CRUD + JWT + `FormData` upload | `frontend/index.html`, `frontend/app.js`, `stokkos-laravel/routes/api.php` |
