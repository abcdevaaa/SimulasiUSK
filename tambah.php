<?php
session_start();
include "koneksi.php";

$sql = "SELECT * FROM category";
$query = mysqli_query($koneksi, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
</head>
<body>
    <h1>Tambah Tugas</h1>

    <form action="proses_tambah.php" method="post">
        <label for="title">Judul</label><br>
        <input type="text" name="title" id=""><br>

        <label for="description">Deskripsi</label><br>
        <textarea name="description" id="" cols="30" rows="10"></textarea><br>

        <label for="id_category">Kategori</label><br>
        <select name="id_category" id="">
            <option value="">Pilih Kategori</option>
            <?php while($k = mysqli_fetch_assoc($query)) {?>
                <option value="<?=$k['id_category']?>"><?=$k['category']?></option>
            <?php } ?>
        </select><br>

        <label for="status">Status</label><br>
        <select name="status" id="">
            <option value="Pending">Pending</option>
            <option value="Done">Done</option>
        </select><br>

        <button type="submit">Tambah</button>
    </form>
</body>
</html>