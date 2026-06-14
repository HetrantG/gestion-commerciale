<?php
require_once "../../config/config.php";
require_once "../../config/database.php";

ob_start();

/*
|--------------------------------------------------------------------------
| STOCK GLOBAL
|--------------------------------------------------------------------------
*/

$totalArticles = $pdo->query("
    SELECT COALESCE(SUM(quantite),0)
    FROM articles
")->fetchColumn();

$stockFaible = $pdo->query("
    SELECT COUNT(*)
    FROM articles
    WHERE quantite > 0 AND quantite <= 5
")->fetchColumn();

$stockRupture = $pdo->query("
    SELECT COUNT(*)
    FROM articles
    WHERE quantite = 0
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| PRODUITS PÉRIMÉS
|--------------------------------------------------------------------------
*/

$produitsPerimes = $pdo->query("
    SELECT a.*, p.nom
    FROM articles a
    INNER JOIN produits p ON p.id = a.produit_id
    WHERE a.date_peremption IS NOT NULL
    AND a.date_peremption <= CURDATE()
    ORDER BY a.date_peremption ASC
")->fetchAll();

/*
|--------------------------------------------------------------------------
| STOCK BIENTÔT PÉRIMÉ
|--------------------------------------------------------------------------
*/

$bientotPerimes = $pdo->query("
    SELECT a.*, p.nom
    FROM articles a
    INNER JOIN produits p ON p.id = a.produit_id
    WHERE a.date_peremption BETWEEN CURDATE()
    AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
")->fetchAll();

/*
|--------------------------------------------------------------------------
| VALEUR STOCK
|--------------------------------------------------------------------------
*/

$valeurStock = $pdo->query("
    SELECT COALESCE(SUM(quantite * prix_vente_reel),0)
    FROM articles
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| STOCK PAR PRODUIT (TOP 10)
|--------------------------------------------------------------------------
*/

$topStock = $pdo->query("
    SELECT p.nom, SUM(a.quantite) AS total
    FROM articles a
    INNER JOIN produits p ON p.id = a.produit_id
    GROUP BY p.id
    ORDER BY total DESC
    LIMIT 10
")->fetchAll();

?>

<div class="container-fluid">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        <i class="bi bi-boxes"></i>
        Gestion du Stock
    </h2>

    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Retour Dashboard
    </a>

</div>

<!-- KPI STOCK -->
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h3><?= $totalArticles ?></h3>
                Stock Total
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-warning">
            <div class="card-body text-center">
                <h3><?= $stockFaible ?></h3>
                Stock Faible
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-danger">
            <div class="card-body text-center">
                <h3><?= $stockRupture ?></h3>
                Rupture
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h3><?= number_format($valeurStock,0,' ',' ') ?></h3>
                Valeur Stock (FCFA)
            </div>
        </div>
    </div>

</div>

<!-- GRAPH STOCK -->
<div class="card shadow-sm mb-4">

    <div class="card-header">
        Répartition du Stock
    </div>

    <div class="card-body" style="height:320px;">

        <canvas id="stockChart"></canvas>

    </div>

</div>

<!-- STOCK PAR PRODUIT LIST -->
<div class="card shadow-sm mb-4">

    <div class="card-header">
        Top Produits en Stock
    </div>

    <div class="card-body">

        <canvas id="topStockChart"></canvas>

    </div>

</div>

<!-- PRODUITS PÉRIMÉS -->
<div class="card shadow-sm mb-4">

    <div class="card-header bg-danger text-white">
        Produits Périmés
    </div>

    <div class="table-responsive">

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Lot</th>
                    <th>Quantité</th>
                    <th>Date péremption</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($produitsPerimes as $p): ?>

                <tr>
                    <td><?= $p['nom'] ?></td>
                    <td><?= $p['numero_lot'] ?></td>
                    <td><?= $p['quantite'] ?></td>
                    <td><?= $p['date_peremption'] ?></td>
                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- BIENTÔT PÉRIMÉS -->
<div class="card shadow-sm">

    <div class="card-header bg-warning">
        Produits bientôt périmés
    </div>

    <div class="table-responsive">

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Date péremption</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($bientotPerimes as $p): ?>

                <tr>
                    <td><?= $p['nom'] ?></td>
                    <td><?= $p['quantite'] ?></td>
                    <td><?= $p['date_peremption'] ?></td>
                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

/*
|--------------------------------------------------------------------------
| GRAPH 1 - STOCK GLOBAL
|--------------------------------------------------------------------------
*/

new Chart(document.getElementById('stockChart'), {
    type: 'doughnut',
    data: {
        labels: ['Stock OK', 'Stock Faible', 'Rupture'],
        datasets: [{
            data: [
                <?= ($totalArticles - $stockFaible - $stockRupture) ?>,
                <?= $stockFaible ?>,
                <?= $stockRupture ?>
            ]
        }]
    }
});

/*
|--------------------------------------------------------------------------
| GRAPH 2 - TOP STOCK
|--------------------------------------------------------------------------
*/

new Chart(document.getElementById('topStockChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($topStock,'nom')) ?>,
        datasets: [{
            label: 'Quantité',
            data: <?= json_encode(array_column($topStock,'total')) ?>
        }]
    }
});

</script>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>