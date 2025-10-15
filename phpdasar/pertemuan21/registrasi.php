<?php
include "functions.php";

if (isset($_POST["register"])){
    if (registrasi($_POST) > 0) {
        echo "<script>
            alert ('user baru berhasil di tambahkan');
            </script>";
    } else {
        echo mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registrasi</title>
    <style>
        label {
            display : block;
        }
    </style>
</head>
<body>

<h2>Halaman Registrasi</h2>

<form action="" method="post">
    <ul>
        <li>
            <label for="username">username</label>
            <input type="text" id="username" name="username"> 
        </li>
        <li>
            <label for="password">password</label>
            <input type="password" id="password" name="password"> 
        </li>
        <li>
            <label for="password2">Konfirmasi password</label>
            <input type="password" id="password2" name="password2"> 
        </li>
        <li>
            <button type="submit" name="register">register</button>

        </li>
    </ul>
</form>

<!-- Tambahan button untuk registrasi -->
<p>Sudah punya akun? <a href="http://localhost/phpdasar/pertemuan21/login.php">Login di sini</a></p>
    
</body>
</html>