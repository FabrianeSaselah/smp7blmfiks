<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

$judul = mysqli_real_escape_string($conn, trim($_POST['judul']));
$isi = mysqli_real_escape_string($conn, trim($_POST['isi']));
$tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);

$query = mysqli_query($conn, "INSERT INTO pengumuman (judul, isi, tanggal)
    VALUES ('$judul', '$isi', '$tanggal')");

if ($query) {
    header("Location: pengumuman.php?msg=tambah");
} else {
    header("Location: tambah_pengumuman.php?error=1");
}
exit;
?>
