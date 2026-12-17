<?php
require 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'relawan') {
    header("Location: index.php");
    exit;
}

$id_user = (int)$_SESSION['user']['id'];
$pesan = "";
$tipe = "";

if (isset($_POST['daftar_kegiatan'])) {
    $id_kegiatan = (int)$_POST['id_kegiatan'];

    $q_keg = mysqli_query($conn, "SELECT k.*, (SELECT COUNT(*) FROM pendaftaran p WHERE p.id_kegiatan = k.id) AS terisi FROM kegiatan k WHERE k.id = $id_kegiatan");
    $keg = mysqli_fetch_assoc($q_keg);

    $cek_dup = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE id_kegiatan = $id_kegiatan AND id_user = $id_user");

    if (!$keg) {
        $pesan = "Kegiatan tidak ditemukan.";
        $tipe = "error";
    } elseif (mysqli_num_rows($cek_dup) > 0) {
        $pesan = "Gagal mendaftar: Anda sudah terdaftar pada kegiatan ini.";
        $tipe = "error";
    } elseif ($keg['status'] !== 'Dibuka') {
        $pesan = "Gagal mendaftar: Pendaftaran untuk kegiatan ini sudah ditutup.";
        $tipe = "error";
    } elseif ($keg['terisi'] >= $keg['kuota']) {
        $pesan = "Gagal mendaftar: Kuota relawan untuk kegiatan ini sudah penuh.";
        $tipe = "error";
    } else {
        mysqli_query($conn, "INSERT INTO pendaftaran (id_kegiatan, id_user) VALUES ($id_kegiatan, $id_user)");
        if (((int)$keg['terisi'] + 1) >= (int)$keg['kuota']) {
            mysqli_query($conn, "UPDATE kegiatan SET status='Ditutup' WHERE id=$id_kegiatan AND status='Dibuka'");
        }
        $pesan = "Berhasil mendaftar pada kegiatan " . $keg['judul'] . ".";
        $tipe = "success";
    }
}

$daftar_kegiatan = mysqli_query($conn, "SELECT k.*, (SELECT COUNT(*) FROM pendaftaran p WHERE p.id_kegiatan = k.id) AS terisi FROM kegiatan k ORDER BY k.tanggal ASC");
$kegiatan_list = mysqli_fetch_all($daftar_kegiatan, MYSQLI_ASSOC);

