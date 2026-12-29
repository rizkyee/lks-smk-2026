const API_BASE_URL = "http://127.0.0.1:8000/api";

function getToken() {
  return localStorage.getItem("lapas_token");
}

function saveSession(loginData) {
  localStorage.setItem("lapas_token", loginData.token);
  localStorage.setItem("lapas_user", JSON.stringify({
    iduser: loginData.iduser,
    name: loginData.name,
    email: loginData.email,
    role: loginData.role,
  }));
}

function getUser() {
  try {
    return JSON.parse(localStorage.getItem("lapas_user") || "null");
  } catch {
    return null;
  }
}

function clearSession() {
  localStorage.removeItem("lapas_token");
  localStorage.removeItem("lapas_user");
}

function escapeHtml(str) {
  if (str === null || str === undefined) return "";
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

async function apiRequest(endpoint, method = "GET", body = null) {
  const options = {
    method,
    headers: {
      "Accept": "application/json",
      "Content-Type": "application/json",
    },
  };

  if (body !== null) {
    options.body = JSON.stringify(body);
  }

  const response = await fetch(`${API_BASE_URL}${endpoint}`, options);
  const data = await response.json();
  return { httpStatus: response.status, data };
}
