<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

ob_start();

/*
|--------------------------------------------------------------------------
| KPI CLIENTS
|--------------------------------------------------------------------------
*/

$totalClients = $pdo->query("
    SELECT COUNT(*)
    FROM contacts
    WHERE type IN ('client','les_deux')
")->fetchColumn();

$nouveauxClients = $pdo->query("
    SELECT COUNT(*)
    FROM contacts
    WHERE type IN ('client','les_deux')
    AND created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| TOP CLIENTS
|--------------------------------------------------------------------------
*/

$topClients = $pdo->query("
    SELECT
        c.id,
        c.nom,
        COUNT(f.id) AS nb_factures,
        COALESCE(SUM(f.total_ttc), 0) AS total_achat
    FROM contacts c
    LEFT JOIN factures f ON f.client_id = c.id
    WHERE c.type IN ('client','les_deux')
    GROUP BY c.id
    ORDER BY total_achat DESC
    LIMIT 10
")->fetchAll();

/*
|--------------------------------------------------------------------------
| CLIENTS ENDETTÉS
|--------------------------------------------------------------------------
*/

$clientsEndettes = $pdo->query("
    SELECT
        c.nom,
        COALESCE(SUM(f.total_ttc - f.montant_paye), 0) AS dette
    FROM contacts c
    INNER JOIN factures f ON f.client_id = c.id
    WHERE f.statut != 'payee'
    GROUP BY c.id
    HAVING dette > 0
    ORDER BY dette DESC
    LIMIT 10
")->fetchAll();

/*
|--------------------------------------------------------------------------
| CLIENTS INACTIFS
|--------------------------------------------------------------------------
*/

$clientsInactifs = $pdo->query("
    SELECT c.*
    FROM contacts c
    LEFT JOIN factures f ON f.client_id = c.id
    WHERE f.id IS NULL
    AND c.type IN ('client','les_deux')
    LIMIT 10
")->fetchAll();

/*
|--------------------------------------------------------------------------
| CHART DATA
|--------------------------------------------------------------------------
*/

$labelsTop = [];
$dataTop = [];

foreach($topClients as $c){
    $labelsTop[] = $c['nom'];
    $dataTop[] = $c['total_achat'];
}

$labelsDebt = [];
$dataDebt = [];

foreach($clientsEndettes as $c){
    $labelsDebt[] = $c['nom'];
    $dataDebt[] = $c['dette'];
}

?>

<div class="container-fluid">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        <i class="bi bi-people"></i>
        CRM - Gestion Clients
    </h2>

    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Retour Dashboard
    </a>

</div>

<!-- KPI -->
<div class="row mb-4">

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h3><?= $totalClients ?></h3>
                Clients Totaux
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h3><?= $nouveauxClients ?></h3>
                Nouveaux Clients (30 jours)
            </div>
        </div>
    </div>

</div>

<!-- GRAPHIQUES -->
<div class="row mb-4">

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                Top Clients (CA)
            </div>
            <div class="card-body">
                <canvas id="topClientsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                Clients Endettés
            </div>
            <div class="card-body">
                <canvas id="debtChart"></canvas>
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
                    <th>Nom</th>
                    <th>Factures</th>
                    <th>Total Achat</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($topClients as $c): ?>
                <tr>
                    <td><?= $c['nom'] ?></td>
                    <td><?= $c['nb_factures'] ?></td>
                    <td><?= number_format($c['total_achat'],0,' ',' ') ?> FCFA</td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>

    </div>

</div>

<!-- CLIENTS ENDETTÉS -->
<div class="card shadow-sm mb-4">

    <div class="card-header bg-danger text-white">
        Clients Endettés
    </div>

    <div class="table-responsive">

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Dette</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($clientsEndettes as $c): ?>
                <tr>
                    <td><?= $c['nom'] ?></td>
                    <td><?= number_format($c['dette'],0,' ',' ') ?> FCFA</td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>

    </div>

</div>

<!-- CLIENTS INACTIFS -->
<div class="card shadow-sm">

    <div class="card-header bg-secondary text-white">
        Clients Inactifs
    </div>

    <div class="table-responsive">

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($clientsInactifs as $c): ?>
                <tr>
                    <td><?= $c['nom'] ?></td>
                    <td><?= $c['email'] ?></td>
                    <td><?= $c['telephone'] ?></td>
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
| TOP CLIENTS CHART
|--------------------------------------------------------------------------
*/
new Chart(document.getElementById('topClientsChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelsTop) ?>,
        datasets: [{
            label: 'CA FCFA',
            data: <?= json_encode($dataTop) ?>,
            backgroundColor: '#198754'
        }]
    }
});

/*
|--------------------------------------------------------------------------
| DEBT CHART
|--------------------------------------------------------------------------
*/
new Chart(document.getElementById('debtChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelsDebt) ?>,
        datasets: [{
            label: 'Dette FCFA',
            data: <?= json_encode($dataDebt) ?>,
            backgroundColor: '#dc3545'
        }]
    }
});

</script>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>