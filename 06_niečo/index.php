<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // úvod, premenne, podmienky, cykly, polia

    // úloha 1
    /*
    vytvorte cyklus od 50 do -20
    a vypíšte všetky čísla v postupnosti 0.5
    výsledok: 50, 49.5, 49, 48.5 ... -19.5, -20
    */

    // Úloha 1
    for ($i = 50; $i >= -20; $i -= 0.5) {
        echo $i;
        if ($i > -20) {
            echo ", ";
        }
    }

        // úloha 2
        /*
        Pole 14, 23, 56, 23, 5, 66, 12, 21
        v cykle perjdite všetky prvky oiľa a sčítajte
        všetky párne čísla a nepárne čísla zvlášť
        výsledok:
        súčet párnych čísel: 14 + 56 + 66 + 12 = 148
        súčet nepárnych čísel: 23 + 23 + 5 + 21 = 72
        */

    // Úloha 2
    $pole = [14, 23, 56, 23, 5, 66, 12, 21];

    $parne_cisla = [];
    $neparne_cisla = [];
    $sucet_parnych = 0;
    $sucet_neparnych = 0;

        foreach ($pole as $cislo) {
                if ($cislo % 2 == 0) {
                $parne_cisla[] = $cislo;
                $sucet_parnych += $cislo;
            } else {
                $neparne_cisla[] = $cislo;
                $sucet_neparnych += $cislo;
            }
    }

    echo "súčet párnych čísel: " . implode(" + ", $parne_cisla) . " = " . $sucet_parnych . "<br>";
    echo "súčet nepárnych čísel: " . implode(" + ", $neparne_cisla) . " = " . $sucet_neparnych;

        // úloha 3
        /*
        v cykle načítajte 10 náhodných čísel
        v rozsahu od 0 do 1
        pokiaľ je hodnota 0, vypíšte výsledok ako červenú bodku
        pokiaľ je hodnota 1, vypíšte výsledok ako zelenú bodku
        napr vygenerované [0,1,1,0,1,0,1,0,0,0]
        výsledok: [•{R}, •{G}, •{G}, •{R}, •{G}, •{R}, •{G}, •{R}, •{R}, •{R}]
        */

        $vysledok = [];

        for ($i = 0; $i < 10; $i++) {
                $nahodne = rand(0, 1);
        
            if ($nahodne == 0) {
                $vysledok[] = "•{R}";
            } else {
                $vysledok[] = "•{G}";
            }
        }

        echo "výsledok: [" . implode(", ", $vysledok) . "]";

        // úloha 4
        /*
        načítajte 4 čísla do poľa od 0 do 10
        načítajte číslo premennej target (súčet možných čísel v po)
        vo výstupe by ste mali nájsť tú Nticu čísel
        ktorá vám tvorí hodnotu premennej target

        vstpu: nums = [2, 7, 13, 15], target = 9
        výstup: [0, 1]

        vstup: nums = [3,2,4], target = 5
        výstup: [1, 2]
        */
    ?>
</body>
</html>