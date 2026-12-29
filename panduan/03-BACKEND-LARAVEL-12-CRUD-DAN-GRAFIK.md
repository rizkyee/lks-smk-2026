# 03 — Back-End Laravel 12: Endpoint Kategori, CRUD Laporan, & Grafik

**Bobot Penilaian Terkait:** CRUD Data (**30%**) & Grafik / Infografis (**30%**)

---

## 1. Daftar Endpoint yang Wajib Dibuat

Tambahkan di `routes/api.php`:

```php
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ReportController;

Route::get('/getkategori', [CategoryController::class, 'index']);
Route::get('/getbymonth', [ReportController::class, 'getByMonth']);
Route::get('/getbystatus', [ReportController::class, 'getByStatus']);

Route::middleware('api.token')->group(function () {
    Route::post('/getrepots', [ReportController::class, 'getReports']);
    Route::post('/getrepot', [ReportController::class, 'getReportDetail']);
    Route::post('/addreport', [ReportController::class, 'store']);
    Route::put('/updatereport', [ReportController::class, 'update']);
    Route::delete('/deletereport', [ReportController::class, 'destroy']);
});
```

> **Penting:** Penulisan `/api/getrepots` dan `/api/getrepot` dipertahankan persis sesuai dokumen juknis (dapat dikonfirmasi ulang saat Technical Meeting).

---

## 2. Endpoint Kategori (`GET /api/getkategori`)

- Query ke tabel `categories` (`id`, `name`).
- Jika kosong, kembalikan `401`:
  ```json
  {
    "status": "00",
    "message": "Data Kategori Tidak Ditemukan"
  }
  ```
- Jika ada, kembalikan `200` (pastikan `id` bertipe string jika mengikuti contoh JSON):
  ```json
  {
    "status": "01",
    "message": "Data Kategori Ditemukan",
    "data": [
      {"id": "1", "name": "Elektronik"},
      {"id": "2", "name": "Furnitur"}
    ],
    "jumlah": 2
  }
  ```

---

## 3. Endpoint CRUD Laporan Kerusakan

### A. `[POST] /api/getrepots` (List + Filter Rentang Tanggal)
- **Validasi:** `start_date` & `end_date` wajib format `yyyy-mm-dd`. Jika tidak lengkap, kembalikan `401`:
  ```json
  { "status": "00", "message": "Range Tanggal Tidak Lengkap" }
  ```
- **Query JOIN:**
  ```php
  $reports = DB::table('reports')
      ->join('users', 'reports.user_id', '=', 'users.id')
      ->join('categories', 'reports.category_id', '=', 'categories.id')
      ->select(
          DB::raw('CAST(reports.id AS CHAR) as id'),
          'users.name as user',
          'categories.name as category',
          'reports.title',
          'reports.location',
          'reports.reporter_name',
          'reports.description',
          'reports.priority',
          'reports.status',
          'reports.report_date',
          'reports.resolution_note'
      )
      ->whereBetween('reports.report_date', [$request->start_date, $request->end_date])
      ->orderByDesc('reports.id')
      ->get();
  ```
- Format `report_date` ke bentuk `"12 Jan 2026"` (`Carbon::parse($row->report_date)->format('d M Y')`) saat memetakan response.
- Jika data kosong, kembalikan `401`: `{ "status": "00", "message": "Data Tidak Ditemukan" }`.
- Jika ada, kembalikan `200` beserta `"jumlah": count($data)`.

### B. `[POST] /api/getrepot` (Detail Laporan by ID)
- **Validasi:** Jika `id` tidak dikirim, kembalikan `401`: `{ "status": "00", "message": "Parameter ID Tidak Tersedia" }`.
- Gunakan query JOIN yang sama dengan `where('reports.id', $request->id)` dan kembalikan array di dalam `"data": [ ... ]`.
- Jika tidak ditemukan, kembalikan `401`: `{ "status": "00", "message": "Data Tidak Ditemukan" }`.

