<?php
if ($_SESSION['level'] != 'admin') { echo "<p style='color:red;'>⛔ Akses ditolak!</p>"; exit; }
?>
<h3>➕ Tambah User</h3>
<form action="../../proses_tambah_user.php" method="POST" style="max-width:400px; background:white; padding:25px; border-radius:8px;">
    <label style="display:block; margin-bottom:5px;">Username</label>
    <input type="text" name="username" required style="width:100%; padding:9px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
    <label style="display:block; margin-bottom:5px;">Password</label>
    <input type="password" name="password" required style="width:100%; padding:9px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
    <label style="display:block; margin-bottom:5px;">Level</label>
    <select name="level" style="width:100%; padding:9px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
        <option value="admin">Admin</option>
        <option value="user">User</option>
    </select>
    <button type="submit" style="padding:10px 20px; background:#1abc9c; color:white; border:none; border-radius:5px; cursor:pointer;">💾 Simpan</button>
    <a href="index.php?page=user" style="margin-left:10px; padding:10px 16px; background:#2c3e50; color:white; border-radius:5px; text-decoration:none;">Batal</a>
</form>
