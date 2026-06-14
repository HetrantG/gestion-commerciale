<?php
require_once "../../config/config.php";
require_once "../../config/database.php";

ob_start();

/*
|--------------------------------------------------------------------------
| CAISSES
|--------------------------------------------------------------------------
*/

$caisses = $pdo->query("SELECT * FROM caisses")->fetchAll();

$caissesOuvertes = $pdo->query("
    SELECT COUNT(*) FROM caisses WHERE statut='ouverte'
")->fetchColumn();

$soldeTotalCaisses = $pdo->query("
    SELECT COALESCE(SUM(solde_actuel),0) FROM caisses
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| FACTURES - STATUTS (IMPORTANT AJOUT)
|--------------------------------------------------------------------------
*/

$facturesPayees = $pdo->query("
    SELECT COUNT(*) FROM factures WHERE statut='payee'
")->fetchColumn();

$facturesPartielles = $pdo->query("
    SELECT COUNT(*) FROM factures WHERE statut='partiellement_payee'
")->fetchColumn();

$facturesValidees = $pdo->query("
    SELECT COUNT(*) FROM factures WHERE statut='validee'
")->fetchColumn();

$facturesAnnulees = $pdo->query("
    SELECT COUNT(*) FROM factures WHERE statut='annulee'
")->fetchColumn();

$totalFactures = $pdo->query("
    SELECT COUNT(*) FROM factures
")->fetchColumn();

$totalCA = $pdo->query("
    SELECT COALESCE(SUM(total_ttc),0)
    FROM factures
    WHERE statut != 'annulee'
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| PAIEMENTS RECENTS
|--------------------------------------------------------------------------
*/

$paiements = $pdo->query("
    SELECT p.*, f.numero
    FROM paiements p
    LEFT JOIN factures f ON f.id = p.facture_id
    ORDER BY p.id DESC
    LIMIT 10
")->fetchAll();

/*
|--------------------------------------------------------------------------
| MOUVEMENTS
|--------------------------------------------------------------------------
*/

$mouvements = $pdo->query("
    SELECT * FROM mouvements_financiers
    ORDER BY id DESC
    LIMIT 10
")->fetchAll();
?>

<div class="container-fluid">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        <i class="bi bi-cash-stack"></i>
        Gestion Financière
    </h2>

    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Retour Dashboard
    </a>

</div>

<!-- KPI FACTURES -->
<div class="row mb-4">

    <div class="col-md-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h4><?= $totalFactures ?></h4>
                Total Factures
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm text-success">
            <div class="card-body text-center">
                <h4><?= $facturesPayees ?></h4>
                Payées
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm text-warning">
            <div class="card-body text-center">
                <h4><?= $facturesPartielles ?></h4>
                Partielles
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm text-primary">
            <div class="card-body text-center">
                <h4><?= $facturesValidees ?></h4>
                Validées
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm text-danger">
            <div class="card-body text-center">
                <h4><?= $facturesAnnulees ?></h4>
                Annulées
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h4><?= number_format($totalCA,0,' ',' ') ?></h4>
                CA
            </div>
        </div>
    </div>

</div>

<!-- GRAPH FACTURES -->
<div class="card shadow-sm mb-4">
    <div class="card-header">
        Répartition des Factures
    </div>
    <div class="card-body">

        <div style="position:relative; height:300px;">
            <canvas id="facturesChart"></canvas>
        </div>

    </div>
</div>

<!-- CAISSES -->
<div class="card shadow-sm mb-4">

    <div class="card-header">
        État des Caisses
    </div>

    <div class="card-body">

        <div class="row">

            <?php foreach($caisses as $c): ?>

            <div class="col-md-4 mb-3">

                <div class="card">
                    <div class="card-body">

                        <h5><?= $c['nom'] ?></h5>

                        <p>
                            Solde :
                            <strong>
                                <?= number_format($c['solde_actuel'],0,' ',' ') ?> FCFA
                            </strong>
                        </p>

                        <?php if($c['statut']=='ouverte'): ?>
                            <span class="badge bg-success">Ouverte</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Fermée</span>
                        <?php endif; ?>

                    </div>
                </div>

            </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<!-- PAIEMENTS -->
<div class="card shadow-sm mb-4">

    <div class="card-header">Derniers Paiements</div>

    <div class="table-responsive">

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Facture</th>
                    <th>Montant</th>
                    <th>Mode</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($paiements as $p): ?>
                <tr>
                    <td><?= $p['numero'] ?></td>
                    <td><?= number_format($p['montant'],0,' ',' ') ?></td>
                    <td><?= $p['mode_paiement'] ?></td>
                    <td><?= $p['date_paiement'] ?></td>
                </tr>
            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- MOUVEMENTS -->
<div class="card shadow-sm">

    <div class="card-header bg-dark text-white">
        Mouvements Financiers
    </div>

    <div class="table-responsive">

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Type</th>
                    <th>Montant</th>
                    <th>Description</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($mouvements as $m): ?>
                <tr>
                    <td><?= $m['type'] ?></td>
                    <td><?= number_format($m['montant'],0,' ',' ') ?></td>
                    <td><?= $m['description'] ?></td>
                    <td><?= $m['created_at'] ?></td>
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
new Chart(document.getElementById('facturesChart'), {
    type: 'doughnut',
    data: {
        labels: ['Payées','Partielles','Validées','Annulées'],
        datasets: [{
            data: [
                <?= $facturesPayees ?>,
                <?= $facturesPartielles ?>,
                <?= $facturesValidees ?>,
                <?= $facturesAnnulees ?>
            ]
        }]
    }
});
</script>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>