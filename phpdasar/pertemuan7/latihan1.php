<?php 
    $mahasiswa = [
        [
            "nama" => "Hilman nur hakim",
            "nim" => 2201020250,
            "email" => "Hilaman142368@gmail.com",
            "jurusan" => "Teknik infoematika",
            "gambar" => "c.png"
        ],
        [
            "nama" => "GUNG nur hakim",
            "nim" => 2201020202,
            "email" => "agung142368@gmail.com",
            "jurusan" => "Teknik infoematika",
            "gambar" => "1.jpeg"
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
    <ul>
        <?php foreach ($mahasiswa as $mhs) : ?>
            <li>
                <a href="latihan2.php?nama=<?=$mhs["nama"]; ?>&nim=<?=$mhs["nim"]; ?>&email=<?=$mhs["email"]; ?>&jurusan=<?=$mhs["jurusan"]; ?>&gambar=<?=$mhs["gambar"]; ?>"><?=$mhs["nama"];?></a>
            </li>
            <?php endforeach ?>
    </ul>
    
</body>
</html>
   
