<?php

//Déclarer les données (variables)
$prix = readline("Saisir le prix de l'article : ");
$remise5 = $prix * 0.05;
$remise10 = $prix * 0.10;
$remise20 = $prix * 0.20;

if ($prix < 1000 ){
   echo "La remise est de 5 % soit " . number_format($remise5, 2) . " euros sur le prix de l'article";
   echo "\n";
   echo "Le montant de l'article après remise est de " . number_format($prix - $remise5, 2) . " euros";
} elseif ($prix <= 1000 OR $prix < 5000) {
echo "La remise est de 10 % soit " . number_format($remise10, 2) . " euros sur le prix de l'article";
echo "\n";
echo "Le montant de l'article après remise est de " . number_format($prix - $remise10, 2) . " euros";
} else {
    echo "La remise est de 20 % soit " . number_format($remise20, 2) . " euros sur le prix de l'article";
    echo "\n";
    echo "Le montant de l'article après remise est de " . number_format($prix - $remise20, 2) . " euros";
}
//Ecrire les instructions (agir sur les variables)

?> 