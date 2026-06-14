<?php

function sortieStock($article_id, $quantite, $user_id = null, $source = "vente")
{
    global $pdo;

    // 1. Vérifier stock actuel
    $stmt = $pdo->prepare("
        SELECT quantite
        FROM articles
        WHERE id = ?
    ");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch();

    if(!$article){
        die("Article introuvable");
    }

    if($article['quantite'] < $quantite){
        die("Stock insuffisant");
    }

    // 2. Décrémenter stock
    $pdo->prepare("
        UPDATE articles
        SET quantite = quantite - ?
        WHERE id = ?
    ")->execute([$quantite, $article_id]);

    // 3. Historique obligatoire
    $pdo->prepare("
        INSERT INTO mouvements_stock
        (article_id, type, quantite, source, utilisateur_id)
        VALUES (?, 'vente', ?, ?, ?)
    ")->execute([
        $article_id,
        $quantite,
        $source,
        $user_id
    ]);
}