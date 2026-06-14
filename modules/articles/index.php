<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

$sql = "
SELECT 
    a.*,
    p.nom AS produit_nom,
    p.reference,
    b.nom AS boutique_nom
FROM articles a
JOIN produits p ON p.id = a.produit_id
JOIN boutiques b ON b.id = a.boutique_id
ORDER BY a.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$articles = $stmt->fetchAll();

ob_start();
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h3>
            <i class="bi bi-boxes"></i>
            Gestion du stock (Articles)
        </h3>
    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table table-striped table-bordered">

                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Référence</th>
                        <th>Boutique</th>
                        <th>Lot</th>
                        <th>Péremption</th>
                        <th>Quantité</th>
                        <th>Statut</th>
                        <th>Emplacement</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($articles as $a): ?>

                    <tr>

                        <td><?= $a['produit_nom'] ?></td>

                        <td><?= $a['reference'] ?></td>

                        <td><?= $a['boutique_nom'] ?></td>

                        <td><?= $a['numero_lot'] ?></td>

                        <td><?= $a['date_peremption'] ?></td>

                        <td><?= $a['quantite'] ?></td>

                        <td>

                            <?php if($a['statut'] == 'disponible'): ?>
                                <span class="badge bg-success">Disponible</span>
                            <?php elseif($a['statut'] == 'epuise'): ?>
                                <span class="badge bg-danger">Épuisé</span>
                            <?php elseif($a['statut'] == 'perime'): ?>
                                <span class="badge bg-dark">Périmé</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Défectueux</span>
                            <?php endif; ?>

                        </td>

                        <td><?= $a['emplacement'] ?></td>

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