<!DOCTYPE html>
<html>
<head>
    <title>Form Input Types</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #d5e8d4; /* Warna daun hijau */
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #1a472a; /* Hijau tua */
        }
        form {
            background-color: #ffffff; /* Putih */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 0 auto;
        }
        label {
            font-weight: bold;
            color: #1a472a; /* Hijau tua */
        }
        input[type="text"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #1a472a; /* Hijau tua */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #135529; /* Hijau lebih tua */
        }
    </style>
</head>
<body>
    <h2>Formulir dengan Berbagai Jenis Input Type</h2>
    <form action="" method="POST">
        <label for="text_input">Username:</label><br>
        <input type="text" id="text_input" name="text_input"><br>
        
        <label for="password_input">Password :</label><br>
        <input type="password" id="password_input" name="password_input"><br>
        
        <label for="checkbox_input">Checkbox :</label><br>
        <input type="checkbox" id="checkbox_input" name="checkbox_input" value="Checkbox Value"><br>
        
        <label for="radio_input1">If22b :</label>
        <input type="radio" id="radio_input1" name="radio_input" value="If22b"><br>
        
        <label for="radio_input2">If22a:</label>
        <input type="radio" id="radio_input2" name="radio_input" value="If22a"><br>
        
        <label for="select_input">Select Input:</label><br>
        <select id="select_input" name="select_input">
            <option value="Option 1">Nasi Padang</option>
            <option value="Option 2">Baso Tahu</option>
            <option value="Option 3">Seblak</option>
        </select><br>
        
        <label for="textarea_input">Alamat:</label><br>
        <textarea id="textarea_input" name="textarea_input" rows="4" cols="50"></textarea><br>
        
        <input type="submit" name="submit" value="Submit">
    </form>
    
    <?php
    // Check if form is submitted
    if(isset($_POST['submit'])) {
        echo "<h2>Data yang Dimasukkan:</h2>";
        echo "Text Input: " . $_POST['text_input'] . "<br>";
        echo "Password Input: " . $_POST['password_input'] . "<br>";
        echo "Checkbox Input: " . (isset($_POST['checkbox_input']) ? $_POST['checkbox_input'] : "Not selected") . "<br>";
        echo "Radio Input: " . $_POST['radio_input'] . "<br>";
        echo "Select Input: " . $_POST['select_input'] . "<br>";
        echo "Textarea Input: " . $_POST['textarea_input'] . "<br>";
    }
    ?>
</body>
</html>
