<?php

$note = readline("Saisir une note : ");

while ($note < 0 || $note > 20) {
    echo "La note saisi doit être comprise entre 0 et 20 ! \n";
    $note = readline("Saisir une note : ");
}
echo "La note saisi est correcte ";


