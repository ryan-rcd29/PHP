<?php

require_once 'mes-fonctions.php';

//Appel à la fonction
$nombre = (int) readline("Saisir un nombre : ");
if (estPair($nombre)) {
    echo "Le nombre $nombre est pair !";
} else {
    echo "Le nombre $nombre est impair !";
}