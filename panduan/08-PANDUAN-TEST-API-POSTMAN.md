# 08 — Panduan Cara Test REST API Menggunakan Postman

Panduan ini membantu siswa menguji seluruh **11 endpoint REST API LAPAS** di Postman (atau Thunder Client / Insomnia) sebelum menghubungkannya ke Front-End.

---

## 1. Persiapan Awal di Postman

1. Pastikan server Laravel sudah berjalan:
   ```bash
   cd backend
   php artisan serve
   ```
   Pastikan muncul alamat `http://127.0.0.1:8000`.
2. Buka **Postman**, buat **Collection** baru bernama `LAPAS LKS 2026`.
3. **(Opsional tapi sangat disarankan):** Buat variabel di Collection (tab **Variables**):
   - `base_url` = `http://127.0.0.1:8000/api`
   - `token` = *(kosongkan dulu, nanti diisi setelah Login)*

---

## 2. Aturan Wajib Setiap Request di Postman

1. **Tab Headers:** Selalu tambahkan 2 header ini:
   - `Accept` : `application/json`
   - `Content-Type` : `application/json`
2. **Tab Body (untuk `POST`, `PUT`, `DELETE`):**
   - Pilih radio button **raw**
   - Ubah dropdown di sebelah kanan dari `Text` menjadi **JSON**

---

## 3. Urutan Test 11 Endpoint (Siap Copy-Paste)

### 1) Login (`POST /api/login`)
- **Method & URL:** `POST` `{{base_url}}/login`
- **Uji Gagal dulu (harus `401`):**
  ```json
  {
    "email": "admin@laporsarpras.sch.id",
    "password": "salah"
  }
  ```
- **Uji Berhasil (harus `200`):**
  ```json
  {
    "email": "admin@laporsarpras.sch.id",
    "password": "password123"
  }
  ```
- **Penting:** Salin nilai `"token"` dari respons JSON, lalu tempelkan ke variabel `token` (atau langsung paste di Body request berikutnya).

---

### 2) Cek Login (`POST /api/ceklogin`)
- **Method & URL:** `POST` `{{base_url}}/ceklogin`
- **Body (JSON):**
  ```json
  {
    "token": "{{token}}"
  }
  ```
- **Hasil diharapkan:** `200 OK`, `"status": "01"`, `"message": "Token Valid"`.
- *Uji juga dengan mengisi token ngawur → harus `401`, `"message": "Token Invalid atau Expired"`.*

---

### 3) List Kategori (`GET /api/getkategori`)
- **Method & URL:** `GET` `{{base_url}}/getkategori`
- **Body:** Tidak perlu (kosong).
- **Hasil diharapkan:** `200 OK`, menampilkan 5 kategori (`Elektronik`, `Furnitur`, dll.).

---

### 4) Tambah Laporan (`POST /api/addreport`)
- **Method & URL:** `POST` `{{base_url}}/addreport`
- **Body (JSON):**
  ```json
  {
    "token": "{{token}}",
    "category_id": "1",
    "title": "AC Ruang Lab Mati",
    "location": "Lab Komputer 2",
    "reporter_name": "Bagus Pratama",
    "description": "AC tidak dingin dan lampu berkedip",
    "priority": "HIGH",
    "status": "MENUNGGU"
  }
  ```
- **Hasil diharapkan:** `200 OK`, `"message": "Data Laporan Kerusakan Berhasil di Tambahkan"`.

---

### 5) List Laporan dengan Filter Tanggal (`POST /api/getrepots`)
> Perhatikan ejaan URL sesuai juknis: `/getrepots` (tanpa huruf `r` kedua).

- **Method & URL:** `POST` `{{base_url}}/getrepots`
- **Body (JSON):**
  ```json
  {
    "token": "{{token}}",
    "start_date": "2026-01-01",
    "end_date": "2026-12-31"
  }
  ```
- **Hasil diharapkan:** `200 OK`, menampilkan array `"data"` dan `"jumlah"`. Catat `"id"` laporan yang baru dibuat tadi (misal simpan ke variabel `report_id`) untuk uji Detail, Update, dan Hapus. *(Pastikan `end_date` mencakup tanggal hari ini saat Anda menguji).*

