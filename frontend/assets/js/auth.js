const loginForm = document.getElementById("loginForm");
const loginError = document.getElementById("loginError");

if (loginForm) {
  // Jika sudah punya token valid, langsung arahkan ke dashboard
  (async () => {
    const token = getToken();
    if (!token) return;
    try {
      const { httpStatus, data } = await apiRequest("/ceklogin", "POST", { token });
      if (httpStatus === 200 && data.status === "01") {
        window.location.href = "dashboard.html";
      } else {
        clearSession();
      }
    } catch {
      // Abaikan jika server belum menyala
    }
  })();

  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    loginError.classList.add("hidden");
    loginError.textContent = "";

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    if (!email || !password) {
      loginError.textContent = "Email dan password wajib diisi.";
      loginError.classList.remove("hidden");
      return;
    }

    const btn = document.getElementById("btnLogin");
    btn.disabled = true;
    btn.textContent = "Memproses...";

    try {
      const { httpStatus, data } = await apiRequest("/login", "POST", { email, password });
      if (httpStatus === 200 && data.status === "01") {
        saveSession(data);
        window.location.href = "dashboard.html";
      } else {
        loginError.textContent = data.message || "Login gagal.";
        loginError.classList.remove("hidden");
      }
    } catch {
      loginError.textContent = "Tidak dapat terhubung ke server API.";
      loginError.classList.remove("hidden");
    } finally {
      btn.disabled = false;
      btn.textContent = "Masuk";
    }
  });
}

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

    const userBadge = document.getElementById("navUserName");
    if (userBadge) {
      userBadge.textContent = data.name || "Admin";
    }
    return true;
  } catch {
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
    } catch {
      // Tetap lanjut bersihkan sesi lokal
    }
  }
  clearSession();
  window.location.href = "index.html";
}
