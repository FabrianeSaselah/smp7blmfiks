<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

$id = (int)$_POST['id'];
$judul = mysqli_real_escape_string($conn, trim($_POST['judul']));
$isi = mysqli_real_escape_string($conn, trim($_POST['isi']));
$tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);

$query = mysqli_query($conn, "UPDATE pengumuman SET
    judul='$judul',
    isi='$isi',
    tanggal='$tanggal'
    WHERE id_pengumuman='$id'");

if ($query) {
    header("Location: pengumuman.php?msg=edit");
} else {
    header("Location: edit_pengumuman.php?id=$id&error=1");
}
exit;
?>
