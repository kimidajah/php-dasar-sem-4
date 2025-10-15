<?php
    // koneksi ke dbb
    $conn = mysqli_connect("localhost", 'root', '', 'latihandb');
    // ambil data dari table dosen
    $result = mysqli_query($conn, "SELECT * FROM dosen2");
    
    // ambil data dosen dari object result (fetch)
    $dosen = mysqli_fetch_row($result);
    var_dump($dosen);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Daftar Dosen</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Aksi</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>NIDN</th>
            <th>Email</th>
            <th>Prodi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result) :) ?>
            <tr>
                <td>1</td>
                <td>
                    <a href="">ubah</a>
                    <a href="">Hapus</a>
                </td>
                <td><img src="img/aila.jpg" width="50"></td>
                <td>Aila gema</td>
                <td>415642</td>
                <td>aila@umbandung.ac.id</td>
                <td>Teknik Informatika</td>
            </tr>
        <?php endwhile; ?>
    </table>
    
</body>
</html>