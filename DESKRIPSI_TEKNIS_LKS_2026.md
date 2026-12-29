# Deskripsi Teknis Lomba Kompetensi Siswa (LKS) Tahun 2026

- **Penyelenggara:** LKS Dikmen Tingkat Kabupaten Jombang
- **Jenjang:** SMK / SMA / MA / MAK / Sederajat
- **Bidang Lomba:** Teknik Desain Laman (*Web Technologies*)
- **Wilayah:** Kabupaten Jombang

---

## DAFTAR ISI

- [PENDAHULUAN](#pendahuluan)
- [A. NAMA DAN DESKRIPSI LOMBA](#a-nama-dan-deskripsi-lomba)
- [B. STANDAR KOMPETENSI BIDANG LOMBA](#b-standar-kompetensi-bidang-lomba)
- [C. SISTEM PENILAIAN](#c-sistem-penilaian)
- [D. FORMAT / STRUKTUR PROYEK UJI (TEST PROJECT)](#d-format--struktur-proyek-uji-test-project)
- [E. ALAT](#e-alat)
- [F. BAHAN DAN BAHAN PENUNJANG](#f-bahan-dan-bahan-penunjang)
- [G. LAYOUT DAN BAHAN LAYOUT](#g-layout-dan-bahan-layout)
- [H. JADWAL BIDANG LOMBA](#h-jadwal-bidang-lomba)
- [I. KEBUTUHAN LAIN DAN SPESIFIKASINYA](#i-kebutuhan-lain-dan-spesifikasinya)
- [LAMPIRAN 1: KISI-KISI SOAL — LAPAS (Lapor Sarpras)](#lampiran-1-kisi-kisi-soal--lapas-lapor-sarpras)
  - [1. Ketentuan Umum](#1-ketentuan-umum)
  - [2. Latar Belakang & Gambaran Project](#2-latar-belakang--gambaran-project)
  - [3. Rekomendasi Pembagian Waktu](#3-rekomendasi-pembagian-waktu)
  - [4. Struktur Database](#4-struktur-database)
  - [5. Spesifikasi Back-End (Endpoint REST API)](#5-spesifikasi-back-end-endpoint-rest-api)
  - [6. Spesifikasi Front-End](#6-spesifikasi-front-end)
  - [7. Instruksi & Struktur Pengumpulan](#7-instruksi--struktur-pengumpulan)
  - [8. Rubrik Penilaian](#8-rubrik-penilaian)

---

## PENDAHULUAN

## A. NAMA DAN DESKRIPSI LOMBA

### 1. Deskripsi Lomba

Web Technologies mencakup berbagai keterampilan dan disiplin dalam produksi serta pemeliharaan situs dan aplikasi web. Keterampilan yang dibutuhkan seorang pengembang web sangat beragam, mulai dari perancangan antarmuka pengguna (UI/UX), implementasi frontend yang responsif, pengelolaan basis data relasional, hingga pembangunan layanan backend (REST API) yang aman, terstruktur, dan mudah dipelihara.

Kisi-kisi soal dan petunjuk teknis ini disusun dengan mengacu pada perkembangan kemajuan IPTEK, ASEAN Skills Competition (ASC), WorldSkills Competition (WSC), serta standar-standar industri pengembangan web terkini.

### 2. Isi Deskripsi Teknis

Pengembangan aplikasi web melibatkan penerapan solusi spesifik yang mengikuti aturan dan tujuan bisnis yang dideskripsikan oleh klien. Pada proyek uji ini, peserta berperan sebagai pengembang web full-stack yang ditugaskan membangun aplikasi web **LAPAS (Lapor Sarpras)** untuk membantu petugas sekolah mencatat, mengelola, memantau status tindak lanjut, dan memvisualisasikan data laporan kerusakan sarana prasarana sekolah secara *real-time*.

Selama proses pengembangan, peserta menerapkan kemampuan perancangan sistem, pembuatan REST API menggunakan Laravel, pengelolaan database MySQL/MariaDB, autentikasi berbasis token dengan batas waktu (*session expiry*), pembuatan antarmuka frontend responsif, visualisasi infografis (grafik), serta pengujian dan debugging untuk memastikan aplikasi berjalan bebas error.

Peserta juga diharapkan memahami nilai estetika antarmuka, pengalaman pengguna (UX), kebersihan dan efisiensi kode (*clean code*), serta manajemen waktu yang baik agar mampu menyelesaikan seluruh fitur wajib dalam batas waktu yang telah ditentukan.

### 3. Dokumen Terkait

Dokumen ini berisi informasi mengenai aspek teknis keterampilan dan ketentuan pelaksanaan lomba. Dokumen lain yang juga harus dipelajari meliputi:

- Pedoman Lomba Kompetensi Siswa (LKS) Dikmen Tahun 2026;
- Kisi-kisi Soal LKS Bidang Lomba Web Technologies (Lampiran 1 dokumen ini);
- Berkas struktur database SQL dan kredensial akun demo yang disediakan panitia;
- Rencana Kerja / Tata Tertib Peserta dan Form Kebutuhan Alat & Bahan;
- Lembar Ceklis Kebutuhan Bahan & Konfirmasi Kesiapan Teknis.

---

## B. STANDAR KOMPETENSI BIDANG LOMBA

### 1. Ketentuan Umum — Spesifikasi Terhadap Standar Nasional

Spesifikasi Kompetensi adalah rumusan target kompetensi yang akan dilombakan. Target kompetensi dirumuskan berdasarkan situasi dunia kerja atau industri dengan tetap memperhatikan kurikulum SMK. LKS mengukur pengetahuan dan pemahaman melalui penampilan/unjuk kerja nyata. Proyek uji, skema penilaian, dan bobot masing-masing aspek dikembangkan berdasarkan spesifikasi kompetensi berikut.

### 2. Spesifikasi Kompetensi LKS-SMK

| Standar Kompetensi | Uraian Pengetahuan & Unjuk Kerja | Bobot |
| --- | --- | --- |
| **Setup & Struktur Database** | • Mengetahui dan memahami konsep basis data relasional MySQL/MariaDB serta relasi antar tabel (`users`, `categories`, `reports`).<br>• Dapat mengimpor berkas SQL sesuai struktur yang didistribusikan tanpa mengubah struktur tabel.<br>• Dapat mengonfigurasi koneksi database, environment (`.env`), library, serta memodifikasi data uji bila diperlukan. | 10% |
| **Autentikasi & Keamanan Sesi** | • Mengetahui dan memahami mekanisme autentikasi REST API menggunakan email, password, dan token session terbatas waktu (expired 2 jam).<br>• Dapat mengimplementasikan endpoint login, cek validitas token, dan logout.<br>• Dapat melindungi halaman/URL frontend dari akses pengguna yang belum login serta menangani error autentikasi (401). | 15% |
| **Server-Side REST API & CRUD Data** | • Mengetahui dan memahami arsitektur MVC, RESTful API dengan Laravel, validasi input, dan format respon JSON standar.<br>• Dapat membangun fitur Create, Read (list dengan filter rentang tanggal & detail), Update, dan Delete laporan kerusakan.<br>• Dapat mengimplementasikan modal form tambah/edit, konfirmasi hapus, pagination/tabel interaktif, serta error handling lengkap. | 30% |
| **Visualisasi Data / Infografis (Grafik)** | • Mengetahui dan memahami pengolahan data agregasi laporan kerusakan per bulan dan berdasarkan status (`MENUNGGU`, `DIPROSES`, `SELESAI`).<br>• Dapat membangun endpoint rekap statistik (`/api/getbymonth` dan `/api/getbystatus`).<br>• Dapat menampilkan Grafik Bar (Batang) dan Grafik Pie (Lingkaran) secara real-time menggunakan library grafik (Chart.js, Highcharts, dll.) beserta error handling. | 30% |
| **UI/UX, Manajemen Kerja & Clean Code** | • Mengetahui dan memahami prinsip desain antarmuka responsif (desktop & mobile), tipografi, warna, dan konsistensi komponen.<br>• Dapat mengatur manajemen waktu pengerjaan 4 jam dari setup, pengembangan, pengujian end-to-end, hingga pengumpulan.<br>• Menghasilkan aplikasi yang bebas bug/error serta struktur kode sumber yang rapi, modular, dan efisien. | 15% |
| **JUMLAH** | **Total Bobot Kompetensi Proyek Uji LAPAS (Lapor Sarpras)** | **100%** |

---

## C. SISTEM PENILAIAN

### 1. Petunjuk Umum

Penilaian LKS-SMK menggunakan ketentuan yang telah ditetapkan panitia dengan mengombinasikan 2 (dua) metode penilaian:

- **Measurement (Pengukuran / Objektif):** Metode yang digunakan untuk menilai akurasi, presisi, kelengkapan fitur, dan kinerja sistem yang dapat diukur secara objektif. Dalam penilaian measurement dihindari hal-hal yang bersifat multitafsir. Pertimbangan penilaian berupa: (a) Ya atau Tidak (berfungsi / tidak berfungsi), dan (b) skala kesesuaian terhadap tolok ukur teknis yang telah ditentukan.
- **Judgement (Pertimbangan / Subjektif):** Metode yang digunakan untuk menilai kualitas kinerja, estetika UI/UX, responsivitas, dan kerapian/efisiensi kode yang dimungkinkan adanya penilaian profesional berdasarkan Standar Kelayakan Implementasi. Skor judgement diberikan oleh juri dalam rentang 0-60, 61-75, 76-90, atau 91-100.

**Skala penilaian Judgement terhadap standar industri:**
- **0-60:** Tidak mengerjakan atau kinerja di bawah standar minimal.
- **61-75:** Kinerja di bawah rata-rata standar namun fitur dasar berjalan.
- **76-90:** Kinerja memenuhi / di atas rata-rata standar.
- **91-100:** Kinerja luar biasa / sempurna sesuai ekspektasi.

### 2. Kriteria Toleransi Pengukuran

Penilaian diberikan berdasarkan standar. Setiap pekerjaan dipecah menjadi kriteria dan sub-kriteria dengan bobot proporsional mempertimbangkan tingkat kesulitan, waktu yang dibutuhkan, dan ketepatan proses. Seluruh nilai diakumulasikan sehingga peserta dengan total skor tertinggi (skala maksimal 100) dinyatakan sebagai pemenang.

### 3. Komposisi Penilaian Subjektif dan Objektif

| Modul | Deskripsi Komponen | Judgement | Measurement | Total |
| --- | --- | --- | --- | --- |
| Project Utuh | LAPAS — Setup, Backend REST API, Frontend, CRUD & Grafik | 15 | 85 | 100 |
| **TOTAL** | | **15** | **85** | **100** |

### 4. Keseluruhan & Rubrik Penilaian

| No | Kriteria Penilaian | Indikator Utama | Bobot |
| --- | --- | --- | --- |
| 1 | Setup & Struktur Database | Import SQL sesuai struktur yang disediakan tanpa mengubah skema tabel | 10 |
| 2 | Autentikasi | Mekanisme login, proteksi akses URL ketika belum login, mekanisme token beserta expired-nya (2 jam), logout dan error handling | 15 |
| 3 | Create, Read, Update dan Delete | Mekanisme tampil (filter periode & detail), tambah, edit (modal), hapus (konfirmasi), pagination, dan error handling | 30 |
| 4 | Grafik / Infografis | Menampilkan Grafik Bar (rekap per bulan) dan Grafik Pie (rekap status) sesuai ketentuan serta error handling | 30 |
| 5 | UI/UX & Clean Code | Mobile responsif, bebas bug/error, tata letak rapi, dan efisiensi kode sumber | 15 |
| | **TOTAL** | | **100** |

### 5. Prosedur & Skema Penilaian

| No | Modul | Deskripsi | Durasi | Total Skor |
| --- | --- | --- | --- | --- |
| 1 | Project Utuh (Full-Stack) | Aplikasi Web LAPAS (Lapor Sarpras): Backend REST API + Frontend | 240 Menit | 100 |
| | **TOTAL** | | | **100** |

---

## D. FORMAT / STRUKTUR PROYEK UJI (TEST PROJECT)

### 1. Definisi

Proyek Uji (*Test Project*) adalah instruksi kerja yang menjelaskan tugas teknis yang wajib dikerjakan peserta untuk menunjukkan keunggulan dan penguasaan kompetensi di bidang Web Technologies. Proyek uji mencakup konteks, tujuan, spesifikasi teknis database, endpoint REST API, antarmuka frontend, instruksi pengumpulan, serta rubrik penilaian yang berlaku.

### 2. Durasi

Durasi efektif pengerjaan proyek uji berlangsung selama **4 Jam (240 Menit)** dalam 1 hari seleksi untuk menghasilkan satu proyek utuh (Frontend & Backend). Proyek uji dirancang sesuai standar kelayakan implementasi dan mematuhi prinsip Keselamatan dan Kesehatan Kerja (K3) lingkungan laboratorium komputer.

### 3. Proyek Uji — LAPAS (Lapor Sarpras)

Peserta membangun aplikasi web full-stack **LAPAS (Lapor Sarpras)** dengan arsitektur terpisah antara Backend (Laravel REST API) dan Frontend (HTML/CSS/JS, framework CSS seperti Bootstrap/Tailwind/Bulma, dan/atau framework JS seperti React/Vue/Svelte) menggunakan database MySQL/MariaDB yang strukturnya telah disediakan. Rincian lengkap spesifikasi soal terdapat pada Lampiran 1.

### 4. Perubahan Proyek Uji

Sesuai ketentuan umum LKS, soal/proyek uji pada saat pelaksanaan lomba dapat mengalami penyesuaian atau perubahan **minimal 30%** dari kisi-kisi yang telah diberikan.

---

## E. ALAT

### 1. Ketentuan Umum

Alat dan perangkat lunak kerja dipersiapkan oleh peserta masing-masing sesuai daftar di bawah dan dikonfirmasi kepada tim teknis/juri saat uji coba atau familiarisasi fasilitas lomba (pada H-1 sebelum hari pelaksanaan).

### 2. Daftar Alat para Peserta

| No | Tool / Equipment | Keterangan / Spesifikasi |
| --- | --- | --- |
| 1 | Laptop / PC Peserta | Setara Intel Core i5 seri 8 atau lebih tinggi, RAM minimal 4 GB (direkomendasikan >= 8 GB), SSD 256 GB, OS Windows/Linux/macOS. |
| 2 | Software Pendukung (LTS) | • XAMPP 8.2.12 (LTS) / Laragon dengan PHP > 8.3 & MySQL/MariaDB<br>• Composer dan atau Node.js (LTS)<br>• Code Editor: VSCode / Sublime Text / Notepad++ / PHPStorm<br>• API Client: Postman / Insomnia / Thunder Client<br>• Database Client: phpMyAdmin / MySQL Workbench / Dbeaver<br>• Web Browser: Google Chrome terbaru<br>• Desain Grafis (opsional): Adobe Illustrator / Photoshop CC / Figma lokal |
| 3 | Mouse | Peserta boleh membawa milik sendiri; kabel (*wired*) dan tanpa memori internal. |
| 4 | Keyboard | Peserta boleh membawa milik sendiri; kabel (*wired only*, tanpa wireless dan tanpa memori). |
| 5 | Meja Komputer | Disediakan panitia (± 70 × 50 × 75 cm). |
| 6 | Kursi | Disediakan panitia. |
| 7 | Mousepad | Peserta boleh membawa milik sendiri. |

> **Ketentuan Larangan & Pemeriksaan Alat**
>
> Tidak diperbolehkan menggunakan alat komunikasi seperti telepon genggam/smartphone di area lomba. Di dalam ruang lomba hanya diperbolehkan peserta, juri, dan panitia untuk keperluan teknis. Alat di luar daftar di atas akan diperiksa dan tidak boleh dipergunakan sebelum disetujui tim teknis serta ketua juri.
>
> **Aturan Tambahan Perangkat, Software, dan Ekstensi:**
> - Peserta **dilarang keras menggunakan Artificial Intelligence (AI)**, baik secara lokal (*offline*) maupun *online*.
> - Lomba menggunakan laptop masing-masing peserta. Apabila peserta tidak memiliki laptop, maka akan disediakan oleh panitia.
> - Seluruh peralatan peserta (laptop, mouse, keyboard, dan perlengkapan pendukung lainnya) **dikumpulkan pada H-1 sebelum pelaksanaan lomba**.
> - Sebelum mengumpulkan laptop, **seluruh berkas dan aplikasi di luar ketentuan wajib dibersihkan** terlebih dahulu.
> - Hanya ekstensi (*extension*) yang bersifat membantu penataan tulisan yang diperbolehkan. Ekstensi yang bersifat memberikan saran sintaks (*syntax suggestion*) **dilarang digunakan**.
> - Hanya perangkat lunak (*software*) yang terdaftar pada deskripsi teknis yang diizinkan untuk digunakan selama lomba.
> - Peserta wajib **menyiapkan seluruh software yang dibutuhkan pada H-1** sebelum pelaksanaan lomba.

---

## F. BAHAN DAN BAHAN PENUNJANG

### 1. Bahan Lomba

- Berkas struktur database SQL (tabel: `users`, `categories`, dan `reports`) yang disediakan panitia;
- Kredensial akun demo untuk pengujian login dan akses aplikasi;
- Lembar soal / dokumen spesifikasi proyek uji LAPAS (Lapor Sarpras).

### 2. Bahan Penunjang sebagai Referensi Peserta

- Dokumentasi resmi/offline Laravel, CSS Framework, JavaScript Framework, atau library grafik (bila disiapkan panitia pada server lokal);
- Paket dependensi (`vendor`/`node_modules`) sesuai kesepakatan teknis pada saat Technical Meeting.

---

## G. LAYOUT DAN BAHAN LAYOUT

### 1. Layout Ruang Lomba

Tata letak penempatan peralatan utama ruang lomba dirancang berukuran **± 7 meter × 8 meter** dengan meja peserta berukuran **70 × 50 cm (tinggi 75 cm)**.

**Ringkasan Denah Ruangan Lomba (Kapasitas: 3 Peserta):**
- **Meja Peserta (3 unit):** Ditempatkan di sisi tembok kanan ruangan (atas, tengah, bawah), dengan posisi duduk menghadap tembok.
- **Meja Juri / Penguji:** Ditempatkan di bagian tengah-kiri ruangan, menghadap ke arah peserta.
- **Meja Kosong:** Disediakan di beberapa baris antara dan sisi kiri sebagai pembatas/jarak antar peserta.
- **Proyektor & Pintu:** Proyektor berada di bagian bawah ruangan, sedangkan pintu masuk berada di sisi kanan bawah.

---

## H. JADWAL BIDANG LOMBA

| Waktu | Durasi | Kegiatan | Keterangan |
| --- | --- | --- | --- |
| 07.00 – 07.15 | 15' | Persiapan dan absensi | Ruang Lomba |
| 07.15 – 07.30 | 15' | Seremonial Pembukaan LKS | Panitia |
| 07.30 – 07.45 | 15' | Pemeriksaan Perangkat dan Briefing Teknis | Peserta, Pendamping & Tim Juri |
| 07.45 – 08.00 | 15' | Pembacaan soal & penjelasan proyek uji LAPAS (Lapor Sarpras) | Panitia & Tim Juri |
| 08.00 – 12.00 | 240' | Pengerjaan Proyek Uji LAPAS (Frontend & Backend + Pengumpulan) | Peserta |
| 12.00 – 13.00 | 60' | ISHOMA (Istirahat, Sholat, Makan) | — |
| 13.00 – 14.00 | 60' | Penilaian Hasil Kerja Peserta oleh Dewan Juri | Tim Juri |
| 14.00 – Selesai | — | Pengumuman Hasil Lomba dan Penutup | Panitia & Tim Juri |

> *Catatan: Jadwal di atas bersifat tentative dan dapat disesuaikan oleh panitia pelaksana pada saat Technical Meeting. Rekomendasi pembagian waktu pengerjaan 240 menit secara rinci tercantum pada Lampiran 1.*

---

## I. KEBUTUHAN LAIN DAN SPESIFIKASINYA

### 1. Kebutuhan Juri untuk Menilai

| No | Peralatan | Jumlah | Satuan |
| --- | --- | --- | --- |
| 1 | Jaringan Internet | 1 | Paket |
| 2 | Meja Juri | 1 | Buah |
| 3 | Kursi Juri | 1 | Buah |
| 4 | Stop Kontak Terminal / Roll Kabel | Secukupnya | Unit |
| 5 | Proyektor | 1 | Unit |
| 6 | Layar Proyektor | 1 | Unit |

### 2. Kebutuhan Perlombaan — Kapasitas Listrik

| No | Nama Alat | Daya Listrik |
| --- | --- | --- |
| 1 | Laptop / Komputer Peserta (per unit) | Hingga 300 Watt |
| | **TOTAL per titik peserta** | **Hingga 300 Watt** |

---

# LAMPIRAN 1: KISI-KISI SOAL — LAPAS (Lapor Sarpras)

**Bidang Lomba:** Web Technologies  
**Proyek Uji:** LAPAS (Lapor Sarpras)  
**Tahun:** 2026

---

## 1. KETENTUAN UMUM

| Aspek | Ketentuan |
| --- | --- |
| **Durasi Seleksi** | 4 Jam (240 Menit) – Project Utuh (Frontend & Backend) |
| **Frontend** | Bebas memilih:<br>• HTML + CSS + JavaScript<br>• Framework CSS (Bootstrap, Tailwind, Bulma, dll.) + JavaScript<br>• Framework CSS + Framework JS (React, Vue, Svelte) |
| **Backend** | Laravel (REST API) |
| **Database** | MySQL / MariaDB (struktur database disediakan) |
| **Fitur Wajib** | • Login<br>• Create, Read, Update, Delete (CRUD) Data<br>• Filter & Pencarian Data<br>• Infografis (Grafik) |
| **Akun Demo** | Sesuai kredensial yang disediakan panitia |

---

## 2. LATAR BELAKANG & GAMBARAN PROJECT

Sekolah sering menerima laporan kerusakan fasilitas (proyektor mati, kursi patah, AC bocor, jaringan lab putus, kaca jendela retak) melalui pesan chat yang tercecer sehingga sulit dipantau status penanganannya. Anda diminta membangun aplikasi web full-stack bernama **LAPAS (Lapor Sarpras)** yang membantu petugas sekolah untuk:

- Mencatat dan mengelola laporan kerusakan sarana prasarana (CRUD lengkap).
- Memantau status tindak lanjut laporan: `MENUNGGU`, `DIPROSES`, dan `SELESAI` beserta catatan penanganan.
- Melihat ringkasan statistik dan visualisasi grafik kerusakan secara *real-time* dari database.

---

## 3. REKOMENDASI PEMBAGIAN WAKTU

| Rentang Waktu | Durasi (Menit) | Tahap Pengerjaan |
| --- | --- | --- |
| 00:00 – 00:20 | 20 | Setup Project (Frontend & Backend), Import Database, Library, Konfigurasi, dll. |
| 00:20 – 01:55 | 95 | Backend REST API: Autentikasi, Kategori, CRUD Pelaporan + Filter, Grafik |
| 01:55 – 03:30 | 95 | Frontend: Login & Autentikasi, Dashboard (Grafik), CRUD Data, Filter |
| 03:30 – 03:50 | 20 | Uji integrasi end-to-end, validasi form, UI responsif, cek error |
| 03:50 – 04:00 | 10 | Pengumpulan Project |
| **TOTAL** | **240** | **4 Jam (240 Menit)** |

---

## 4. STRUKTUR DATABASE

| Tabel | Kolom |
| --- | --- |
| `users` | `id`, `name`, `email`, `password`, `role`, `token`, `expired_time`, `created_at`, `updated_at` |
| `categories` | `id`, `name`, `description`, `created_at`, `updated_at` |
| `reports` | `id`, `user_id`, `category_id`, `title`, `location`, `reporter_name`, `description`, `priority`, `status`, `report_date`, `resolution_note`, `created_at`, `updated_at` |

> **Catatan Penting Database:**
> Struktur tabel yang didistribusikan **TIDAK BOLEH** diubah strukturnya, akan tetapi peserta diperbolehkan untuk memodifikasi isi data (seeding/data uji).

---

## 5. SPESIFIKASI BACK-END (ENDPOINT REST API)

### 1. `[POST]` Login
**URL:** `/api/login` — Login ke dalam sistem menggunakan email dan password untuk mendapatkan token session terbatas waktu.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Body (JSON):**
- `email`: Required, String
- `password`: Required, String

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Login Berhasil",
  "iduser": "1",
  "name": "Admin Sarpras",
  "email": "admin@laporsarpras.sch.id",
  "role": "ADMIN",
  "token": "aBcDeFgHiJkLmNoPqRsTuVwXyZ"
}
```

**Response Invalid (Status Code: 401):**
```json
{
  "status": "00",
  "message": "Login Gagal, Username or Password Salah"
}
```

> *Catatan: Untuk generate token silakan membuat logika sendiri. Token expired dalam waktu 2 jam setelah terbuat.*

---

### 2. `[POST]` Cek Login
**URL:** `/api/ceklogin` — Memastikan bahwa token session masih berlaku.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Body (JSON):**
- `token`: Required, String

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Token Valid",
  "iduser": "1",
  "name": "Admin Sarpras",
  "email": "admin@laporsarpras.sch.id",
  "role": "ADMIN"
}
```

**Response Invalid (Status Code: 401):**
```json
{
  "status": "00",
  "message": "Token Invalid atau Expired"
}
```

---

### 3. `[POST]` Logout
**URL:** `/api/logout` — Logout dari sistem dan menghapus token session.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Body (JSON):**
- `token`: Required, String

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Logout Berhasil"
}
```

**Response Invalid (Status Code: 401):**
```json
{
  "status": "00",
  "message": "Logout Gagal, Invalid Token"
}
```

---

### 4. `[GET]` List Kategori
**URL:** `/api/getkategori` — Mendapatkan daftar kategori pelaporan kerusakan.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Data Kategori Ditemukan",
  "data": [
    {"id": "1", "name": "Elektronik"},
    {"id": "2", "name": "Furnitur"},
    {"id": "3", "name": "Bangunan"},
    {"id": "4", "name": "Jaringan & IT"},
    {"id": "5", "name": "Kebersihan & Taman"}
  ],
  "jumlah": 5
}
```

**Response Invalid (Status Code: 401):**
```json
{
  "status": "00",
  "message": "Data Kategori Tidak Ditemukan"
}
```

---

### 5. `[POST]` Laporan Kerusakan (Filter Rentang Tanggal)
**URL:** `/api/getrepots` — Mendapatkan laporan kerusakan berdasarkan filter range periode.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Body (JSON):**
- `token`: Required, String
- `start_date`: Required, date format `yyyy-mm-dd`
- `end_date`: Required, date format `yyyy-mm-dd`

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Data Laporan Kerusakan Ditemukan",
  "data": [
    {
      "id": "1",
      "user": "Admin Sarpras",
      "category": "Elektronik",
      "title": "Proyektor tidak menyala",
      "location": "Ruang Kelas X RPL 1",
      "reporter_name": "Siti Rahma",
      "description": "Lampu indikator merah berkedip saat tombol power ditekan",
      "priority": "HIGH",
      "status": "DIPROSES",
      "report_date": "12 Jan 2026",
      "resolution_note": "Sedang dicek bagian kabel daya dan lampu proyektor"
    }
  ],
  "jumlah": 4
}
```

**Response Invalid (Status Code: 401):**
```json
{ "status": "00", "message": "Data Tidak Ditemukan" }
```
```json
{ "status": "00", "message": "Token Invalid atau Expired" }
```
```json
{ "status": "00", "message": "Range Tanggal Tidak Lengkap" }
```

> *Catatan: Penulisan path URL `/api/getrepots` dipertahankan sesuai dokumen soal sumber (dapat dikonfirmasi saat Technical Meeting).*

---

### 6. `[POST]` Laporan Detail Kerusakan
**URL:** `/api/getrepot` — Mendapatkan sebuah laporan kerusakan berdasarkan ID.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Body (JSON):**
- `token`: Required, String
- `id`: Required, String

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Data Laporan Kerusakan Ditemukan",
  "data": [
    {
      "id": "1",
      "user": "Admin Sarpras",
      "category": "Elektronik",
      "title": "Proyektor tidak menyala",
      "location": "Ruang Kelas X RPL 1",
      "reporter_name": "Siti Rahma",
      "description": "Lampu indikator merah berkedip saat tombol power ditekan",
      "priority": "HIGH",
      "status": "DIPROSES",
      "report_date": "12 Jan 2026",
      "resolution_note": "Sedang dicek bagian kabel daya dan lampu proyektor"
    }
  ]
}
```

**Response Invalid (Status Code: 401):**
```json
{ "status": "00", "message": "Data Tidak Ditemukan" }
```
```json
{ "status": "00", "message": "Token Invalid atau Expired" }
```
```json
{ "status": "00", "message": "Parameter ID Tidak Tersedia" }
```

> *Catatan: Penulisan path URL `/api/getrepot` dipertahankan sesuai dokumen soal sumber (dapat dikonfirmasi saat Technical Meeting).*

---

### 7. `[POST]` Tambah Laporan Kerusakan
**URL:** `/api/addreport` — Menambah data laporan kerusakan baru.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Body (JSON):**
- `token`: Required, String
- `category_id`: Required, String
- `title`: Required, String max 150
- `location`: Required, String max 150
- `reporter_name`: Required, String max 100
- `description`: Required, String
- `priority`: Required, String (`LOW` | `MEDIUM` | `HIGH`)
- `status`: Required, String (`MENUNGGU`)

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Data Laporan Kerusakan Berhasil di Tambahkan"
}
```

**Response Invalid (Status Code: 401):**
```json
{ "status": "00", "message": "Data Laporan Kerusakan Gagal di Tambahkan" }
```
```json
{ "status": "00", "message": "Token Invalid atau Expired" }
```
```json
{ "status": "00", "message": "Parameter Tidak Lengkap" }
```

> *Catatan: Nilai `report_date` otomatis tanggal saat ini. Nilai `resolution_note` otomatis `NULL`.*

---

### 8. `[PUT]` Update Laporan Kerusakan
**URL:** `/api/updatereport` — Mengupdate data laporan kerusakan yang sudah ada.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Body (JSON):**
- `token`: Required, String
- `report_id`: Required, String
- `category_id`: Required, String
- `title`: Required, String max 150
- `location`: Required, String max 150
- `reporter_name`: Required, String max 100
- `description`: Required, String
- `priority`: Required, String (`LOW` | `MEDIUM` | `HIGH`)
- `status`: Required, String (`MENUNGGU` | `DIPROSES` | `SELESAI`)
- `resolution_note`: Opsional, String

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Data Laporan Kerusakan Berhasil di Update"
}
```

**Response Invalid (Status Code: 401):**
```json
{ "status": "00", "message": "Data Laporan Kerusakan Gagal di Update" }
```
```json
{ "status": "00", "message": "Token Invalid atau Expired" }
```
```json
{ "status": "00", "message": "Parameter Tidak Lengkap" }
```

---

### 9. `[DELETE]` Hapus Laporan Kerusakan
**URL:** `/api/deletereport` — Menghapus data laporan kerusakan berdasarkan `report_id`.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Body (JSON):**
- `token`: Required, String
- `report_id`: Required, String

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Data Laporan Kerusakan Berhasil di Hapus"
}
```

**Response Invalid (Status Code: 401):**
```json
{ "status": "00", "message": "Data Laporan Kerusakan Gagal di Hapus" }
```
```json
{ "status": "00", "message": "Token Invalid atau Expired" }
```
```json
{ "status": "00", "message": "Parameter Report ID Tidak Ditemukan" }
```

---

### 10. `[GET]` Rekap Laporan Kerusakan Per Bulan
**URL:** `/api/getbymonth` — Mendapatkan data rekap laporan kerusakan dengan pengelompokan per bulan.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Data Rekap Ditemukan",
  "data": [
    {"bulan": "Jan 2026", "jumlah": 4},
    {"bulan": "Feb 2026", "jumlah": 7},
    {"bulan": "Mar 2026", "jumlah": 4}
  ],
  "jumlah": 3
}
```

**Response Invalid (Status Code: 401):**
```json
{
  "status": "00",
  "message": "Data Laporan Masih Kosong"
}
```

---

### 11. `[GET]` Rekap Laporan Kerusakan Berdasarkan Status
**URL:** `/api/getbystatus` — Mendapatkan data rekap laporan kerusakan dengan pengelompokan status.

**Request Headers:**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

**Response Success (Status Code: 200):**
```json
{
  "status": "01",
  "message": "Data Rekap Ditemukan",
  "data": [
    {"status": "MENUNGGU", "jumlah": 5},
    {"status": "DIPROSES", "jumlah": 4},
    {"status": "SELESAI", "jumlah": 6}
  ]
}
```

**Response Invalid (Status Code: 401):**
```json
{
  "status": "00",
  "message": "Data Laporan Masih Kosong"
}
```

---

## 6. SPESIFIKASI FRONT-END

| Halaman (Page) | Fitur Wajib |
| --- | --- |
| **Login** | • Form input email dan password.<br>• Menampilkan pesan kesalahan validasi saat salah satu isian tidak diisi.<br>• Menampilkan pesan kesalahan sesuai respons API.<br>• Setelah login berhasil, redirect ke halaman Beranda / Dashboard.<br>• Jika belum login, otomatis redirect ke halaman Login (proteksi route). |
| **Dashboard** | • Menampilkan Grafik jenis **Bar (Batang)** untuk data Rekap Laporan Kerusakan Per Bulan (`/api/getbymonth`).<br>• Menampilkan Grafik jenis **Pie (Lingkaran)** untuk data Rekap Laporan Kerusakan Berdasarkan Status (`/api/getbystatus`).<br>• Peserta dibebaskan memilih library grafik yang digunakan (misalnya Chart.js, Highcharts, ApexCharts, dll.). |
| **Laporan Kerusakan** | • Form input untuk mekanisme Tambah dan Update sesuai field yang direncanakan.<br>• Form input untuk mekanisme Tambah dan Update **WAJIB berupa Modal**.<br>• Untuk mekanisme Hapus harus menampilkan dialog konfirmasi terlebih dahulu.<br>• Diperbolehkan menggunakan library tabel interaktif seperti DataTables, Tabulator Table, dll. (dilengkapi filter/pencarian & pagination). |

---

## 7. INSTRUKSI & STRUKTUR PENGUMPULAN

Langkah pengumpulan hasil proyek uji adalah sebagai berikut:

- Buat folder dengan format penamaan: `namapeserta_LAPORSARPRAS`
- Di dalam folder tersebut wajib terdapat folder project lengkap (Frontend & Backend) serta file `readme.md` yang berisi tata cara instalasi/pemakaian beserta kredensial akses.

---

## 8. RUBRIK PENILAIAN

| No | Kriteria Penilaian | Indikator Utama | Bobot |
| --- | --- | --- | --- |
| 1 | Setup & Struktur Database | Import SQL sesuai struktur yang disediakan tanpa mengubah skema tabel | 10 |
| 2 | Autentikasi | Mekanisme login, proteksi akses URL ketika belum login, mekanisme token beserta expired (2 jam), logout, dan error handling | 15 |
| 3 | Create, Read, Update dan Delete | Mekanisme tampil (filter periode & detail), tambah, edit (modal), hapus (konfirmasi), pagination, dan error handling | 30 |
| 4 | Grafik / Infografis | Menampilkan Grafik Bar (rekap per bulan) dan Grafik Pie (rekap status) sesuai ketentuan serta error handling | 30 |
| 5 | UI/UX & Clean Code | Mobile responsif, bebas bug/error, tata letak rapi, dan efisiensi kode sumber | 15 |
| | **TOTAL** | | **100** |
