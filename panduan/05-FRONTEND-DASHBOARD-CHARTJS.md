# 05 — Front-End Dashboard: Grafik Bar & Pie dengan Chart.js

**Bobot Penilaian Terkait:** Visualisasi Data / Infografis (**30%**) & UI/UX (**15%**)

---

## 1. Fitur Wajib Halaman Dashboard

- Terproteksi oleh pengecekan login (`protectPage()`).
- Memiliki navigasi yang jelas menuju halaman **Laporan Kerusakan** (`laporan.html`) dan tombol **Logout**.
- Menampilkan **2 Grafik secara real-time** dari database:
  1. **Grafik Bar (Batang):** Rekap Laporan Kerusakan Per Bulan dari `GET /api/getbymonth`.
  2. **Grafik Pie (Lingkaran):** Rekap Laporan Kerusakan Berdasarkan Status (`MENUNGGU`, `DIPROSES`, `SELESAI`) dari `GET /api/getbystatus`.
- Menangani kondisi error atau data masih kosong (tidak membuat halaman crash/blank).

---

## 2. Memuat Chart.js di `dashboard.html`

> **Penting untuk kondisi lomba (offline):** Jika tidak ada akses internet saat lomba, pastikan file `chart.umd.min.js` sudah diunduh pada H-1 dan disimpan secara lokal di `frontend/assets/js/chart.umd.min.js`.

```html
<!-- Contoh struktur card grafik di dashboard.html -->
<main class="container">
  <section class="grid-charts">
    <div class="card">
      <h2>Rekap Laporan Per Bulan</h2>
      <p id="monthChartError" class="error-text hidden"></p>
      <div class="chart-wrapper">
        <canvas id="barChartMonth"></canvas>
      </div>
    </div>

    <div class="card">
      <h2>Rekap Laporan Berdasarkan Status</h2>
      <p id="statusChartError" class="error-text hidden"></p>
      <div class="chart-wrapper">
        <canvas id="pieChartStatus"></canvas>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/chart.umd.min.js"></script>
<script src="assets/js/config.js"></script>
<script src="assets/js/auth.js"></script>
<script src="assets/js/dashboard.js"></script>
```

---

## 3. Implementasi Chart.js (`assets/js/dashboard.js`)

```javascript
let monthChartInstance = null;
let statusChartInstance = null;

document.addEventListener("DOMContentLoaded", async () => {
  const isAuth = await protectPage();
  if (!isAuth) return;

  await Promise.all([loadMonthChart(), loadStatusChart()]);
});

async function loadMonthChart() {
  const errorEl = document.getElementById("monthChartError");
  try {
    const { httpStatus, data } = await apiRequest("/getbymonth", "GET");
    if (httpStatus !== 200 || data.status !== "01" || !Array.isArray(data.data)) {
      errorEl.textContent = data.message || "Data laporan per bulan belum tersedia.";
      errorEl.classList.remove("hidden");
      return;
    }

    const labels = data.data.map((item) => item.bulan);
    const values = data.data.map((item) => Number(item.jumlah));

    const ctx = document.getElementById("barChartMonth").getContext("2d");
    if (monthChartInstance) monthChartInstance.destroy();

    monthChartInstance = new Chart(ctx, {
      type: "bar",
      data: {
        labels,
        datasets: [
          {
            label: "Jumlah Laporan",
            data: values,
            backgroundColor: "#2563eb",
            borderRadius: 6,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: { beginAtZero: true, ticks: { precision: 0 } },
        },
      },
    });
  } catch (err) {
    errorEl.textContent = "Gagal memuat data grafik bulanan.";
    errorEl.classList.remove("hidden");
  }
}

async function loadStatusChart() {
  const errorEl = document.getElementById("statusChartError");
  try {
    const { httpStatus, data } = await apiRequest("/getbystatus", "GET");
    if (httpStatus !== 200 || data.status !== "01" || !Array.isArray(data.data)) {
      errorEl.textContent = data.message || "Data laporan berdasarkan status belum tersedia.";
      errorEl.classList.remove("hidden");
      return;
    }

    const colorMap = {
      MENUNGGU: "#f59e0b",
      DIPROSES: "#3b82f6",
      SELESAI: "#10b981",
    };

    const labels = data.data.map((item) => item.status);
    const values = data.data.map((item) => Number(item.jumlah));
    const colors = labels.map((s) => colorMap[s] || "#64748b");

    const ctx = document.getElementById("pieChartStatus").getContext("2d");
    if (statusChartInstance) statusChartInstance.destroy();

    statusChartInstance = new Chart(ctx, {
      type: "pie",
      data: {
        labels,
        datasets: [
          {
            data: values,
            backgroundColor: colors,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
      },
    });
  } catch (err) {
    errorEl.textContent = "Gagal memuat data grafik status.";
    errorEl.classList.remove("hidden");
  }
}
```

---

## 4. Tips CSS Responsif untuk Grafik

Agar Chart.js rapi di desktop maupun mobile:
```css
.grid-charts {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
}

.chart-wrapper {
  position: relative;
  width: 100%;
  height: 320px;
}
```
