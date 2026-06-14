<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

$sql = "SELECT * FROM produits ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$produits = $stmt->fetchAll();

ob_start();
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h3>
            <i class="bi bi-box"></i> Produits
        </h3>

        <a href="create.php" class="btn btn-primary">
            <i class="bi bi-plus"></i> Ajouter
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Référence</th>
                        <th>Prix achat</th>
                        <th>Prix vente</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($produits as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= $p['nom'] ?></td>
                        <td><?= $p['reference'] ?></td>
                        <td><?= $p['prix_achat'] ?></td>
                        <td><?= $p['prix_vente_detail'] ?></td>

                        <td>
                            <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Êtes vous sûr de vouloir supprimer ce produit ?')">
                                <i class="bi bi-trash"></i>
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