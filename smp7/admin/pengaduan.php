<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

// Filter status
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$where = '';
if ($filter == 'baru') $where = "WHERE status='Baru'";
elseif ($filter == 'dibaca') $where = "WHERE status='Dibaca'";
elseif ($filter == 'selesai') $where = "WHERE status='Ditindaklanjuti'";

$query = mysqli_query($conn, "SELECT * FROM pengaduan $where ORDER BY tanggal DESC");

$total = mysqli_num_rows(mysqli_query($conn, "SELECT id_pengaduan FROM pengaduan"));
$baru  = mysqli_num_rows(mysqli_query($conn, "SELECT id_pengaduan FROM pengaduan WHERE status='Baru'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengaduan — Admin SMPN 7 Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

    <div class="topbar">
        <div class="topbar-title">
            <i class="bi bi-chat-square-dots-fill" style="color:var(--primary);"></i>
            Data Pengaduan Siswa
        </div>
        <div class="topbar-actions">
            <?php if ($baru > 0): ?>
            <span class="badge-status new">
                <i class="bi bi-circle-fill" style="font-size:7px;"></i>
                <?= $baru ?> baru
            </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="content-area">

        <div class="admin-page-header">
            <div>
                <h2>Data Pengaduan Siswa</h2>
                <p>Total <?= $total ?> pengaduan masuk • <?= $baru ?> belum dibaca</p>
            </div>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'update'): ?>
        <div class="alert-custom alert-success" style="margin-bottom:20px;">
            <i class="bi bi-check-circle-fill"></i>
            Status pengaduan berhasil diperbarui.
        </div>
        <?php endif; ?>

        <!-- Filter Tabs -->
        <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
            <a href="pengaduan.php?filter=semua" class="btn-custom btn-custom-sm <?= $filter == 'semua' ? 'btn-custom-primary' : '' ?>"
               style="<?= $filter != 'semua' ? 'background:white;color:var(--dark);border:1px solid var(--border);' : '' ?>">
                Semua (<?= $total ?>)
            </a>
            <a href="pengaduan.php?filter=baru" class="btn-custom btn-custom-sm"
               style="<?= $filter == 'baru' ? 'background:var(--primary);color:white;' : 'background:white;color:var(--dark);border:1px solid var(--border);' ?>">
                Baru (<?= $baru ?>)
            </a>
            <a href="pengaduan.php?filter=dibaca" class="btn-custom btn-custom-sm"
               style="<?= $filter == 'dibaca' ? 'background:var(--primary);color:white;' : 'background:white;color:var(--dark);border:1px solid var(--border);' ?>">
                Dibaca
            </a>
            <a href="pengaduan.php?filter=selesai" class="btn-custom btn-custom-sm"
               style="<?= $filter == 'selesai' ? 'background:var(--primary);color:white;' : 'background:white;color:var(--dark);border:1px solid var(--border);' ?>">
                Ditindaklanjuti
            </a>
        </div>

        <div class="content-card">
            <div class="table-wrapper">
                <?php if (mysqli_num_rows($query) == 0): ?>
                <div class="empty-state" style="padding:48px;">
                    <i class="bi bi-chat-slash"></i>
                    <p>Tidak ada pengaduan <?= $filter != 'semua' ? "dengan status '$filter'" : '' ?>.</p>
                </div>
                <?php else: ?>
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th width="40">No</th>
                            <th width="150">Nama & Kelas</th>
                            <th width="120">Jenis</th>
                            <th>Isi Pengaduan</th>
                            <th width="130">Tanggal</th>
                            <th width="110">Status</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($data = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="td-text-muted"><?= $no++ ?></td>
                            <td>
                                <div style="font-weight:600;color:var(--dark);font-size:13px;"><?= htmlspecialchars($data['nama']) ?></div>
                                <div style="font-size:12px;color:var(--gray);">Kelas <?= htmlspecialchars($data['kelas']) ?></div>
                            </td>
                            <td>
                                <span style="font-size:12px;background:var(--primary-light);color:var(--primary);padding:3px 10px;border-radius:99px;font-weight:500;">
                                    <?= htmlspecialchars($data['jenis_pengaduan'] ?? 'Umum') ?>
                                </span>
                            </td>
                            <td class="td-text-muted" style="font-size:13px;max-width:300px;">
                                <?= htmlspecialchars(substr($data['isi_pengaduan'], 0, 120)) ?><?= strlen($data['isi_pengaduan']) > 120 ? '...' : '' ?>
                            </td>
                            <td>
                                <span style="font-size:12px;color:var(--gray);">
                                    <?= date('d M Y', strtotime($data['tanggal'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $sc = 'new';
                                if ($data['status'] == 'Dibaca') $sc = 'read';
                                elseif ($data['status'] == 'Ditindaklanjuti') $sc = 'read';
                                ?>
                                <span class="badge-status <?= $sc ?>">
                                    <?= htmlspecialchars($data['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="td-actions">
                                    <a href="detail_pengaduan.php?id=<?= $data['id_pengaduan'] ?>" class="action-btn view">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="hapus_pengaduan.php?id=<?= $data['id_pengaduan'] ?>" class="action-btn delete"
                                       onclick="return confirm('Hapus pengaduan ini?')">
                                        <i class="bi bi-trash"></i>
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
