<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cykly</title>
</head>
<body>
    <?php
    /*
    cyklus - časť kódu, ktorá sa opakuje
    typy cyklov: for, while, do while, foreach

    for : typ cyklu, pri ktorom poznáme počet opakovaní
    while : typ cyklu, ktorý sa opakuje pokiaľ je splnená podmienka
    do while : typ cyklu, ktorý je podobný while, ale podmienka sa skontroluje na konci cyklu
    foreach : typ cyklu, ktorý prechádza cez hodnoty polí

    */
    ?>
    <?php
    /* 
    V cykle od 1 po 10 zväčujte font písma o 5px 
    Slove hodina priraďte nahodnú farbu v každom cykle
    */


    $k = 1;
    $nahCislo1 = 0;
    $nahCislo2 = 0;
    $nahCislo3 = 0;
    $fontSize = 10;
    $nahCislo1 = rand(0, 255);
    $nahCislo2 = rand(0, 255);
    $nahCislo3 = rand(0, 255);
    $fontSize = 10; = $fontSize + 5;
    while($k < 10){
        echo "<p style='font-size: {$fontSize}px';
        >Najlepšia 
        <span style='color: 
        rgb($nahCislo1, $nahCislo2, $nahCislo3)';>
        hodina</span> na svete</p>";
        $k++;
    }

    /*
    do while úloha:
    vytvorte cyklus od 0 do 6
    v kazdom cykle vytvorte kombináciu kariet
    kazdy dostane 2 karty
    hodnoty:
    2 - 10, 11 (J), 12 (Q), 13 (K), 14 (A)


    4 znaky - 
    */
    for($i = 0; $i <= 6; $i++){
        echo "Hráč $i" . "<br>";
    }

    ?>
    

</body>
</html>