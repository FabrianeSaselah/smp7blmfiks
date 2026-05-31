<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengumuman — Admin SMPN 7 Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

    <div class="topbar">
        <div class="topbar-title">
            <i class="bi bi-plus-circle-fill" style="color:var(--primary);"></i>
            Tambah Pengumuman
        </div>
    </div>

    <div class="content-area">

        <div class="admin-page-header">
            <div>
                <h2>Tambah Pengumuman Baru</h2>
                <p>Buat pengumuman baru yang akan tampil di halaman publik.</p>
            </div>
            <a href="pengumuman.php" class="btn-custom" style="background:var(--gray-light);color:var(--dark);">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="content-card" style="max-width:720px;">
            <div class="content-card-header">
                <div class="content-card-title">
                    <i class="bi bi-megaphone"></i>
                    Form Pengumuman
                </div>
            </div>
            <div class="content-card-body">
                <form action="proses_tambah_pengumuman.php" method="POST">

                    <div class="form-group">
                        <label class="form-label">Judul Pengumuman <span style="color:var(--danger);">*</span></label>
                        <input type="text" name="judul" class="form-control-custom"
                               placeholder="Contoh: Penerimaan Peserta Didik Baru Tahun 2025" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Isi Pengumuman <span style="color:var(--danger);">*</span></label>
                        <textarea name="isi" class="form-control-custom" rows="8"
                                  placeholder="Tulis isi pengumuman secara lengkap dan jelas..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Pengumuman <span style="color:var(--danger);">*</span></label>
                        <input type="date" name="tanggal" class="form-control-custom"
                               value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div style="display:flex;gap:12px;">
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check-lg"></i> Simpan Pengumuman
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
