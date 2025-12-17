<?php

$saisi = readline("Saisir un nombre entre 0 et 1000 : ");
$coup = random_int(0, 1000);
$essai = 0;

while ($saisi <> $coup) {
    if ($saisi < 0 || $saisi > 1000) {
        echo "Le nombre doit être compris entre 0 et 1000 !\n";
        break;
    }
    $essai++;
    $coup = random_int(0, 1000);

    if ($essai < 50) {
        echo "Tu n'as pas deviné en moins de 50 coups !\n";
        break;
    }

    if ($saisi >= 0 && $saisi <= 1000 && $essai <= 50) {
        $essai++;
        echo "Le nombre à deviner a été trouvé en $essai coups";
    }
}