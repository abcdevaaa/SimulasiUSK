<?php
include "koneksi.php";

$name = $_POST['name'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$birth_date = $_POST['birth_date'];

$sql = "INSERT INTO user (name, email, username, password, birth_date) VALUES ('$name', '$email', '$username', md5('$password'), '$birth_date')";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header ("location:login.php?daftar=sukses");
    exit;
} else {
    header ("location:daftar.php?daftar=gagal");
    exit;
}

?>