<?php
//Buatlah array yang berisi beberapa kata-kata. Tampilkan kata-kata tersebut dalam urutan terbalik.

$kalimat = ["halo", "selamat", "sore", ", ","Hilman"];

echo "sebelum dibalik <br>";
for ($a = 0; $a < count($kalimat); $a++){
    echo "$kalimat[$a] ";
}

echo "<br><br>sesudah di balik urutannya <br>";
for ($a = count($kalimat) - 1; $a >= 0; $a--){
    echo "$kalimat[$a] ";
}

?>