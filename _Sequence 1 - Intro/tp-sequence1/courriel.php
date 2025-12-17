<?php

//Déclarer les données (variables)
$prenom = readline("Saisir votre prénom : ");
$nom = readline("Saisir votre nom : ");

//Ecrire les instructions (agir sur les variables)

echo "Votre adresse mail est " . strtolower($prenom) . "." . strtolower($nom) . strlen($nom) . "@societe.com";

?>