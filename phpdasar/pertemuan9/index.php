<?php
require "functions.php";
$mahasiswa = query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
</head>
<body>

<h1>Daftar Mahasiswa</h1>

<table border="1" cellpadding="10" cellspacing="0">

    <TR>
        <TH>NO. </TH>
        <TH>AKSI</TH>
        <TH>GAMBAR</TH>
        <TH>NIM</TH>
        <TH>NAMA</TH>
        <TH>EMAIL</TH>
        <TH>JURUSAN</TH>

    </TR>

    <?php $i = 1; ?>
    <?php foreach ($mahasiswa as $row) :?>
        <TR>
            <TD><?= $i ?></TD>
            <TD>
                <a href="">ubah</a>|
                <a href="">hapus</a>
            </TD>
            <TD>
                <img src="img/<?= $row["gambar"] ?>" width="70px">
            </TD>
            <TD><?= $row["nim"] ?></TD>
            <TD><?= $row["nama"] ?></TD>
            <TD><?= $row["email"] ?></TD>
            <TD><?= $row["jurusan"] ?></TD>

        </TR>
        <?php $i++; ?>
    <?php endforeach ?>

</table>
    
</body>
</html>