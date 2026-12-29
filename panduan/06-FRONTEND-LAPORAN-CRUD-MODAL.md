# 06 — Front-End Laporan Kerusakan: Tabel, Filter, Pagination, & Modal CRUD

**Bobot Penilaian Terkait:** Create, Read, Update, Delete (**30%**) & UI/UX (**15%**)

---

## 1. Fitur Wajib Halaman Laporan (`laporan.html`)

1. **Proteksi Halaman:** Cek login (`protectPage()`) saat halaman dimuat.
2. **Filter Rentang Tanggal:** Input `start_date` dan `end_date` (`yyyy-mm-dd`) untuk memanggil `POST /api/getrepots`.
3. **Pencarian & Pagination Tabel:** Bisa ditulis dengan Vanilla JS pada data hasil `getrepots` (pencarian teks judul/lokasi/pelapor + tombol Previous/Next & nomor halaman) atau library tabel seperti DataTables.
4. **Detail Laporan:** Tombol/aksi melihat detail laporan melalui `POST /api/getrepot`.
5. **Form Tambah & Edit WAJIB Berupa Modal:**
   - **Tambah (`POST /api/addreport`):** Input `category_id` (diambil dari `GET /api/getkategori`), `title`, `location`, `reporter_name`, `description`, `priority` (`LOW|MEDIUM|HIGH`), dan `status` (otomatis `MENUNGGU`).
   - **Edit (`PUT /api/updatereport`):** Mengisi form modal dengan data laporan terpilih (`report_id`), ditambah pilihan `status` (`MENUNGGU|DIPROSES|SELESAI`) dan `resolution_note` (opsional).
6. **Hapus dengan Dialog Konfirmasi (`DELETE /api/deletereport`):** Wajib menampilkan dialog konfirmasi sebelum mengeksekusi penghapusan data.

---

## 2. Alur Logika JavaScript (`assets/js/laporan.js`)

### A. State Data untuk Pencarian & Pagination (Vanilla JS)

```javascript
let allReports = [];
let filteredReports = [];
let currentPage = 1;
const rowsPerPage = 5;

function applySearchAndRender() {
  const keyword = document.getElementById("searchInput").value.trim().toLowerCase();
  filteredReports = allReports.filter((item) =>
    item.title.toLowerCase().includes(keyword) ||
    item.location.toLowerCase().includes(keyword) ||
    item.reporter_name.toLowerCase().includes(keyword) ||
    item.category.toLowerCase().includes(keyword) ||
    item.status.toLowerCase().includes(keyword)
  );
  currentPage = 1;
  renderTable();
}

function renderTable() {
  const tbody = document.getElementById("reportTableBody");
  const start = (currentPage - 1) * rowsPerPage;
  const pageData = filteredReports.slice(start, start + rowsPerPage);

  if (pageData.length === 0) {
    tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;">Data tidak ditemukan.</td></tr>`;
    renderPagination();
    return;
  }

  tbody.innerHTML = pageData.map((row, idx) => `
    <tr>
      <td>${start + idx + 1}</td>
      <td>${escapeHtml(row.title)}</td>
      <td>${escapeHtml(row.category)}</td>
      <td>${escapeHtml(row.location)}</td>
      <td>${escapeHtml(row.reporter_name)}</td>
      <td><span class="badge">${escapeHtml(row.priority)}</span></td>
      <td><span class="badge">${escapeHtml(row.status)}</span></td>
      <td>${escapeHtml(row.report_date)}</td>
      <td>
        <button onclick="openDetailModal('${row.id}')">Detail</button>
        <button onclick="openEditModal('${row.id}')">Edit</button>
        <button onclick="openDeleteModal('${row.id}', '${escapeHtml(row.title)}')">Hapus</button>
      </td>
    </tr>
  `).join("");

  renderPagination();
}
```

> **Keamanan XSS:** Selalu buat fungsi `escapeHtml(str)` saat merender teks dari database ke `innerHTML`.

### B. Memuat Laporan Berdasarkan Rentang Tanggal (`POST /api/getrepots`)

```javascript
async function fetchReports() {
  const token = getToken();
  const startDate = document.getElementById("startDate").value;
  const endDate = document.getElementById("endDate").value;

  const { httpStatus, data } = await apiRequest("/getrepots", "POST", {
    token,
    start_date: startDate,
    end_date: endDate,
  });

  if (httpStatus === 401 && data.message?.toLowerCase().includes("token")) {
    clearSession();
    window.location.href = "index.html";
    return;
  }

  if (httpStatus === 200 && data.status === "01") {
    allReports = data.data || [];
  } else {
    allReports = [];
    showPageAlert(data.message || "Data Tidak Ditemukan", "warning");
  }
  applySearchAndRender();
}
```

### C. Modal Tambah & Edit (Satu Modal atau Dua Modal)

Tips agar kode tetap bersih (*clean code*) dan cepat dikerjakan:
- Gunakan **1 Modal Form** (`#reportModal`) dengan `<input type="hidden" id="reportId">`.
- Jika `reportId` kosong → mode **Tambah** (`POST /api/addreport`):
  - `status` dikunci/diset `"MENUNGGU"`, field `resolution_note` disembunyikan.
- Jika `reportId` terisi → mode **Edit** (`PUT /api/updatereport`):
  - Ambil data terbaru via `POST /api/getrepot` (atau dari state), tampilkan dropdown `status` (`MENUNGGU`, `DIPROSES`, `SELESAI`) dan textarea `resolution_note`.
- Validasi panjang teks di HTML & JS sesuai spesifikasi API:
  - `title`: max 150 karakter
  - `location`: max 150 karakter
  - `reporter_name`: max 100 karakter

### D. Dialog Konfirmasi Hapus

Gunakan Modal Konfirmasi sederhana (`#deleteModal`) yang menampilkan judul laporan yang akan dihapus, dengan tombol **Batal** dan **Ya, Hapus**. Saat dikonfirmasi, panggil:
```javascript
await apiRequest("/deletereport", "DELETE", {
  token: getToken(),
  report_id: selectedDeleteId,
});
```
Setelah sukses (`status === "01"`), tutup modal, tampilkan pesan sukses, dan panggil `fetchReports()` untuk menyegarkan tabel.

---

## 3. Tips CSS Responsif Tabel di Layar Mobile

Bungkus `<table>` di dalam `<div class="table-responsive">`:
```css
.table-responsive {
  width: 100%;
  overflow-x: auto;
}
```
Dengan cara ini tabel tidak merusak tata letak saat juri menguji tampilan pada ukuran layar mobile.
