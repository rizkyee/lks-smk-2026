CREATE DATABASE IF NOT EXISTS smk_lapas_lks2026;
USE smk_lapas_lks2026;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'ADMIN',
  token VARCHAR(255) NULL,
  expired_time DATETIME NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS reports (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  category_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  location VARCHAR(150) NOT NULL,
  reporter_name VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  priority ENUM('LOW', 'MEDIUM', 'HIGH') NOT NULL,
  status ENUM('MENUNGGU', 'DIPROSES', 'SELESAI') NOT NULL DEFAULT 'MENUNGGU',
  report_date DATE NOT NULL,
  resolution_note TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Akun Demo (password: password123)
INSERT INTO users (id, name, email, password, role, token, expired_time, created_at, updated_at) VALUES
(1, 'Admin Sarpras', 'admin@laporsarpras.sch.id', '$2y$12$dGjMiliiXdifl96bt19LbeLZKqAMHn8fZUufYrehCoqG9lT0dLsYS', 'ADMIN', NULL, NULL, NOW(), NOW())
ON DUPLICATE KEY UPDATE password = VALUES(password);

INSERT INTO categories (id, name, description, created_at, updated_at) VALUES
(1, 'Elektronik', 'Proyektor, AC, kipas angin, audio', NOW(), NOW()),
(2, 'Furnitur', 'Meja, kursi, lemari, papan tulis', NOW(), NOW()),
(3, 'Bangunan', 'Pintu, jendela, atap, lantai, dinding', NOW(), NOW()),
(4, 'Jaringan & IT', 'Wi-Fi, kabel LAN, switch, komputer lab', NOW(), NOW()),
(5, 'Kebersihan & Taman', 'Tempat sampah, saluran air, taman', NOW(), NOW())
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO reports (id, user_id, category_id, title, location, reporter_name, description, priority, status, report_date, resolution_note, created_at, updated_at) VALUES
(1, 1, 1, 'Proyektor tidak menyala', 'Ruang Kelas X RPL 1', 'Siti Rahma', 'Lampu indikator merah berkedip saat tombol power ditekan', 'HIGH', 'DIPROSES', '2026-01-12', 'Sedang dicek bagian kabel daya dan lampu proyektor', NOW(), NOW()),
(2, 1, 2, 'Kursi siswa patah', 'Ruang Kelas XI TKJ 2', 'Budi Santoso', 'Sandaran kursi bagian belakang lepas dan baut hilang', 'MEDIUM', 'SELESAI', '2026-01-20', 'Kursi sudah diganti dengan unit cadangan', NOW(), NOW()),
(3, 1, 4, 'Jaringan lab putus', 'Lab Komputer 1', 'Ahmad Fauzi', 'Seluruh PC di baris A tidak mendapat koneksi internet', 'HIGH', 'MENUNGGU', '2026-02-05', NULL, NOW(), NOW()),
(4, 1, 3, 'Kaca jendela retak', 'Ruang Guru', 'Dewi Lestari', 'Kaca jendela sisi barat retak memanjang', 'LOW', 'MENUNGGU', '2026-03-10', NULL, NOW(), NOW())
ON DUPLICATE KEY UPDATE title = VALUES(title);
