<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

$sql = "
SELECT
    f.*,
    c.nom,
    c.prenom
FROM factures f
LEFT JOIN contacts c ON c.id = f.client_id
ORDER BY f.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$factures = $stmt->fetchAll();

ob_start();
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>
            <i class="bi bi-receipt"></i>
            Factures
        </h3>

        <a href="create.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Nouvelle facture
        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table table-hover table-bordered">

                <thead>

                    <tr>
                        <th>N° Facture</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total TTC</th>
                        <th>Payé</th>
                        <th>Reste</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                <?php foreach($factures as $facture): ?>

                    <tr>

                        <td><?= $facture['numero'] ?></td>

                        <td>
                            <?= $facture['nom'] . ' ' . $facture['prenom'] ?>
                        </td>

                        <td><?= $facture['date_facture'] ?></td>

                        <td>
                            <?= number_format($facture['total_ttc'],0,' ',' ') ?> FCFA
                        </td>

                        <td>
                            <?= number_format($facture['montant_paye'],0,' ',' ') ?> FCFA
                        </td>

                        <td>
                            <?= number_format($facture['reste_a_payer'],0,' ',' ') ?> FCFA
                        </td>

                        <td>

                            <?php

                            switch($facture['statut']) {

                                case 'payee':
                                    echo '<span class="badge bg-success">Payée</span>';
                                    break;

                                case 'partiellement_payee':
                                    echo '<span class="badge bg-warning">Partielle</span>';
                                    break;

                                case 'validee':
                                    echo '<span class="badge bg-primary">Validée</span>';
                                    break;

                                case 'annulee':
                                    echo '<span class="badge bg-danger">Annulée</span>';
                                    break;

                                default:
                                    echo '<span class="badge bg-secondary">Brouillon</span>';
                            }

                            ?>

                        </td>

                        <td>

                            <a href="show.php?id=<?= $facture['id'] ?>"
                               class="btn btn-info btn-sm">

                                <i class="bi bi-eye"></i>

                            </a>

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