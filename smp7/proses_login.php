<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password' LIMIT 1");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['login'] = true;
    $_SESSION['admin_id'] = $data['id_admin'];
    $_SESSION['admin_username'] = $data['username'];
    $_SESSION['admin_nama'] = $data['nama_lengkap'] ?? $data['username'];
    header("Location: admin/dashboard.php");
} else {
    header("Location: login.php?error=salah");
}
exit;
?>
