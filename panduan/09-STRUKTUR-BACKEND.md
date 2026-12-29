# 09 — Penjelasan Struktur Folder & File Back-End (Laravel)

Dokumen ini menjelaskan fungsi setiap folder dan file utama pada proyek `backend/` agar siswa memahami alur kerja REST API Laravel secara menyeluruh.

---

## 1. Peta Struktur Folder `backend/`

```text
backend/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   └── Api/
│       │       ├── AuthController.php      # Login, Cek Login, Logout
│       │       ├── CategoryController.php  # List Kategori
│       │       └── ReportController.php    # CRUD Laporan & Rekap Grafik
│       └── Middleware/
│           └── CheckApiToken.php           # Validasi token & expired 2 jam
├── bootstrap/
│   └── app.php                             # Pendaftaran alias middleware & exception JSON
├── config/
│   └── cors.php                            # Izin akses CORS dari Front-End
├── database/
│   ├── lapas_db.sql                        # File SQL siap import (MySQL/phpMyAdmin)
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000003_create_categories_table.php
│   │   └── 0001_01_01_000004_create_reports_table.php
│   └── seeders/
│       └── DatabaseSeeder.php              # Data awal (akun demo, kategori, laporan)
├── routes/
│   └── api.php                             # Daftar seluruh 11 endpoint REST API
├── tests/
│   └── Feature/
│       └── LapasApiTest.php                # Pengujian otomatis 11 endpoint API
└── .env                                    # Konfigurasi nama DB MySQL & timezone
```

---

## 2. Penjelasan Fungsi Masing-Masing Bagian

### A. Routing (`routes/api.php`)
- Pintu masuk utama semua request dari Front-End atau Postman dengan awalan `/api/...`.
- **Route Tanpa Token:** `/login`, `/getkategori`, `/getbymonth`, `/getbystatus`.
- **Route Validasi Token di Controller:** `/ceklogin`, `/logout` (di luar middleware `api.token`, tetapi tetap memeriksa `token` di `AuthController`).
- **Route Terproteksi Middleware (`api.token`):** `/getrepots`, `/getrepot`, `/addreport`, `/updatereport`, `/deletereport`.

### B. Middleware (`app/Http/Middleware/CheckApiToken.php`)
- Berjalan **sebelum** masuk ke `ReportController` pada route yang terproteksi.
- Mengecek apakah `token` ada di request, ditemukan di tabel `users`, dan `expired_time` belum lewat dari waktu sekarang (`Carbon::now()`).
- Jika tidak valid atau kedaluwarsa, langsung menghentikan request dan mengirim JSON `401` (`"Token Invalid atau Expired"`).
- Jika valid, data user disimpan di `$request->attributes->set('auth_user', $user)` agar bisa dipakai di controller.

### C. Controllers (`app/Http/Controllers/Api/`)
1. **`AuthController.php`**
   - `login()`: Verifikasi `email` & `password`, membuat token acak, menyimpan `token` & `expired_time` (+2 jam) ke tabel `users`.
   - `cekLogin()`: Memastikan token masih berlaku saat Front-End berpindah/membuka halaman.
   - `logout()`: Menghapus `token` dan `expired_time` (`null`) di tabel `users`.
2. **`CategoryController.php`**
   - `index()`: Mengambil seluruh data kategori dari tabel `categories`.
3. **`ReportController.php`**
   - `getReports()`: Mengambil list laporan dengan `JOIN` tabel `users` & `categories`, difilter berdasarkan `start_date` dan `end_date`.
   - `getReportDetail()`: Mengambil 1 data laporan berdasarkan `id`.
   - `store()`: Menambah laporan baru (`report_date` otomatis tanggal hari ini, `resolution_note` otomatis `null`, `status` = `MENUNGGU`).
   - `update()`: Mengubah data laporan beserta `status` (`MENUNGGU`/`DIPROSES`/`SELESAI`) dan `resolution_note`.
   - `destroy()`: Menghapus data laporan berdasarkan `report_id`.
   - `getByMonth()` & `getByStatus()`: Mengolah data agregasi untuk Grafik Bar & Pie.

### D. Konfigurasi Inti
- **`bootstrap/app.php`**: Mendaftarkan alias middleware `api.token` dan memastikan error pada `api/*` selalu dikembalikan dalam format JSON.
- **`config/cors.php`**: Mengizinkan Front-End (yang berjalan di port berbeda, misal `5500`) melakukan request `GET`, `POST`, `PUT`, `DELETE` ke Laravel (`8000`).
- **`.env`**: Menyimpan pengaturan `DB_CONNECTION=mysql`, `DB_DATABASE=smk_lapas_lks2026`, `DB_USERNAME=root`, dan `APP_TIMEZONE=Asia/Jakarta`.

### E. Database & Testing
- **`database/migrations/`**: Mendefinisikan skema 3 tabel (`users`, `categories`, `reports`) sesuai persis dengan aturan soal.
- **`database/seeders/DatabaseSeeder.php`**: Mengisi akun demo (`admin@laporsarpras.sch.id` / `password123`), 5 kategori, dan contoh laporan.
- **`database/lapas_db.sql`**: Alternatif import langsung lewat phpMyAdmin/MySQL.
- **`tests/Feature/LapasApiTest.php`**: Skenario tes otomatis untuk memastikan seluruh endpoint berjalan bebas error.
