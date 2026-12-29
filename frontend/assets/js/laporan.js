let categoriesList = [];
let allReports = [];
let filteredReports = [];
let currentPage = 1;
const rowsPerPage = 5;
let deleteTargetId = null;

document.addEventListener("DOMContentLoaded", async () => {
  const isAuth = await protectPage();
  if (!isAuth) return;

  // Set default rentang tanggal tahun berjalan
  const year = new Date().getFullYear();
  document.getElementById("startDate").value = `${year}-01-01`;
  document.getElementById("endDate").value = `${year}-12-31`;

  await loadCategories();
  await fetchReports();

  document.getElementById("btnFilter").addEventListener("click", fetchReports);
  document.getElementById("searchInput").addEventListener("input", applySearchAndRender);
  document.getElementById("btnOpenAdd").addEventListener("click", openAddModal);
  document.getElementById("reportForm").addEventListener("submit", handleSaveReport);
  document.getElementById("btnConfirmDelete").addEventListener("click", handleDeleteReport);
});

function showPageAlert(message, type = "success") {
  const el = document.getElementById("pageAlert");
  el.className = `alert alert-${type}`;
  el.textContent = message;
  el.classList.remove("hidden");
}

function hidePageAlert() {
  document.getElementById("pageAlert").classList.add("hidden");
}

function handleUnauthorized(httpStatus, data) {
  if (httpStatus === 401 && data && typeof data.message === "string" && data.message.toLowerCase().includes("token")) {
    clearSession();
    window.location.href = "index.html";
    return true;
  }
  return false;
}

async function loadCategories() {
  try {
    const { httpStatus, data } = await apiRequest("/getkategori", "GET");
    if (httpStatus === 200 && data.status === "01" && Array.isArray(data.data)) {
      categoriesList = data.data;
      const select = document.getElementById("categoryId");
      select.innerHTML = `<option value="">-- Pilih Kategori --</option>` +
        categoriesList.map((cat) => `<option value="${escapeHtml(cat.id)}">${escapeHtml(cat.name)}</option>`).join("");
    }
  } catch {
    showPageAlert("Gagal memuat daftar kategori.", "error");
  }
}

async function fetchReports() {
  hidePageAlert();
  const startDate = document.getElementById("startDate").value;
  const endDate = document.getElementById("endDate").value;

  if (!startDate || !endDate) {
    showPageAlert("Silakan pilih tanggal mulai dan tanggal akhir.", "warning");
    return;
  }

  try {
    const { httpStatus, data } = await apiRequest("/getrepots", "POST", {
      token: getToken(),
      start_date: startDate,
      end_date: endDate,
    });

    if (handleUnauthorized(httpStatus, data)) return;

    if (httpStatus === 200 && data.status === "01") {
      allReports = data.data || [];
    } else {
      allReports = [];
      showPageAlert(data.message || "Data Tidak Ditemukan", "warning");
    }
  } catch {
    allReports = [];
    showPageAlert("Gagal memuat data laporan dari server.", "error");
  }

  applySearchAndRender();
}

function applySearchAndRender() {
  const keyword = document.getElementById("searchInput").value.trim().toLowerCase();
  filteredReports = allReports.filter((row) =>
    row.title.toLowerCase().includes(keyword) ||
    row.category.toLowerCase().includes(keyword) ||
    row.location.toLowerCase().includes(keyword) ||
    row.reporter_name.toLowerCase().includes(keyword) ||
    row.status.toLowerCase().includes(keyword)
  );
  currentPage = 1;
  renderTable();
}

