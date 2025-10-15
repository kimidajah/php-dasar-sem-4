<?php
// koneksi ke databases
$conn = mysqli_connect("localhost", "root", "", "phpdasar");

// ambil data dari atable mahasiswa / query data mahasiswa 
$result = mysqli_query($conn, "SELECT * FROM mahasiswa");

// ambil dara (fetch) mahasiswa dari object result
// mysqli_fetch_row() / mengembalikan indes numerik / angka
// mysqli_fetch_assoc() / mengembalikan index assosiatif
// mysqli_fetch_array() / lebih flexible bisa numerik dan assosiatif
// mysqli_fetch_object() 

// while ( $mhs = mysqli_fetch_assoc($result) ){
//     var_dump($mhs);
// }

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
    <?php while ($row = mysqli_fetch_assoc($result)) :?>
        <TR>
            <TD><?= $i ?></TD>
            <TD>
                <a href="">ubah</a>|
                <a href="">hapus</a>
            </TD>
            <TD>
                <img src="img/<?= $row["gambar"] ?>" alt="" width="70px">
            </TD>
            <TD><?= $row["nim"] ?></TD>
            <TD><?= $row["nama"] ?></TD>
            <TD><?= $row["email"] ?></TD>
            <TD><?= $row["jurusan"] ?></TD>

        </TR>
        <?php $i++; ?>
    <?php endwhile ?>

</table>
    
</body>
</html>