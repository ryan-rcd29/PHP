<?php

function lireEntierDansIntervalle(string $message, int $valMin, int $valMax): int
{
    while (true) {
        $saisie = readline($message);
        $val = (int) $saisie;




        if ($saisie === false) {
            echo "Erreur : aucune saisie détectée.\n";
            continue;
        }


        if ($saisie === '') {
            echo "Erreur : veuillez saisir un nombre entier.\n";
            continue;

        }


        if ($val === false) {
            echo "Erreur : veuillez saisir un nombre entier.\n";
            continue;
        }


        if ($val < $valMin || $val > $valMax) {
            echo "Erreur : la valeur doit être comprise entre $valMin et $valMax.\n";
            continue;
        }

        return $val;
    }
}


$note = lireEntierDansIntervalle("Saisir une note (0 à 20) : ", 0, 20);

if ($note > 20) {
    echo "Erreur !";
} else {
    echo "Note valide : $note\n";
}
