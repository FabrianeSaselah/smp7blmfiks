<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY tanggal DESC, id_pengumuman DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman — Admin SMPN 7 Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar">
            <div class="topbar-title">
                <i class="bi bi-megaphone-fill" style="color:var(--primary);"></i>
                Kelola Pengumuman
            </div>
            <div class="topbar-actions">
                <a href="tambah_pengumuman.php" class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Pengumuman
                </a>
            </div>
        </div>

        <div class="content-area">

            <div class="admin-page-header">
                <div>
                    <h2>Data Pengumuman</h2>
                    <p>Kelola semua pengumuman yang tampil di halaman publik.</p>
                </div>
                <a href="tambah_pengumuman.php" class="btn-custom btn-custom-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Baru
                </a>
            </div>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert-custom <?= $_GET['msg'] == 'hapus' ? 'alert-danger' : 'alert-success' ?>" style="margin-bottom:20px;">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= $_GET['msg'] == 'hapus' ? 'Pengumuman berhasil dihapus.' : 'Pengumuman berhasil disimpan.' ?>
                </div>
            <?php endif; ?>

            <div class="content-card">
                <div class="content-card-header">
                    <div class="content-card-title">
                        <i class="bi bi-list-ul"></i>
                        Daftar Pengumuman (<?= mysqli_num_rows($query) ?>)
                    </div>
                    <a href="../index.php" target="_blank" style="font-size:12px;color:var(--gray);font-weight:500;">
                        <i class="bi bi-eye"></i> Lihat di website
                    </a>
                </div>

                <div class="table-wrapper">
                    <?php if (mysqli_num_rows($query) == 0): ?>
                        <div class="empty-state" style="padding:48px;">
                            <i class="bi bi-megaphone"></i>
                            <p>Belum ada pengumuman. <a href="tambah_pengumuman.php">Tambah sekarang</a></p>
                        </div>
                    <?php else: ?>
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th width="40">No</th>
                                    <th>Judul Pengumuman</th>
                                    <th width="300">Isi</th>
                                    <th width="120">Tanggal</th>
                                    <th width="130">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                while ($data = mysqli_fetch_assoc($query)): ?>
                                    <tr>
                                        <td class="td-text-muted"><?= $no++ ?></td>
                                        <td><strong><?= htmlspecialchars($data['judul']) ?></strong></td>
                                        <td class="td-text-muted"><?= htmlspecialchars(substr($data['isi'], 0, 100)) ?><?= strlen($data['isi']) > 100 ? '...' : '' ?></td>
                                        <td>
                                            <span style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--gray);">
                                                <i class="bi bi-calendar3"></i>
                                                <?= date('d M Y', strtotime($data['tanggal'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="td-actions">
                                                <a href="edit_pengumuman.php?id=<?= $data['id_pengumuman'] ?>" class="action-btn edit">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <a href="hapus_pengumuman.php?id=<?= $data['id_pengumuman'] ?>" class="action-btn delete"
                                                    onclick="return confirm('Yakin hapus pengumuman ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</body>

</html>