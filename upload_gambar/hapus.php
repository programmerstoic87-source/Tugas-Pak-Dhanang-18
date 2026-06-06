<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php"); exit;
}
include 'koneksi.php';
$id  = $_GET['id'];
$row = $conn->query("SELECT image FROM news WHERE id='$id'")->fetch_assoc();
if ($row) {
    if (file_exists("upload/" . $row['image'])) { unlink("upload/" . $row['image']); }
    $conn->query("DELETE FROM news WHERE id='$id'");
}
header("Location: admin/index.php?page=berita");
exit;
?>
