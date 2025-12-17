<?php

//Afficher tous les nombres pairs entre 1 et 100

$nombre = 0;
$saisi = readline("Entrer un nombre : ");
$somme = 0;

while ($nombre <= $saisi) {
    if ($nombre % 2 == 0) {
        echo $nombre;
        echo "\n";
    }
    $nombre++;
}