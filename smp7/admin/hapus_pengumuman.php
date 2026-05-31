<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

$id = (int)$_GET['id'];
$query = mysqli_query($conn, "DELETE FROM pengumuman WHERE id_pengumuman='$id'");

if ($query) {
    header("Location: pengumuman.php?msg=hapus");
} else {
    header("Location: pengumuman.php?msg=error");
}
exit;
?>
