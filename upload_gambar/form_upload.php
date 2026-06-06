<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Tambah Berita</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial; background: #f4f6f9; padding: 30px; }
.card { background: white; max-width: 600px; margin: 0 auto; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.card h2 { margin-bottom: 20px; color: #2c3e50; }
label { display:block; margin-bottom: 5px; font-size: 14px; color: #555; }
input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
textarea { height: 120px; resize: vertical; }
button { padding: 10px 20px; background: #1abc9c; color: white; border: none; border-radius: 5px; cursor: pointer; }
button:hover { background: #16a085; }
.back { display:inline-block; margin-left:10px; padding: 10px 16px; background: #2c3e50; color: white; border-radius: 5px; text-decoration: none; }
</style>
</head>
<body>
<div class="card">
    <h2>📝 Tambah Berita</h2>
    <form action="proses_upload.php" method="POST" enctype="multipart/form-data">
        <label>Judul</label>
        <input type="text" name="title" required>
        <label>Konten</label>
        <textarea name="content" required></textarea>
        <label>Author</label>
        <input type="text" name="author" required>
        <label>Gambar</label>
        <input type="file" name="image" accept="image/*" required>
        <div>
            <button type="submit">📤 Upload</button>
            <a href="admin/index.php?page=berita" class="back">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
