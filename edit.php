<?php
session_start();
include "koneksi.php";

$id_todo = $_GET['id_todo'];

$sql = "SELECT * FROM todo WHERE id_todo = $id_todo";
$todo = mysqli_query($koneksi, $sql);
$t = mysqli_fetch_assoc($todo);

$kategori = mysqli_query($koneksi, "SELECT * FROM category");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
    <h1>Edit Tugas</h1>

    <form action="proses_edit.php" method="post">
        <input type="hidden" name="id_todo" value="<?=$t['id_todo']?>">

        <label for="title">Judul</label><br>
        <input type="text" name="title" id="" value="<?=$t['title']?>"><br>

        <label for="description">Deskripsi</label><br>
        <textarea name="description" id="" cols="30" rows="10"><?=$t['description']?></textarea><br>

        <label for="id_category">Kategori</label><br>
        <select name="id_category" id="">
            <option value="">Pilih Kategori</option>
            <?php while($k = mysqli_fetch_assoc($kategori)) {?>
                <option value="<?=$k['id_category']?>"
                <?=$t['id_category'] == $k['id_category'] ? 'selected' : ''?>>
                <?=$k['category']?></option>
            <?php } ?>
        </select><br>

        <label for="birth_date">Tanggal Lahir</label><br>
        <select name="status" id="">
            <option value="Pending" <?=$t['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Done" <?=$t['status'] == 'Done' ? 'selected' : '' ?>>Done</option>
        </select><br>

        <button type="submit">Edit</button>
    </form>
</body>
</html>