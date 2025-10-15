<?php
    $angka = [12,23,34,45,56,67,78,11,22];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        div{
            width : 59px;
            height : 50px;
            background-color : salmon;
            text-align : center;
            line-height : 50px;
            margin : 3px;
            float : left;
        }
    </style>
</head>
<body>

        <?php foreach($angka as $a) :?>
            <div><?=$a?></div>
        <?php endforeach?>
    
</body>
</html>