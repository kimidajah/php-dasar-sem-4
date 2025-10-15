<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require "functions.php";

// Konfigurasi
$jumlahDataPerHalaman = 2;
$jumlahData = count(query("SELECT * FROM mahasiswa"));
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
$halamanAktif = (isset($_GET['halaman'])) ? $_GET["halaman"] : 1;
$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

// Pencarian
if (isset($_POST['cari'])) {
    $keyword = $_POST["keyword"];
    $mahasiswa = cari($keyword);
    
    // Hitung jumlah data hasil pencarian
    $jumlahData = count($mahasiswa);
    // Hitung ulang jumlah halaman berdasarkan hasil pencarian
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
    // Set halamanAktif kembali ke halaman 1
    $halamanAktif = 1;
    // Reset awalData
    $awalData = 0;
} else {
    $mahasiswa = query("SELECT * FROM mahasiswa LIMIT $awalData, $jumlahDataPerHalaman");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <style>
        /* Reset default margin and padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        /* Container styles */
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Header styles */
        h1 {
            margin-bottom: 20px;
            text-align: center;
        }

        /* Logout link styles */
        a[href="logout.php"] {
            display: block;
            text-align: right;
            margin-bottom: 20px;
            color: #333;
        }

        /* Add Mahasiswa link styles */
        a[href="tambah.php"] {
            display: block;
            text-align: center;
            margin-bottom: 20px;
            text-decoration: none;
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border-radius: 4px;
        }

        /* Search form styles */
        form {
            margin-bottom: 20px;
        }

        input[type="text"] {
            width: calc(100% - 80px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button[type="submit"] {
            padding: 10px 20px;
            border: none;
            background-color: #007bff;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* Navigation styles */
        div.navigation {
            text-align: center;
            margin-bottom: 20px;
        }

        div.navigation a {
            display: inline-block;
            padding: 5px 10px;
            margin: 0 5px;
            text-decoration: none;
            color: #007bff;
            border: 1px solid #007bff;
            border-radius: 4px;
        }

        div.navigation a:hover {
            background-color: #007bff;
            color: #fff;
        }

        div.navigation a.active {
            background-color: #007bff;
            color: #fff;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        /* Actions column styles */
        .actions a {
            margin-right: 5px;
            text-decoration: none;
            color: #007bff;
        }

        .actions a.delete-link {
            color: #ff0000;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        /* Confirm dialog styles */
        .confirm-dialog {
            display: none;
        }

        /* Responsive styles */
        @media screen and (max-width: 600px) {
            input[type="text"] {
                width: 100%;
            }
        }

    </style>
</head>
<body>

<div class="container">
    <a href="logout.php">Logout</a>
    <h1>Daftar Mahasiswa</h1>
    <a href="tambah.php" style="display:block; text-align:center; margin-bottom:20px;">Tambah Mahasiswa Baru</a>

    <form action="" method="POST">
        <input type="text" name="keyword" size="40" autofocus placeholder="Masukkan keyword pencarian" autocomplete="off">
        <button type="submit" name="cari">Cari</button>
    </form>
    <br><br>

    <!-- Navigasi -->
    <?php if ($jumlahHalaman > 1) : ?>
        <div>
            <?php if ($halamanAktif > 1) : ?>
                <a href="?halaman=<?= $halamanAktif - 1 ?>">&laquo;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                <?php if ($i == $halamanAktif) : ?>
                    <a href="?halaman=<?= $i ?>" style="font-weight: bold; color: red;"><?= $i ?></a>
                <?php else : ?>
                    <a href="?halaman=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($halamanAktif < $jumlahHalaman) : ?>
                <a href="?halaman=<?= $halamanAktif + 1 ?>">&raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <br>
    <table>
        <tr>
            <th>NO.</th>
            <th>Aksi</th>
            <th>Gambar</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jurusan</th>
        </tr>
        <?php $i = $awalData + 1; ?>
        <?php foreach ($mahasiswa as $row) : ?>
            <tr>
                <td><?= $i ?></td>
                <td class="actions">
                    <a href="ubah.php?id=<?= $row["id"] ?>">Ubah</a>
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
    
</body>
</html>
