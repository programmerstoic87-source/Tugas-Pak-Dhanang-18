<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php"); exit;
}
include 'koneksi.php';
$id       = $_POST['id'];
$username = $_POST['username'];
$level    = $_POST['level'];
$cek = $conn->query("SELECT id FROM users WHERE username='$username' AND id!='$id'");
if ($cek->num_rows > 0) { die("Username sudah digunakan! <a href='admin/index.php?page=user'>Kembali</a>"); }
if (!empty($_POST['password'])) {
    $password = MD5($_POST['password']);
    $sql = "UPDATE users SET username='$username', password='$password', level='$level' WHERE id='$id'";
} else {
    $sql = "UPDATE users SET username='$username', level='$level' WHERE id='$id'";
}
if ($conn->query($sql)) { header("Location: admin/index.php?page=user"); exit; }
else { echo "Error: " . $conn->error; }
?>
