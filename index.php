<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

$where = "WHERE id_user = '$id_user'";

if(isset($_GET['category']) && $_GET['category'] != "") {
    $id_kategori = $_GET['category'];
    $where .= "AND todo.id_category = '$id_kategori'";
}

if(isset($_GET['status']) && $_GET['status'] != "") {
    $status = $_GET['status'];
    $where .= "AND todo.status = '$status'";
}

$query = mysqli_query($koneksi, "SELECT todo.*, category.category FROM todo LEFT JOIN category
        ON todo.id_category = category.id_category  $where ORDER BY todo.id_user DESC");

$kategori = mysqli_query($koneksi, "SELECT * FROM category");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <nav>
        <div class="navbar">
            <div class="td">
                <a href="index.php">TodoList</a>
            </div>
                
            <div class="menu">
                <a href="profil.php">Profil</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="filter">
        <form method="GET">
            <label for="">Filter Kategori: </label>
            <select name="category" id="category" onchange = "this.form.submit()">
            <option value="">Semua Kategori</option>
            <?php while($k = mysqli_fetch_assoc($kategori)){ ?>
                <option value="<?= $k['id_category']?>" 
                <?= isset($_GET['category']) && $_GET['category'] == $k['id_category'] ? '' : ''?>>
                <?= $k['category']?></option>
            <?php } ?>
        </select><br>
        </form>

        <form method="GET">
            <label for="">Filter Status: </label>
            <select name="status" id="status" onchange = "this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending" <?=(isset($_GET['status']) && $_GET['status']) ? 'selected' : '' ?>>Pending</option>
            <option value="done" <?=(isset($_GET['status']) && $_GET['status']) ? 'selected' : '' ?>>Done</option>
        </select><br>
        </form>
    </div>

    <div class="btn-tambah">
        <a href="tambah.php"><button><strong>+ Tambah</strong></button></a>
    </div>

    <?php
        while($todo = mysqli_fetch_assoc($query)){
    ?>
    <div class="container">
    <div class="card">
        <div class="isi-card">
            <h3><?=$todo['title']?></h3>
            <p><?=$todo['description']?></p>
            <p><strong>Kategori: </strong> <?=$todo['category']?></p>
            <p><strong>Status:</strong> <?=$todo['status']?></p>
        </div>
        
        <div class="btn">
            <div class="btn-edit">
                <a href="edit.php?id_todo=<?=$todo['id_todo']?>"><button><strong>Edit</strong></button></a>
            </div>
            <div class="btn-hapus">
                <a href="hapus.php?id_todo=<?=$todo['id_todo']?>"><button><strong>Hapus</strong></button></a>
            </div>
            <a href="proses_favorit.php?id_todo=<?=$todo['id_todo']?>"><?= $todo['isFavorite'] ? '❤' : '🤍'?></a>
        </div>
    </div>
    </div>
    
    <?php } ?>
</body>
</html>