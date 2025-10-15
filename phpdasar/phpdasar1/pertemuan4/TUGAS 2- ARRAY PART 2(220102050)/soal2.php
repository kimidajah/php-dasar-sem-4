<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Multidimensi dengan Gambar</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        img {
            max-width: 100px;
            max-height: 100px;
        }
    </style>
</head>
<body>

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Foto</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Contoh array asosiatif multidimensi
        $data = array(
            array("nama" => "Hilman", "umur" => 20, "foto" => "img/Hilman.png"),
            array("nama" => "Naruto", "umur" => 15, "foto" => "img/naruto.jpg"),
            array("nama" => "Sasuke", "umur" => 15, "foto" => "img/sasuke.png"),
            array("nama" => "luffy", "umur" => 19, "foto" => "img/luffy.png"),
            array("nama" => "waduh", "umur" => 99, "foto" => "img/waduh.jpeg")
        );

        // Menampilkan data dalam bentuk tabel
        foreach ($data as $row) {
            echo "<tr>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td>" . $row['umur'] . "</td>";
            echo "<td><img src='" . $row['foto'] . "' alt='" . $row['nama'] . "'></td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
