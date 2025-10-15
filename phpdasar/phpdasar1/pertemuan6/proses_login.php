<?php
    $username = $_POST["username"];
    $password = $_POST["password"];
        if ($username == "admin" && $password == "123") {
            header("Location: from_admin.php");
        } else {
            echo "$username tidak terdaftar";
        }
?>
