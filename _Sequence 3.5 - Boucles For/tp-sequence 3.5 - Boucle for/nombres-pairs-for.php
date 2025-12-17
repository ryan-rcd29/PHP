<?php

$saisi = readline("Entrer un nombre : ");

for ($nombre = 0; $nombre <= $saisi; $nombre += 2) {
    echo $nombre . '';
    echo "\n";
}
?>