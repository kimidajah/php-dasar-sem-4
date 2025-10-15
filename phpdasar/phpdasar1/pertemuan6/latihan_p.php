<?php 
if (isset($_POST['proses'])) {
	echo "<h2>Proses Pesan Menu Makan</h2>";
	$nama = $_POST['nama'];
	echo "Nama: ". $nama."<br><br>";

	$menu = $_POST['menu'];
	echo "Menu: ". $menu."<br><br>";

	$jumlah = $_POST['jumlah'];
	echo "Jumlah: ". $jumlah."<br><br>";

	$harga = $_POST['harga'];
	echo "Harga: ". $harga."<br><br>";

	$totalHarga = $jumlah * $harga;
	echo "Total Harga: ". $totalHarga."<br><br>";

	echo "Pesanan berhasil diproses!";

}
 ?>