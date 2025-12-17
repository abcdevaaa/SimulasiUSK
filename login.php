<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <form action="proses_login.php" method="post">
        <label for="username"><strong>Username</strong></label><br>
        <input type="text" name="username" id=""><br>

        <label for="password"><strong>Password</strong></label><br>
        <input type="password" name="password" id=""><br>

        <input type="submit" value="Login">
        <p>Belum memiliki akun? <a href="daftar.php"><strong>Daftar</strong></a></p>
    </form>
</body>
</html>