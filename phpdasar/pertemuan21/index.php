<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

// Include your functions.php which contains your database connection and query function
require "functions.php";

// Fetch students data from database
$mahasiswa = query("SELECT * FROM mahasiswa");

// tombol cari ditekan
if ( isset($_POST['cari'])) {
    $mahasiswa = cari($_POST["keyword"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .actions {
            text-align: center;
        }

        .actions a {
            text-decoration: none;
            margin: 0 5px;
            padding: 3px 8px;
            border-radius: 4px;
            background-color: #007bff;
            color: #fff;
        }

        .actions a:hover {
            background-color: #0056b3;
        }

        .delete-link {
            color: #ff0000;
        }

        .loader{
            width :100px;
            position : absolute;
            top : 188px;
            left : 210px:
            z-index :-1;
            display : none;
        }

        @media print {
            .logout, .tambah, .form-cari, .actions {
                display : none;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <a href="logout.php" class="logout">logout</a>
    <h1>Daftar Mahasiswa</h1>
    <a href="tambah.php" style="display:block; text-align:center; margin-bottom:20px;" class="tambah">Tambah Mahasiswa Baru</a>

    <form action="" method="POST" class="form-cari">

        <input type="text" name="keyword" size="40" autofocus placeholder="masukan keyword pencarian" autocomplete="off" id="keyword">
        <button type="submit" name="cari" id="tombol_cari">Cari</button>

        <img src="gif/loader.gif" class="loader">

    </form>
    
    <br>
    <div id="table">
        <table>
            <tr>
                <th>NO.</th>
                <th class="actions">Aksi</th>
                <th>Gambar</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jurusan</th>
            </tr>
            <?php $i = 1; ?>
            <?php foreach ($mahasiswa as $row) :?>
                <tr>
                    <td><?= $i ?></td>
                    <td class="actions">
                        <a href="ubah.php?id=<?= $row["id"] ?>">ubah</a>
                        <a href="hapus.php?id=<?= $row["id"] ?>" onclick="return confirm('Yakin?')" class="delete-link">Hapus</a>
                    </td>
                    <td>
                        <img src="img/<?= $row["gambar"] ?>" width="70px">
                    </td>
                    <td><?= $row["nim"] ?></td>
                    <td><?= $row["nama"] ?></td>
                    <td><?= $row["email"] ?></td>
                    <td><?= $row["jurusan"] ?></td>
                </tr>
                <?php $i++; ?>
            <?php endforeach ?>
        </table>
    </div>
</div>
<script src="jquery-3.7.1.js"></script>
<script src="js/script.js">

</script>
    
</body>
</html>
