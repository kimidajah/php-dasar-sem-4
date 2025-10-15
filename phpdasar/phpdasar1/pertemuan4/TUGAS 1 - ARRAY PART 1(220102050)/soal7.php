<!-- 7. Buatlah array yang berisi beberapa angka. Urutkan array tersebut dari terkecil ke terbesar, kemudian tampilkan isi array setelah diurutkan. -->

<?php
$angka = [1, 6, 2, 10, 9, 3, 7, 8, 4, 5];

echo "sebelum di sort : \<br>";
foreach($angka as $a){
    echo $a . " ";
}

sort($angka);

echo "<br>setelah di sort :<br>";
foreach ($angka as $b) {
    echo $b . " ";
}
?>