<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

$id = (int)$_GET['id'];

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status'])) {
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE pengaduan SET status='$status' WHERE id_pengaduan='$id'");
    header("Location: detail_pengaduan.php?id=$id&msg=update");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_pengaduan='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: pengaduan.php");
    exit;
}

// Mark as read if new
if ($data['status'] == 'Baru') {
    mysqli_query($conn, "UPDATE pengaduan SET status='Dibaca' WHERE id_pengaduan='$id'");
    $data['status'] = 'Dibaca';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan — Admin SMPN 7 Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

    <div class="topbar">
        <div class="topbar-title">
            <i class="bi bi-chat-square-text-fill" style="color:var(--primary);"></i>
            Detail Pengaduan
        </div>
    </div>

    <div class="content-area">

        <div class="admin-page-header">
            <div>
                <h2>Detail Pengaduan #<?= $data['id_pengaduan'] ?></h2>
                <p>Informasi lengkap pengaduan siswa.</p>
            </div>
            <a href="pengaduan.php" class="btn-custom" style="background:var(--gray-light);color:var(--dark);">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'update'): ?>
        <div class="alert-custom alert-success" style="margin-bottom:20px;">
            <i class="bi bi-check-circle-fill"></i>
            Status berhasil diperbarui.
        </div>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 320px;gap:24px;">

            <!-- Main Info -->
            <div>
                <div class="content-card">
                    <div class="content-card-header">
                        <div class="content-card-title">
                            <i class="bi bi-file-text"></i>
                            Isi Pengaduan
                        </div>
                        <span class="badge-status <?= $data['status'] == 'Baru' ? 'new' : 'read' ?>">
                            <?= $data['status'] ?>
                        </span>
                    </div>
                    <div class="content-card-body">
                        <div style="background:var(--gray-light);border-radius:10px;padding:20px;line-height:1.8;font-size:14px;color:var(--dark);">
                            <?= nl2br(htmlspecialchars($data['isi_pengaduan'])) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div>
                <!-- Data Pelapor -->
                <div class="content-card" style="margin-bottom:16px;">
                    <div class="content-card-header">
                        <div class="content-card-title"><i class="bi bi-person"></i> Data Pelapor</div>
                    </div>
                    <div class="content-card-body" style="padding:20px;">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                            <div style="width:48px;height:48px;background:var(--primary-light);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:700;color:var(--primary);">
                                <?= strtoupper(substr($data['nama'], 0, 1)) ?>
                            </div>
                            <div>
                                <div style="font-weight:700;color:var(--dark);"><?= htmlspecialchars($data['nama']) ?></div>
                                <div style="font-size:13px;color:var(--gray);">Kelas <?= htmlspecialchars($data['kelas']) ?></div>
                            </div>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;">
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--gray);">Jenis</span>
                                <span style="font-weight:600;color:var(--dark);"><?= htmlspecialchars($data['jenis_pengaduan'] ?? 'Umum') ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--gray);">Tanggal</span>
                                <span style="font-weight:600;color:var(--dark);"><?= date('d M Y', strtotime($data['tanggal'])) ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--gray);">Waktu</span>
                                <span style="font-weight:600;color:var(--dark);"><?= date('H:i', strtotime($data['tanggal'])) ?> WITA</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Update Status -->
                <div class="content-card">
                    <div class="content-card-header">
                        <div class="content-card-title"><i class="bi bi-arrow-repeat"></i> Update Status</div>
                    </div>
                    <div class="content-card-body" style="padding:20px;">
                        <form method="POST">
                            <div class="form-group">
                                <label class="form-label">Status Pengaduan</label>
                                <select name="status" class="form-select-custom">
                                    <option value="Baru" <?= $data['status'] == 'Baru' ? 'selected' : '' ?>>Baru</option>
                                    <option value="Dibaca" <?= $data['status'] == 'Dibaca' ? 'selected' : '' ?>>Dibaca</option>
                                    <option value="Ditindaklanjuti" <?= $data['status'] == 'Ditindaklanjuti' ? 'selected' : '' ?>>Ditindaklanjuti</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-custom btn-custom-primary" style="width:100%;justify-content:center;">
                                <i class="bi bi-check-lg"></i> Simpan Status
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<style>
@media (max-width:900px) {
    div[style*="grid-template-columns:1fr 320px"] { grid-template-columns: 1fr !important; }
}
</style>

</body>
</html>