$riwayat = mysqli_query($conn, "
    SELECT p.id AS id_daftar, p.id_kegiatan, p.status_hadir, k.judul, k.tanggal, k.lokasi, k.status AS status_kegiatan,
           t.deskripsi_tugas, t.status_tugas
    FROM pendaftaran p
    JOIN kegiatan k ON p.id_kegiatan = k.id
    LEFT JOIN tugas t ON t.id_pendaftaran = p.id
    WHERE p.id_user = $id_user
    ORDER BY k.tanggal DESC
");
$riwayat_list = mysqli_fetch_all($riwayat, MYSQLI_ASSOC);

$joined_ids = [];
$hadir_count = 0;
$tugas_selesai = 0;
foreach ($riwayat_list as $r) {
    $joined_ids[(int)$r['id_kegiatan']] = true;
    if ($r['status_hadir'] === 'Hadir') $hadir_count++;
    if ($r['status_tugas'] === 'Selesai') $tugas_selesai++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Relawan — RelawanID</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <header class="app-navbar">
        <div class="navbar-inner">
            <a href="dashboard_relawan.php" class="brand">
                <div class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-name">RelawanID</span>
                    <span class="brand-sub">Portal Kegiatan Sosial</span>
                </div>
            </a>

            <div class="navbar-right">
                <div class="user-pill">
                    <div class="user-avatar" aria-hidden="true"><?= e(initials($_SESSION['user']['nama'])) ?></div>
                    <div class="user-meta">
                        <span class="user-name"><?= e($_SESSION['user']['nama']) ?></span>
                        <span class="role-tag">Relawan</span>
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
                <h1 class="page-title">Dashboard Relawan</h1>
                <p class="page-subtitle">Selamat datang, <strong><?= e($_SESSION['user']['nama']) ?></strong>. Pilih kegiatan sosial dan pantau tugas Anda.</p>
            </div>
        </div>

        <?php if ($pesan): ?>
        <div class="alert alert-<?= e($tipe) ?>" role="<?= $tipe === 'error' ? 'alert' : 'status' ?>" aria-live="polite">
            <div class="alert-content">
                <?php if ($tipe === 'success'): ?>
                <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <?php else: ?>
                <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <?php endif; ?>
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
        <section class="kpi-grid animate-in delay-1" aria-label="Ringkasan Aktivitas Relawan">
            <div class="kpi-card">
                <div>
                    <div class="kpi-label">Kegiatan Tersedia</div>
                    <div class="kpi-value"><?= count($kegiatan_list) ?></div>
                    <div class="kpi-sub">Program terbuka saat ini</div>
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
                    <div class="kpi-label">Kegiatan Diikuti</div>
                    <div class="kpi-value"><?= count($riwayat_list) ?></div>
                    <div class="kpi-sub">Total pendaftaran Anda</div>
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
                    <div class="kpi-label">Kehadiran Tercatat</div>
                    <div class="kpi-value"><?= $hadir_count ?></div>
                    <div class="kpi-sub">Status hadir tervalidasi</div>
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
                    <div class="kpi-sub">Kontribusi terselesaikan</div>
                </div>
                <div class="kpi-icon amber" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                </div>
            </div>
        </section>

        <!-- Available Activities -->
        <section class="card animate-in delay-2">
            <div class="card-header">
                <div class="card-title-group">
                    <div class="card-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Daftar Kegiatan Sosial Tersedia</h2>
                        <p class="card-desc">Pilih kegiatan yang sesuai dengan jadwal dan ketersediaan kuota.</p>
                    </div>
                </div>

                <div class="search-box">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="search" class="search-input" data-table-search="tbl-kegiatan" placeholder="Cari kegiatan atau lokasi..." aria-label="Cari kegiatan tersedia">
                </div>
            </div>

            <div class="card-body card-body-flush">
                <?php if (empty($kegiatan_list)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div class="empty-state-title">Belum ada kegiatan tersedia</div>
                    <div class="empty-state-desc">Koordinator belum menambahkan jadwal kegiatan baru.</div>
                </div>
                <?php else: ?>
                <div class="table-wrapper">
                    <table id="tbl-kegiatan">
                        <thead>
                            <tr>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Kuota Peserta</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kegiatan_list as $row):
                                $terisi = (int)$row['terisi'];
                                $kuota = max(1, (int)$row['kuota']);
                                $pct = min(100, round(($terisi / $kuota) * 100));
                                $bar_class = $pct >= 100 ? 'full' : ($pct >= 75 ? 'warn' : '');
                                $sudah_daftar = isset($joined_ids[(int)$row['id']]);
                                $penuh = $terisi >= (int)$row['kuota'];
                                $ditutup = $row['status'] !== 'Dibuka';
                                $status_badge = 'badge-teal';
                                if ($row['status'] === 'Selesai') $status_badge = 'badge-success';
                                elseif ($row['status'] === 'Berjalan') $status_badge = 'badge-warning';
                                elseif ($row['status'] === 'Ditutup') $status_badge = 'badge-danger';
                            ?>
                            <tr>
                                <td><span class="cell-main"><?= e($row['judul']) ?></span></td>
                                <td class="tabular-nums"><?= format_tanggal_id($row['tanggal']) ?></td>
                                <td>
                                    <span class="cell-inline-icon">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                        <?= e($row['lokasi']) ?>
                                    </span>
                                </td>
                                <td class="quota-cell">
                                    <div class="quota-label">
                                        <span><?= $terisi ?> / <?= (int)$row['kuota'] ?></span>
                                        <span class="text-muted"><?= $pct ?>%</span>
                                    </div>
                                    <div class="progress-track" aria-hidden="true">
                                        <div class="progress-fill <?= $bar_class ?>" style="width: <?= $pct ?>%"></div>
                                    </div>
                                </td>
                                <td><span class="badge badge-dot <?= $status_badge ?>"><?= e($row['status']) ?></span></td>
                                <td>
                                    <?php if ($sudah_daftar): ?>
                                        <span class="badge badge-success">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            Terdaftar
                                        </span>
                                    <?php elseif ($ditutup): ?>
                                        <button type="button" class="btn btn-secondary btn-sm" disabled>Ditutup</button>
                                    <?php elseif ($penuh): ?>
                                        <button type="button" class="btn btn-secondary btn-sm" disabled>Kuota Penuh</button>
                                    <?php else: ?>
                                        <form method="POST">
                                            <input type="hidden" name="id_kegiatan" value="<?= (int)$row['id'] ?>">
                                            <button type="submit" name="daftar_kegiatan" class="btn btn-primary btn-sm">Pilih Kegiatan</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- My Schedule, Tasks & Contribution History -->
        <section class="card animate-in delay-3">
            <div class="card-header">
                <div class="card-title-group">
                    <div class="card-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"/>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Jadwal, Pembagian Tugas, dan Riwayat Kontribusi Saya</h2>
                        <p class="card-desc">Pantau tugas lapangan dari koordinator serta status kehadiran Anda.</p>
                    </div>
                </div>
            </div>

            <div class="card-body card-body-flush">
                <?php if (empty($riwayat_list)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div class="empty-state-title">Belum ada kegiatan yang diikuti</div>
                    <div class="empty-state-desc">Pilih salah satu kegiatan sosial di atas untuk mulai berkontribusi.</div>
                </div>
                <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Kegiatan</th>
                                <th>Jadwal &amp; Lokasi</th>
                                <th>Tugas yang Diberikan</th>
                                <th>Status Tugas</th>
                                <th>Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat_list as $r):
                                $tugas_cls = 'badge-neutral';
                                if ($r['status_tugas'] === 'Selesai') $tugas_cls = 'badge-success';
                                elseif ($r['status_tugas'] === 'Berjalan') $tugas_cls = 'badge-info';
                                elseif ($r['status_tugas'] === 'Belum Mulai') $tugas_cls = 'badge-warning';

                                $hadir_cls = 'badge-neutral';
                                if ($r['status_hadir'] === 'Hadir') $hadir_cls = 'badge-success';
                                elseif ($r['status_hadir'] === 'Tidak Hadir') $hadir_cls = 'badge-danger';
                            ?>
                            <tr>
                                <td><span class="cell-main"><?= e($r['judul']) ?></span></td>
                                <td>
                                    <div class="tabular-nums fw-semibold"><?= format_tanggal_id($r['tanggal']) ?></div>
                                    <div class="cell-sub"><?= e($r['lokasi']) ?></div>
                                </td>
                                <td>
                                    <?php if ($r['deskripsi_tugas']): ?>
                                        <?= e($r['deskripsi_tugas']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Menunggu pembagian tugas</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge badge-dot <?= $tugas_cls ?>"><?= e($r['status_tugas'] ?: 'Belum Ada') ?></span></td>
                                <td><span class="badge badge-dot <?= $hadir_cls ?>"><?= e($r['status_hadir']) ?></span></td>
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
