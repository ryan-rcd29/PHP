<?php

/**
 * TP1 : Simulation d'une caisse automatique
 * 
 * Objectif : Créer un programme qui simule une caisse automatique
 * où l'utilisateur peut payer plusieurs articles avec gestion des réductions.
 */

// 1. Accueil de l'utilisateur
echo "Bienvenue à la caisse automatique !\n";

$nomClient = readline("Entrez votre nom : ");

echo "Bonjour " . $nomClient . ", commençons vos achats.\n";

// Initialiser le total
$total = 0;

// 2. Saisie des articles
$nomArticle = readline("Nom de l'article (ou 'fin' pour terminer) : ");

// Boucle tant que l'utilisateur n'a pas tapé "fin"
while ($nomArticle != "fin") {
    // Demander le prix unitaire
    $prixUnitaire = readline("Prix unitaire (€) : ");
    $prixUnitaire = (float) $prixUnitaire;

    // Demander la quantité
    $quantite = readline("Quantité : ");
    $quantite = (int) $quantite;

    // Calculer le sous-total pour cet article
    $sousTotal = $prixUnitaire * $quantite;

    // Ajouter au total
    $total += $sousTotal;

    // Afficher le sous-total
    echo "Le total pour " . $quantite . " " . $nomArticle . "(s) à " . number_format($prixUnitaire, 2, '.', '') . " € est de " . number_format($sousTotal, 2, '.', '') . " €.\n";

    // Demander le prochain article
    echo "Nom de l'article (ou 'fin' pour terminer) : ";
    $nomArticle = readline("");
}

// 3. Calcul du total général
echo "Total des achats : " . number_format($total, 2, '.', '') . " €\n";

// 4. Application d'une réduction (conditionnelle)
$tauxReduction = 0;

if ($total >= 100) {
    $tauxReduction = 10;
} elseif ($total >= 50) {
    $tauxReduction = 5;
}

// Calculer le montant final
if ($tauxReduction > 0) {
    $montantFinal = $total - ($total * $tauxReduction / 100);
    echo "Une réduction de " . $tauxReduction . " % est appliquée.\n";
    echo "Montant après réduction : " . number_format($montantFinal, 2, '.', '') . " €\n";
} else {
    $montantFinal = $total;
    echo "Aucune réduction appliquée.\n";
}

// 5. Affichage du ticket récapitulatif
echo "Merci " . $nomClient . " pour vos achats. Montant à payer : " . number_format($montantFinal, 2, '.', '') . " €\n";
