<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include 'koneksi.php';

$total_pengumuman = mysqli_num_rows(mysqli_query($conn, "SELECT id_pengumuman FROM pengumuman"));
$total_pengaduan  = mysqli_num_rows(mysqli_query($conn, "SELECT id_pengaduan FROM pengaduan"));
$pengaduan_baru   = mysqli_num_rows(mysqli_query($conn, "SELECT id_pengaduan FROM pengaduan WHERE status='Baru'"));
$pengaduan_selesai = mysqli_num_rows(mysqli_query($conn, "SELECT id_pengaduan FROM pengaduan WHERE status='Ditindaklanjuti'"));

// Recent pengaduan
$recent_pengaduan = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY tanggal DESC LIMIT 5");
// Recent pengumuman
$recent_pengumuman = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY tanggal DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin SMPN 7 Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-title">
                <i class="bi bi-speedometer2" style="color:var(--primary);"></i>
                Dashboard
            </div>
            <div class="topbar-actions">
                <div class="topbar-date">
                    <i class="bi bi-calendar3"></i>
                    <?= date('l, d F Y') ?>
                </div>
                <a href="../index.php" target="_blank" class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-globe2"></i> Lihat Website
                </a>
            </div>
        </div>

        <div class="content-area">

            <!-- Page Header -->
            <div class="admin-page-header">
                <div>
                    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?>! 👋</h2>
                    <p>Berikut ringkasan data sistem informasi sekolah hari ini.</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="sc-icon primary"><i class="bi bi-megaphone-fill"></i></div>
                    <div class="sc-info">
                        <div class="sc-value"><?= $total_pengumuman ?></div>
                        <div class="sc-label">Total Pengumuman</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="sc-icon success"><i class="bi bi-chat-square-dots-fill"></i></div>
                    <div class="sc-info">
                        <div class="sc-value"><?= $total_pengaduan ?></div>
                        <div class="sc-label">Total Pengaduan</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="sc-icon warning"><i class="bi bi-exclamation-circle-fill"></i></div>
                    <div class="sc-info">
                        <div class="sc-value"><?= $pengaduan_baru ?></div>
                        <div class="sc-label">Pengaduan Baru</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="sc-icon danger"><i class="bi bi-check-circle-fill"></i></div>
                    <div class="sc-info">
                        <div class="sc-value"><?= $pengaduan_selesai ?></div>
                        <div class="sc-label">Ditindaklanjuti</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="tambah_pengumuman.php" class="quick-action-card">
                    <div class="qa-icon" style="background:#dbeafe;color:var(--primary);"><i class="bi bi-plus-circle-fill"></i></div>
                    <div class="qa-text">
                        <span class="qa-title">Tambah Pengumuman</span>
                        <span class="qa-desc">Buat pengumuman baru</span>
                    </div>
                </a>
                <a href="pengaduan.php" class="quick-action-card">
                    <div class="qa-icon" style="background:#d1fae5;color:var(--success);"><i class="bi bi-chat-square-text-fill"></i></div>
                    <div class="qa-text">
                        <span class="qa-title">Lihat Pengaduan</span>
                        <span class="qa-desc"><?= $pengaduan_baru ?> pengaduan baru</span>
                    </div>
                </a>
                <a href="pengumuman.php" class="quick-action-card">
                    <div class="qa-icon" style="background:#fef3c7;color:var(--warning);"><i class="bi bi-list-task"></i></div>
                    <div class="qa-text">
                        <span class="qa-title">Kelola Pengumuman</span>
                        <span class="qa-desc"><?= $total_pengumuman ?> pengumuman aktif</span>
                    </div>
                </a>
                <a href="../index.php" target="_blank" class="quick-action-card">
                    <div class="qa-icon" style="background:#ede9fe;color:#7c3aed;"><i class="bi bi-globe2"></i></div>
                    <div class="qa-text">
                        <span class="qa-title">Lihat Website</span>
                        <span class="qa-desc">Tampilan publik</span>
                    </div>
                </a>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

                <!-- Recent Pengaduan -->
                <div class="content-card">
                    <div class="content-card-header">
                        <div class="content-card-title">
                            <i class="bi bi-chat-square-dots-fill"></i>
                            Pengaduan Terbaru
                        </div>
                        <a href="pengaduan.php" style="font-size:12px;color:var(--primary);font-weight:600;">Lihat Semua →</a>
                    </div>
                    <div style="padding:0;">
                        <?php if (mysqli_num_rows($recent_pengaduan) == 0): ?>
                            <div class="empty-state" style="padding:30px;">
                                <i class="bi bi-chat-slash"></i>
                                <p>Belum ada pengaduan</p>
                            </div>
                        <?php else: ?>
                            <?php while ($p = mysqli_fetch_assoc($recent_pengaduan)): ?>
                                <div style="padding:14px 20px;border-bottom:1px solid var(--border);display:flex;gap:12px;align-items:flex-start;">
                                    <div style="width:36px;height:36px;background:var(--primary-light);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:var(--primary);flex-shrink:0;">
                                        <?= strtoupper(substr($p['nama'], 0, 1)) ?>
                                    </div>
                                    <div style="flex:1;min-width:0;">
                                        <div style="font-size:13px;font-weight:600;color:var(--dark);"><?= htmlspecialchars($p['nama']) ?> — <?= htmlspecialchars($p['kelas']) ?></div>
                                        <div style="font-size:12px;color:var(--gray);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars(substr($p['isi_pengaduan'], 0, 60)) ?>...</div>
                                    </div>
                                    <?php
                                    $statusClass = $p['status'] == 'Baru' ? 'new' : ($p['status'] == 'Dibaca' ? 'read' : 'read');
                                    ?>
                                    <span class="badge-status <?= $statusClass ?>" style="white-space:nowrap;font-size:10px;"><?= $p['status'] ?></span>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Pengumuman -->
                <div class="content-card">
                    <div class="content-card-header">
                        <div class="content-card-title">
                            <i class="bi bi-megaphone-fill"></i>
                            Pengumuman Terbaru
                        </div>
                        <a href="pengumuman.php" style="font-size:12px;color:var(--primary);font-weight:600;">Lihat Semua →</a>
                    </div>
                    <div style="padding:0;">
                        <?php if (mysqli_num_rows($recent_pengumuman) == 0): ?>
                            <div class="empty-state" style="padding:30px;">
                                <i class="bi bi-megaphone"></i>
                                <p>Belum ada pengumuman</p>
                            </div>
                        <?php else: ?>
                            <?php while ($pu = mysqli_fetch_assoc($recent_pengumuman)): ?>
                                <div style="padding:14px 20px;border-bottom:1px solid var(--border);">
                                    <div style="font-size:13px;font-weight:600;color:var(--dark);margin-bottom:2px;"><?= htmlspecialchars($pu['judul']) ?></div>
                                    <div style="font-size:12px;color:var(--gray);">
                                        <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($pu['tanggal'])) ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <style>
        @media (max-width:900px) {
            .dashboard-stats {
                grid-template-columns: 1fr 1fr !important;
            }

            div[style*="grid-template-columns:1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

</body>

</html>