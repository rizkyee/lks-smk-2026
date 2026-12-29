let monthChartInstance = null;
let statusChartInstance = null;

document.addEventListener("DOMContentLoaded", async () => {
  const isAuth = await protectPage();
  if (!isAuth) return;

  await Promise.all([loadMonthChart(), loadStatusChart()]);
});

async function loadMonthChart() {
  const errorEl = document.getElementById("monthChartError");
  errorEl.classList.add("hidden");

  try {
    const { httpStatus, data } = await apiRequest("/getbymonth", "GET");
    if (httpStatus !== 200 || data.status !== "01" || !Array.isArray(data.data) || data.data.length === 0) {
      errorEl.textContent = data.message || "Data laporan masih kosong.";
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
            backgroundColor: "#1d4ed8",
            borderRadius: 4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: { precision: 0 },
          },
        },
      },
    });
  } catch {
    errorEl.textContent = "Gagal memuat data grafik per bulan.";
    errorEl.classList.remove("hidden");
  }
}

async function loadStatusChart() {
  const errorEl = document.getElementById("statusChartError");
  errorEl.classList.add("hidden");

  try {
    const { httpStatus, data } = await apiRequest("/getbystatus", "GET");
    if (httpStatus !== 200 || data.status !== "01" || !Array.isArray(data.data) || data.data.length === 0) {
      errorEl.textContent = data.message || "Data laporan masih kosong.";
      errorEl.classList.remove("hidden");
      return;
    }

    const colorMap = {
      MENUNGGU: "#d97706",
      DIPROSES: "#2563eb",
      SELESAI: "#059669",
    };

    const labels = data.data.map((item) => item.status);
    const values = data.data.map((item) => Number(item.jumlah));
    const colors = labels.map((status) => colorMap[status] || "#64748b");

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
  } catch {
    errorEl.textContent = "Gagal memuat data grafik berdasarkan status.";
    errorEl.classList.remove("hidden");
  }
}
