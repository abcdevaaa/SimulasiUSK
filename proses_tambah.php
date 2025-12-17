<?php
session_start();
include "koneksi.php";

$title = $_POST['title'];
$description = $_POST['description'];
$category = $_POST['id_category'];
$status = $_POST['status'];
$id_user = $_SESSION['id_user'];

$sql = "INSERT INTO todo (title, description, status, id_category, id_user) VALUES ('$title','$description','$status','$category','$id_user')";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header ("location:index.php?tambah=sukses");
    exit;
} else {
    header ("location:tambah.php?tambah=gagal");
    exit;
}
?>                                         