<?php
include "koneksi.php";
$id=$_GET['id']??0;
$row=$conn->query("SELECT image FROM news WHERE id=$id")->fetch_assoc();
if($row && file_exists("upload/".$row['image'])) unlink("upload/".$row['image']);
$conn->query("DELETE FROM news WHERE id=$id")
    ? header("Location: tampil.php") : die("Gagal menghapus!");
?>
