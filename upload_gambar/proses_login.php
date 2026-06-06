<?php
session_start();
include 'koneksi.php';
$username = $_POST['username'];
$password = MD5($_POST['password']);
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $_SESSION['user']  = $row['username'];
    $_SESSION['level'] = $row['level'];
    $_SESSION['id']    = $row['id'];
    header("Location: admin/index.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
?>
