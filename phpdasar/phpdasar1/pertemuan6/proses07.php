<?php
    if (isset($_POST["pilih"])) {
        if (isset($_POST["menu1"])) {
            echo "+" . $_POST["menu1"]. "<br>";
        } 
        if (isset($_POST["menu2"])) {
            echo "+" . $_POST["menu2"]. "<br>";
        } 
        if (isset($_POST["menu3"])) {
            echo "+" . $_POST["menu3"]. "<br>";
        } 
        if (isset($_POST["menu4"])) {
            echo "+" . $_POST["menu4"]. "<br>";
        } 
    }
?>