<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../stock/stock_service.php";

/*
|--------------------------------------------------------------------------
| 1. NUMÉRO FNE PROPRE
|--------------------------------------------------------------------------
*/
$annee = date("Y");

$last = $pdo->query("
    SELECT numero
    FROM factures
    WHERE numero LIKE 'FNE-$annee-%'
    ORDER BY id DESC
    LIMIT 1
")->fetchColumn();

if(!$last){
    $numero = "FNE-$annee-000001";
} else {
    $num = (int) substr($last, -6);
    $num++;
    $numero = "FNE-$annee-" . str_pad($num, 6, "0", STR_PAD_LEFT);
}

/*
|--------------------------------------------------------------------------
| 2. CREATION FACTURE (BROUILLON)
|--------------------------------------------------------------------------
*/
$pdo->prepare("
INSERT INTO factures (client_id, numero, date_facture, total_ht, total_ttc, statut)
VALUES (?, ?, NOW(), 0, 0, 'brouillon')
")->execute([
    $_POST['client_id'],
    $numero
]);

$facture_id = $pdo->lastInsertId();

$total = 0;

/*
|--------------------------------------------------------------------------
| 3. LIGNES + STOCK
|--------------------------------------------------------------------------
*/
foreach ($_POST['articles'] as $index => $article_id) {

    $quantite = $_POST['quantites'][$index];

    // ARTICLE STOCK
    $stmt = $pdo->prepare("
        SELECT quantite, prix_vente_reel
        FROM articles
        WHERE id = ?
    ");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch();

    if(!$article){
        continue;
    }

    // VERIFICATION STOCK
    if($article['quantite'] < $quantite){
        die("Stock insuffisant pour article ID $article_id");
    }

    $prix = $article['prix_vente_reel'];
    $total_ligne = $prix * $quantite;

    $total += $total_ligne;

    // INSERT LIGNE
    $pdo->prepare("
        INSERT INTO ligne_facture
        (facture_id, article_id, quantite, prix_unitaire, total)
        VALUES (?, ?, ?, ?, ?)
    ")->execute([
        $facture_id,
        $article_id,
        $quantite,
        $prix,
        $total_ligne
    ]);

    // STOCK
    sortieStock($article_id, $quantite, null, "Facture $numero");
}

/*
|--------------------------------------------------------------------------
| 4. TVA (à activer plus tard)
|--------------------------------------------------------------------------
*/
$tva = 0; // temporaire
$total_ttc = $total + $tva;

/*
|--------------------------------------------------------------------------
| 5. UPDATE FACTURE
|--------------------------------------------------------------------------
*/
$pdo->prepare("
UPDATE factures
SET total_ht=?, total_ttc=?, statut='brouillon'
WHERE id=?
")->execute([
    $total,
    $total_ttc,
    $facture_id
]);

header("Location: show.php?id=$facture_id");
exit();