<?php

//Déclarer les données (variables)
$prenom = readline("Saisir votre prénom : ");
$nom = readline("Saisir votre nom : ");

//Ecrire les instructions (agir sur les variables)

echo " Vos initiales sont " . ucfirst($prenom [0]) . ucfirst($nom [0]);

?>