<?php
$conn = mysqli_connect("localhost", "root", "", "db_smp7");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
