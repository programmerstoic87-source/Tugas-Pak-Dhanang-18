<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php"); exit;
}
include 'koneksi.php';
$username = $_POST['username'];
$password = MD5($_POST['password']);
$level    = $_POST['level'];
$cek = $conn->query("SELECT id FROM users WHERE username='$username'");
if ($cek->num_rows > 0) { die("Username sudah digunakan! <a href='admin/index.php?page=tambah_user'>Kembali</a>"); }
$sql = "INSERT INTO users (username, password, level) VALUES ('$username', '$password', '$level')";
if ($conn->query($sql)) { header("Location: admin/index.php?page=user"); exit; }
else { echo "Error: " . $conn->error; }
?>
