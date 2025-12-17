<?php

//Déclarer les données (variables)
$nombre1 = readline("Saisir le nombre 1 : ");
$nombre2 = readline("Saisir le nombre 2 : ");
$nombreswitch;
//Ecrire les instructions (agir sur les variables)

$nombreswitch = $nombre1;
$nombre1 = $nombre2;
$nombre2 = $nombreswitch;
echo "nombre1 est égal à $nombre1, nombre2 est égal à $nombre2";
?>