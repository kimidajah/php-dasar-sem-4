<?php
// cek apakah tombol submit sudah ditekan atau belum
if (isset($_POST["submit"])) {
    // cek username dan password
    if ($_POST["username"] == "admin" && $_POST["password"] == "cobaaja") {
        // jika benar, redirect ke halaman admin
        header('Location : admin(digabung).php');
        exit;
    } else {
        $error = true;
    }
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contoh form loin (digabung)</title>
</head>
<body>

<h1>Login Admin</h1>
<?php if(isset($error)) :?>
    <p style="color : red, font-style : italic;">Username atau Password Invalid</p>
<?php endif ?>    
<ul>
    <form action="" method="post">
        <li>
            <label for="username">Username</label>
            <input type="text" name="username" id="username">
        </li>
        <li>
            <label for="Password">Password</label>
            <input type="password" name="Password" id="Password">
        </li>
        <li>
            <button type="submit" name="submit">Login</button>
        </li>
    </form>
</ul>

</body>
</html>