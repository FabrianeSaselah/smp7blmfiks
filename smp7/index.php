<?php
include 'koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY tanggal DESC, id_pengumuman DESC");
$total_pengumuman = mysqli_num_rows(mysqli_query($conn, "SELECT id_pengumuman FROM pengumuman"));
$total_pengaduan = mysqli_num_rows(mysqli_query($conn, "SELECT id_pengaduan FROM pengaduan"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMP Negeri 7 Manado - Sistem Informasi Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="public-navbar">
        <div class="navbar-inner">
            <div class="navbar-brand-custom">
                <img src="assets/image/logo.jpg" alt="Logo SMPN 7 Manado" class="logo-img">
                <div class="brand-text">
                    <strong>SMP Negeri 7 Manado</strong>
                    <span>Sistem Informasi Sekolah</span>
                </div>
            </div>
            <ul class="navbar-nav-custom">
                <li><a href="index.php" class="nav-link-custom active"><i class="bi bi-house"></i> Beranda</a></li>
                <li><a href="pengaduan.php" class="nav-link-custom"><i class="bi bi-chat-dots"></i> Pengaduan</a></li>
                <li><a href="login.php" class="nav-link-custom"><i class="bi bi-person-lock"></i> Admin</a></li>
            </ul>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="bi bi-patch-check-fill"></i>
                Selamat Datang di Portal Resmi
            </div>
            <h1 class="hero-title">SMP Negeri 7 Manado</h1>
            <p class="hero-subtitle">
                Portal Sistem Informasi Sekolah — tempat siswa mengakses pengumuman terkini
                dan menyampaikan aspirasi secara digital.
            </p>
            <div class="hero-actions">
                <a href="pengaduan.php" class="btn-custom btn-custom-white">
                    <i class="bi bi-chat-dots-fill"></i>
                    Buat Pengaduan
                </a>
                <a href="#pengumuman" class="btn-custom btn-custom-outline">
                    <i class="bi bi-megaphone"></i>
                    Lihat Pengumuman
                </a>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <div class="stats-row">
        <div class="stats-inner">
            <div class="stat-item">
                <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
                <div class="stat-info">
                    <strong>±720</strong>
                    <span>Siswa Aktif</span>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green"><i class="bi bi-person-badge-fill"></i></div>
                <div class="stat-info">
                    <strong>±45</strong>
                    <span>Tenaga Pendidik</span>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon orange"><i class="bi bi-megaphone-fill"></i></div>
                <div class="stat-info">
                    <strong><?= $total_pengumuman ?></strong>
                    <span>Pengumuman</span>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon red"><i class="bi bi-chat-square-text-fill"></i></div>
                <div class="stat-info">
                    <strong><?= $total_pengaduan ?></strong>
                    <span>Pengaduan Masuk</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="public-content">
        <div class="row-layout" style="display:grid; grid-template-columns:1fr 340px; gap:32px; align-items:start;">

            <!-- PENGUMUMAN -->
            <div>
                <div class="section-header" id="pengumuman">
                    <div class="section-title">
                        <div class="title-icon"><i class="bi bi-megaphone-fill"></i></div>
                        Pengumuman Sekolah
                    </div>
                    <span style="font-size:13px; color:var(--gray);">Informasi terbaru</span>
                </div>

                <?php if (mysqli_num_rows($query) == 0): ?>
                    <div class="empty-state">
                        <i class="bi bi-megaphone"></i>
                        <p>Belum ada pengumuman tersedia saat ini.</p>
                    </div>
                <?php else: ?>
                    <?php while ($data = mysqli_fetch_assoc($query)): ?>
                        <div class="announcement-card">
                            <div class="ann-header">
                                <h5 class="ann-title"><?= htmlspecialchars($data['judul']) ?></h5>
                                <span class="ann-date">
                                    <i class="bi bi-calendar3"></i>
                                    <?= date('d M Y', strtotime($data['tanggal'])) ?>
                                </span>
                            </div>
                            <p class="ann-body"><?= nl2br(htmlspecialchars($data['isi'])) ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>

            <!-- SIDEBAR INFO -->
            <div>
                <!-- Pengaduan CTA -->
                <div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);border-radius:var(--radius-lg);padding:24px;margin-bottom:20px;color:white;">
                    <div style="font-size:28px;margin-bottom:8px;"><i class="bi bi-chat-dots-fill"></i></div>
                    <h4 style="color:white;margin-bottom:8px;font-size:16px;">Ada keluhan atau masukan?</h4>
                    <p style="color:rgba(255,255,255,.8);font-size:13px;margin-bottom:16px;">Sampaikan pengaduanmu secara langsung kepada pihak sekolah.</p>
                    <a href="pengaduan.php" class="btn-custom btn-custom-white" style="font-size:13px;padding:10px 18px;">
                        <i class="bi bi-send-fill"></i> Kirim Pengaduan
                    </a>
                </div>

                <!-- Info Sekolah -->
                <div class="announcement-card" style="padding:20px;">
                    <h5 style="font-size:14px;font-weight:700;margin-bottom:14px;color:var(--dark);border-bottom:1px solid var(--border);padding-bottom:10px;">
                        <i class="bi bi-info-circle-fill" style="color:var(--primary);"></i> Info Sekolah
                    </h5>
                    <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;">
                        <div style="display:flex;align-items:flex-start;gap:10px;">
                            <i class="bi bi-geo-alt-fill" style="color:var(--primary);margin-top:2px;flex-shrink:0;"></i>
                            <span style="color:var(--gray);">Jl. Tololiu Supit No.71, Tingkulu, Kec. Wanea, Kota Manado, Sulawesi Utara</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <i class="bi bi-telephone-fill" style="color:var(--success);flex-shrink:0;"></i>
                            <span style="color:var(--gray);">(0431) 852889</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <i class="bi bi-envelope-fill" style="color:var(--warning);flex-shrink:0;"></i>
                            <span style="color:var(--gray);">smpn7manado@gmail.com</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <i class="bi bi-clock-fill" style="color:var(--danger);flex-shrink:0;"></i>
                            <span style="color:var(--gray);">Senin–Jumat, 06.00–18.00 WITA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="public-footer">
        <p>&copy; <?= date('Y') ?> <strong>SMP Negeri 7 Manado</strong> — Sistem Informasi Sekolah</p>
        <p style="margin-top:4px;font-size:12px;">Jl. Tololiu Supit No.71, Tingkulu, Kec. Wanea, Kota Manado, Sulawesi Utara</p>
    </footer>

    <style>
        @media (max-width: 900px) {
            .row-layout {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

</body>

</html>