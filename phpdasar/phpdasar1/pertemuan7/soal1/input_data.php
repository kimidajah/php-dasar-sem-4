<!DOCTYPE html>
<html>
<head>
    <title>Input Data Pengguna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0e8db;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #3c4f38;
        }

        label {
            font-weight: bold;
            color: #4e664c;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #bbc7b0;
            border-radius: 4px;
            box-sizing: border-box;
            background-color: #f5f9f0;
        }

        input[type="radio"] {
            margin-right: 5px;
        }

        input[type="submit"] {
            background-color: #3c4f38;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #526952;
        }

        @media screen and (max-width: 768px) {
            .container {
                max-width: 90%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Input Data Pengguna</h2>
        <form action="process_data.php" method="POST">
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" name="nama"><br><br>
            
            <label for="usia">Usia:</label><br>
            <input type="number" id="usia" name="usia"><br><br>
            
            <label for="alamat">Alamat:</label><br>
            <textarea id="alamat" name="alamat"></textarea><br><br>
            
            <label for="jenis_kelamin">Jenis Kelamin:</label><br>
            <input type="radio" id="pria" name="jenis_kelamin" value="Pria">
            <label for="pria">Pria</label>
            <input type="radio" id="wanita" name="jenis_kelamin" value="Wanita">
            <label for="wanita">Wanita</label><br><br>
            
            <label for="poto">Foto:</label><br>
            <input type="text" id="poto" name="poto"><br><br>
            
            <input type="submit" value="Simpan">
        </form>
    </div>
</body>
</html>
