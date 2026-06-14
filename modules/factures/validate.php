<?php

require_once "../../config/config.php";
require_once "../../config/database.php";

$id = (int) $_GET['id'];

// verrouillage facture
$pdo->prepare("
UPDATE factures
SET statut='validee'
WHERE id=?
AND statut='brouillon'
")->execute([$id]);

header("Location: index.php");
exit();