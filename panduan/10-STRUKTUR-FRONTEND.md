# 10 — Penjelasan Struktur Folder & File Front-End (HTML + CSS + JS + Chart.js)

Dokumen ini menjelaskan fungsi setiap folder dan file pada proyek `frontend/` serta bagaimana setiap halaman terhubung ke REST API Back-End.

---

## 1. Peta Struktur Folder `frontend/`

```text
frontend/
├── index.html                      # Halaman Login
├── dashboard.html                  # Halaman Dashboard (Grafik Bar & Pie)
├── laporan.html                    # Halaman Laporan Kerusakan (Tabel & Modal CRUD)
└── assets/
    ├── css/
    │   └── style.css               # Styling global, layout responsif, tabel, & modal
    └── js/
        ├── chart.umd.min.js        # Library Chart.js versi lokal (bisa jalan offline)
        ├── config.js               # Base URL API, manajemen session/token, & helper fetch
        ├── auth.js                 # Logika Login, proteksi route (ceklogin), & Logout
        ├── dashboard.js            # Mengambil data statistik & render Chart.js Bar/Pie
        └── laporan.js              # Filter tanggal, search, pagination, & CRUD Modal
```

---

## 2. Penjelasan Fungsi Masing-Masing File

### A. Halaman HTML
1. **`index.html` (Halaman Login)**
   - Menampilkan form `email` dan `password`, serta kotak alert error (`#loginError`).
   - Memuat `config.js` dan `auth.js`.
2. **`dashboard.html` (Halaman Beranda / Infografis)**
   - Menampilkan navbar navigasi (`Dashboard`, `Laporan Kerusakan`, nama user, tombol `Logout`).
   - Menyediakan 2 `<canvas>`: `#barChartMonth` (Grafik Batang) dan `#pieChartStatus` (Grafik Lingkaran).
   - Memuat `chart.umd.min.js`, `config.js`, `auth.js`, dan `dashboard.js`.
3. **`laporan.html` (Halaman Data Laporan Kerusakan)**
   - Menyediakan toolbar filter rentang tanggal (`#startDate`, `#endDate`), kolom pencarian (`#searchInput`), dan tombol `+ Tambah Laporan`.
   - Menampilkan tabel laporan + kontrol pagination (`#paginationContainer`).
   - Menyediakan 3 **Modal**:
     - `#reportModal`: Form **Tambah & Edit** laporan (wajib modal sesuai kisi-kisi).
     - `#detailModal`: Menampilkan detail lengkap satu laporan.
     - `#deleteModal`: Dialog **konfirmasi hapus** sebelum data dihapus.
   - Memuat `config.js`, `auth.js`, dan `laporan.js`.

### B. Styling (`assets/css/style.css`)
- Mengatur tampilan bersih dan konsisten untuk navbar, card, form, tombol, badge status (`MENUNGGU`, `DIPROSES`, `SELESAI`), badge prioritas (`LOW`, `MEDIUM`, `HIGH`), modal popup (`.modal-backdrop`, `.modal-box`), serta `.table-responsive` agar tabel tetap rapi saat dibuka di layar mobile.

### C. JavaScript (`assets/js/`)
1. **`config.js` (Pusat Konfigurasi & Helper)**
   - Menyimpan `API_BASE_URL` (`http://127.0.0.1:8000/api`).
   - Mengelola `localStorage` (`getToken()`, `saveSession()`, `getUser()`, `clearSession()`).
   - Menyediakan fungsi `apiRequest(endpoint, method, body)` agar semua request otomatis memakai header `Accept: application/json` dan `Content-Type: application/json`.
   - Menyediakan `escapeHtml()` untuk mencegah XSS saat merender teks ke HTML.
2. **`auth.js` (Autentikasi & Proteksi Halaman)**
   - Menangani submit form login (`POST /api/login`) beserta validasi input kosong.
   - Menyediakan `protectPage()` yang dipanggil oleh `dashboard.js` dan `laporan.js` saat halaman dimuat untuk memvalidasi token ke `POST /api/ceklogin`—jika tidak ada token atau server membalas `401`, otomatis redirect ke `index.html`.
   - Menyediakan `handleLogout()` (`POST /api/logout` + hapus sesi lokal + redirect ke `index.html`).
3. **`dashboard.js` (Grafik Chart.js)**
   - Memanggil `protectPage()` saat halaman dimuat.
   - Mengambil data dari `GET /api/getbymonth` untuk menggambar **Bar Chart** dan `GET /api/getbystatus` untuk menggambar **Pie Chart**, serta menampilkan pesan jika data kosong atau terjadi error.
4. **`laporan.js` (CRUD, Filter, Search, Pagination)**
   - Memanggil `protectPage()`, memuat dropdown kategori (`GET /api/getkategori`), dan memuat daftar laporan sesuai rentang tanggal (`POST /api/getrepots`).
   - Mengelola pencarian teks & pagination di sisi client (`applySearchAndRender()`, `renderTable()`, `renderPagination()`).
   - Menangani aksi Detail (`POST /api/getrepot`), Tambah (`POST /api/addreport`), Edit (`PUT /api/updatereport`), dan Hapus (`DELETE /api/deletereport`).
   - Menangani respons `401` jika token expired saat pengguna sedang berada di halaman laporan.
