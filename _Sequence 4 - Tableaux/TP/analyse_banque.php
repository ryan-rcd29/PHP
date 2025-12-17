<?php
// ===== TP PHP : Relevé Bancaire (format demandé, sans println) =====

// Données
$transactions = [
    "01/03/2024|Solde initial|250.00",
    "02/03/2024|Abonnement Netflix|-15.99",
    "05/03/2024|Virement Salaire|2100.50",
    "05/03/2024|Prélèvement Loyer|-750.00",
    "08/03/2024|Courses Super U|-124.30",
    "10/03/2024|Retrait DAB|-50.00",
    "12/03/2024|Virement CPAM (Remboursement)|35.20",
    "15/03/2024|Facture Electricité|-85.40",
    "20/03/2024|Restaurant Burger King|-22.50",
    "25/03/2024|Vente Vinted|42.00",
    "28/03/2024|Achat Matériel Informatique|-450.99",
    "30/03/2024|Salaire (Avance)|500.00"
];

// --------- Utilitaires ----------

// Format € en français : 1 428,52
function formatEuro(float $montant): string
{
    return number_format($montant, 2, ',', ' ');
}

// Ajoute des points de remplissage pour aligner avant " : "
function libelleAvecPoints(string $libelle, int $largeurCible): string
{
    $longueur = function_exists('mb_strlen') ? mb_strlen($libelle, 'UTF-8') : strlen($libelle);
    $points = max(1, $largeurCible - $longueur);
    return $libelle . str_repeat('.', $points);
}

// --------- Variables de calcul ----------
$solde = 0.0;
$credits = 0;
$debits = 0;
$montantMin = 0.0;          // le plus petit (négatif) = plus grosse dépense
$libellePire = '';
$datePire = '';

// Largeur cible pour l’alignement des points (ajuste si besoin)
$LARGEUR_LIBELLE = 43;

// --------- Affichage du relevé ----------
echo "RELEVÉ DE COMPTE - MARS 2024" . PHP_EOL;
echo PHP_EOL;

foreach ($transactions as $ligne) {
    $parts = explode("|", $ligne);
    if (count($parts) !== 3) {
        continue;
    }

    $date = $parts[0];
    $libelle = $parts[1];
    $montant = (float) $parts[2];

    // Signe visuel pour crédits
    $signe = ($montant >= 0) ? '+' : '';

    // Libellé avec points de remplissage
    $libelleFormate = libelleAvecPoints($libelle, $LARGEUR_LIBELLE);

    // Ligne formatée
    $montantAffiche = $signe . formatEuro($montant);
    echo "[" . $date . "] " . $libelleFormate . " :  " . $montantAffiche . " €" . PHP_EOL;

    // Solde
    $solde += $montant;

    // Stats
    if ($montant > 0) {
        $credits++;
    } elseif ($montant < 0) {
        $debits++;
    }

    // Plus grosse dépense
    if ($montant < $montantMin) {
        $montantMin = $montant;
        $libellePire = $libelle;
        $datePire = $date;
    }
}

echo PHP_EOL;
echo "📊 STATISTIQUES :" . PHP_EOL;
echo "   - Entrées : " . $credits . PHP_EOL;
echo "   - Sorties : " . $debits . PHP_EOL;
echo PHP_EOL;

echo "📉 PLUS GROSSE DÉPENSE :" . PHP_EOL;
if ($montantMin < 0) {
    echo "   -> " . $libellePire . " (" . formatEuro($montantMin) . " €)" . PHP_EOL;
} else {
    echo "   -> Aucune dépense détectée" . PHP_EOL;
}
echo PHP_EOL;

echo "💰 SOLDE FINAL :" . PHP_EOL;
echo "   " . formatEuro($solde) . " €" . PHP_EOL;
