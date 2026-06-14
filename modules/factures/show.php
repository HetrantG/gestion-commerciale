<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

if(!isset($_GET['id']))
{
    die("Facture introuvable");
}

$id = (int) $_GET['id'];


// FACTURE

$sql = "
SELECT
    f.*,
    c.nom,
    c.prenom,
    c.telephone,
    c.email
FROM factures f
LEFT JOIN contacts c
ON c.id = f.client_id
WHERE f.id = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$facture = $stmt->fetch();

if(!$facture)
{
    die("Facture inexistante");
}


// LIGNES FACTURE

$sql = "
SELECT
    lf.*,
    p.nom AS produit
FROM ligne_facture lf

INNER JOIN articles a
ON a.id = lf.article_id

INNER JOIN produits p
ON p.id = a.produit_id

WHERE lf.facture_id = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$lignes = $stmt->fetchAll();

ob_start();

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3>

        <i class="bi bi-receipt"></i>

        Facture <?= htmlspecialchars($facture['numero']) ?>

    </h3>

    <div>

        <a href="index.php"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Retour

        </a>

    </div>

</div>


<div class="card shadow-sm mb-4">

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <h5>Informations client</h5>

                <p>
                    <strong>Nom :</strong>

                    <?= htmlspecialchars($facture['nom']) ?>
                    <?= htmlspecialchars($facture['prenom']) ?>
                </p>

                <p>
                    <strong>Téléphone :</strong>

                    <?= htmlspecialchars($facture['telephone']) ?>
                </p>

                <p>
                    <strong>Email :</strong>

                    <?= htmlspecialchars($facture['email']) ?>
                </p>

            </div>

            <div class="col-md-6">

                <h5>Informations facture</h5>

                <p>

                    <strong>Numéro :</strong>

                    <?= htmlspecialchars($facture['numero']) ?>

                </p>

                <p>

                    <strong>Date :</strong>

                    <?= $facture['date_facture'] ?>

                </p>

                <p>

                    <strong>Statut :</strong>

                    <?= ucfirst($facture['statut']) ?>

                </p>

            </div>

        </div>

    </div>

</div>


<div class="card shadow-sm">

    <div class="card-body">

        <h5 class="mb-3">

            Lignes de facture

        </h5>

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>Produit</th>

                    <th>Quantité</th>

                    <th>Prix Unitaire</th>

                    <th>Total</th>

                </tr>

            </thead>

            <tbody>

                <?php foreach($lignes as $ligne): ?>

                <tr>

                    <td>

                        <?= htmlspecialchars($ligne['produit']) ?>

                    </td>

                    <td>

                        <?= $ligne['quantite'] ?>

                    </td>

                    <td>

                        <?= number_format($ligne['prix_unitaire'],0,' ',' ') ?>

                        FCFA

                    </td>

                    <td>

                        <?= number_format($ligne['total'],0,' ',' ') ?>

                        FCFA

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>


<div class="card shadow-sm mt-4">

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 offset-md-6">

                <table class="table">

                    <tr>

                        <th>Total HT</th>

                        <td>

                            <?= number_format($facture['total_ht'],0,' ',' ') ?>

                            FCFA

                        </td>

                    </tr>

                    <tr>

                        <th>Total TVA</th>

                        <td>

                            <?= number_format($facture['total_taxe'],0,' ',' ') ?>

                            FCFA

                        </td>

                    </tr>

                    <tr>

                        <th>Total TTC</th>

                        <td>

                            <?= number_format($facture['total_ttc'],0,' ',' ') ?>

                            FCFA

                        </td>

                    </tr>

                    <tr>

                        <th>Montant payé</th>

                        <td>

                            <?= number_format($facture['montant_paye'],0,' ',' ') ?>

                            FCFA

                        </td>

                    </tr>

                    <tr>

                        <th>Reste à payer</th>

                        <td>

                            <?= number_format($facture['reste_a_payer'],0,' ',' ') ?>

                            FCFA

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>


<div class="mt-4">

    <a href="print.php?id=<?= $facture['id'] ?>"
       class="btn btn-primary">

        <i class="bi bi-printer"></i>

        Imprimer

    </a>

    <a href="../paiements/create.php?facture_id=<?= $facture['id'] ?>"
       class="btn btn-success">

        <i class="bi bi-cash"></i>

        Enregistrer Paiement

    </a>

</div>

</div>

<?php

$content = ob_get_clean();

include "../../includes/layout.php";

?>