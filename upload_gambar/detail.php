<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
$id  = $_GET['id'];
$row = $conn->query("SELECT * FROM news WHERE id='$id'")->fetch_assoc();
if (!$row) { echo "Berita tidak ditemukan!"; exit; }
?>
<!DOCTYPE html>
<html>
<head>
<title>Detail Berita</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial; background: #f4f6f9; padding: 30px; }
.card { background: white; max-width: 700px; margin: 0 auto; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.card img { width: 100%; border-radius: 8px; margin-bottom: 20px; }
.card h2 { color: #2c3e50; margin-bottom: 10px; }
.meta { color: #888; font-size: 13px; margin-bottom: 15px; }
.content { line-height: 1.7; color: #444; }
.back { display:inline-block; margin-top:20px; padding: 8px 16px; background: #2c3e50; color: white; border-radius: 5px; text-decoration: none; }
</style>
</head>
<body>
<div class="card">
    <img src="upload/<?= $row['image'] ?>" alt="gambar">
    <h2><?= $row['title'] ?></h2>
    <p class="meta">✍️ <?= $row['author'] ?> &nbsp;|&nbsp; 📅 <?= $row['date'] ?></p>
    <p class="content"><?= nl2br($row['content']) ?></p>
    <a href="admin/index.php?page=berita" class="back">← Kembali</a>
</div>
</body>
</html>
