<!DOCTYPE html>
<html>
<head>
	<title>Form Pesan Menu Makanan</title>
</head>
<body>
	<form action="latihan_p.php" method="post" name="input">
		<h2>Form Pesan Menu Makanan</h2>
			<label>Nama: </label> 
			<input name="nama" type="username">
		<br>Menu:
		<select name="menu">
			<option value="Sate"> Sate </option>
			<option value="Kwetiaw Siram"> Kwetiaw Siram </option>
			<option value="Nasi Goreng Seafood"> Nasi Goreng Seafood </option>
		</select>

		<br><br>Jumlah:
		<input type="number" name="jumlah" min="1">

		<br><br>Harga:
		<input name="harga">

		<br><br>
		<input type="submit" name="proses" value="Pesan">




	</form>

</body>
</html>