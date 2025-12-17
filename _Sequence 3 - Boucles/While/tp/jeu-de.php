<?php

$scoreJoueur = 0;
$scoreOrdi = 0;

echo "==== JEU DU DÉ ====
Atteignez 20 points avant l'ordinateur pour gagner.\n
Score Joueur : $scoreJoueur | Score Ordinateur : $scoreOrdi \n";

while ($scoreJoueur < 20 && $scoreOrdi < 20) {
    echo "\n";
    readline("Appuyez sur Entrée pour lancer le dé...\n");
    $deJoueur = random_int(1, 6);
    $deOrdi = random_int(1, 6);
    echo "Vous obtenez : $deJoueur \n";
    echo "L'ordinateur obtient : $deOrdi \n";
    echo "\n";
    echo "Nouveau Score :\n";
    $scoreJoueur += $deJoueur;
    $scoreOrdi += $deOrdi;
    echo "Joueur : $scoreJoueur | Ordinateur : $scoreOrdi \n";
}
echo "===========================
    FIN DE PARTIE 
================================\n";

if ($scoreJoueur < $scoreOrdi) {
    echo "Dommage, vous avez perdu ! \n";
} else if ($scoreJoueur == $scoreOrdi) {
    echo "Egalité parfaite ! Bravo aux deux !";
} else {
    echo "Bravo ! Vous avez gagné !";
}
?>