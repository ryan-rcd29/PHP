<?php

// Boucle pour parcourir les nombres de 1 à 30
for ($nombre = 1; $nombre <= 30; $nombre++) {

    // Vérifier si le nombre est un multiple de 15 (donc de 3 et 5)
    // On teste cette condition en premier pour éviter que les multiples de 15
    // soient remplacés seulement par "Fizz" ou "Buzz"
    if ($nombre % 15 == 0) {
        echo "FizzBuzz"; // Affiche FizzBuzz
        echo "\n";
    }
    // Si ce n'est pas un multiple de 15, vérifier si c'est un multiple de 3
    elseif ($nombre % 3 == 0) {
        echo "Fizz"; // Affiche Fizz
        echo "\n";
    }
    // Sinon, vérifier si c'est un multiple de 5
    elseif ($nombre % 5 == 0) {
        echo "Buzz"; // Affiche Buzz
        echo "\n";
    }
    // Si aucune des conditions précédentes n'est vraie, afficher le nombre
    else {
        echo $nombre . "";
        echo "\n";
    }
}
?>