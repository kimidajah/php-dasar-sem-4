<!-- Diberikan array asosiatif yang berisi informasi produk berupa nama produk, harga, dan stok. Buatlah program untuk menampilkan produk yang memiliki harga paling mahal beserta jumlah stok yang tersedia. -->

<?php
$produk = [
    [
        "namaProduk" => "suzuki",
        "harga" => 20000000,
        "stok" => 12
    ],
    [_
        "namaProduk" => "YAMAHA",
        "harga" => 26000000,
        "stok" => 10
    ],
    [
        "namaProduk" => "HONDA",
        "harga" => 25000000,
        "stok" => 15
    ]
];


foreach($produk as $p){
    echo "Nama Produk : ". $p["namaProduk"]. "<br>";
    echo "Harga Produk : ". $p["harga"]. "<br>";
    echo "stok  : ". $p["stok"]. "<br><br>";
}

// Mencari produk dengan harga paling mahal
$produk_tertinggi = null;
foreach ($produk as $produk_item) {
    if ($produk_tertinggi === null || $produk_item['harga'] > $produk_tertinggi['harga']) {
        $produk_tertinggi = $produk_item;
    }
}

echo "<br>Produk dengan harga paling mahal:<br>";
echo "Nama Produk: " . $produk_tertinggi['namaProduk'] . "<br>";
echo "Harga: " . $produk_tertinggi['harga'] . "<br>";
echo "Stok Tersedia: " . $produk_tertinggi['stok'] . "<br>";

?>