<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php"); exit;
}
include 'koneksi.php';
$id = $_GET['id'];
if ($id == $_SESSION['id']) {
    die("Tidak bisa menghapus akun sendiri! <a href='admin/index.php?page=user'>Kembali</a>");
}
$conn->query("DELETE FROM users WHERE id='$id'");
header("Location: admin/index.php?page=user");
exit;
?>
