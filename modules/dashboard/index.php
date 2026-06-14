<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

ob_start();

/*
|--------------------------------------------------------------------------
| KPI PRINCIPAUX
|--------------------------------------------------------------------------
*/

$totalProduits = $pdo->query("
SELECT COUNT(*) FROM produits
")->fetchColumn();

$totalClients = $pdo->query("
SELECT COUNT(*) FROM contacts
WHERE type='client'
OR type='les_deux'
")->fetchColumn();

$totalFactures = $pdo->query("
SELECT COUNT(*) FROM factures
")->fetchColumn();

$caTotal = $pdo->query("
SELECT COALESCE(SUM(total_ttc),0)
FROM factures
WHERE statut <> 'annulee'
")->fetchColumn();

$totalBoutiques = $pdo->query("
SELECT COUNT(*) FROM boutiques
")->fetchColumn();

$totalUtilisateurs = $pdo->query("
SELECT COUNT(*) FROM utilisateurs
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| ALERTES
|--------------------------------------------------------------------------
*/

$stockFaible = $pdo->query("
SELECT COUNT(*)
FROM articles
WHERE quantite <= 5
")->fetchColumn();

$produitsPerimes = $pdo->query("
SELECT COUNT(*)
FROM articles
WHERE date_peremption <= CURDATE()
")->fetchColumn();

$facturesImpayees = $pdo->query("
SELECT COUNT(*)
FROM factures
WHERE statut='partiellement_payee'
")->fetchColumn();

$notificationsNonLues = $pdo->query("
SELECT COUNT(*)
FROM notifications
WHERE lu=0
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| FACTURES RECENTES
|--------------------------------------------------------------------------
*/

$facturesRecentes = $pdo->query("
SELECT *
FROM factures
ORDER BY id DESC
LIMIT 5
")->fetchAll();

/*
|--------------------------------------------------------------------------
| TOP PRODUITS
|--------------------------------------------------------------------------
*/

$topProduits = $pdo->query("
SELECT
p.nom,
SUM(lf.quantite) total

FROM ligne_facture lf

INNER JOIN articles a
ON lf.article_id = a.id

INNER JOIN produits p
ON a.produit_id = p.id

GROUP BY p.id

ORDER BY total DESC

LIMIT 5
")->fetchAll();

$labelsProduits = [];
$dataProduits = [];

foreach($topProduits as $p)
{
    $labelsProduits[] = $p['nom'];
    $dataProduits[] = $p['total'];
}
?>

<div class="container-fluid">

<h2 class="mb-4">
    <i class="bi bi-speedometer2"></i>
    Dashboard
</h2>

<!-- Navigation Rapide -->

<div class="row mb-4">

<div class="col">

<a href="statistiques.php"
class="card text-decoration-none shadow-sm">

<div class="card-body text-center">

<i class="bi bi-graph-up fs-2"></i>

<h6 class="mt-2">
Statistiques
</h6>

</div>

</a>

</div>

<div class="col">

<a href="stock.php"
class="card text-decoration-none shadow-sm">

<div class="card-body text-center">

<i class="bi bi-boxes fs-2"></i>

<h6 class="mt-2">
Stock
</h6>

<?php if($stockFaible > 0): ?>

<span class="badge bg-danger">
<?= $stockFaible ?>
</span>

<?php endif; ?>

</div>

</a>

</div>

<div class="col">

<a href="finances.php"
class="card text-decoration-none shadow-sm">

<div class="card-body text-center">

<i class="bi bi-cash-stack fs-2"></i>

<h6 class="mt-2">
Finances
</h6>

<?php if($facturesImpayees > 0): ?>

<span class="badge bg-danger">
<?= $facturesImpayees ?>
</span>

<?php endif; ?>

</div>

</a>

</div>

<div class="col">

<a href="crm.php"
class="card text-decoration-none shadow-sm">

<div class="card-body text-center">

<i class="bi bi-people fs-2"></i>

<h6 class="mt-2">
CRM
</h6>

</div>

</a>

</div>

<div class="col">

<a href="alertes.php"
class="card text-decoration-none shadow-sm">

<div class="card-body text-center">

<i class="bi bi-bell fs-2"></i>

<h6 class="mt-2">
Alertes
</h6>

<?php if($notificationsNonLues > 0): ?>

<span class="badge bg-warning text-dark">
<?= $notificationsNonLues ?>
</span>

<?php endif; ?>

</div>

</a>

</div>

<div class="col">

<a href="audit.php"
class="card text-decoration-none shadow-sm">

<div class="card-body text-center">

<i class="bi bi-shield-check fs-2"></i>

<h6 class="mt-2">
Audit
</h6>

</div>

</a>

</div>

</div>

<!-- KPI -->

<div class="row mb-4">

<div class="col-md-2">
<div class="card shadow-sm">
<div class="card-body text-center">
<h3><?= $totalProduits ?></h3>
Produits
</div>
</div>
</div>

<div class="col-md-2">
<div class="card shadow-sm">
<div class="card-body text-center">
<h3><?= $totalClients ?></h3>
Clients
</div>
</div>
</div>

<div class="col-md-2">
<div class="card shadow-sm">
<div class="card-body text-center">
<h3><?= $totalFactures ?></h3>
Factures
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow-sm">
<div class="card-body text-center">
<h3><?= number_format($caTotal,0,' ',' ') ?></h3>
CA
</div>
</div>
</div>

<div class="col-md-1">
<div class="card shadow-sm">
<div class="card-body text-center">
<h3><?= $totalBoutiques ?></h3>
Boutiques
</div>
</div>
</div>

<div class="col-md-2">
<div class="card shadow-sm">
<div class="card-body text-center">
<h3><?= $totalUtilisateurs ?></h3>
Utilisateurs
</div>
</div>
</div>

</div>

<!-- Alertes -->

<div class="row mb-4">

<div class="col-md-4">

<div class="alert alert-danger">

<i class="bi bi-exclamation-triangle"></i>

Stock faible :
<strong><?= $stockFaible ?></strong>

</div>

</div>

<div class="col-md-4">

<div class="alert alert-warning">

<i class="bi bi-clock-history"></i>

Produits périmés :
<strong><?= $produitsPerimes ?></strong>

</div>

</div>

<div class="col-md-4">

<div class="alert alert-info">

<i class="bi bi-receipt"></i>

Factures impayées :
<strong><?= $facturesImpayees ?></strong>

</div>

</div>

</div>

<!-- Graphique -->

<div class="card shadow-sm mb-4">

<div class="card-header">

Top Produits Vendus

</div>

<div class="card-body">

<canvas id="produitsChart"></canvas>

</div>

</div>

<!-- Dernières Factures -->

<div class="card shadow-sm">

<div class="card-header">

Dernières Factures

</div>

<div class="table-responsive">

<table class="table table-striped">

<thead>

<tr>

<th>N°</th>
<th>Date</th>
<th>Total</th>
<th>Statut</th>

</tr>

</thead>

<tbody>

<?php foreach($facturesRecentes as $f): ?>

<tr>

<td><?= $f['numero'] ?></td>

<td><?= $f['date_facture'] ?></td>

<td><?= number_format($f['total_ttc'],0,' ',' ') ?></td>

<td><?= $f['statut'] ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

new Chart(
document.getElementById('produitsChart'),
{
type:'bar',

data:{
labels: <?= json_encode($labelsProduits) ?>,

datasets:[{
label:'Ventes',
data: <?= json_encode($dataProduits) ?>
}]
}
}
);

</script>

<?php

$content = ob_get_clean();

include "../../includes/layout.php";