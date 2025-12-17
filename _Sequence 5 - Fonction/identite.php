<?php



// Appel de la fonction 

$prenom = readline("Veuillez saisir votre prénom : ");
$nom = readline("Veuillez saisir votre nom : ");
$identite = getIdentite($prenom, $nom);
echo "Votre identité est : $identite";