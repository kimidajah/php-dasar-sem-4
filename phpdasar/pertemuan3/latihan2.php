<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .warna_baris{
            background-color : silver;
        }
    </style>
</head>
<body>

    <table border="1" cellpadding="10" cellspacing="0">
       <?php for($a = 1; $a <= 5; $a++) : ?>
            <?php if($a % 2 == 1) :?>
                     <tr class="warna_baris">
                 <?php else :?>
                     <tr>
            <?php endif ?>
                <?php for($b = 1; $b <= 5; $b++) : ?>
                    <td><?= "$a.$b <br>";?></td>
                <?php endfor ?> 
            </tr>
        <?php endfor ?>
    </table>
    
</body>
</html>