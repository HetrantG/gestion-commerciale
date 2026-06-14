<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = $_POST["nom"];
    $reference = $_POST["reference"];
    $prix_achat = $_POST["prix_achat"];
    $prix_vente = $_POST["prix_vente"];

    $sql = "INSERT INTO produits
    (nom, reference, prix_achat, prix_vente_detail)
    VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nom,
        $reference,
        $prix_achat,
        $prix_vente
    ]);

    header("Location: index.php");
    exit();
}

ob_start();
?>

<div class="container">

    <h3 class="mb-3">
        <i class="bi bi-plus-circle"></i> Ajouter produit
    </h3>

    <div class="card p-3 shadow-sm">

        <form method="POST">

            <input type="text" name="nom" class="form-control mb-2" placeholder="Nom produit" required>

            <input type="text" name="reference" class="form-control mb-2" placeholder="Référence" required>

            <input type="number" name="prix_achat" class="form-control mb-2" placeholder="Prix achat" required>

            <input type="number" name="prix_vente" class="form-control mb-2" placeholder="Prix vente" required>

            <button class="btn btn-success">
                <i class="bi bi-check"></i> Enregistrer
            </button>

        </form>

    </div>

</div>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>