<?php
if ($_SESSION['level'] != 'admin') { echo "<p style='color:red;'>⛔ Akses ditolak!</p>"; exit; }
include '../../koneksi.php';
$id  = $_GET['id'];
$row = $conn->query("SELECT * FROM users WHERE id='$id'")->fetch_assoc();
if (!$row) { echo "User tidak ditemukan!"; exit; }
?>
<h3>✏️ Edit User</h3>
<form action="../../proses_edit_user.php" method="POST" style="max-width:400px; background:white; padding:25px; border-radius:8px;">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <label style="display:block; margin-bottom:5px;">Username</label>
    <input type="text" name="username" value="<?= $row['username'] ?>" required style="width:100%; padding:9px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
    <label style="display:block; margin-bottom:5px;">Password Baru <small style="color:#888;">(kosongkan jika tidak diubah)</small></label>
    <input type="password" name="password" style="width:100%; padding:9px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
    <label style="display:block; margin-bottom:5px;">Level</label>
    <select name="level" style="width:100%; padding:9px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
        <option value="admin" <?= $row['level']=='admin' ? 'selected' : '' ?>>Admin</option>
        <option value="user" <?= $row['level']=='user' ? 'selected' : '' ?>>User</option>
    </select>
    <button type="submit" style="padding:10px 20px; background:#f39c12; color:white; border:none; border-radius:5px; cursor:pointer;">💾 Simpan</button>
    <a href="index.php?page=user" style="margin-left:10px; padding:10px 16px; background:#2c3e50; color:white; border-radius:5px; text-decoration:none;">Batal</a>
</form>
