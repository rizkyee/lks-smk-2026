<div align="center">

# LAPAS (Lapor Sarpras)

**Aplikasi web full-stack pelaporan kerusakan sarana dan prasarana sekolah untuk LKS Web Technologies Tahun 2026.**

![Laravel](https://img.shields.io/badge/Laravel-REST%20API-FF2D20?style=flat&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-smk__lapas__lks2026-4479A1?style=flat&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-Frontend-E34F26?style=flat&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Responsive-1572B6?style=flat&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla%20JS-F7DF1E?style=flat&logo=javascript&logoColor=black)
![Chart.js](https://img.shields.io/badge/Chart.js-4.4.7-FF6384?style=flat&logo=chartdotjs&logoColor=white)

</div>

> [!NOTE]
> Front-End (`HTML + CSS + JavaScript + Chart.js`) berkomunikasi dengan Back-End Laravel melalui REST API `/api/*` berformat JSON. Laravel mengelola autentikasi token session (expired **2 jam**), CRUD laporan kerusakan, serta rekap statistik bulanan dan status pada database MySQL (`smk_lapas_lks2026`).

Proyek ini disusun sebagai bahan ajar dan simulasi proyek uji **Lomba Kompetensi Siswa (LKS) Dikmen Tahun 2026 — Bidang Lomba Web Technologies**. Lihat [Deskripsi Teknis & Kisi-kisi Soal](DESKRIPSI_TEKNIS_LKS_2026.md).

---

## Daftar Isi

- [Arsitektur dan Alur Sistem](#arsitektur-dan-alur-sistem)
- [Struktur Proyek](#struktur-proyek)
- [Menjalankan Proyek](#menjalankan-proyek)
- [Daftar Endpoint API](#daftar-endpoint-api)
- [Pengujian](#pengujian)
- [Dokumentasi & Panduan Belajar](#dokumentasi--panduan-belajar)

---

## Arsitektur dan Alur Sistem

```mermaid
flowchart LR
    A["Front-End<br/>HTML + CSS + JS + Chart.js<br/>(Port 5500)"] -->|"REST API JSON<br/>/api/*"| B["Back-End<br/>Laravel REST API<br/>(Port 8000)"]
    B -->|"Query & Token Session<br/>(Expired 2 Jam)"| C[("MySQL / MariaDB<br/>smk_lapas_lks2026")]
```

---

## Struktur Proyek

```text
sarpras-lks-2026/
├── backend/                        # Back-End Laravel (REST API)
│   ├── app/Http/
│   │   ├── Controllers/Api/        # AuthController, CategoryController, ReportController
│   │   └── Middleware/             # CheckApiToken (validasi token & expired 2 jam)
│   ├── config/cors.php             # Konfigurasi CORS untuk akses Front-End
│   ├── database/
│   │   ├── lapas_db.sql            # Skrip SQL siap import untuk MySQL/phpMyAdmin
│   │   ├── migrations/             # Skema tabel users, categories, reports
│   │   └── seeders/                # Data awal (akun demo, kategori, contoh laporan)
│   ├── routes/api.php              # 11 endpoint REST API
│   └── tests/Feature/LapasApiTest.php
├── frontend/                       # Front-End HTML + CSS + JS + Chart.js
│   ├── index.html                  # Halaman Login
│   ├── dashboard.html              # Halaman Dashboard (Bar & Pie Chart)
│   ├── laporan.html                # Halaman Laporan Kerusakan (Filter, Search, Pagination, Modal CRUD)
│   └── assets/
│       ├── css/style.css
│       └── js/                     # chart.umd.min.js, config.js, auth.js, dashboard.js, laporan.js
├── panduan/                        # 11 modul panduan belajar terpisah (00–10)
├── DESKRIPSI_TEKNIS_LKS_2026.md    # Dokumen lengkap Juknis & Kisi-kisi LKS 2026
└── README.md
```

---

## Menjalankan Proyek

### 1. Prasyarat
- **PHP** 8.3+ & **Composer**
- **MySQL / MariaDB** (XAMPP, Laragon, atau Homebrew MySQL)
- **Web Browser** (Google Chrome terbaru)

### 2. Setup Database MySQL (Pilih Salah Satu Jalur)

- **Opsi A — Via Laravel Migration (Disarankan):**
  1. Nyalakan MySQL dan buat database kosong bernama `smk_lapas_lks2026`.
  2. Pastikan pengaturan di `backend/.env` sudah sesuai:
     ```env
     APP_TIMEZONE=Asia/Jakarta
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=smk_lapas_lks2026
     DB_USERNAME=root
     DB_PASSWORD=
     ```
  3. Jalankan migrasi dan seeder pada langkah Back-End di bawah.

- **Opsi B — Via Import SQL Langsung:**
  1. Import file [backend/database/lapas_db.sql](backend/database/lapas_db.sql) ke phpMyAdmin/MySQL.
  2. File tersebut otomatis membuat database `smk_lapas_lks2026`, tabel, akun demo, kategori, dan contoh laporan (**tidak perlu** menjalankan `php artisan migrate --seed` lagi).

### 3. Menjalankan Back-End (Laravel)

Buka terminal pertama:

```bash
cd backend

# Jalankan perintah migrate --seed HANYA jika memakai Opsi A:
php artisan migrate --seed

# Jalankan server API Laravel
php artisan serve
```

Server API berjalan di `http://127.0.0.1:8000`.

### 4. Menjalankan Front-End (HTML + CSS + JS)

1. Pastikan `API_BASE_URL` di [frontend/assets/js/config.js](frontend/assets/js/config.js) mengarah ke `http://127.0.0.1:8000/api`.
2. Buka terminal kedua dan jalankan web server lokal dari root proyek (atau dari dalam folder `frontend/` tanpa `-t frontend`):

```bash
php -S 127.0.0.1:5500 -t frontend
```

3. Buka browser dan akses: **`http://127.0.0.1:5500/index.html`**

### 5. Kredensial Akun Demo
- **Email:** `admin@laporsarpras.sch.id`
- **Password:** `password123`

---

## Daftar Endpoint API

| Method | Endpoint | Keterangan | Auth Token |
| --- | --- | --- | --- |
| `POST` | `/api/login` | Login & generate token (expired 2 jam) | Tidak |
| `POST` | `/api/ceklogin` | Cek validitas token session | Ya (di controller) |
| `POST` | `/api/logout` | Hapus token session | Ya (di controller) |
| `GET` | `/api/getkategori` | Ambil daftar kategori kerusakan | Tidak |
| `POST` | `/api/getrepots` | List laporan dengan filter rentang tanggal | Ya (middleware) |
| `POST` | `/api/getrepot` | Detail 1 laporan berdasarkan `id` | Ya (middleware) |
| `POST` | `/api/addreport` | Tambah laporan baru (`status` = `MENUNGGU`) | Ya (middleware) |
| `PUT` | `/api/updatereport` | Update laporan, status, & `resolution_note` | Ya (middleware) |
| `DELETE` | `/api/deletereport` | Hapus laporan berdasarkan `report_id` | Ya (middleware) |
| `GET` | `/api/getbymonth` | Rekap jumlah laporan per bulan (Bar Chart) | Tidak |
| `GET` | `/api/getbystatus` | Rekap jumlah laporan per status (Pie Chart) | Tidak |

---

## Pengujian

- **Pengujian Otomatis (PHPUnit):**
  ```bash
  cd backend
  php artisan test tests/Feature/LapasApiTest.php
  ```
- **Pengujian Manual via Postman:** Ikuti panduan lengkap langkah demi langkah pada [08-PANDUAN-TEST-API-POSTMAN.md](panduan/08-PANDUAN-TEST-API-POSTMAN.md).

---

## Dokumentasi & Panduan Belajar

- **Juknis & Kisi-kisi Resmi:** [DESKRIPSI_TEKNIS_LKS_2026.md](DESKRIPSI_TEKNIS_LKS_2026.md)
- **Indeks Panduan Siswa (00–10):** [panduan/00-INDEX-PANDUAN.md](panduan/00-INDEX-PANDUAN.md)
  - Struktur Back-End: [panduan/09-STRUKTUR-BACKEND.md](panduan/09-STRUKTUR-BACKEND.md)
  - Struktur Front-End: [panduan/10-STRUKTUR-FRONTEND.md](panduan/10-STRUKTUR-FRONTEND.md)
  - Uji API Postman: [panduan/08-PANDUAN-TEST-API-POSTMAN.md](panduan/08-PANDUAN-TEST-API-POSTMAN.md)
  - Checklist & Rubrik Nilai: [panduan/07-CHECKLIST-PENGUMPULAN-DAN-PENILAIAN.md](panduan/07-CHECKLIST-PENGUMPULAN-DAN-PENILAIAN.md)
