<?php
// Demander la largeur et la hauteur avec readline()
$largeur = (readline("Entrez la largeur : "));
$hauteur = (readline("Entrez la hauteur : "));

// Dessiner le rectangle avec des boucles for
for ($nombre = 0; $nombre < $hauteur; $nombre++) {
    for ($nombre1 = 0; $nombre1 < $largeur; $nombre1++) {
        echo "*";
    }
    echo "\n"; // Retour à la ligne après chaque rangée
}
?>