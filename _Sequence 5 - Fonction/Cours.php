<?php

// Définir une fonction qui affiche "Bonjour"
function direBoujour(): void
{
    echo "Bonjour \n";
}


// Appeler/ utiliser la fonction
direBoujour();

function direBonjour2(string $prenom): void
{
    global $prenom;
    echo "Bonjour $prenom \n";
}
$prenom = "Ryan";
direBonjour2($prenom);
echo $prenom;

// Fonction qui additionne 2 nombres et retourne le résultat
function additionner(int $a, int $b): int
{
    return $a + $b;
}

// Appel à la fonction additionner
$somme = additionner(12, 4);
echo "La somme est égale à : $somme";
echo "La somme est égale à " . additionner(12, 5);
