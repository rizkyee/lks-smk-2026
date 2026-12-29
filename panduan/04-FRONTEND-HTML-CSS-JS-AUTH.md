# 04 — Front-End HTML + CSS + JS: Konfigurasi, Login, & Proteksi Route

**Bobot Penilaian Terkait:** Autentikasi (**15%**) & UI/UX Clean Code (**15%**)

---

## 1. Struktur File Front-End

```text
frontend/
├── index.html          # Halaman Login
├── dashboard.html      # Halaman Dashboard (Grafik)
├── laporan.html        # Halaman Laporan Kerusakan (CRUD)
└── assets/
    ├── css/
    │   └── style.css   # Styling responsif (Desktop & Mobile)
    └── js/
        ├── config.js   # Base URL API & helper fetch
        ├── auth.js     # Logika Login, Cek Login, Logout
        ├── dashboard.js
        └── laporan.js
```

---

## 2. Helper Konfigurasi & Fetch (`assets/js/config.js`)

Buat satu helper terpusat agar tidak menulis ulang `headers` dan pengecekan `401` di setiap file:

```javascript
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

function clearSession() {
  localStorage.removeItem("lapas_token");
  localStorage.removeItem("lapas_user");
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
```

---

## 3. Halaman Login (`index.html`)

### Fitur Wajib Sesuai Juknis
- Form input `email` dan `password`.
- Menampilkan pesan kesalahan validasi jika salah satu isian tidak diisi.
- Menampilkan pesan kesalahan sesuai respons API (contoh: `"Login Gagal, Username or Password Salah"`).
- Jika login berhasil (`status === "01"`), simpan token & data user, lalu **redirect ke `dashboard.html`**.
- Jika user sudah memiliki token valid saat membuka `index.html`, langsung arahkan ke `dashboard.html`.

### Contoh Logika Submit Login (`assets/js/auth.js`)

```javascript
const loginForm = document.getElementById("loginForm");
const errorBox = document.getElementById("loginError");

if (loginForm) {
  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    errorBox.textContent = "";
    errorBox.classList.add("hidden");

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    if (!email || !password) {
      errorBox.textContent = "Email dan password wajib diisi.";
      errorBox.classList.remove("hidden");
      return;
    }

    try {
      const { httpStatus, data } = await apiRequest("/login", "POST", { email, password });
      if (httpStatus === 200 && data.status === "01") {
        saveSession(data);
        window.location.href = "dashboard.html";
      } else {
        errorBox.textContent = data.message || "Login gagal.";
        errorBox.classList.remove("hidden");
      }
    } catch (err) {
      errorBox.textContent = "Gagal terhubung ke server API.";
      errorBox.classList.remove("hidden");
    }
  });
}
```

---

## 4. Proteksi Route & Logout (Untuk `dashboard.html` & `laporan.html`)

Setiap halaman selain `index.html` **wajib** mengecek token saat halaman dimuat:

```javascript
async function protectPage() {
  const token = getToken();
  if (!token) {
    window.location.href = "index.html";
    return false;
  }

  try {
    const { httpStatus, data } = await apiRequest("/ceklogin", "POST", { token });
    if (httpStatus !== 200 || data.status !== "01") {
      clearSession();
      window.location.href = "index.html";
      return false;
    }
    return true;
  } catch (err) {
    clearSession();
    window.location.href = "index.html";
    return false;
  }
}

async function handleLogout() {
  const token = getToken();
  if (token) {
    try {
      await apiRequest("/logout", "POST", { token });
    } catch (_) {}
  }
  clearSession();
  window.location.href = "index.html";
}
```

> **Catatan:** Pastikan juga jika ada request CRUD yang mengembalikan status `401` dengan pesan `"Token Invalid atau Expired"`, Front-End otomatis memanggil `clearSession()` dan mengarahkan ke `index.html`.
