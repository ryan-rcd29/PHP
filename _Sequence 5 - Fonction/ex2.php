<?php

function lireCodeUtilisateur(string $message): string
{
    $code = readline(message);
}

$code = lireCodeUtilisateur("Saisir un code utilisateur (AAA99) : ");
echo "Code valide : $code\n";