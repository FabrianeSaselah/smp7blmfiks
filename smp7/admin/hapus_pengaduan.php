<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM pengaduan WHERE id_pengaduan='$id'");
header("Location: pengaduan.php");
exit;
?>
