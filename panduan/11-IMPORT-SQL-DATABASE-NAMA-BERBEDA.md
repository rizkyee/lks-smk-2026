# 11 — Panduan Menggunakan Database Export (`.sql`) dengan Nama Database Berbeda

Panduan ini menjelaskan langkah-langkah jika **guru/panitia mengekspor database ke file `.sql`**, lalu **siswa membuat project Laravel baru** dan meng-import file `.sql` tersebut menggunakan **nama database yang berbeda** (misalnya `db_siswa_andi`).

---

## 1. Langkah di Sisi Guru / Panitia (Saat Export `.sql`)

Jika mengekspor dari **phpMyAdmin**:
1. Pilih database sumber (misal `smk_lapas_lks2026`).
2. Klik tab **Export** → pilih **Custom**.
3. Pastikan opsi **"Add CREATE DATABASE / USE statement"** **TIDAK dicentang** agar file `.sql` hanya berisi struktur tabel dan datanya (`CREATE TABLE` + `INSERT INTO`), sehingga siswa bebas meng-import ke nama database apa pun.
4. Klik **Go / Export** untuk mengunduh file `.sql` (misal `lapas_export.sql`).

---

## 2. Langkah di Sisi Siswa (Import ke Nama Database Berbeda)

### A. Cek Isi Awal File `.sql`
Buka file `lapas_export.sql` dengan Text Editor / VSCode. Jika di bagian paling atas terdapat baris seperti ini:
```sql
CREATE DATABASE IF NOT EXISTS smk_lapas_lks2026;
USE smk_lapas_lks2026;
```
**Hapus atau beri komentar (`--`) pada kedua baris tersebut**, agar tidak memaksa masuk ke nama database lama.

### B. Buat Database Baru & Import
- **Via phpMyAdmin:**
  1. Klik **New** → buat database baru dengan nama yang diinginkan, misalnya `db_siswa_andi`.
  2. Klik database `db_siswa_andi` tersebut di panel kiri.
  3. Buka tab **Import** → pilih file `lapas_export.sql` → klik **Import / Go**.
  4. Pastikan muncul 3 tabel: `users`, `categories`, dan `reports` beserta datanya.

- **Via Terminal MySQL:**
  ```bash
  mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_siswa_andi;"
  mysql -u root db_siswa_andi < lapas_export.sql
  ```

---

## 3. Menghubungkan ke Project Laravel Baru Milik Siswa

1. Buat project Laravel baru dan aktifkan API + CORS:
   ```bash
   composer create-project laravel/laravel backend
   cd backend
   php artisan install:api
   php artisan config:publish cors
   ```
2. **PENTING: JANGAN jalankan `php artisan migrate`!**  
   Karena tabel `users`, `categories`, dan `reports` sudah ada dari hasil import `.sql` (dan aturan lomba melarang mengubah struktur tabel). Jika Anda menjalankan `migrate`, akan muncul error *"Base table or view already exists"*.
3. Ubah file `backend/.env` agar terhubung ke nama database baru Anda (`db_siswa_andi`):
   ```env
   APP_TIMEZONE=Asia/Jakarta

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_siswa_andi
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Pastikan di `backend/config/app.php` baris `timezone` membaca `.env`:
   ```php
   'timezone' => env('APP_TIMEZONE', 'UTC'),
   ```
5. Buat Middleware (`CheckApiToken`), Controller (`AuthController`, `CategoryController`, `ReportController`), dan daftarkan di `routes/api.php` (lihat Panduan `02` dan `03`).
6. Jalankan server Laravel dan uji koneksi database lewat Postman (`GET http://127.0.0.1:8000/api/getkategori` atau `POST /api/login`):
   ```bash
   php artisan serve
   ```

---

## 4. Ringkasan Masalah Umum & Solusinya

| Masalah | Penyebab | Solusi |
| --- | --- | --- |
| Import masuk ke database lama | File `.sql` masih berisi `USE nama_db_lama;` | Hapus baris `CREATE DATABASE` dan `USE` di atas file `.sql` sebelum import |
| Error `Table 'users' already exists` | Siswa menjalankan `php artisan migrate` padahal sudah import `.sql` | Tidak perlu `php artisan migrate` jika memakai `.sql` dari panitia |
| Error `Unknown database 'db_siswa_andi'` | Nama di `.env` tidak sama dengan nama database di MySQL | Samakan `DB_DATABASE` di `.env` dengan nama database yang dibuat di phpMyAdmin |
| `Login Gagal` padahal password benar | Password di `.sql` belum di-hash Bcrypt atau tidak cocok | Pastikan password di tabel `users` sesuai kredensial demo atau hash Bcrypt yang valid |
