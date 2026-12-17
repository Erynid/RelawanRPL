CREATE DATABASE IF NOT EXISTS db_relawan;
USE db_relawan;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('relawan', 'koordinator', 'admin') NOT NULL DEFAULT 'relawan',
    status_aktif TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    kuota INT NOT NULL,
    status ENUM('Dibuka', 'Ditutup', 'Berjalan', 'Selesai') NOT NULL DEFAULT 'Dibuka'
);

CREATE TABLE pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kegiatan INT NOT NULL,
    id_user INT NOT NULL,
    status_hadir ENUM('Belum Dicek', 'Hadir', 'Tidak Hadir') NOT NULL DEFAULT 'Belum Dicek',
    UNIQUE KEY unik_pendaftaran (id_kegiatan, id_user),
    FOREIGN KEY (id_kegiatan) REFERENCES kegiatan(id) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE tugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pendaftaran INT NOT NULL,
    deskripsi_tugas VARCHAR(200) NOT NULL,
    status_tugas ENUM('Belum Mulai', 'Berjalan', 'Selesai') NOT NULL DEFAULT 'Belum Mulai',
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id) ON DELETE CASCADE
);

-- Data Contoh Awal (Password semua akun: 123456)
INSERT INTO users (nama, email, password, role, status_aktif) VALUES
('Admin Sistem', 'admin@relawan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1),
('Koordinator Lapangan', 'koor@relawan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'koordinator', 1),
('Muhammad Dzakir Dzakwan', 'dzakir@relawan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'relawan', 1),
('Relawan Kedua', 'relawan2@relawan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'relawan', 1);

INSERT INTO kegiatan (judul, tanggal, lokasi, kuota, status) VALUES
('Aksi Bersih Pantai Amal', '2026-12-15', 'Pantai Amal Lama, Tarakan', 15, 'Dibuka'),
('Bakti Sosial dan Cek Kesehatan Gratis', '2026-12-20', 'Aula Kelurahan Karang Anyar', 10, 'Dibuka'),
('Penanaman 200 Bibit Mangrove', '2026-12-27', 'Kawasan Konservasi Mangrove Tarakan', 2, 'Dibuka');

INSERT INTO pendaftaran (id_kegiatan, id_user, status_hadir) VALUES
(1, 3, 'Hadir'),
(3, 4, 'Belum Dicek');

INSERT INTO tugas (id_pendaftaran, deskripsi_tugas, status_tugas) VALUES
(1, 'Koordinasi titik kumpul dan pembagian kantong sampah', 'Selesai'),
(2, 'Persiapan bibit mangrove di posko utama', 'Berjalan');
