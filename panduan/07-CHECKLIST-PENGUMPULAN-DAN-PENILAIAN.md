# 07 — Checklist Pengujian End-to-End, Pengumpulan, & Rubrik Penilaian

---

## 1. Checklist Pengujian Akhir (20 Menit Sebelum Selesai)

Jalankan pengujian langsung di Google Chrome dan periksa DevTools (tab **Console** dan **Network**):

- [ ] **Database:** Struktur tabel `users`, `categories`, `reports` tidak berubah sama sekali.
- [ ] **Login Validasi:** Klik login saat email/password kosong → muncul pesan validasi.
- [ ] **Login Salah:** Masukkan akun salah → muncul pesan dari API (`status: "00"`).
- [ ] **Login Berhasil:** Masuk ke `dashboard.html` dan token tersimpan.
- [ ] **Proteksi URL:** Buka langsung `dashboard.html` atau `laporan.html` tanpa login (atau setelah menghapus token) → otomatis redirect ke `index.html`.
- [ ] **Token Expired (2 Jam):** Uji ubah `expired_time` di database ke waktu lampau → saat akses API, respons `401` dan UI otomatis mengarahkan ke halaman Login.
- [ ] **Dashboard Grafik:** Bar Chart (`/api/getbymonth`) dan Pie Chart (`/api/getbystatus`) tampil akurat sesuai isi database, dan berubah *real-time* setelah tambah/ubah/hapus laporan.
- [ ] **Filter Rentang Tanggal:** Mengubah `start_date` & `end_date` memfilter data dari `/api/getrepots`.
- [ ] **Search & Pagination:** Pencarian di tabel dan perpindahan halaman berjalan mulus.
- [ ] **Modal Tambah:** Form tambah tampil dalam bentuk Modal, `report_date` otomatis hari ini, `resolution_note` `NULL`, `status` `MENUNGGU`.
- [ ] **Modal Edit:** Form edit tampil dalam bentuk Modal, status bisa diubah ke `DIPROSES` / `SELESAI` beserta `resolution_note`.
- [ ] **Hapus Konfirmasi:** Muncul dialog konfirmasi sebelum data benar-benar terhapus.
- [ ] **Logout:** Klik Logout → token di database terhapus, lalu redirect ke `index.html`.
- [ ] **Responsivitas & Console:** Tampilan rapi di desktop maupun mobile (DevTools responsive mode) dan **nol error** di Console.

---

## 2. Instruksi & Struktur Pengumpulan (10 Menit Terakhir)

Sesuai Lampiran 1 Bagian 7:
1. Buat folder utama dengan format penamaan:
   ```text
   namapeserta_LAPORSARPRAS
   ```
2. Di dalam folder tersebut **wajib** terdapat:
   - Folder project lengkap (**Frontend** & **Backend** Laravel 12).
   - File `readme.md` (huruf kecil sesuai format pengumpulan Juknis) yang berisi tata cara instalasi/pemakaian beserta **kredensial akses** (email & password akun demo).

### Template `readme.md` Siap Pakai

```markdown
# LAPAS (Lapor Sarpras) — Aplikasi Pelaporan Kerusakan Sarana Prasarana

## Teknologi yang Digunakan
- **Back-End:** Laravel 12 (REST API)
- **Database:** MySQL / MariaDB (`smk_lapas_lks2026`)
- **Front-End:** HTML, CSS, JavaScript, Chart.js

## Cara Instalasi & Menjalankan
1. Buat database kosong `smk_lapas_lks2026` di MySQL, lalu jalankan `php artisan migrate --seed` (atau langsung import file `.sql` ke phpMyAdmin tanpa `migrate`).
2. Masuk ke folder `backend/`:
   - Salin `.env.example` menjadi `.env` (jika belum ada) dan atur `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=smk_lapas_lks2026`, `DB_USERNAME=root`, `DB_PASSWORD=`.
   - Jalankan `php artisan serve` (berjalan di `http://127.0.0.1:8000`).
3. Masuk ke folder `frontend/`:
   - Pastikan `API_BASE_URL` di `assets/js/config.js` mengarah ke `http://127.0.0.1:8000/api`.
   - Buka `index.html` menggunakan web server lokal (misal Live Server / Laragon / XAMPP).

## Kredensial Akun Demo
- **Email:** admin@laporsarpras.sch.id
- **Password:** (isi sesuai kredensial dari panitia)
```

---

## 3. Pemetaan Rubrik Penilaian (Total 100 Poin)

| No | Kriteria Penilaian | Bobot | Fokus Verifikasi |
| --- | --- | --- | --- |
| 1 | Setup & Struktur Database | 10 | Import SQL sesuai struktur asli tanpa mengubah skema tabel |
| 2 | Autentikasi | 15 | Login, proteksi URL, token expired 2 jam, logout, error handling `401` |
| 3 | Create, Read, Update dan Delete | 30 | Filter periode, detail, tambah & edit (Modal), hapus (konfirmasi), pagination, error handling |
| 4 | Grafik / Infografis | 30 | Grafik Bar (per bulan) & Grafik Pie (per status) *real-time* + error handling |
| 5 | UI/UX & Clean Code | 15 | Mobile responsif, bebas bug/error, tata letak rapi, kode modular |
| | **TOTAL** | **100** | *(Measurement 85 + Judgement 15)* |
