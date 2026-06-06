<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: admin/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial; background: #2c3e50; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
.login-box { background: white; padding: 35px 30px; border-radius: 10px; width: 350px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); }
.login-box h2 { text-align: center; margin-bottom: 25px; color: #2c3e50; }
input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
button { width: 100%; padding: 11px; background: #1abc9c; color: white; border: none; border-radius: 5px; font-size: 15px; cursor: pointer; }
button:hover { background: #16a085; }
.error { color: red; font-size: 13px; margin-bottom: 10px; }
</style>
</head>
<body>
<div class="login-box">
    <h2>🔐 Admin Login</h2>
    <?php if (isset($_GET['error'])): ?>
    <p class="error">⚠️ Username atau password salah!</p>
    <?php endif; ?>
    <form action="proses_login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