function renderTable() {
  const tbody = document.getElementById("reportTableBody");
  const start = (currentPage - 1) * rowsPerPage;
  const pageData = filteredReports.slice(start, start + rowsPerPage);

  if (pageData.length === 0) {
    tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;">Tidak ada data laporan.</td></tr>`;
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
      <td><span class="badge badge-${escapeHtml(row.priority)}">${escapeHtml(row.priority)}</span></td>
      <td><span class="badge badge-${escapeHtml(row.status)}">${escapeHtml(row.status)}</span></td>
      <td>${escapeHtml(row.report_date)}</td>
      <td class="action-cell">
        <button type="button" class="btn btn-sm btn-secondary" onclick="openDetailModal('${escapeHtml(row.id)}')">Detail</button>
        <button type="button" class="btn btn-sm btn-warning" onclick="openEditModal('${escapeHtml(row.id)}')">Edit</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="openDeleteModal('${escapeHtml(row.id)}', '${escapeHtml(row.title)}')">Hapus</button>
      </td>
    </tr>
  `).join("");

  renderPagination();
}

function renderPagination() {
  const container = document.getElementById("paginationContainer");
  const totalPages = Math.ceil(filteredReports.length / rowsPerPage);

  if (totalPages <= 1) {
    container.innerHTML = "";
    return;
  }

  let html = `<button type="button" ${currentPage === 1 ? "disabled" : ""} onclick="goToPage(${currentPage - 1})">Prev</button>`;
  for (let i = 1; i <= totalPages; i++) {
    html += `<button type="button" class="${i === currentPage ? "active" : ""}" onclick="goToPage(${i})">${i}</button>`;
  }
  html += `<button type="button" ${currentPage === totalPages ? "disabled" : ""} onclick="goToPage(${currentPage + 1})">Next</button>`;
  container.innerHTML = html;
}

function goToPage(page) {
  currentPage = page;
  renderTable();
}

function openAddModal() {
  document.getElementById("reportModalTitle").textContent = "Tambah Laporan Kerusakan";
  document.getElementById("reportId").value = "";
  document.getElementById("reportForm").reset();
  document.getElementById("editOnlyFields").classList.add("hidden");
  document.getElementById("modalAlert").classList.add("hidden");
  document.getElementById("reportModal").classList.remove("hidden");
}

async function openEditModal(id) {
  document.getElementById("modalAlert").classList.add("hidden");

  try {
    const { httpStatus, data } = await apiRequest("/getrepot", "POST", {
      token: getToken(),
      id,
    });

    if (handleUnauthorized(httpStatus, data)) return;

    if (httpStatus !== 200 || data.status !== "01" || !data.data || !data.data[0]) {
      showPageAlert(data.message || "Data laporan tidak ditemukan.", "error");
      return;
    }

    const row = data.data[0];
    document.getElementById("reportModalTitle").textContent = "Edit Laporan Kerusakan";
    document.getElementById("reportId").value = row.id;

    const matchedCat = categoriesList.find((c) => c.name === row.category);
    document.getElementById("categoryId").value = matchedCat ? matchedCat.id : "";
    document.getElementById("title").value = row.title;
    document.getElementById("location").value = row.location;
    document.getElementById("reporterName").value = row.reporter_name;
    document.getElementById("description").value = row.description;
    document.getElementById("priority").value = row.priority;
    document.getElementById("status").value = row.status;
    document.getElementById("resolutionNote").value = row.resolution_note || "";

    document.getElementById("editOnlyFields").classList.remove("hidden");
    document.getElementById("reportModal").classList.remove("hidden");
  } catch {
    showPageAlert("Gagal mengambil data laporan untuk diedit.", "error");
  }
}

function closeReportModal() {
  document.getElementById("reportModal").classList.add("hidden");
}

async function handleSaveReport(e) {
  e.preventDefault();
  const modalAlert = document.getElementById("modalAlert");
  modalAlert.classList.add("hidden");

  const reportId = document.getElementById("reportId").value;
  const categoryId = document.getElementById("categoryId").value;
  const title = document.getElementById("title").value.trim();
  const location = document.getElementById("location").value.trim();
  const reporterName = document.getElementById("reporterName").value.trim();
  const description = document.getElementById("description").value.trim();
  const priority = document.getElementById("priority").value;

  if (!categoryId || !title || !location || !reporterName || !description || !priority) {
    modalAlert.textContent = "Semua field wajib diisi.";
    modalAlert.classList.remove("hidden");
    return;
  }

  const isEdit = reportId !== "";
  const endpoint = isEdit ? "/updatereport" : "/addreport";
  const method = isEdit ? "PUT" : "POST";
  const payload = {
    token: getToken(),
    category_id: categoryId,
    title,
    location,
    reporter_name: reporterName,
    description,
    priority,
    status: isEdit ? document.getElementById("status").value : "MENUNGGU",
  };

  if (isEdit) {
    payload.report_id = reportId;
    payload.resolution_note = document.getElementById("resolutionNote").value.trim();
  }

  try {
    const { httpStatus, data } = await apiRequest(endpoint, method, payload);
    if (handleUnauthorized(httpStatus, data)) return;

    if (httpStatus === 200 && data.status === "01") {
      closeReportModal();
      showPageAlert(data.message, "success");
      await fetchReports();
    } else {
      modalAlert.textContent = data.message || "Gagal menyimpan data.";
      modalAlert.classList.remove("hidden");
    }
  } catch {
    modalAlert.textContent = "Gagal terhubung ke server API.";
    modalAlert.classList.remove("hidden");
  }
}

async function openDetailModal(id) {
  try {
    const { httpStatus, data } = await apiRequest("/getrepot", "POST", {
      token: getToken(),
      id,
    });

    if (handleUnauthorized(httpStatus, data)) return;

    if (httpStatus !== 200 || data.status !== "01" || !data.data || !data.data[0]) {
      showPageAlert(data.message || "Detail laporan tidak ditemukan.", "error");
      return;
    }

    const row = data.data[0];
    document.getElementById("detailContent").innerHTML = `
      <table style="margin-bottom:0;">
        <tr><th style="width:150px;">Judul</th><td>${escapeHtml(row.title)}</td></tr>
        <tr><th>Kategori</th><td>${escapeHtml(row.category)}</td></tr>
        <tr><th>Lokasi</th><td>${escapeHtml(row.location)}</td></tr>
        <tr><th>Pelapor</th><td>${escapeHtml(row.reporter_name)}</td></tr>
        <tr><th>Prioritas</th><td>${escapeHtml(row.priority)}</td></tr>
        <tr><th>Status</th><td>${escapeHtml(row.status)}</td></tr>
        <tr><th>Tanggal</th><td>${escapeHtml(row.report_date)}</td></tr>
        <tr><th>Deskripsi</th><td>${escapeHtml(row.description)}</td></tr>
        <tr><th>Catatan Penanganan</th><td>${escapeHtml(row.resolution_note || "-")}</td></tr>
        <tr><th>Petugas</th><td>${escapeHtml(row.user)}</td></tr>
      </table>
    `;
    document.getElementById("detailModal").classList.remove("hidden");
  } catch {
    showPageAlert("Gagal memuat detail laporan.", "error");
  }
}

function closeDetailModal() {
  document.getElementById("detailModal").classList.add("hidden");
}

function openDeleteModal(id, title) {
  deleteTargetId = id;
  document.getElementById("deleteConfirmText").textContent =
    `Apakah Anda yakin ingin menghapus laporan "${title}"?`;
  document.getElementById("deleteModal").classList.remove("hidden");
}

function closeDeleteModal() {
  deleteTargetId = null;
  document.getElementById("deleteModal").classList.add("hidden");
}

async function handleDeleteReport() {
  if (!deleteTargetId) return;

  try {
    const { httpStatus, data } = await apiRequest("/deletereport", "DELETE", {
      token: getToken(),
      report_id: deleteTargetId,
    });

    if (handleUnauthorized(httpStatus, data)) return;

    closeDeleteModal();
    if (httpStatus === 200 && data.status === "01") {
      showPageAlert(data.message, "success");
      await fetchReports();
    } else {
      showPageAlert(data.message || "Gagal menghapus laporan.", "error");
    }
  } catch {
    closeDeleteModal();
    showPageAlert("Gagal terhubung ke server API.", "error");
  }
}
