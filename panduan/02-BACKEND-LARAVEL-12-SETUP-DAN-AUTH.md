# 02 — Back-End Laravel 12: Setup API, CORS, & Autentikasi Token

**Bobot Penilaian Terkait:** Autentikasi (**15%**)

---

## 1. Setup Laravel 12 untuk REST API

Di Laravel 12, file `routes/api.php` tidak aktif secara default sampai Anda menjalankan perintah instalasi API:

```bash
composer create-project laravel/laravel backend
cd backend
php artisan install:api
```

> Jika di lingkungan lomba **tidak ada internet**, pastikan sudah menyiapkan kerangka Laravel 12 beserta folder `vendor` yang sudah terinstal `install:api` pada H-1 (sesuai kesepakatan Technical Meeting).

### Konfigurasi CORS (Wajib agar HTML/JS bisa mengakses API)
Jalankan publish config CORS jika belum ada:
```bash
php artisan config:publish cors
```
Pastikan `config/cors.php` mengizinkan request dari Front-End:
```php
return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
```

---

## 2. Konsep Token Session (Expired 2 Jam)

Sesuai spesifikasi juknis:
- Peserta membuat logika generate token sendiri (misal `bin2hex(random_bytes(32))` atau `Str::random(60)`).
- Token disimpan ke kolom `users.token` dan batas waktunya ke `users.expired_time` (`now()->addHours(2)`).
- Setiap endpoint yang membutuhkan `token` wajib memvalidasi:
  1. Apakah `token` dikirim dan tidak kosong?
  2. Apakah `token` ditemukan di tabel `users`?
  3. Apakah `expired_time` masih lebih besar dari waktu sekarang (`now()`)?
- Jika tidak valid atau expired, kembalikan **HTTP Status `401`** dengan format JSON:
  ```json
  {
    "status": "00",
    "message": "Token Invalid atau Expired"
  }
  ```

---

## 3. Contoh Helper / Middleware Validasi Token

Anda dapat membuat helper method atau middleware khusus di `app/Http/Middleware/CheckApiToken.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CheckApiToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->input('token');

        if (!$token) {
            return response()->json([
                'status' => '00',
                'message' => 'Token Invalid atau Expired'
            ], 401);
        }

        $user = DB::table('users')->where('token', $token)->first();

        if (!$user || !$user->expired_time || Carbon::now()->gt(Carbon::parse($user->expired_time))) {
            return response()->json([
                'status' => '00',
                'message' => 'Token Invalid atau Expired'
            ], 401);
        }

        // Simpan data user ke request agar bisa dipakai di controller
        $request->attributes->set('auth_user', $user);

        return $next($request);
    }
}
```

Daftarkan alias middleware di `bootstrap/app.php` (Laravel 12):
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'api.token' => \App\Http\Middleware\CheckApiToken::class,
    ]);
})
```

---

## 4. Implementasi 3 Endpoint Autentikasi

Buat `app/Http/Controllers/Api/AuthController.php`:

### A. `[POST] /api/login`
- **Validasi input:** `email` (required), `password` (required).
- **Cek user & password:** `Hash::check($request->password, $user->password)` (pastikan sesuai format hash di database panitia).
- **Sukses (200):** Update `token` dan `expired_time = Carbon::now()->addHours(2)` di tabel `users`, lalu kembalikan:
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
- **Gagal (401):**
  ```json
  {
    "status": "00",
    "message": "Login Gagal, Username or Password Salah"
  }
  ```

### B. `[POST] /api/ceklogin`
- **Input:** `token` (required).
- **Sukses (200):**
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
- **Gagal (401):**
  ```json
  {
    "status": "00",
    "message": "Token Invalid atau Expired"
  }
  ```

### C. `[POST] /api/logout`
- **Input:** `token` (required).
- **Proses:** Cari user berdasarkan `token`. Jika ketemu, set `token = null` dan `expired_time = null`.
- **Sukses (200):**
  ```json
  {
    "status": "01",
    "message": "Logout Berhasil"
  }
  ```
- **Gagal (401):**
  ```json
  {
    "status": "00",
    "message": "Logout Gagal, Invalid Token"
  }
  ```

---

## 5. Daftarkan Route di `routes/api.php`

```php
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/ceklogin', [AuthController::class, 'cekLogin']);
Route::post('/logout', [AuthController::class, 'logout']);
```
