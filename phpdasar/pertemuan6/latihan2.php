<?php
// array assosiativ
    $mahasiswa = [
        [
        "nama" => "Muhamad HIlman Nur Hakim",
        "nim" => "220102050",
        "email" => "Hilmankasep1234@gmail.com",
        "jurusan" => "Teknik Informatika",
        "poto" => "1.jpg"
        ],
        [
        "nama" => "Kim.id",
        "nim" => "21231",
        "email" => "kimidkasep@gmail.com",
        "jurusan" => "Teknik industri",
        "poto" => "2.jpg"
        ]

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

        <h1>Daftar Mahasiswa</h1>

        <?php foreach($mahasiswa as $a) :?>
        <ul>
            <li>
                <img src="img/<?=$a["poto"] ?>" >
            </li>
            <li><?=$a["nama"]?></li>
            <li><?=$a["nim"]?></li>
            <li><?=$a["email"]?></li>
            <li><?=$a["jurusan"]?></li>
        </ul>
        <?php endforeach?>
    
</body>
</html>