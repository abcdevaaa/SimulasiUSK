<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar</title>
    <link rel="stylesheet" href="css/daftar.css">
</head>
<body>
    <nav>
        <div class="navbar">
            <h3><b>TodoList</b></h3>
        </div>
        
    </nav>
   

    <form action="proses_daftar.php" method="post">
        <h1>Daftar Pengguna Baru</h1>
        <label for="name"><b>Nama Lengkap</b></label><br>
        <input type="text" name="name" id=""><br>

        <label for="email"><b>Email</b></label><br>
        <input type="text" name="email" id=""><br>

        <label for="username"><b>Username</b></label><br>
        <input type="text" name="username" id=""><br>

        <label for="password"><b>Password</b></label><br>
        <input type="password" name="password" id=""><br>

        <label for="birth_date"><b>Tanggal Lahir</b></label><br>
        <input type="date" name="birth_date" id=""><br>

        <button type="submit">Daftar</button>
        <p>Sudah memiliki akun? <a href="daftar.php"><strong>Login</strong></a></p>
    </form>
</body>
</html>