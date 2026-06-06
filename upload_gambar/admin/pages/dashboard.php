<?php
// $conn sudah dari index.php, tidak perlu include koneksi
$total_berita = $conn->query("SELECT COUNT(*) as total FROM news")->fetch_assoc()['total'];
$total_user   = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
?>

<h3>Dashboard</h3>
<div style="display:flex; gap:20px; margin-top:15px;">
    <div style="background:white; padding:20px; border-radius:8px;
                box-shadow:0 2px 5px rgba(0,0,0,0.1); flex:1; text-align:center;">
        <h2 style="color:#3498db;"><?= $total_berita ?></h2>
        <p>Total Berita</p>
    </div>
    <div style="background:white; padding:20px; border-radius:8px;
                box-shadow:0 2px 5px rgba(0,0,0,0.1); flex:1; text-align:center;">
        <h2 style="color:#1abc9c;"><?= $total_user ?></h2>
        <p>Total User</p>
    </div>
</div>
<div style="margin-top:25px; background:white; padding:20px; border-radius:8px;">
    <p>Selamat datang, <strong><?= $_SESSION['user'] ?></strong>! 
       Anda login sebagai <strong><?= $_SESSION['level'] ?></strong>.</p>
</div>