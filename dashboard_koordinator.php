<?php
require 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'koordinator') {
    header("Location: index.php");
    exit;
}

$pesan = "";

if (isset($_POST['tambah_kegiatan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $kuota = (int)$_POST['kuota'];

    mysqli_query($conn, "INSERT INTO kegiatan (judul, tanggal, lokasi, kuota) VALUES ('$judul', '$tanggal', '$lokasi', $kuota)");
    $pesan = "Kegiatan baru berhasil ditambahkan.";
}

if (isset($_POST['simpan_tugas'])) {
    $id_pendaftaran = (int)$_POST['id_pendaftaran'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi_tugas']);
    $status_tugas = mysqli_real_escape_string($conn, $_POST['status_tugas']);
    $status_hadir = mysqli_real_escape_string($conn, $_POST['status_hadir']);

    mysqli_query($conn, "UPDATE pendaftaran SET status_hadir='$status_hadir' WHERE id=$id_pendaftaran");

    $cek_t = mysqli_query($conn, "SELECT id FROM tugas WHERE id_pendaftaran=$id_pendaftaran");
    if (mysqli_num_rows($cek_t) > 0) {
        mysqli_query($conn, "UPDATE tugas SET deskripsi_tugas='$deskripsi', status_tugas='$status_tugas' WHERE id_pendaftaran=$id_pendaftaran");
    } else {
        mysqli_query($conn, "INSERT INTO tugas (id_pendaftaran, deskripsi_tugas, status_tugas) VALUES ($id_pendaftaran, '$deskripsi', '$status_tugas')");
    }
    $pesan = "Pembagian tugas, status tugas, dan kehadiran berhasil diperbarui.";
}

if (isset($_POST['ubah_status_kegiatan'])) {
    $id_keg = (int)$_POST['id_kegiatan'];
    $allowed_status = ['Dibuka', 'Ditutup', 'Berjalan', 'Selesai'];
    $status_baru = in_array($_POST['status_kegiatan'] ?? '', $allowed_status, true) ? $_POST['status_kegiatan'] : 'Dibuka';
    mysqli_query($conn, "UPDATE kegiatan SET status='$status_baru' WHERE id=$id_keg");
    $pesan = "Status jadwal kegiatan berhasil diperbarui menjadi " . $status_baru . ".";
}

$kegiatan = mysqli_query($conn, "SELECT k.*, (SELECT COUNT(*) FROM pendaftaran p WHERE p.id_kegiatan = k.id) AS terisi FROM kegiatan k ORDER BY k.tanggal ASC");
$kegiatan_list = mysqli_fetch_all($kegiatan, MYSQLI_ASSOC);

$peserta = mysqli_query($conn, "
    SELECT p.id AS id_pendaftaran, p.status_hadir, u.nama AS nama_relawan, k.judul AS nama_kegiatan, k.tanggal,
           t.deskripsi_tugas, t.status_tugas
    FROM pendaftaran p
    JOIN users u ON p.id_user = u.id
    JOIN kegiatan k ON p.id_kegiatan = k.id
    LEFT JOIN tugas t ON t.id_pendaftaran = p.id
    ORDER BY k.tanggal ASC, u.nama ASC
");
$peserta_list = mysqli_fetch_all($peserta, MYSQLI_ASSOC);

$total_hadir = 0;
$tugas_selesai = 0;
foreach ($peserta_list as $p) {
    if ($p['status_hadir'] === 'Hadir') $total_hadir++;
    if ($p['status_tugas'] === 'Selesai') $tugas_selesai++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Koordinator — RelawanID</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <header class="app-navbar">
        <div class="navbar-inner">
            <a href="dashboard_koordinator.php" class="brand">
                <div class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-name">RelawanID</span>
                    <span class="brand-sub">Panel Koordinator Lapangan</span>
                </div>
            </a>

            <div class="navbar-right">
                <div class="user-pill">
                    <div class="user-avatar" aria-hidden="true"><?= e(initials($_SESSION['user']['nama'])) ?></div>
                    <div class="user-meta">
                        <span class="user-name"><?= e($_SESSION['user']['nama']) ?></span>
                        <span class="role-tag">Koordinator</span>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-danger-outline btn-sm">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Keluar
                </a>
            </div>
        </div>
    </header>

    <main id="main-content" class="container">
        <div class="page-header animate-in">
            <div>
                <h1 class="page-title">Dashboard Koordinator Kegiatan</h1>
                <p class="page-subtitle">Selamat datang, <strong><?= e($_SESSION['user']['nama']) ?></strong>. Kelola jadwal, tugas relawan, dan presensi lapangan.</p>
            </div>
        </div>

        <?php if ($pesan): ?>
        <div class="alert alert-success" role="status" aria-live="polite">
            <div class="alert-content">
                <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span><?= e($pesan) ?></span>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup pemberitahuan">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <?php endif; ?>

        <!-- KPI Summary -->
        <section class="kpi-grid animate-in delay-1" aria-label="Ringkasan Koordinasi">
            <div class="kpi-card">
                <div>
                    <div class="kpi-label">Jadwal Kegiatan</div>
                    <div class="kpi-value"><?= count($kegiatan_list) ?></div>
                    <div class="kpi-sub">Total agenda terdaftar</div>
                </div>
                <div class="kpi-icon teal" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
            </div>

            <div class="kpi-card">
                <div>
                    <div class="kpi-label">Peserta Terdaftar</div>
                    <div class="kpi-value"><?= count($peserta_list) ?></div>
                    <div class="kpi-sub">Penugasan relawan aktif</div>
                </div>
                <div class="kpi-icon sky" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>

            <div class="kpi-card">
                <div>
                    <div class="kpi-label">Relawan Hadir</div>
                    <div class="kpi-value"><?= $total_hadir ?></div>
                    <div class="kpi-sub">Tercatat hadir di lokasi</div>
                </div>
                <div class="kpi-icon green" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>
            </div>

            <div class="kpi-card">
                <div>
                    <div class="kpi-label">Tugas Selesai</div>
                    <div class="kpi-value"><?= $tugas_selesai ?></div>
                    <div class="kpi-sub">Dari <?= count($peserta_list) ?> penugasan</div>
                </div>
                <div class="kpi-icon amber" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                </div>
            </div>
        </section>

        <!-- Create Activity Form -->
        <section class="card animate-in delay-2">
            <div class="card-header">
                <div class="card-title-group">
                    <div class="card-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Buat Jadwal Kegiatan Baru</h2>
                        <p class="card-desc">Tambahkan agenda kegiatan sosial baru agar relawan dapat mendaftar.</p>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <form method="POST" class="form-grid">
                    <div class="col-span-4">
                        <label class="form-label" for="keg-judul">Judul Kegiatan <span class="required-mark">*</span></label>
                        <input class="form-control" type="text" id="keg-judul" name="judul" required placeholder="Contoh: Aksi Bersih Pantai">
                    </div>
                    <div class="col-span-2">
                        <label class="form-label" for="keg-tanggal">Tanggal <span class="required-mark">*</span></label>
                        <input class="form-control" type="date" id="keg-tanggal" name="tanggal" required>
                    </div>
                    <div class="col-span-4">
                        <label class="form-label" for="keg-lokasi">Lokasi Kegiatan <span class="required-mark">*</span></label>
                        <input class="form-control" type="text" id="keg-lokasi" name="lokasi" required placeholder="Contoh: Pantai Amal Lama">
                    </div>
                    <div class="col-span-2">
                        <label class="form-label" for="keg-kuota">Kuota <span class="required-mark">*</span></label>
                        <input class="form-control" type="number" id="keg-kuota" name="kuota" min="1" required placeholder="15">
                    </div>
                    <div class="col-span-12">
                        <button type="submit" name="tambah_kegiatan" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            Tambah Kegiatan
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Assign Tasks & Attendance -->
        <section class="card animate-in delay-3">
            <div class="card-header">
                <div class="card-title-group">
                    <div class="card-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Pembagian Tugas, Status Tugas, dan Kehadiran Relawan</h2>
                        <p class="card-desc">Perbarui deskripsi tugas lapangan dan validasi kehadiran setiap relawan.</p>
                    </div>
                </div>

                <div class="search-box">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="search" class="search-input" data-table-search="tbl-peserta" placeholder="Cari nama relawan atau kegiatan..." aria-label="Cari peserta">
                </div>
            </div>

            <div class="card-body card-body-flush">
                <?php if (empty($peserta_list)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div class="empty-state-title">Belum ada peserta yang mendaftar</div>
                    <div class="empty-state-desc">Relawan yang mendaftar ke kegiatan akan muncul di sini untuk pembagian tugas.</div>
                </div>
                <?php else: ?>
                <div class="table-wrapper">
                    <table id="tbl-peserta">
                        <thead>
                            <tr>
                                <th>Relawan</th>
                                <th>Kegiatan &amp; Tanggal</th>
                                <th>Deskripsi Tugas</th>
                                <th>Status Tugas</th>
                                <th>Kehadiran</th>
                                <th>Simpan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($peserta_list as $p):
                                $fid = "form-tugas-" . (int)$p['id_pendaftaran'];
                            ?>
                            <tr>
                                <td>
                                    <div class="cell-inline-icon">
                                        <span class="user-avatar" aria-hidden="true"><?= e(initials($p['nama_relawan'])) ?></span>
                                        <span class="cell-main"><?= e($p['nama_relawan']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="cell-main"><?= e($p['nama_kegiatan']) ?></div>
                                    <div class="cell-sub tabular-nums"><?= format_tanggal_id($p['tanggal']) ?></div>
                                </td>
                                <td style="min-width: 240px;">
                                    <input
                                        type="text"
                                        form="<?= $fid ?>"
                                        name="deskripsi_tugas"
                                        class="form-control form-control-sm"
                                        value="<?= e($p['deskripsi_tugas']) ?>"
                                        placeholder="Isi tugas relawan"
                                        aria-label="Deskripsi tugas untuk <?= e($p['nama_relawan']) ?>"
                                        required
                                    >
                                </td>
                                <td style="min-width: 140px;">
                                    <select form="<?= $fid ?>" name="status_tugas" class="form-control form-control-sm" aria-label="Status tugas untuk <?= e($p['nama_relawan']) ?>">
                                        <option value="Belum Mulai" <?= $p['status_tugas']=='Belum Mulai'?'selected':'' ?>>Belum Mulai</option>
                                        <option value="Berjalan" <?= $p['status_tugas']=='Berjalan'?'selected':'' ?>>Berjalan</option>
                                        <option value="Selesai" <?= $p['status_tugas']=='Selesai'?'selected':'' ?>>Selesai</option>
                                    </select>
                                </td>
                                <td style="min-width: 140px;">
                                    <select form="<?= $fid ?>" name="status_hadir" class="form-control form-control-sm" aria-label="Kehadiran untuk <?= e($p['nama_relawan']) ?>">
                                        <option value="Belum Dicek" <?= $p['status_hadir']=='Belum Dicek'?'selected':'' ?>>Belum Dicek</option>
                                        <option value="Hadir" <?= $p['status_hadir']=='Hadir'?'selected':'' ?>>Hadir</option>
                                        <option value="Tidak Hadir" <?= $p['status_hadir']=='Tidak Hadir'?'selected':'' ?>>Tidak Hadir</option>
                                    </select>
                                </td>
                                <td>
                                    <form id="<?= $fid ?>" method="POST">
                                        <input type="hidden" name="id_pendaftaran" value="<?= (int)$p['id_pendaftaran'] ?>">
                                        <button type="submit" name="simpan_tugas" class="btn btn-primary btn-sm">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Scheduled Activities Overview -->
        <section class="card animate-in delay-3">
            <div class="card-header">
                <div class="card-title-group">
                    <div class="card-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Daftar Jadwal &amp; Status Kegiatan</h2>
                        <p class="card-desc">Pantau keterisian kuota peserta serta kelola status buka/tutup pendaftaran setiap kegiatan.</p>
                    </div>
                </div>
            </div>

            <div class="card-body card-body-flush">
                <?php if (empty($kegiatan_list)): ?>
                <div class="empty-state">
                    <div class="empty-state-title">Belum ada jadwal kegiatan</div>
                    <div class="empty-state-desc">Gunakan formulir di atas untuk membuat kegiatan pertama.</div>
                </div>
                <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Judul Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Keterisian Kuota</th>
                                <th>Status Saat Ini</th>
                                <th>Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kegiatan_list as $k):
                                $terisi = (int)$k['terisi'];
                                $kuota = max(1, (int)$k['kuota']);
                                $pct = min(100, round(($terisi / $kuota) * 100));
                                $bar_class = $pct >= 100 ? 'full' : ($pct >= 75 ? 'warn' : '');
                                $status_badge = 'badge-teal';
                                if ($k['status'] === 'Selesai') $status_badge = 'badge-success';
                                elseif ($k['status'] === 'Berjalan') $status_badge = 'badge-warning';
                                elseif ($k['status'] === 'Ditutup') $status_badge = 'badge-danger';
                                $fkeg = "form-keg-" . (int)$k['id'];
                            ?>
                            <tr>
                                <td><span class="cell-main"><?= e($k['judul']) ?></span></td>
                                <td class="tabular-nums"><?= format_tanggal_id($k['tanggal']) ?></td>
                                <td><?= e($k['lokasi']) ?></td>
                                <td class="quota-cell">
                                    <div class="quota-label">
                                        <span><?= $terisi ?> / <?= (int)$k['kuota'] ?></span>
                                        <span class="text-muted"><?= $pct ?>%</span>
                                    </div>
                                    <div class="progress-track" aria-hidden="true">
                                        <div class="progress-fill <?= $bar_class ?>" style="width: <?= $pct ?>%"></div>
                                    </div>
                                </td>
                                <td><span class="badge badge-dot <?= $status_badge ?>"><?= e($k['status']) ?></span></td>
                                <td style="min-width: 215px;">
                                    <form id="<?= $fkeg ?>" method="POST" style="display: flex; align-items: center; gap: 8px;">
                                        <input type="hidden" name="id_kegiatan" value="<?= (int)$k['id'] ?>">
                                        <select name="status_kegiatan" class="form-control form-control-sm" aria-label="Ubah status <?= e($k['judul']) ?>">
                                            <option value="Dibuka" <?= $k['status']==='Dibuka'?'selected':'' ?>>Dibuka</option>
                                            <option value="Ditutup" <?= $k['status']==='Ditutup'?'selected':'' ?>>Ditutup</option>
                                            <option value="Berjalan" <?= $k['status']==='Berjalan'?'selected':'' ?>>Berjalan</option>
                                            <option value="Selesai" <?= $k['status']==='Selesai'?'selected':'' ?>>Selesai</option>
                                        </select>
                                        <button type="submit" name="ubah_status_kegiatan" class="btn btn-primary btn-sm">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-table-search]').forEach(function (input) {
            const table = document.getElementById(input.dataset.tableSearch);
            if (!table) return;
            input.addEventListener('input', function () {
                const q = input.value.trim().toLowerCase();
                table.querySelectorAll('tbody tr').forEach(function (row) {
                    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>
