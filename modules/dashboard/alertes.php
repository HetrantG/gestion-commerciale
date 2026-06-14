<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

ob_start();

/*
|--------------------------------------------------------------------------
| STOCK FAIBLE
|--------------------------------------------------------------------------
*/
$stockFaible = $pdo->query("
SELECT a.*, p.nom
FROM articles a
INNER JOIN produits p ON p.id = a.produit_id
WHERE a.quantite <= 5
AND a.statut = 'disponible'
")->fetchAll();

$nbStockFaible = count($stockFaible);

/*
|--------------------------------------------------------------------------
| PRODUITS PÉRIMÉS
|--------------------------------------------------------------------------
*/
$perimes = $pdo->query("
SELECT a.*, p.nom
FROM articles a
INNER JOIN produits p ON p.id = a.produit_id
WHERE a.date_peremption < CURDATE()
")->fetchAll();

$nbPerimes = count($perimes);

/*
|--------------------------------------------------------------------------
| BIENTÔT PÉRIMÉS
|--------------------------------------------------------------------------
*/
$bientotPerimes = $pdo->query("
SELECT a.*, p.nom
FROM articles a
INNER JOIN produits p ON p.id = a.produit_id
WHERE a.date_peremption BETWEEN CURDATE()
AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
")->fetchAll();

$nbBientot = count($bientotPerimes);

/*
|--------------------------------------------------------------------------
| FACTURES IMPAYÉES
|--------------------------------------------------------------------------
*/
$facturesImpayees = $pdo->query("
SELECT f.*, c.nom
FROM factures f
INNER JOIN contacts c ON c.id = f.client_id
WHERE f.statut != 'payee'
ORDER BY f.date_facture DESC
")->fetchAll();

$nbImpayees = count($facturesImpayees);

?>

<div class="container-fluid">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        <i class="bi bi-exclamation-triangle"></i>
        Centre des Alertes
    </h2>

    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Retour Dashboard
    </a>

</div>

<!-- CHART ALERTES -->
<div class="card shadow-sm mb-4">
    <div class="card-header">
        Répartition des alertes
    </div>
    <div class="card-body">

        <!-- IMPORTANT: taille réduite -->
        <div style="max-width: 420px; margin:auto;">
            <canvas id="alertesChart"></canvas>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('alertesChart'), {
    type: 'doughnut',
    data: {
        labels: [
            'Stock faible',
            'Produits périmés',
            'Bientôt périmés',
            'Factures impayées'
        ],
        datasets: [{
            data: [
                <?= $nbStockFaible ?>,
                <?= $nbPerimes ?>,
                <?= $nbBientot ?>,
                <?= $nbImpayees ?>
            ],
            backgroundColor: [
                '#ffc107',
                '#dc3545',
                '#0dcaf0',
                '#343a40'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

<!-- STOCK FAIBLE -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-warning">
        Stock Faible (<?= $nbStockFaible ?>)
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($stockFaible as $s): ?>
                <tr>
                    <td><?= $s['nom'] ?></td>
                    <td><?= $s['quantite'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- PERIMES -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-danger text-white">
        Produits Périmés (<?= $nbPerimes ?>)
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Lot</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($perimes as $p): ?>
                <tr>
                    <td><?= $p['nom'] ?></td>
                    <td><?= $p['numero_lot'] ?></td>
                    <td><?= $p['date_peremption'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- BIENTOT PERIMES -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-info text-white">
        Bientôt périmés (<?= $nbBientot ?>)
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Date</th>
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

<!-- FACTURES IMPAYEES -->
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        Factures Impayées (<?= $nbImpayees ?>)
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Facture</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($facturesImpayees as $f): ?>
                <tr>
                    <td><?= $f['numero'] ?></td>
                    <td><?= $f['nom'] ?></td>
                    <td><?= number_format($f['total_ttc'],0,' ',' ') ?> FCFA</td>
                    <td>
                        <span class="badge bg-warning">
                            <?= $f['statut'] ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>