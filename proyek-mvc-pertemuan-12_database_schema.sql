-- Struktur Database Proyek Sistem Manajemen Kelas (Lab Pertemuan 11)
CREATE DATABASE IF NOT EXISTS manajemen_kelas_pbo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE manajemen_kelas_pbo;

CREATE TABLE IF NOT EXISTS pengguna (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) DEFAULT NULL,
    peran ENUM('siswa', 'guru') NOT NULL DEFAULT 'siswa',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(60) NOT NULL,
    kapasitas_maksimal INT NOT NULL DEFAULT 2,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pengguna_id INT DEFAULT NULL,
    kelas_id INT DEFAULT NULL,
    nis VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) DEFAULT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_siswa_pengguna FOREIGN KEY (pengguna_id)
        REFERENCES pengguna(id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_siswa_kelas FOREIGN KEY (kelas_id)
        REFERENCES kelas(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pertemuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kelas_id INT NOT NULL,
    tanggal DATE NOT NULL,
    topik VARCHAR(150) NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pertemuan_kelas FOREIGN KEY (kelas_id)
        REFERENCES kelas(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data awal
INSERT INTO kelas (id, nama_kelas, kapasitas_maksimal) VALUES
(1, 'Kelas A', 2)
ON DUPLICATE KEY UPDATE nama_kelas = VALUES(nama_kelas);

INSERT INTO siswa (id, kelas_id, nis, nama, email) VALUES
(1, 1, 'S001', 'Andi', 'andi@sekolah.sch.id')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);
