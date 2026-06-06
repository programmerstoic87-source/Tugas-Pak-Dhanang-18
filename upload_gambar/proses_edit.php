<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php"); exit;
}
include 'koneksi.php';
$id         = $_POST['id'];
$title      = $_POST['title'];
$content    = $_POST['content'];
$author     = $_POST['author'];
$image_lama = $_POST['image_lama'];
if ($_FILES['image']['name'] != '') {
    $image      = $_FILES['image']['name'];
    $image_baru = time() . '_' . basename($image);
    $tmp        = $_FILES['image']['tmp_name'];
    $target     = "upload/" . $image_baru;
    $ext        = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed    = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($ext, $allowed)) { die("Format gambar tidak valid!"); }
    if (move_uploaded_file($tmp, $target)) {
        if (file_exists("upload/" . $image_lama)) { unlink("upload/" . $image_lama); }
        $image_final = $image_baru;
    } else { die("Gagal upload gambar!"); }
} else { $image_final = $image_lama; }
$sql = "UPDATE news SET title='$title', content='$content', author='$author', image='$image_final' WHERE id='$id'";
if ($conn->query($sql)) { header("Location: admin/index.php?page=berita"); exit; }
else { echo "Error: " . $conn->error; }
?>
