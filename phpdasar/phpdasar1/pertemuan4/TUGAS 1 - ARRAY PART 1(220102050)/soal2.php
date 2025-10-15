<!-- 2. Buatlah sebuah array asosiatif yang berisi informasi mahasiswa seperti nama, umur, dan jurusan.
Tampilkan informasi mahasiswa tersebut.
Tambahkan informasi mahasiswa baru ke dalam array yang sudah ada, kemudian tampilkan isi array setelah penambahan.
Skor : 10 -->

<?php

// Array asosiatif dengan informasi mahasiswa
$mahasiswa = array(
    array(
        "nama" => "Hilman",
        "umur" => 20,
        "jurusan" => "Teknik Informatika"
    ),
    array(
        "nama" => "Ilma",
        "umur" => 21,
        "jurusan" => "Manajemen Bisnis"
    ),
    array(
        "nama" => "Kania",
        "umur" => 19,
        "jurusan" => "Psikologi"
    )
);

// Menampilkan informasi mahasiswa
echo "Informasi Mahasiswa:<br>";
foreach ($mahasiswa as $mhs) {
    echo "Nama: " . $mhs['nama'] . "<br>Umur: " . $mhs['umur'] . "<br>Jurusan: " . $mhs['jurusan'] . "<br><br>";
}

// Menambahkan informasi mahasiswa baru
$mahasiswa_baru = array(
    "nama" => "Nur",
    "umur" => 22,
    "jurusan" => "Ekonomi"
);
array_push($mahasiswa, $mahasiswa_baru);

// Menampilkan isi array setelah penambahan
echo "<br>Setelah penambahan mahasiswa baru:<br>";
foreach ($mahasiswa as $mhs) {
    echo "Nama: " . $mhs['nama'] . "<br>Umur: " . $mhs['umur'] . "<br>Jurusan: " . $mhs['jurusan'] . "<br><br>";
}

?>

