<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
    /*
    Vianočný stromček
    */

    $vyska = 5;

    //vyska stromu
    for($i = 0; $i < $vyska; $i++){
        echo "<pre>";
    // medzery
        for($j = 0; $j < $vyska - 1; $j++){
            echo "<pre>";
        }

    //hviezdičky
        for($k = 0; $k < (2 - 2); $k++){
            echo "*";
        }
    }
    echo "<br>";
    ?>
</body>
</html>