<?php

//Déclarer les données (variables)
$prix = readline("Saisir un prix HT : ");
$taux = readline("Saisir un taux de TVA (en pourcentage) : ");

$tva = ($taux / 100) + 1;
$resultat = ($prix * $tva);

//Ecrire les instructions (agir sur les variables)

echo "Le prix TTC est de : " . number_format($resultat, 2) ;
?>
