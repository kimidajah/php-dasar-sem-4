<!-- Diberikan array multidimensi yang berisi daftar siswa beserta nilai ujian mereka.
Buatlah program untuk menampilkan nama siswa yang memiliki nilai tertinggi dalam ujian.
Buatlah program untuk menghitung rata-rata nilai ujian dari semua siswa yang ada dalam array multidimensi tsb. -->

<?php
    $siswa = [
        [
            "namaSiswa" => "hilman",
            "nilai" => 90,
        ],
        [
            "namaSiswa" => "nur",
            "nilai" => 85,
        ],
        [
            "namaSiswa" => "hakim",
            "nilai" => 88,
        ]
    ];

    // menampilkan siswa
    echo "Menampilkan Banyak siswa : <br>";
    foreach ($siswa as $a) {
        echo "nama : " . $a["namaSiswa"] . "<br>";
        echo "nilai : " . $a["nilai"] . "<br><br>";
    }
    echo "<br>================================<br>";

    // proses pencarian nilai tertinggi
    $nilai_tertinggi = 0;
    $siswa_tertinggi = "";
    foreach($siswa as $sis){
        if ($sis["nilai"] > $nilai_tertinggi){
            $nilai_tertinggi = $sis["nilai"];
            $siswa_tertinggi = $sis["namaSiswa"];
        }
    }

    echo "<br>siswa dengan nilai tertinggi : ". $nilai_tertinggi . "<br>";

    echo "<br>================================<br>";
    $total_nllai = 0;
    foreach ($siswa as $orang) {
        $total_nllai += $orang["nilai"];
    }

    $jumlah_siswa = count($siswa);
    $totalRataNilai = $total_nllai / $jumlah_siswa;

    echo "rata rata nilai siswa : ". $totalRataNilai ;
    
    ?>