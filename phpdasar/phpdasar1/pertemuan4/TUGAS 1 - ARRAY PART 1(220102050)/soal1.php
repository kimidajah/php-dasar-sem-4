<?php
//1.Buatlah sebuah array numerik yang berisi nama-nama buah seperti "apel", "pisang", "mangga", dan "jeruk".
// Tampilkan isi dari array tersebut.
// Tambahkan buah "anggur" ke dalam array yang sudah ada, kemudian tampilkan isi array setelah penambahan.
// Skor : 10

$buah = ["apel", "pisang", "mangga"];

foreach ($buah as $a){
    echo "$a <br>";
}

echo "<br>";
$buah[] = "anggur";
foreach ($buah as $a){
    echo "$a <br>";
}

?>