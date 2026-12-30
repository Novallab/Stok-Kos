# WEEK 12 — SPRINT 10: FILE STORAGE & FILE UPLOAD (STOKKOS.ID)

Lanjutan proyek **StokKos.id** pada **Pertemuan 12: File Storage & File Upload | Laravel**.

## Cara Menjalankan

### 1. Demo Cepat di Browser (Tanpa Server)
Buka file `index.html` langsung di Google Chrome. Tersedia:
- Form upload gambar (`multipart/form-data`) + sampel foto cepat
- Validasi file (`required|image|max:2048`) beserta skenario uji
- Tampilan pemisahan **Database (string path)** vs **Storage (file fisik)**
- Simulasi `php artisan storage:link` ON/OFF
- Galeri inventaris lengkap dengan CRUD (Create, Read, Update, Delete)

### 2. Menjalankan di Laravel
Salin isi folder `stokkos-laravel/` ke project Laravel Anda, lalu jalankan:
```bash
php artisan migrate
php artisan storage:link
php artisan serve
```
- Buka di browser: `http://127.0.0.1:8000/barangs`
- Catatan: perintah `php artisan storage:link` wajib dijalankan agar `public/storage` terhubung ke `storage/app/public`.

## Ringkasan 4 Task Sprint 10

| Task | Deskripsi | Berkas Utama |
|---|---|---|
| **Task 01** | Tambah kolom `image` (nullable) & `$fillable` | `database/migrations/2026_12_08_000003_add_image_to_barangs_table.php`, `app/Models/Barang.php` |
| **Task 02** | Form `multipart/form-data` & `store('barangs', 'public')` | `resources/views/barangs/_form.blade.php`, `app/Http/Controllers/BarangController.php` |
| **Task 03** | Validasi `'image' => 'required|image|max:2048'` | `app/Models/Barang.php`, `BarangController.php`, `Api/BarangController.php` |
| **Task 04** | Tampilkan gambar dengan `asset('storage/' . $b->image)` | `resources/views/barangs/index.blade.php` |
