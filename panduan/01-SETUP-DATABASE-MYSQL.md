# 01 — Setup Database MySQL & Konfigurasi Laravel 12

**Bobot Penilaian Terkait:** Setup & Struktur Database (**10%**)

---

## 1. Aturan Wajib Database

- Database menggunakan **MySQL / MariaDB**.
- Struktur tabel yang disediakan panitia **TIDAK BOLEH diubah** (nama tabel maupun nama kolom harus tetap sama).
- Peserta **diperbolehkan memodifikasi isi data** (*seeding* / data uji) untuk keperluan pengujian CRUD dan grafik.

---

## 2. Struktur 3 Tabel Utama

| Tabel | Daftar Kolom |
| --- | --- |
| `users` | `id`, `name`, `email`, `password`, `role`, `token`, `expired_time`, `created_at`, `updated_at` |
| `categories` | `id`, `name`, `description`, `created_at`, `updated_at` |
| `reports` | `id`, `user_id`, `category_id`, `title`, `location`, `reporter_name`, `description`, `priority`, `status`, `report_date`, `resolution_note`, `created_at`, `updated_at` |

### Catatan Nilai Kolom Penting
- `reports.priority`: `LOW`, `MEDIUM`, `HIGH`
- `reports.status`: `MENUNGGU`, `DIPROSES`, `SELESAI`
- `reports.report_date`: Saat tambah data baru (`/api/addreport`), otomatis diisi tanggal saat ini.
- `reports.resolution_note`: Saat tambah data baru (`/api/addreport`), otomatis `NULL`.
- `users.token` & `users.expired_time`: Digunakan untuk menyimpan token login dan batas waktu expired **2 jam** setelah token dibuat.

---

## 3. Langkah Import Database (Saat Lomba / Latihan)

1. Jalankan **MySQL / MariaDB** (melalui XAMPP / Laragon).
2. Buka **phpMyAdmin** / **MySQL Workbench** / **DBeaver**.
3. Buat database baru, misalnya `smk_lapas_lks2026`.
4. Import berkas `.sql` yang disediakan panitia ke dalam `smk_lapas_lks2026` (atau gunakan `backend/database/lapas_db.sql` untuk latihan).
5. Pastikan ketiga tabel (`users`, `categories`, `reports`) sudah masuk beserta akun demo.

### Contoh SQL Referensi untuk Latihan Mandiri
*(Gunakan ini hanya untuk latihan di sekolah sebelum mendapat file `.sql` resmi dari panitia)*:

```sql
CREATE DATABASE IF NOT EXISTS smk_lapas_lks2026;
USE smk_lapas_lks2026;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'ADMIN',
  token VARCHAR(255) NULL,
  expired_time DATETIME NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE reports (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  category_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  location VARCHAR(150) NOT NULL,
  reporter_name VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  priority ENUM('LOW', 'MEDIUM', 'HIGH') NOT NULL,
  status ENUM('MENUNGGU', 'DIPROSES', 'SELESAI') NOT NULL DEFAULT 'MENUNGGU',
  report_date DATE NOT NULL,
  resolution_note TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);
```

---

## 4. Konfigurasi `.env` di Laravel 12

Buka file `backend/.env` dan sesuaikan koneksi MySQL:

```env
APP_NAME="LAPAS - Lapor Sarpras"
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smk_lapas_lks2026
DB_USERNAME=root
DB_PASSWORD=
```

> **Tips Penting:** Pastikan `APP_TIMEZONE=Asia/Jakarta` (atau timezone lokal) diset agar pengecekan `expired_time` (2 jam) dan `report_date` (tanggal hari ini) akurat.
