<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variabel & Tipe Data</title>
    <style>
        body {
            background-color: aqua;
            font-family: Arial;
        }
    </style>
</head>
<body>
    <?php
    $teks = "Hello world!";
    $sebuah_bilangan = 4;
    $bilanganYangLain = 8.567;
    $teks2 = $teks;
    echo $teks;
    echo "<br>" . $sebuah_bilangan;
    echo "<br> Isi dari variabel \$bilanganYangLain: " . $bilanganYangLain; 
    echo "<br> Isi dari variabel \$teks2 adalah: " . $teks2;
    ?>
</body>
</html>