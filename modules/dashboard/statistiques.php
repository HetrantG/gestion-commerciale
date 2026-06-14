<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

ob_start();

/*
|--------------------------------------------------------------------------
| CHIFFRE D’AFFAIRES GLOBAL
|--------------------------------------------------------------------------
*/
$ca = $pdo->query("
SELECT COALESCE(SUM(total_ttc),0)
FROM factures
WHERE statut != 'annulee'
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| FACTURES
|--------------------------------------------------------------------------
*/
$totalFactures = $pdo->query("SELECT COUNT(*) FROM factures")->fetchColumn();
$facturesPayees = $pdo->query("SELECT COUNT(*) FROM factures WHERE statut='payee'")->fetchColumn();
$facturesImpayees = $pdo->query("SELECT COUNT(*) FROM factures WHERE statut!='payee'")->fetchColumn();

$tauxPaiement = ($totalFactures > 0)
    ? ($facturesPayees / $totalFactures) * 100
    : 0;

/*
|--------------------------------------------------------------------------
| TOP PRODUITS
|--------------------------------------------------------------------------
*/
$topProduits = $pdo->query("
SELECT
    p.nom,
    SUM(lf.quantite) AS total_vendu,
    SUM(lf.total) AS ca_produit
FROM ligne_facture lf
INNER JOIN articles a ON a.id = lf.article_id
INNER JOIN produits p ON p.id = a.produit_id
GROUP BY p.id
ORDER BY total_vendu DESC
LIMIT 10
")->fetchAll();

/*
|--------------------------------------------------------------------------
| TOP CLIENTS
|--------------------------------------------------------------------------
*/
$topClients = $pdo->query("
SELECT
    c.nom,
    SUM(f.total_ttc) AS total_achat
FROM factures f
INNER JOIN contacts c ON c.id = f.client_id
GROUP BY c.id
ORDER BY total_achat DESC
LIMIT 10
")->fetchAll();

/*
|--------------------------------------------------------------------------
| CA PAR JOUR (30 derniers jours)
|--------------------------------------------------------------------------
*/
$caJournalier = $pdo->query("
SELECT DATE(date_facture) as jour,
SUM(total_ttc) as total
FROM factures
WHERE date_facture >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
GROUP BY DATE(date_facture)
ORDER BY jour ASC
")->fetchAll();

/*
|--------------------------------------------------------------------------
| DONNÉES CHART
|--------------------------------------------------------------------------
*/
$labelsCA = [];
$dataCA = [];

foreach($caJournalier as $c){
    $labelsCA[] = $c['jour'];
    $dataCA[] = $c['total'];
}

$labelsProd = [];
$dataProd = [];

foreach($topProduits as $p){
    $labelsProd[] = $p['nom'];
    $dataProd[] = $p['total_vendu'];
}

?>

<div class="container-fluid">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        <i class="bi bi-graph-up"></i>
        Statistiques Globales
    </h2>

    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Retour Dashboard
    </a>

</div>

<!-- KPI -->
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h3><?= number_format($ca,0,' ',' ') ?></h3>
                Chiffre d’Affaires
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h3><?= number_format($tauxPaiement,1) ?>%</h3>
                Taux de paiement
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h3><?= $facturesImpayees ?></h3>
                Factures en cours
            </div>
        </div>
    </div>

</div>

<!-- GRAPHIQUES -->
<div class="row mb-4">

    <!-- CA JOURNALIER -->
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">
                Évolution du CA (30 jours)
            </div>
            <div class="card-body">
                <canvas id="caChart"></canvas>
            </div>
        </div>
    </div>

    <!-- TOP PRODUITS -->
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header">
                Top Produits
            </div>
            <div class="card-body">
                <canvas id="prodChart"></canvas>
            </div>
        </div>
    </div>

</div>

<!-- TABLE TOP CLIENTS -->
<div class="card shadow-sm mb-4">

    <div class="card-header">
        Top Clients
    </div>

    <div class="table-responsive">

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Client</th>
                    <th>Total Achat</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($topClients as $c): ?>
                <tr>
                    <td><?= $c['nom'] ?></td>
                    <td><?= number_format($c['total_achat'],0,' ',' ') ?> FCFA</td>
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
| CA EVOLUTION
|--------------------------------------------------------------------------
*/
new Chart(document.getElementById('caChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labelsCA) ?>,
        datasets: [{
            label: 'CA FCFA',
            data: <?= json_encode($dataCA) ?>,
            borderColor: '#0d6efd',
            fill: false,
            tension: 0.3
        }]
    }
});

/*
|--------------------------------------------------------------------------
| TOP PRODUITS
|--------------------------------------------------------------------------
*/
new Chart(document.getElementById('prodChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelsProd) ?>,
        datasets: [{
            label: 'Ventes',
            data: <?= json_encode($dataProd) ?>,
            backgroundColor: '#198754'
        }]
    }
});

</script>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>