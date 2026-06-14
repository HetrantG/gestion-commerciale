<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

// Clients
$clients = $pdo->query("SELECT id, nom, prenom FROM contacts WHERE type IN ('client','les_deux')")->fetchAll();

// Articles
$articles = $pdo->query("
SELECT a.id, p.nom, a.quantite, a.prix_vente_reel
FROM articles a
JOIN produits p ON p.id = a.produit_id
")->fetchAll();

ob_start();
?>

<div class="container-fluid">

<h3><i class="bi bi-receipt"></i> Nouvelle facture</h3>

<form method="POST" action="save.php">

    <!-- CLIENT -->
    <label>Client</label>
    <select name="client_id" class="form-control mb-3">
        <?php foreach($clients as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= $c['nom'] . " " . $c['prenom'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- ARTICLES -->
    <h5>Articles</h5>

    <div id="items">

        <div class="row mb-2">

            <div class="col">
                <select name="articles[]" class="form-control">
                    <?php foreach($articles as $a): ?>
                        <option value="<?= $a['id'] ?>">
                            <?= $a['nom'] ?> (Stock: <?= $a['quantite'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col">
                <input type="number" name="quantites[]" class="form-control" placeholder="Quantité">
            </div>

        </div>

    </div>

    <button class="btn btn-success">
        <i class="bi bi-check"></i> Enregistrer facture
    </button>

</form>

</div>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>