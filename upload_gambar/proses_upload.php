<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php"); exit;
}
include 'koneksi.php';
$title   = $_POST['title'];
$content = $_POST['content'];
$author  = $_POST['author'];
$image      = $_FILES['image']['name'];
$image_baru = time() . '_' . basename($image);
$tmp        = $_FILES['image']['tmp_name'];
$target     = "upload/" . $image_baru;
$ext     = strtolower(pathinfo($image, PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'gif'];
if (!in_array($ext, $allowed)) { die("Format gambar tidak valid!"); }
if ($_FILES['image']['size'] > 2000000) { die("Ukuran gambar maksimal 2MB!"); }
if (move_uploaded_file($tmp, $target)) {
    $sql = "INSERT INTO news (title, content, author, image) VALUES ('$title', '$content', '$author', '$image_baru')";
    if ($conn->query($sql)) { header("Location: admin/index.php?page=berita"); exit; }
    else { echo "Error: " . $conn->error; }
} else { echo "Gagal upload gambar!"; }
?>
