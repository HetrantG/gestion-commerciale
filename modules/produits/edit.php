<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

$id = $_GET["id"];

$sql = "SELECT * FROM produits WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$produit = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sql = "UPDATE produits
    SET nom=?, reference=?, prix_achat=?, prix_vente_detail=?
    WHERE id=?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_POST["nom"],
        $_POST["reference"],
        $_POST["prix_achat"],
        $_POST["prix_vente"],
        $id
    ]);

    header("Location: index.php");
    exit();
}

ob_start();
?>

<div class="container">

    <h3>Modifier produit</h3>

    <form method="POST">

        <input type="text" name="nom"
               value="<?= $produit['nom'] ?>"
               class="form-control mb-2">

        <input type="text" name="reference"
               value="<?= $produit['reference'] ?>"
               class="form-control mb-2">

        <input type="number" name="prix_achat"
               value="<?= $produit['prix_achat'] ?>"
               class="form-control mb-2">

        <input type="number" name="prix_vente"
               value="<?= $produit['prix_vente_detail'] ?>"
               class="form-control mb-2">

        <button class="btn btn-primary">
            Modifier
        </button>

    </form>

</div>

<?php
$content = ob_get_clean();
include "../../includes/layout.php";
?>