---

### 6) Detail Laporan (`POST /api/getrepot`)
> Perhatikan ejaan URL sesuai juknis: `/getrepot` (tanpa huruf `r` kedua).

- **Method & URL:** `POST` `{{base_url}}/getrepot`
- **Body (JSON):**
  ```json
  {
    "token": "{{token}}",
    "id": "{{report_id}}"
  }
  ```
- **Hasil diharapkan:** `200 OK`, menampilkan detail laporan dalam `"data": [ { ... } ]`.

---

### 7) Update Laporan (`PUT /api/updatereport`)
- **Method & URL:** `PUT` `{{base_url}}/updatereport`
- **Body (JSON):** *(menggunakan `{{report_id}}` dari laporan baru tadi)*
  ```json
  {
    "token": "{{token}}",
    "report_id": "{{report_id}}",
    "category_id": "1",
    "title": "Proyektor tidak menyala (Diperbaiki)",
    "location": "Ruang Kelas X RPL 1",
    "reporter_name": "Siti Rahma",
    "description": "Lampu indikator merah berkedip saat tombol power ditekan",
    "priority": "HIGH",
    "status": "SELESAI",
    "resolution_note": "Lampu proyektor sudah diganti baru"
  }
  ```
- **Hasil diharapkan:** `200 OK`, `"message": "Data Laporan Kerusakan Berhasil di Update"`.

---

### 8) Rekap Laporan Per Bulan (`GET /api/getbymonth`)
- **Method & URL:** `GET` `{{base_url}}/getbymonth`
- **Body:** Kosong.
- **Hasil diharapkan:** `200 OK`, berisi data pengelompokan `"bulan"` dan `"jumlah"`.

---

### 9) Rekap Laporan Berdasarkan Status (`GET /api/getbystatus`)
- **Method & URL:** `GET` `{{base_url}}/getbystatus`
- **Body:** Kosong.
- **Hasil diharapkan:** `200 OK`, berisi data pengelompokan `"status"` (`MENUNGGU`, `DIPROSES`, `SELESAI`) dan `"jumlah"`.

---

### 10) Hapus Laporan (`DELETE /api/deletereport`)
- **Method & URL:** `DELETE` `{{base_url}}/deletereport`
- **Body (JSON):** *(menggunakan `{{report_id}}` laporan uji coba tadi)*
  ```json
  {
    "token": "{{token}}",
    "report_id": "{{report_id}}"
  }
  ```
- **Hasil diharapkan:** `200 OK`, `"message": "Data Laporan Kerusakan Berhasil di Hapus"`.

---

### 11) Logout (`POST /api/logout`)
- **Method & URL:** `POST` `{{base_url}}/logout`
- **Body (JSON):**
  ```json
  {
    "token": "{{token}}"
  }
  ```
- **Hasil diharapkan:** `200 OK`, `"message": "Logout Berhasil"`.
- **Verifikasi akhir:** Coba jalankan kembali **Cek Login** (`POST /api/ceklogin`) dengan token yang sama → harus gagal dengan status `401` (`"Token Invalid atau Expired"`).

---

## 4. Cara Membaca Error Umum Saat Test di Postman

| Error di Postman | Penyebab Utama | Cara Mengatasi |
| --- | --- | --- |
| `Could not send request` / `ECONNREFUSED` | Server Laravel belum dijalankan | Jalankan `php artisan serve` di folder `backend/` |
| `404 Not Found` | Salah ketik URL endpoint | Cocokkan URL (cek ejaan `getrepots` / `getrepot`) |
| `405 Method Not Allowed` | URL benar, tetapi method HTTP salah (`GET` vs `POST` vs `PUT` vs `DELETE`) | Sesuaikan method HTTP dengan spesifikasi endpoint |
| `401 Token Invalid atau Expired` | Belum isi `token`, sudah logout, atau token lewat 2 jam | Login ulang di `/api/login` dan perbarui `token` |
| `500 Internal Server Error` | Database MySQL belum nyala atau `.env` salah | Nyalakan MySQL, cek `DB_DATABASE` di `.env`, pastikan sudah `migrate --seed` |
