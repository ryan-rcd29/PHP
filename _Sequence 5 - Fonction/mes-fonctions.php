<?php

function estPair(int $nombre): bool
{
    return $nombre % 2 == 0;
}

function getIdentite(string $prenom, string $nom): string
{
    $resultat = ucfirst(strtolower($prenom)) . " " . strtoupper($nom);
    return $resultat;
}

function calculerIMC(float $taille, float $poids): float
{
    $imc = round($poids / ($taille ** 2), 2);
    return $imc;
}