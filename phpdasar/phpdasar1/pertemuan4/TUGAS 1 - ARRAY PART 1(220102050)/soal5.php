<!-- Diberikan array angka: [2, 4, 6, 8, 10]. Ubahlah nilai masing-masing elemen array tersebut menjadi hasil pangkat 2. Sehingga menjadi [4, 16, 36, 64, 100]. -->
<?php
$angka = [2, 4, 6, 8, 10];

foreach($angka as $index => $pangkat){
    $angka[$index] = $pangkat * $pangkat;
}

echo "hasil: [";
foreach ($angka as $index => $nilai) {
    if ($index > 0) {
        echo ", ";
    }
    echo $nilai;
}
echo "]";
?>