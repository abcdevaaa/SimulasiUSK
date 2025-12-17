<?php
session_start();
include "koneksi.php";

$id_user = $_SESSION['id_user'];
$sql = "SELECT * FROM user WHERE id_user = $id_user";
$query = mysqli_query($koneksi, $sql);

while($user = mysqli_fetch_assoc($query)){
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Profil</h1>

    <p><b>Nama Lengkap:</b> <?=$user['name']?></p>
    <p><b>Username:</b> <?=$user['username']?></p>
    <p><b>Tanggal Lahir:</b> <?=$user['birth_date']?></p>
    <p><b>Password:</b> *****</p>
</body>
</html>

<?php } ?>