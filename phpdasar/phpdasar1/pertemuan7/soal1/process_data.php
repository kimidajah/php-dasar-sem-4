<!DOCTYPE html>
<html>
<head>
    <title>Process Data Pengguna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0f2f1; /* Biru langit */
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #004d40; /* Hijau gelap */
        }
        .data-container {
            background-color: #ffffff; /* Putih */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #004d40; /* Hijau gelap */
        }
        .edit-link {
            display: block;
            margin-top: 20px;
            color: #004d40; /* Hijau gelap */
            text-decoration: none;
        }
        .edit-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="data-container">
        <h2>Data Pengguna</h2>
        <?php
        // Menerima data dari halaman input_data.php menggunakan metode POST
        $nama = $_POST['nama'];
        $usia = $_POST['usia'];
        $alamat = $_POST['alamat'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $poto = $_POST['poto'];
        
        // Menyimpan data ke dalam array
        $data_pengguna = array(
            'nama' => $nama,
            'usia' => $usia,
            'alamat' => $alamat,
            'jenis_kelamin' => $jenis_kelamin,
            'poto' => $poto
        );
        
        // Menampilkan data pengguna
        echo "<label>Nama:</label> " . $data_pengguna['nama'] . "<br>";
        echo "<label>Usia:</label> " . $data_pengguna['usia'] . "<br>";
        echo "<label>Alamat:</label> " . $data_pengguna['alamat'] . "<br>";
        echo "<label>Jenis Kelamin:</label> " . $data_pengguna['jenis_kelamin'] . "<br>";
        echo "<label>Foto:</label> " . $data_pengguna['poto'] . "<br>";
        ?>
    </div>
    <a class="edit-link" href="input_data.php?nama=<?php echo $data_pengguna['nama']; ?>
    &usia=<?php echo $data_pengguna['usia']; ?>
    &alamat=<?php echo $data_pengguna['alamat']; ?>
    &jenis_kelamin=<?php echo $data_pengguna['jenis_kelamin']; ?>">Edit Data</a>
</body>
</html>
