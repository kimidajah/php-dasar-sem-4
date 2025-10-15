<?php
    if (isset($_POST["submit"])) {
        echo "<h2> <font color='red'>Menu Pilihan anda : </h2></font><br>";
        $menu = isset($_POST["menu"] : array());
    }
    echo "menu: " . implode(", " . $menu). "<br>";
?>