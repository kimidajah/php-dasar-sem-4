<!-- 4. Buatlah array yang berisi beberapa nama negara.
Tampilkan nama negara yang panjangnya lebih dari 5 huruf. -->

<?php
$negara = ["indonesia", "malaysia", "Thailand", "cina", "nepal"];

echo "<h3>Nama Negara :<br></h3>";
foreach ($negara as $e){
    echo $e . "<br>";
}
 
echo "<br><h3>Negara yang lebih dari 5 huruf :</h3><br>";
foreach ($negara as $n) {
    if (strlen($n) > 5) {
        echo $n . "<br>";
    }
}
?>