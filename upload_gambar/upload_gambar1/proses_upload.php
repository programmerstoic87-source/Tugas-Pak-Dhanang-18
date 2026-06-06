<?php
include "koneksi.php";
$title=$_POST['title']; $content=$_POST['content']; $author=$_POST['author'];
$image=$_FILES['image']['name'];
$image_baru=time().'_'.basename($image);
$ext=strtolower(pathinfo($image,PATHINFO_EXTENSION));
if(!in_array($ext,['jpg','jpeg','png','gif'])) die("Format tidak valid!");
if(move_uploaded_file($_FILES['image']['tmp_name'],"upload/".$image_baru)){
    $sql="INSERT INTO news(title,content,author,image) VALUES('$title','$content','$author','$image_baru')";
    $conn->query($sql)===TRUE ? header("Location: tampil.php") : die("Error: ".$conn->error);
} else { die("Gagal upload!"); }
?>
