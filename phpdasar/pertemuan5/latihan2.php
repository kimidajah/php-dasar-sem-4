<?php
    $mahasiswa = [
        ["Hilman", 220102050, "Teknik Informatika", "HilmanNur122@gmail.com"],
        ["kimid", 220102020, "Teknik Sipil", "kimid@gmail.com"]
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Semalamat datang di biodata mahasiswa</h1>
<?php foreach ($mahasiswa as $ms) :?>
    <ul>
        <li>Nama    :<?= $ms[0]?></li>
        <li>NIM     :<?= $ms[1]?></li>
        <li>Jurusan :<?= $ms[2]?></li>
        <li>Gmail   :<?= $ms[3]?></li>
    </ul>
<?php endforeach ?>
</body>
</html>