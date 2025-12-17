<?php




// Appel de la fonction 

$taille = readline("Veuillez saisir votre taille (en m) : ");
$poids = readline("Veuillez saisir votre poids (en kg) : ");

echo "Votre IMC est de :" . calculerIMC($taille, $poids);