### C. `[POST] /api/addreport` (Tambah Laporan)
- **Validasi:** `category_id`, `title` (max 150), `location` (max 150), `reporter_name` (max 100), `description`, `priority` (`LOW|MEDIUM|HIGH`), `status` (`MENUNGGU`).
- Jika ada parameter kurang/tidak valid, kembalikan `401`: `{ "status": "00", "message": "Parameter Tidak Lengkap" }`.
- **Insert ke `reports`:**
  - `user_id` diambil dari `$request->attributes->get('auth_user')->id`.
  - `report_date` otomatis tanggal saat ini (`Carbon::now()->format('Y-m-d')`).
  - `resolution_note` otomatis `null`.
- **Sukses (200):** `{ "status": "01", "message": "Data Laporan Kerusakan Berhasil di Tambahkan" }`.
- **Gagal (401):** `{ "status": "00", "message": "Data Laporan Kerusakan Gagal di Tambahkan" }`.

### D. `[PUT] /api/updatereport` (Update Laporan)
- **Validasi:** `report_id`, `category_id`, `title` (max 150), `location` (max 150), `reporter_name` (max 100), `description`, `priority` (`LOW|MEDIUM|HIGH`), `status` (`MENUNGGU|DIPROSES|SELESAI`), `resolution_note` (opsional).
- Jika kurang lengkap, kembalikan `401`: `{ "status": "00", "message": "Parameter Tidak Lengkap" }`.
- Update baris berdasarkan `report_id`.
- **Sukses (200):** `{ "status": "01", "message": "Data Laporan Kerusakan Berhasil di Update" }`.
- **Gagal (401):** `{ "status": "00", "message": "Data Laporan Kerusakan Gagal di Update" }`.

### E. `[DELETE] /api/deletereport` (Hapus Laporan)
- **Validasi:** Jika `report_id` tidak ada atau tidak ditemukan di tabel `reports`, kembalikan `401`: `{ "status": "00", "message": "Parameter Report ID Tidak Ditemukan" }`.
- **Sukses (200):** `{ "status": "01", "message": "Data Laporan Kerusakan Berhasil di Hapus" }`.
- **Gagal (401):** `{ "status": "00", "message": "Data Laporan Kerusakan Gagal di Hapus" }`.

---

## 4. Endpoint Rekap Grafik (`GET /api/getbymonth` & `GET /api/getbystatus`)

### A. `GET /api/getbymonth`
Mengelompokkan jumlah laporan per bulan (`"Jan 2026"`, `"Feb 2026"`, dst.). Untuk MySQL murni bisa memakai `DATE_FORMAT(report_date, '%b %Y')`, atau agar kompatibel lintas database (MySQL & SQLite), ambil `report_date` lalu kelompokkan di PHP dengan `Carbon::parse($row->report_date)->format('M Y')` (seperti di `ReportController.php`).
- Jika kosong (`$rows->isEmpty()`), kembalikan `401`: `{ "status": "00", "message": "Data Laporan Masih Kosong" }`.
- Jika ada, kembalikan `200` dengan `data` berisi `[{"bulan": "Jan 2026", "jumlah": 4}, ...]` dan `"jumlah": count($data)`.

### B. `GET /api/getbystatus`
Mengelompokkan jumlah laporan berdasarkan `status` (`MENUNGGU`, `DIPROSES`, `SELESAI`):
```php
$rows = DB::table('reports')
    ->selectRaw('status, COUNT(*) as jumlah')
    ->groupBy('status')
    ->get();
```
- Jika kosong, kembalikan `401`: `{ "status": "00", "message": "Data Laporan Masih Kosong" }`.
- Jika ada, kembalikan `200` dengan `data` berisi `[{"status": "MENUNGGU", "jumlah": 5}, ...]`.

---

## 5. Checklist Uji di Postman / Thunder Client

Sebelum lanjut ke Front-End, uji seluruh skenario ini:
1. Header selalu menyertakan `Accept: application/json` dan `Content-Type: application/json`.
2. Uji Login salah (401) & Login benar (200, salin `token`).
3. Uji `ceklogin` dengan token valid (200) & token ngawur (401).
4. Uji `getkategori`, `getbymonth`, `getbystatus`.
5. Uji `addreport` → cek di `getrepots` → `getrepot` → `updatereport` → `deletereport`.
6. Uji `logout` lalu pastikan token lama sudah tidak bisa dipakai lagi (`401`).
