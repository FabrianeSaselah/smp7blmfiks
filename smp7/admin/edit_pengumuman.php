<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

$id = (int)$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM pengumuman WHERE id_pengumuman='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: pengumuman.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengumuman — Admin SMPN 7 Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

    <div class="topbar">
        <div class="topbar-title">
            <i class="bi bi-pencil-square" style="color:var(--primary);"></i>
            Edit Pengumuman
        </div>
    </div>

    <div class="content-area">

        <div class="admin-page-header">
            <div>
                <h2>Edit Pengumuman</h2>
                <p>Ubah informasi pengumuman yang sudah ada.</p>
            </div>
            <a href="pengumuman.php" class="btn-custom" style="background:var(--gray-light);color:var(--dark);">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="content-card" style="max-width:720px;">
            <div class="content-card-header">
                <div class="content-card-title">
                    <i class="bi bi-pencil"></i>
                    Form Edit Pengumuman
                </div>
            </div>
            <div class="content-card-body">

                <form action="proses_edit_pengumuman.php" method="POST">

                    <input type="hidden" name="id" value="<?= $data['id_pengumuman'] ?>">

                    <div class="form-group">
                        <label class="form-label">Judul Pengumuman <span style="color:var(--danger);">*</span></label>
                        <input type="text" name="judul" class="form-control-custom"
                               value="<?= htmlspecialchars($data['judul']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Isi Pengumuman <span style="color:var(--danger);">*</span></label>
                        <textarea name="isi" class="form-control-custom" rows="8" required><?= htmlspecialchars($data['isi']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal <span style="color:var(--danger);">*</span></label>
                        <input type="date" name="tanggal" class="form-control-custom"
                               value="<?= $data['tanggal'] ?>" required>
                    </div>

                    <div style="display:flex;gap:12px;">
                        <button type="submit" class="btn-custom btn-custom-warning">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                        <a href="pengumuman.php" class="btn-custom" style="background:var(--gray-light);color:var(--dark);">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>
