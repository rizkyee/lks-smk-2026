# Panduan Teknis Belajar & Implementasi — LAPAS (Lapor Sarpras)

Panduan ini disusun khusus untuk persiapan **LKS Web Technologies 2026** sesuai spesifikasi pada [DESKRIPSI_TEKNIS_LKS_2026.md](../DESKRIPSI_TEKNIS_LKS_2026.md) dengan pilihan teknologi berikut:

- **Back-End:** Laravel 12 (REST API)
- **Database:** MySQL / MariaDB
- **Front-End:** HTML + CSS + JavaScript (Vanilla JS)
- **Grafik:** Chart.js
- **Tabel Data:** HTML Table + JavaScript (Filter Rentang Tanggal, Pencarian, Pagination, Modal Tambah/Edit, Konfirmasi Hapus)

---

## Daftar File Panduan

| No | File Panduan | Materi yang Dibahas |
| --- | --- | --- |
| 1 | [01-SETUP-DATABASE-MYSQL.md](./01-SETUP-DATABASE-MYSQL.md) | Import SQL, struktur 3 tabel wajib (tanpa ubah skema), data uji, dan konfigurasi `.env` Laravel 12 |
| 2 | [02-BACKEND-LARAVEL-12-SETUP-DAN-AUTH.md](./02-BACKEND-LARAVEL-12-SETUP-DAN-AUTH.md) | Setup API Laravel 12, konfigurasi CORS, middleware token 2 jam, endpoint Login, Cek Login, Logout |
| 3 | [03-BACKEND-LARAVEL-12-CRUD-DAN-GRAFIK.md](./03-BACKEND-LARAVEL-12-CRUD-DAN-GRAFIK.md) | Endpoint Kategori, CRUD Laporan (Filter Tanggal & Detail), Rekap Per Bulan & Per Status, Uji Postman |
| 4 | [04-FRONTEND-HTML-CSS-JS-AUTH.md](./04-FRONTEND-HTML-CSS-JS-AUTH.md) | Struktur folder Front-End, Halaman Login, `fetch` API, proteksi route (`401` redirect), dan Logout |
| 5 | [05-FRONTEND-DASHBOARD-CHARTJS.md](./05-FRONTEND-DASHBOARD-CHARTJS.md) | Layout Dashboard responsif, Grafik Bar & Grafik Pie menggunakan Chart.js, dan error handling |
| 6 | [06-FRONTEND-LAPORAN-CRUD-MODAL.md](./06-FRONTEND-LAPORAN-CRUD-MODAL.md) | Tabel laporan, filter rentang tanggal, pencarian & pagination, Modal Tambah/Edit, dan konfirmasi Hapus |
| 7 | [07-CHECKLIST-PENGUMPULAN-DAN-PENILAIAN.md](./07-CHECKLIST-PENGUMPULAN-DAN-PENILAIAN.md) | Uji end-to-end, format folder `namapeserta_LAPORSARPRAS`, template `readme.md`, & rubrik nilai |
| 8 | [08-PANDUAN-TEST-API-POSTMAN.md](./08-PANDUAN-TEST-API-POSTMAN.md) | Panduan langkah demi langkah uji 11 endpoint REST API di Postman beserta contoh JSON |
| 9 | [09-STRUKTUR-BACKEND.md](./09-STRUKTUR-BACKEND.md) | Penjelasan lengkap struktur folder dan fungsi setiap file pada proyek `backend/` (Laravel) |
| 10 | [10-STRUKTUR-FRONTEND.md](./10-STRUKTUR-FRONTEND.md) | Penjelasan lengkap struktur folder dan fungsi setiap file pada proyek `frontend/` (HTML/CSS/JS) |
| 11 | [11-IMPORT-SQL-DATABASE-NAMA-BERBEDA.md](./11-IMPORT-SQL-DATABASE-NAMA-BERBEDA.md) | Cara export `.sql` dan import ke nama database berbeda pada project Laravel baru |

---

## Struktur Folder Proyek yang Disarankan

```text
namapeserta_LAPORSARPRAS/
├── backend/                  # Project Laravel 12 (REST API)
│   ├── app/
│   ├── routes/
│   │   └── api.php
│   ├── .env
│   └── ...
├── frontend/                 # Project HTML + CSS + JS + Chart.js
│   ├── index.html            # Halaman Login
│   ├── dashboard.html        # Halaman Dashboard (Grafik Bar & Pie)
│   ├── laporan.html          # Halaman Laporan Kerusakan (CRUD Modal)
│   └── assets/
│       ├── css/
│       │   └── style.css
│       └── js/
│           ├── config.js     # Base URL API & helper fetch/token
│           ├── auth.js       # Login, ceklogin, logout, proteksi route
│           ├── dashboard.js  # Render Chart.js Bar & Pie
│           └── laporan.js    # CRUD, filter tanggal, search, pagination, modal
└── readme.md                 # Panduan instalasi & kredensial akun demo
```

---

## Target Manajemen Waktu Latihan (240 Menit)

| Waktu | Durasi | Target Pengerjaan | Panduan Terkait |
| --- | --- | --- | --- |
| 00:00 – 00:20 | 20' | Setup Laravel 12, Import DB MySQL, `.env`, CORS, struktur folder Frontend | File `01` & `02` |
| 00:20 – 01:55 | 95' | Seluruh 11 Endpoint REST API + pengujian di Postman/Thunder Client | File `02` & `03` |
| 01:55 – 03:30 | 95' | Front-End: Login, Proteksi Route, Dashboard Chart.js, CRUD Modal & Tabel | File `04`, `05`, & `06` |
| 03:30 – 03:50 | 20' | Uji integrasi end-to-end, validasi form, responsif mobile, cek console error | File `07` |
| 03:50 – 04:00 | 10' | Finalisasi folder `namapeserta_LAPORSARPRAS` & `readme.md` | File `07` |
