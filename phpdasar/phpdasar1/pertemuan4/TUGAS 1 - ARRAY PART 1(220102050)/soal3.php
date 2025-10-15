<!-- 3. Buatlah array yang berisi 5 angka ganjil.
Tampilkan isi dari array tersebut.
Hitung jumlah semua angka dalam array angka ganjil.
Skor : 10 -->

<?php

    $angka = [1, 3, 5, 7, 9];

    foreach($angka as $a){
        echo "$a ";
    }

    echo "<br>";
    $jumlah = array_sum($angka);
    echo "jumlah : $jumlah";
?>