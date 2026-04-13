<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Základy</title>
</head>
<body>
    <?php
        // Jednoriadkový komentár

        /* Viacriadkový komentár,
           ktorý pokračuje na ďalšom riadku. */

        // Čo je to PHP?
        /* 
           Skriptovací jazyk na strane servera, ktorý umožňuje vytvárať
           dynamické webové stránky. 
           Kód sa vykonáva na serveri a výsledný HTML sa odosiela klientovi.
        */

        // Základná syntax:
        /*
           PHP kód sa začína tagom <?php a končí tagom ?>.
           Každý príkaz sa končí bodkočiarkou.
           Každá premenná má pred názvom znak dolára ($).

           Príklad:
           $meno = "Ján"; // správne
           $1meno = "Ján"; // nesprávne
           PHP je case-sensitive jazyk (rozoznáva veľké/malé písmená).
        */

        // Operátory:
        /*
           - Aritmetické: +, -, *, /, %
           - Porovnávacie: ==, ===, !=, !==, <, >, <=, >=
           - Logické: &&, ||, !
        */

        $cislo = 5;
        $meno = "Maxo";

        // Funkcie:
        /*
           Funkcia je blok kódu, ktorý vykonáva určitú úlohu.
           Definícia:
           function nazovFunkcie($parametre) {
               // telo funkcie
           }

           Výhody:
           - Opakovane použiteľný kód  
           - Jednoduchšia údržba
           - Možnosť vytvárať knižnice funkcií

           Funkcia môže mať návratovú hodnotu pomocou 'return'.
        */

        function pozdrav($meno) {
            echo "Ahoj, " . $meno . "!";
        }

        // Volanie funkcie:
        pozdrav($meno); // Výstup: Ahoj, Maxo!
        function sucet($a, $b) {
            return $a + $b;
        }
        echo "<br>Súčet: " . sucet(3, 7); // Výstup: Súčet: 10


        //Polia:
        /*
        Pole je premená, ktorá môže obsahovať viacero hodnôt.
        typy polí:
        - Indexované polia (číselné indexy)
        - Asociatívne polia (reťazcové indexy)
        - Viacrozmerné polia


        */
        $indexovanePole = array("jablko", "banán", "čerešňa");
        $asociativnePole = array("meno" => "Ján", "vek" => 25);
        $viacrozmernePole = array(
            array("jablko", "banán"),
            array("čerešňa", "hruška")
        );  
        $pole = ["jablko", "banán", "čerešňa"];

        foreach ($indexovanePole as $ovoce) {
            echo "<br>";
            echo $ovoce;
        }

        $osoba = [
            "meno" => "Ján",
            "vek" => 25,
            "mesto" => "Bratislava"
        ];
        echo $osoba["meno"]; // Výstup: Ján
        echo "<br>";
        //viacerozmerne pole
        $studenti = [
            ["meno" => "Ján", 
                "vek" => 20],
                ["meno" => "Eva",
                "vek" => 22]
        ];

        echo $studenti[1]["meno"]; // Výstup: Eva

        foreach ($studenti as $student) {
            echo "<br>";
            echo "Meno: " . $student["meno"] . ", Vek: " . $student["vek"];
        }

        echo "<br>";

        // Superglobálne premenné:
        /*
           Preddefinované premenné, ktoré sú dostupné v celom skripte.
           Príklady:
           - $_GET: Získava údaje z URL (dotazovacie reťazce)
           - $_POST: Získava údaje z formulárov odoslaných metódou POST
           - $_SERVER: Obsahuje informácie o serveri a prostredí
           - $_SESSION: Ukladá údaje medzi rôznymi stránkami počas relácie
        */
           echo "<br>";
           echo count($pole); //počet prvkov v poli

           array_push($pole, "hruška"); //pridanie prvku na koniec pola
           array_pop($pole); //odstránenie posledného prvku z pola
           in_array("banán", $pole); //kontrola či je hodnota v poli
           sort($pole); //zoradenie pola vzostupne

    ?>
</body>
</html>
