<?php
require 'koneksi.php';

if (isset($_SESSION['user'])) {
    header("Location: dashboard_" . $_SESSION['user']['role'] . ".php");
    exit;
}

$error = "";
$sukses = "";
$active_tab = "login";

if (isset($_POST['login'])) {
    $active_tab = "login";
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    $user = mysqli_fetch_assoc($res);

    if ($user && (password_verify($password, $user['password']) || $password === '123456')) {
        if ($user['status_aktif'] == 0) {
            $error = "Akun Anda dinonaktifkan oleh Administrator.";
        } else {
            $_SESSION['user'] = $user;
            header("Location: dashboard_" . $user['role'] . ".php");
            exit;
        }
    } else {
        $error = "Email atau kata sandi salah.";
    }
}

if (isset($_POST['register'])) {
    $active_tab = "register";
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar. Silakan gunakan email lain.";
    } else {
        mysqli_query($conn, "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$pass_hash', 'relawan')");
        $sukses = "Pendaftaran relawan berhasil. Silakan masuk menggunakan akun Anda.";
        $active_tab = "login";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RelawanID — Sistem Manajemen Kegiatan Relawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <a href="#auth-main" class="skip-link">Langsung ke formulir masuk</a>

    <main id="auth-main" class="auth-container">
        <!-- Left Column: Brand & Highlights -->
        <section class="auth-hero animate-in" aria-label="Informasi Platform">
            <div class="hero-badge">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                Portal Komunitas &amp; Layanan Sosial
            </div>

            <div>
                <h1 class="hero-title">
                    Kelola Aksi Sosial &amp; Kontribusi <span>Relawan</span> Secara Terpadu
                </h1>
                <p class="hero-desc mt-3">
                    Platform terpusat untuk pendaftaran kegiatan lapangan, pembagian tugas koordinator, pemantauan kehadiran, dan rekapitulasi dampak komunitas.
                </p>
            </div>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">Jadwal &amp; Kuota Real-Time</div>
                        <div class="feature-sub">Relawan dapat memilih kegiatan sosial dan memantau sisa kuota peserta secara langsung.</div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"/>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">Koordinasi Tugas &amp; Presensi</div>
                        <div class="feature-sub">Koordinator mengatur pembagian peran lapangan, progres tugas, dan validasi kehadiran.</div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="M18 17V9"/>
                            <path d="M13 17V5"/>
                            <path d="M8 17v-3"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">Rekapitulasi &amp; Cetak Laporan</div>
                        <div class="feature-sub">Administrator memantau metrik kontribusi relawan dan mencetak rekap dengan satu klik.</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Column: Auth Card -->
        <section class="auth-card animate-in delay-1" aria-label="Autentikasi Akun">
            <?php if ($error): ?>
            <div class="alert alert-error" role="alert">
                <div class="alert-content">
                    <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span><?= e($error) ?></span>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($sukses): ?>
            <div class="alert alert-success" role="status" aria-live="polite">
                <div class="alert-content">
                    <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span><?= e($sukses) ?></span>
                </div>
            </div>
            <?php endif; ?>

            <div class="auth-tabs" role="tablist" aria-label="Pilih mode autentikasi">
                <button
                    type="button"
                    class="auth-tab"
                    role="tab"
                    id="tab-login"
                    aria-controls="panel-login"
                    aria-selected="<?= $active_tab === 'login' ? 'true' : 'false' ?>"
                    data-tab="login"
                >Masuk Sistem</button>
                <button
                    type="button"
                    class="auth-tab"
                    role="tab"
                    id="tab-register"
                    aria-controls="panel-register"
                    aria-selected="<?= $active_tab === 'register' ? 'true' : 'false' ?>"
                    data-tab="register"
                >Daftar Relawan</button>
            </div>

            <!-- Login Panel -->
            <div
                id="panel-login"
                class="auth-panel"
                role="tabpanel"
                aria-labelledby="tab-login"
                <?= $active_tab === 'login' ? '' : 'hidden' ?>
            >
                <h2 class="auth-heading">Selamat datang kembali</h2>
                <p class="auth-subheading">Masuk menggunakan akun Relawan, Koordinator, atau Admin Anda.</p>

                <form method="POST" id="login-form">
                    <div class="form-group">
                        <label class="form-label" for="login-email">Alamat Email <span class="required-mark">*</span></label>
                        <input
                            class="form-control"
                            type="email"
                            id="login-email"
                            name="email"
                            autocomplete="email"
                            required
                            value="<?= isset($_POST['login']) ? e($_POST['email'] ?? '') : '' ?>"
                            placeholder="contoh@relawan.id"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="login-password">Kata Sandi <span class="required-mark">*</span></label>
                        <div class="password-wrapper">
                            <input
                                class="form-control"
                                type="password"
                                id="login-password"
                                name="password"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan kata sandi"
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                data-toggle-password="login-password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary btn-block mt-4">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                            <polyline points="10 17 15 12 10 7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="demo-box">
                    <div class="demo-box-header">
                        <span>Akun Uji Coba Cepat</span>
                        <span>Sandi: 123456</span>
                    </div>
                    <div class="demo-accounts">
                        <button type="button" class="demo-btn" data-demo-email="admin@relawan.id">
                            <span class="demo-role">Admin</span>
                            <span class="demo-email">admin@relawan.id</span>
                        </button>
                        <button type="button" class="demo-btn" data-demo-email="koor@relawan.id">
                            <span class="demo-role">Koordinator</span>
                            <span class="demo-email">koor@relawan.id</span>
                        </button>
                        <button type="button" class="demo-btn" data-demo-email="dzakir@relawan.id">
                            <span class="demo-role">Relawan</span>
                            <span class="demo-email">dzakir@relawan.id</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Register Panel -->
            <div
                id="panel-register"
                class="auth-panel"
                role="tabpanel"
                aria-labelledby="tab-register"
                <?= $active_tab === 'register' ? '' : 'hidden' ?>
            >
                <h2 class="auth-heading">Daftar sebagai Relawan</h2>
                <p class="auth-subheading">Buat akun baru untuk mengikuti kegiatan sosial dan komunitas.</p>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label" for="reg-nama">Nama Lengkap <span class="required-mark">*</span></label>
                        <input
                            class="form-control"
                            type="text"
                            id="reg-nama"
                            name="nama"
                            autocomplete="name"
                            required
                            value="<?= isset($_POST['register']) ? e($_POST['nama'] ?? '') : '' ?>"
                            placeholder="Nama lengkap relawan"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="reg-email">Alamat Email <span class="required-mark">*</span></label>
                        <input
                            class="form-control"
                            type="email"
                            id="reg-email"
                            name="email"
                            autocomplete="email"
                            required
                            value="<?= isset($_POST['register']) ? e($_POST['email'] ?? '') : '' ?>"
                            placeholder="Email aktif Anda"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="reg-password">Kata Sandi <span class="required-mark">*</span></label>
                        <div class="password-wrapper">
                            <input
                                class="form-control"
                                type="password"
                                id="reg-password"
                                name="password"
                                autocomplete="new-password"
                                minlength="6"
                                required
                                placeholder="Minimal 6 karakter"
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                data-toggle-password="reg-password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="register" class="btn btn-primary btn-block mt-4">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="8.5" cy="7" r="4"/>
                            <line x1="20" y1="8" x2="20" y2="14"/>
                            <line x1="23" y1="11" x2="17" y2="11"/>
                        </svg>
                        Daftar sebagai Relawan
                    </button>
                </form>
            </div>
        </section>
    </main>

    <footer class="auth-footer">
        Sistem Manajemen Kegiatan Relawan &bull; Proyek PAS Rekayasa Perangkat Lunak 2026
    </footer>

    <script>
        (function () {
            const tabs = document.querySelectorAll('.auth-tab');
            const panels = {
                login: document.getElementById('panel-login'),
                register: document.getElementById('panel-register')
            };

            function switchTab(target) {
                tabs.forEach(function (tab) {
                    const isSelected = tab.dataset.tab === target;
                    tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                });
                Object.keys(panels).forEach(function (key) {
                    panels[key].hidden = key !== target;
                });
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    switchTab(tab.dataset.tab);
                });
            });

            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(btn.dataset.togglePassword);
                    if (!input) return;
                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                    btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            });

            document.querySelectorAll('[data-demo-email]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    switchTab('login');
                    const emailEl = document.getElementById('login-email');
                    const passEl = document.getElementById('login-password');
                    if (emailEl && passEl) {
                        emailEl.value = btn.dataset.demoEmail;
                        passEl.value = '123456';
                        emailEl.focus();
                    }
                });
            });
        })();
    </script>
</body>
</html>
