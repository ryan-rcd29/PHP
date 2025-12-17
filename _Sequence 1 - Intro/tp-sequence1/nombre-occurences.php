<?php

//Déclarer les données (variables)
$phrase = readline("Saisir une phrase : ");
$mot = readline("Saisir un mot : ");


$phrase2 = strtolower($phrase);
$mot2 = strtolower($mot);
$nombre = substr_count($phrase2, $mot2);


//Ecrire les instructions (agir sur les variables)

echo "Le mot " .$mot. " apparait ". $nombre . " fois dans la phrase ";

?>
