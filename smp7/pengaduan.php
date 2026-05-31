<?php
$sukses = isset($_GET['sukses']) && $_GET['sukses'] == 1;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan Siswa — SMP Negeri 7 Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
                <li><a href="index.php" class="nav-link-custom"><i class="bi bi-house"></i> Beranda</a></li>
                <li><a href="pengaduan.php" class="nav-link-custom active"><i class="bi bi-chat-dots"></i> Pengaduan</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-wrapper">

        <a href="index.php" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>

        <!-- Header -->
        <div class="page-header-card">
            <div class="header-icon"><i class="bi bi-chat-dots-fill"></i></div>
            <div>
                <h1>Form Pengaduan Siswa</h1>
                <p>Sampaikan keluhan, saran, atau aspirasi kamu kepada pihak sekolah. Pengaduanmu akan kami tindaklanjuti.</p>
            </div>
        </div>

        <?php if ($sukses): ?>
            <!-- SUCCESS STATE -->
            <div class="form-card" style="text-align:center;padding:48px;">
                <div style="width:72px;height:72px;background:#d1fae5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:30px;color:var(--success);">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h3 style="color:var(--dark);margin-bottom:8px;">Pengaduan Berhasil Dikirim!</h3>
                <p style="color:var(--gray);margin-bottom:24px;max-width:360px;margin-left:auto;margin-right:auto;">
                    Terima kasih telah menyampaikan pengaduanmu. Pihak sekolah akan segera meninjau dan menindaklanjuti.
                </p>
                <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                    <a href="pengaduan.php" class="btn-custom btn-custom-primary">
                        <i class="bi bi-plus-circle"></i> Buat Pengaduan Baru
                    </a>
                    <a href="index.php" class="btn-custom" style="background:var(--gray-light);color:var(--dark);">
                        <i class="bi bi-house"></i> Ke Beranda
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- FORM -->
            <div class="form-card">
                <p class="form-section-title">Data Diri Pelapor</p>

                <form action="proses_pengaduan.php" method="POST" id="formPengaduan">

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group">
                            <label class="form-label">Metode Identitas <span style="color:var(--danger);">*</span></label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-person-lines-fill input-icon" id="statusIdentitasIcon"></i>
                                <select id="pilihIdentitas" class="form-select-custom" required>
                                    <option value="manual">📝 Ketik Nama Manual</option>
                                    <option value="anonim">🕵️ Kirim sebagai Anonim (Rahasia)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kelas <span style="color:var(--danger);">*</span></label>
                            <select name="kelas" class="form-select-custom" required>
                                <option value="">Pilih Kelas</option>
                                <optgroup label="Kelas 7">
                                    <option>7-1</option>
                                    <option>7-2</option>
                                    <option>7-3</option>
                                    <option>7-4</option>
                                    <option>7-5</option>
                                    <option>7-6</option>
                                    <option>7-7</option>
                                    <option>7-8</option>
                                    <option>7-9</option>
                                    <option>7-10</option>
                                </optgroup>
                                <optgroup label="Kelas 8">
                                    <option>8-1</option>
                                    <option>8-2</option>
                                    <option>8-3</option>
                                    <option>8-4</option>
                                    <option>8-5</option>
                                    <option>8-6</option>
                                    <option>8-7</option>
                                    <option>8-8</option>
                                    <option>8-9</option>
                                    <option>8-10</option>
                                </optgroup>
                                <optgroup label="Kelas 9">
                                    <option>9-1</option>
                                    <option>9-2</option>
                                    <option>9-3</option>
                                    <option>9-4</option>
                                    <option>9-5</option>
                                    <option>9-6</option>
                                    <option>9-7</option>
                                    <option>9-8</option>
                                    <option>9-9</option>
                                    <option>9-10</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <div class="form-group" id="wrapperInputNama" style="margin-top: 16px;">
                        <label class="form-label">Nama Lengkap <span style="color:var(--danger);">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text" name="nama" id="inputNama" class="form-control-custom" placeholder="Nama lengkap kamu" required>
                        </div>
                    </div>

                    <p class="form-section-title" style="margin-top:8px;">Detail Pengaduan</p>

                    <div class="form-group">
                        <label class="form-label">Jenis Pengaduan <span style="color:var(--danger);">*</span></label>
                        <select name="jenis_pengaduan" class="form-select-custom" required>
                            <option value="">Pilih Jenis Pengaduan</option>
                            <option value="Fasilitas">🏫 Fasilitas Sekolah</option>
                            <option value="Keamanan">🛡️ Keamanan & Ketertiban</option>
                            <option value="Kebersihan">🧹 Kebersihan Lingkungan</option>
                            <option value="Akademik">📚 Akademik & Pembelajaran</option>
                            <option value="Bullying">⚠️ Perundungan / Bullying</option>
                            <option value="Umum">💬 Umum / Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Isi Pengaduan <span style="color:var(--danger);">*</span></label>
                        <textarea name="isi_pengaduan" class="form-control-custom" rows="6"
                            placeholder="Ceritakan dengan jelas dan lengkap mengenai permasalahan yang kamu alami atau temui di lingkungan sekolah..."
                            required id="isiPengaduan"></textarea>
                        <div style="text-align:right;font-size:12px;color:var(--gray);margin-top:4px;">
                            <span id="charCount">0</span> / 1000 karakter
                        </div>
                    </div>

                    <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:10px;padding:14px 16px;margin-bottom:20px;display:flex;gap:10px;align-items:flex-start;">
                        <i class="bi bi-shield-lock-fill" style="color:#d97706;font-size:16px;margin-top:1px;flex-shrink:0;"></i>
                        <p style="font-size:12px;color:#92400e;margin:0;line-height:1.6;">
                            <strong>Kerahasiaan Terjamin.</strong> Data pengaduanmu akan dijaga kerahasiaannya dan hanya dapat diakses oleh pihak yang berwenang di sekolah.
                        </p>
                    </div>

                    <button type="submit" class="btn-custom btn-custom-success" style="width:100%;justify-content:center;padding:14px;font-size:15px;">
                        <i class="bi bi-send-fill"></i>
                        Kirim Pengaduan
                    </button>

                </form>
            </div>
        <?php endif; ?>

    </div>

    <!-- FOOTER -->
    <footer class="public-footer">
        <p>&copy; <?= date('Y') ?> <strong>SMP Negeri 7 Manado</strong> — Sistem Informasi Sekolah</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>

</html>