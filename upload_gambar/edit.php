<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php"); exit;
}
include 'koneksi.php';
$id  = $_GET['id'];
$row = $conn->query("SELECT * FROM news WHERE id='$id'")->fetch_assoc();
if (!$row) { echo "Data tidak ditemukan!"; exit; }
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Berita</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial; background: #f4f6f9; padding: 30px; }
.card { background: white; max-width: 600px; margin: 0 auto; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.card h2 { margin-bottom: 20px; color: #2c3e50; }
label { display:block; margin-bottom: 5px; font-size: 14px; color: #555; }
input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
textarea { height: 120px; resize: vertical; }
.preview { width: 150px; border-radius: 6px; margin-bottom: 15px; }
button { padding: 10px 20px; background: #f39c12; color: white; border: none; border-radius: 5px; cursor: pointer; }
.back { display:inline-block; margin-left:10px; padding: 10px 16px; background: #2c3e50; color: white; border-radius: 5px; text-decoration: none; }
</style>
</head>
<body>
<div class="card">
    <h2>✏️ Edit Berita</h2>
    <img src="upload/<?= $row['image'] ?>" class="preview">
    <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="image_lama" value="<?= $row['image'] ?>">
        <label>Judul</label>
        <input type="text" name="title" value="<?= $row['title'] ?>" required>
        <label>Konten</label>
        <textarea name="content" required><?= $row['content'] ?></textarea>
        <label>Author</label>
        <input type="text" name="author" value="<?= $row['author'] ?>" required>
        <label>Ganti Gambar (opsional)</label>
        <input type="file" name="image">
        <div>
            <button type="submit">💾 Simpan</button>
            <a href="admin/index.php?page=berita" class="back">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
