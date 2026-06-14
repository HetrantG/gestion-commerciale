<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

ob_start();

/*
|--------------------------------------------------------------------------
| LOGS AUDIT
|--------------------------------------------------------------------------
*/

$logs = $pdo->query("
SELECT
    j.*,
    u.nom,
    u.prenom
FROM journal_audit j
LEFT JOIN utilisateurs u ON u.id = j.utilisateur_id
ORDER BY j.id DESC
LIMIT 200
")->fetchAll();

/*
|--------------------------------------------------------------------------
| KPI AUDIT
|--------------------------------------------------------------------------
*/

$totalLogs = count($logs);

$actionsParType = $pdo->query("
SELECT action, COUNT(*) as total
FROM journal_audit
GROUP BY action
ORDER BY total DESC
")->fetchAll();

$tablesCiblees = $pdo->query("
SELECT table_cible, COUNT(*) as total
FROM journal_audit
GROUP BY table_cible
ORDER BY total DESC
")->fetchAll();

$labelsActions = [];
$dataActions = [];

foreach($actionsParType as $a){
    $labelsActions[] = $a['action'];
    $dataActions[] = $a['total'];
}

$labelsTables = [];
$dataTables = [];

foreach($tablesCiblees as $t){
    $labelsTables[] = $t['table_cible'];
    $dataTables[] = $t['total'];
}

?>

<div class="container-fluid">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        <i class="bi bi-shield-check"></i>
        Journal d’Audit & Sécurité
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
                <h3><?= $totalLogs ?></h3>
                Total Logs
            </div>
        </div>
    </div>

</div>

<!-- GRAPHIQUES -->
<div class="row mb-4">

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                Actions les plus fréquentes
            </div>
            <div class="card-body">
                <canvas id="actionsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                Tables les plus touchées
            </div>
            <div class="card-body">
                <canvas id="tablesChart"></canvas>
            </div>
        </div>
    </div>

</div>

<!-- TABLE LOGS -->
<div class="card shadow-sm">

<div class="card-body table-responsive">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>
    <th>Utilisateur</th>
    <th>Action</th>
    <th>Table</th>
    <th>ID cible</th>
    <th>IP</th>
    <th>Date</th>
</tr>

</thead>

<tbody>

<?php foreach($logs as $l): ?>

<tr>
    <td><?= $l['nom'] . ' ' . $l['prenom'] ?></td>
    <td>
        <span class="badge bg-primary">
            <?= $l['action'] ?>
        </span>
    </td>
    <td><?= $l['table_cible'] ?></td>
    <td><?= $l['cible_id'] ?></td>
    <td><?= $l['adresse_ip'] ?></td>
    <td><?= $l['created_at'] ?></td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

/*
|--------------------------------------------------------------------------
| ACTIONS CHART
|--------------------------------------------------------------------------
*/
new Chart(document.getElementById('actionsChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($labelsActions) ?>,
        datasets: [{
            data: <?= json_encode($dataActions) ?>,
            backgroundColor: [
                '#0d6efd',
                '#198754',
                '#ffc107',
                '#dc3545',
                '#6f42c1'
            ]
        }]
    }
});

/*
|--------------------------------------------------------------------------
| TABLES CHART
|--------------------------------------------------------------------------
*/
new Chart(document.getElementById('tablesChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelsTables) ?>,
        datasets: [{
            label: 'Nombre d’actions',
            data: <?= json_encode($dataTables) ?>,
            backgroundColor: '#0dcaf0'
        }]
    }
});

</script>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>