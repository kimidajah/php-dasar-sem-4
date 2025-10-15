<?php
session_start();

require 'functions.php';

// cek cookie
if (isset($_COOKIE['id']) && isset($_COOKIE['key'])) {
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    // ambil username berdasarkan id
    $result = mysqli_query($conn, "SELECT username FROM users WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // cek cookie dan username
    if ($key === hash("sha256", $row['username'])){
        $_SESSION['login'] = true;
    }
}

if (isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

$error = false; // variabel untuk menentukan apakah terjadi kesalahan

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    // cek username
    if (mysqli_num_rows($result) === 1) {
        // cek password
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row["password"])) {
           // set session
           $_SESSION["login"] = true;

           // cek rememberme
           if (isset($_POST["rememberme"])){
                // buat cookie
                setcookie('id', $row['id'], time() + 60);
                setcookie('key', hash("sha256", $row["username"]), time() + 60);
                
           }

            header("Location: index.php");
            exit;
        }
    }
    $error = true; // set variabel error jika login gagal
}
?>

<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
</head>
<body>

<h1>Halaman Login</h1>
<?php if($error) : ?>
    <p style="color: red; font-style: italic;">Username atau password salah</p>
<?php endif; ?>

<form action="" method="post">
    <ul>
        <li>
            <label for="username">Username</label>
            <input type="text" id="username" name="username">
        </li>
        <li>
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </li>
        <li>
            <input type="checkbox" id="rememberme" name="rememberme">
            <label for="rememberme">Remember Me</label>
        </li>
        <li>
            <button type="submit" name="login">Login</button>
        </li>
    </ul>
</form>

<!-- Tambahan button untuk registrasi -->
<p>Belum punya akun? <a href="http://localhost/phpdasar/pertemuan21/registrasi.php">Registrasi di sini</a></p>

</body>
</html>

