<?php
require 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$pesan = "";
if (isset($_POST['toggle_user'])) {
    $uid = (int)$_POST['user_id'];
    $status_baru = (int)$_POST['status_baru'];
    mysqli_query($conn, "UPDATE users SET status_aktif=$status_baru WHERE id=$uid");
    $pesan = "Status akun pengguna berhasil diperbarui.";
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY role ASC, nama ASC");
$user_list = mysqli_fetch_all($users, MYSQLI_ASSOC);

$rekap = mysqli_query($conn, "
    SELECT u.nama, u.email,
           COUNT(p.id) AS total_kegiatan,
           SUM(CASE WHEN p.status_hadir = 'Hadir' THEN 1 ELSE 0 END) AS total_hadir,
           SUM(CASE WHEN t.status_tugas = 'Selesai' THEN 1 ELSE 0 END) AS tugas_selesai
    FROM users u
    LEFT JOIN pendaftaran p ON p.id_user = u.id
    LEFT JOIN tugas t ON t.id_pendaftaran = p.id
    WHERE u.role = 'relawan'
    GROUP BY u.id
    ORDER BY total_hadir DESC
");
$rekap_list = mysqli_fetch_all($rekap, MYSQLI_ASSOC);

$total_relawan = count($rekap_list);
$sum_kegiatan = 0;
$sum_hadir = 0;
$sum_tugas = 0;
foreach ($rekap_list as $r) {
    $sum_kegiatan += (int)$r['total_kegiatan'];
    $sum_hadir += (int)$r['total_hadir'];
    $sum_tugas += (int)$r['tugas_selesai'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrator — RelawanID</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <header class="app-navbar no-print">
        <div class="navbar-inner">
            <a href="dashboard_admin.php" class="brand">
                <div class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-name">RelawanID</span>
                    <span class="brand-sub">Panel Administrator Sistem</span>
                </div>
            </a>

            <div class="navbar-right">
                <div class="user-pill">
                    <div class="user-avatar" aria-hidden="true"><?= e(initials($_SESSION['user']['nama'])) ?></div>
                    <div class="user-meta">
                        <span class="user-name"><?= e($_SESSION['user']['nama']) ?></span>
                        <span class="role-tag">Admin</span>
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
        <!-- Print-Only Header -->
        <div class="print-only" style="margin-bottom: 18px; border-bottom: 2px solid #0F172A; padding-bottom: 10px;">
            <h1 style="font-size: 16pt; margin-bottom: 4px;">Laporan Rekapitulasi Kontribusi &amp; Kehadiran Relawan</h1>
            <p style="font-size: 10pt; color: #475569;">Sistem Manajemen Kegiatan Relawan (RelawanID) &bull; Dicetak oleh <?= e($_SESSION['user']['nama']) ?> pada <?= date('d/m/Y H:i') ?></p>
        </div>

        <div class="page-header animate-in">
            <div>
                <h1 class="page-title">Dashboard Administrator</h1>
                <p class="page-subtitle">Selamat datang, <strong><?= e($_SESSION['user']['nama']) ?></strong>. Pantau rekapitulasi kontribusi relawan dan kelola akses pengguna.</p>
            </div>
            <div class="header-actions no-print">
                <button type="button" onclick="window.print()" class="btn btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect x="6" y="14" width="12" height="8"/>
                    </svg>
                    Cetak Rekap
                </button>
            </div>
        </div>

        <?php if ($pesan): ?>
        <div class="alert alert-success no-print" role="status" aria-live="polite">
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
        <section class="kpi-grid animate-in delay-1" aria-label="Statistik Kontribusi Relawan">
            <div class="kpi-card">
                <div>
                    <div class="kpi-label">Total Relawan</div>
                    <div class="kpi-value"><?= $total_relawan ?></div>
                    <div class="kpi-sub">Akun relawan terdaftar</div>
                </div>
                <div class="kpi-icon teal" aria-hidden="true">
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
                    <div class="kpi-label">Total Partisipasi</div>
                    <div class="kpi-value"><?= $sum_kegiatan ?></div>
                    <div class="kpi-sub">Keikutsertaan kegiatan</div>
                </div>
                <div class="kpi-icon sky" aria-hidden="true">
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
                    <div class="kpi-label">Total Kehadiran</div>
                    <div class="kpi-value"><?= $sum_hadir ?></div>
                    <div class="kpi-sub">Kehadiran terverifikasi</div>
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
                    <div class="kpi-value"><?= $sum_tugas ?></div>
                    <div class="kpi-sub">Kontribusi tugas tuntas</div>
                </div>
                <div class="kpi-icon amber" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                </div>
            </div>
        </section>

        <!-- Volunteer Contribution Recap -->
        <section class="card animate-in delay-2">
            <div class="card-header">
                <div class="card-title-group">
                    <div class="card-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="M18 17V9"/>
                            <path d="M13 17V5"/>
                            <path d="M8 17v-3"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Rekapitulasi Kontribusi dan Kehadiran Relawan</h2>
                        <p class="card-desc">Ringkasan partisipasi kegiatan, presensi, dan penyelesaian tugas tiap relawan.</p>
                    </div>
                </div>

                <div class="search-box no-print">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="search" class="search-input" data-table-search="tbl-rekap" placeholder="Cari nama atau email relawan..." aria-label="Cari rekapitulasi relawan">
                </div>
            </div>

            <div class="card-body card-body-flush">
                <?php if (empty($rekap_list)): ?>
                <div class="empty-state">
                    <div class="empty-state-title">Belum ada data relawan</div>
                    <div class="empty-state-desc">Data rekapitulasi akan tampil setelah ada relawan terdaftar.</div>
                </div>
                <?php else: ?>
                <div class="table-wrapper">
                    <table id="tbl-rekap">
                        <thead>
                            <tr>
                                <th>Nama Relawan</th>
                                <th>Email</th>
                                <th>Kegiatan Diikuti</th>
                                <th>Total Kehadiran</th>
                                <th>Tugas Selesai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rekap_list as $r): ?>
                            <tr>
                                <td>
                                    <div class="cell-inline-icon">
                                        <span class="user-avatar no-print" aria-hidden="true"><?= e(initials($r['nama'])) ?></span>
                                        <span class="cell-main"><?= e($r['nama']) ?></span>
                                    </div>
                                </td>
                                <td class="text-secondary"><?= e($r['email']) ?></td>
                                <td class="tabular-nums fw-semibold"><?= (int)$r['total_kegiatan'] ?></td>
                                <td class="tabular-nums">
                                    <span class="badge <?= (int)$r['total_hadir'] > 0 ? 'badge-success' : 'badge-neutral' ?>">
                                        <?= (int)$r['total_hadir'] ?> Hadir
                                    </span>
                                </td>
                                <td class="tabular-nums">
                                    <span class="badge <?= (int)$r['tugas_selesai'] > 0 ? 'badge-teal' : 'badge-neutral' ?>">
                                        <?= (int)$r['tugas_selesai'] ?> Selesai
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- User Management -->
        <section class="card no-print animate-in delay-3">
            <div class="card-header">
                <div class="card-title-group">
                    <div class="card-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Manajemen Pengguna Sistem</h2>
                        <p class="card-desc">Kelola status aktif akun koordinator dan relawan pada sistem.</p>
                    </div>
                </div>

                <div class="search-box">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="search" class="search-input" data-table-search="tbl-users" placeholder="Cari pengguna atau peran..." aria-label="Cari pengguna sistem">
                </div>
            </div>

            <div class="card-body card-body-flush">
                <div class="table-wrapper">
                    <table id="tbl-users">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user_list as $u):
                                $role_cls = $u['role'] === 'admin' ? 'badge-teal' : ($u['role'] === 'koordinator' ? 'badge-warning' : 'badge-info');
                                $is_active = (int)$u['status_aktif'] === 1;
                            ?>
                            <tr>
                                <td>
                                    <div class="cell-inline-icon">
                                        <span class="user-avatar" aria-hidden="true"><?= e(initials($u['nama'])) ?></span>
                                        <span class="cell-main"><?= e($u['nama']) ?></span>
                                    </div>
                                </td>
                                <td class="text-secondary"><?= e($u['email']) ?></td>
                                <td><span class="badge <?= $role_cls ?>"><?= e(ucfirst($u['role'])) ?></span></td>
                                <td>
                                    <span class="badge badge-dot <?= $is_active ? 'badge-success' : 'badge-danger' ?>">
                                        <?= $is_active ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u['role'] !== 'admin'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                        <input type="hidden" name="status_baru" value="<?= $is_active ? 0 : 1 ?>">
                                        <button type="submit" name="toggle_user" class="btn btn-sm <?= $is_active ? 'btn-danger-outline' : 'btn-success-outline' ?>">
                                            <?= $is_active ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                    <?php else: ?>
                                    <span class="text-muted text-sm">Akun Utama</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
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
