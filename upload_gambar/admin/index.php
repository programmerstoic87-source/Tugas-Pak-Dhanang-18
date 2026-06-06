<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php"); exit;
}

include '../koneksi.php'; // tambah ini

$page    = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$allowed = ['dashboard', 'user', 'berita', 'tambah_user', 'edit_user'];
$admin_only = ['user', 'tambah_user', 'edit_user'];
if (!in_array($page, $allowed)) { $page = 'dashboard'; }
if (in_array($page, $admin_only) && $_SESSION['level'] != 'admin') { $page = 'dashboard'; }
?>
<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>
<div class="main">
    <div class="content">
        <?php include "pages/$page.php"; ?>
    </div>
    <?php include 'templates/footer.php'; ?>
</div>