# RelawanID — Sistem Manajemen Kegiatan Relawan

Aplikasi web berbasis PHP & MySQL untuk pengelolaan kegiatan sosial komunitas secara terpusat: mulai dari pendaftaran relawan, penjadwalan kegiatan, pembagian tugas lapangan, pencatatan kehadiran, hingga rekapitulasi kontribusi.

## Informasi Proyek PAS
- **Mata Kuliah:** Rekayasa Perangkat Lunak (`26TJ453025`) — Semester 5 (2026)
- **Program Studi:** Sarjana Teknik Komputer, Fakultas Teknik, Universitas Borneo Tarakan
- **Nama Mahasiswa:** Muhammad Dzakir Dzakwan
- **NPM:** `2440304015` (Akhiran `15` → **Proyek Nomor 15**)
- **Tema:** Tema 3 — Layanan Masyarakat dan Komunitas
- **Judul Proyek:** Sistem Manajemen Kegiatan Relawan

---

## Fitur Utama Berdasarkan Peran

### 1. Relawan (`relawan`)
- Registrasi akun relawan baru dan autentikasi masuk sistem.
- Melihat daftar kegiatan sosial yang tersedia beserta lokasi, tanggal, dan indikator sisa kuota real-time.
- Mendaftar pada kegiatan sosial (dilengkapi validasi pencegah pendaftaran ganda dan penolakan saat kuota penuh).
- Memantau jadwal kegiatan yang diikuti, deskripsi tugas lapangan, progres status tugas, serta riwayat kehadiran.

### 2. Koordinator (`koordinator`)
- Membuat jadwal kegiatan sosial baru (judul, tanggal pelaksanaan, lokasi, dan batas kuota).
- Memantau daftar jadwal kegiatan aktif dan tingkat keterisian kuota peserta.
- Membagikan deskripsi tugas kepada setiap relawan terdaftar, memperbarui status tugas (`Belum Mulai` → `Berjalan` → `Selesai`), serta memvalidasi kehadiran (`Belum Dicek` → `Hadir` / `Tidak Hadir`).

### 3. Administrator (`admin`)
- Memantau metrik ringkasan (total relawan, partisipasi kegiatan, total kehadiran, dan tugas selesai).
- Melihat tabel rekapitulasi kontribusi dan kehadiran seluruh relawan serta mencetak laporan (**Cetak Rekap** / PDF).
- Mengelola status akses pengguna sistem (`Aktif` / `Nonaktif`).

---

## Teknologi & Struktur Direktori
- **Backend:** PHP 7.4+ (Procedural + MySQLi)
- **Database:** MySQL / MariaDB (`db_relawan`)
- **Frontend:** HTML5 Semantik, CSS3 Design System Responsif (`style.css`), Vanilla JavaScript
- **Server Lokal:** Laragon (Apache + MySQL)

```text
relawan/
├── index.php                  # Halaman autentikasi (Login & Registrasi Relawan)
├── dashboard_relawan.php      # Panel fitur utama Relawan
├── dashboard_koordinator.php  # Panel penjadwalan, tugas, dan presensi Koordinator
├── dashboard_admin.php        # Panel rekapitulasi kontribusi, cetak laporan, & manajemen user
├── koneksi.php                # Konfigurasi koneksi MySQL, session, & fungsi helper tampilan
├── logout.php                 # Penghapusan sesi pengguna (Logout)
├── style.css                  # Design tokens, komponen UI responsif, & aturan cetak (@media print)
├── database.sql               # Skema tabel & data awal (seed data)
└── README.md                  # Dokumentasi proyek dan panduan instalasi
```

---

## Cara Menjalankan Aplikasi di Laragon

1. Pastikan folder proyek berada di direktori `C:\laragon\www\relawan` (atau *clone* repositori ini ke dalam `C:\laragon\www\`).
2. Jalankan layanan **Apache** dan **MySQL** melalui aplikasi **Laragon**.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau **HeidiSQL**, lalu impor file [`database.sql`](./database.sql) (otomatis membuat basis data `db_relawan` beserta tabel dan data contoh).
4. Buka peramban (browser) dan akses:
   ```text
   http://localhost/relawan
   ```

---

## Akun Uji Coba (Demo)

Seluruh akun contoh menggunakan kata sandi: **`123456`**

| Peran | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Administrator** | `admin@relawan.id` | `123456` |
| **Koordinator** | `koor@relawan.id` | `123456` |
| **Relawan 1** | `dzakir@relawan.id` | `123456` |
| **Relawan 2** | `relawan2@relawan.id` | `123456` |
