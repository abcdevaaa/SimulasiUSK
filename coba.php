<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

if(isset($_GET['category']) && $_GET['category'] !== "") {
    $id_category = $_GET['category'];
    $query = mysqli_query($koneksi, "SELECT todo.*, category.category FROM todo LEFT JOIN category
                                    ON todo.id_category = category.id_category
                                    WHERE todo.id_category = '$id_category' ORDER by todo.id_todo DESC");
} else {
    $query = mysqli_query($koneksi, "SELECT todo.*, category.category FROM todo LEFT JOIN category
                                    ON todo.id_category = category.id_category WHERE id_user = 3");
}

$kategori = mysqli_query($koneksi, "SELECT * FROM category");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav>
        <p>TodoList</p>
        <a href="profil.php">Profil</a>
        <a href="logout.php">Logout</a>
    </nav>

    <form action="" method="get">
        <label for="">Filter Kategori: </label>
        <select name="category" id="" onchange = "this.form.submit()">
        <option value="">Semua</option>
        <?php while($k = mysqli_fetch_assoc($kategori)){ ?>
            <option value="<?= $k['id_category']?>" 
            <?= isset($_GET['category']) && $_GET['category'] == $k['id_category'] ? 'selected' : ''?>>
            <?= $k['category']?></option>
        <?php } ?>
    </select><br>
    </form>

    <a href="tambah.php"><button>Tambah</button></a>

    <?php
        while($todo = mysqli_fetch_assoc($query)){
    ?>
    <h3><?=$todo['title']?></h3>
    <p><?=$todo['description']?></p>
    <p>Kategori: <?=$todo['category']?></p>
    <p>Status: <?=$todo['status']?></p>
    
    <a href="edit.php?id_todo=<?=$todo['id_todo']?>"><button>Edit</button></a>
    <a href="hapus.php?id_todo=<?=$todo['id_todo']?>"><button>Hapus</button></a>

    <?php } ?>
</body>
</html>