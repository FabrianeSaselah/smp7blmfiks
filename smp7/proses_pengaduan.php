<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pengaduan.php");
    exit;
}

$nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
$kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
$jenis = mysqli_real_escape_string($conn, $_POST['jenis_pengaduan']);
$isi = mysqli_real_escape_string($conn, trim($_POST['isi_pengaduan']));

if (empty($nama) || empty($kelas) || empty($isi)) {
    header("Location: pengaduan.php?error=kosong");
    exit;
}

$query = mysqli_query($conn, "INSERT INTO pengaduan (nama, kelas, jenis_pengaduan, isi_pengaduan, status, tanggal)
    VALUES ('$nama', '$kelas', '$jenis', '$isi', 'Baru', NOW())");

if ($query) {
    header("Location: pengaduan.php?sukses=1");
} else {
    header("Location: pengaduan.php?error=gagal");
}
exit;
?>
