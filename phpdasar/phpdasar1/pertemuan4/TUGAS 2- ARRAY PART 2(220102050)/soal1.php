<?php

// Array asosiatif multidimensi untuk menyimpan data barang
$barang = array(
    array("kode" => "B001", "nama" => "Baju", "harga" => 100000, "stok" => 10),
    array("kode" => "B002", "nama" => "Celana", "harga" => 150000, "stok" => 15),
    array("kode" => "B003", "nama" => "Sepatu", "harga" => 200000, "stok" => 20)
);

// Menampilkan semua barang yang tersedia
function tampilkanBarang($barang) {
    echo "Daftar Barang:<br>";
    echo "=====================================<br>";
    echo "Kode----Nama----Harga----Stok<br>";
    echo "=====================================<br>";
    foreach ($barang as $item) {
        echo $item['kode'] . "----" . $item['nama'] . "----" . $item['harga'] . "----" . $item['stok'] . "<br>";
    }
    echo "<br>";
}

// Menambahkan barang baru ke dalam array
function tambahBarang(&$barang, $kode, $nama, $harga, $stok) {
    $barang[] = array("kode" => $kode, "nama" => $nama, "harga" => $harga, "stok" => $stok);
    echo "Barang baru telah ditambahkan.<br>";
}

// Mengupdate harga barang
function updateHargaBarang(&$barang, $kode, $harga) {
    foreach ($barang as &$item) {
        if ($item['kode'] == $kode) {
            $item['harga'] = $harga;
            echo "Harga barang dengan kode $kode telah diupdate.<br>";
            return;
        }
    }
    echo "Data barang dengan kode $kode tidak ditemukan.<br>";
}

// Mengupdate stok barang
function updateStokBarang(&$barang, $kode, $stok) {
    foreach ($barang as &$item) {
        if ($item['kode'] == $kode) {
            $item['stok'] = $stok;
            echo "Stok barang dengan kode $kode telah diupdate.<br>";
            return;
        }
    }
    echo "Data barang dengan kode $kode tidak ditemukan.<br>";
}

// Menghapus barang dari daftar
function hapusBarang(&$barang, $kode) {
    foreach ($barang as $key => $item) {
        if ($item['kode'] == $kode) {
            unset($barang[$key]);
            echo "Barang dengan kode $kode telah dihapus dari daftar.<br>";
            return;
        }
    }
    echo "Data barang dengan kode $kode tidak ditemukan.<br>";
}

// Contoh penggunaan fungsi-fungsi di atas

// Menampilkan semua barang
tampilkanBarang($barang);

// Menambahkan barang baru
tambahBarang($barang, "B004", "Topi", 50000, 30);

// Menampilkan semua barang setelah penambahan barang baru
tampilkanBarang($barang);

// Mengupdate harga barang
updateHargaBarang($barang, "B002", 170000);

// Menampilkan semua barang setelah update harga
tampilkanBarang($barang);

// Mengupdate stok barang
updateStokBarang($barang, "B003", 25);

// Menampilkan semua barang setelah update stok
tampilkanBarang($barang);

// Menghapus barang
hapusBarang($barang, "B003");

// Menampilkan semua barang setelah penghapusan barang
tampilkanBarang($barang);

?>
