<?php
// Désactive TOUTES les sorties avant le PDF
//error_reporting();
//ini_set('display_errors', 0);
//ini_set('memory_limit', '256M');
//set_time_limit(60);

// Chemin absolu vers FPDF (pour éviter les problèmes de chemin relatif)
require_once "C:/wamp64/www/gestion-commerciale/libs/fpdf.php";

// Vérifie la connexion à la base de données
require_once "../../config/config.php";
require_once "../../config/database.php";

// Vérifie l'ID de la facture
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die();
}
$id = (int)$_GET['id'];

// Récupère la facture et les lignes
try {
    $stmt = $pdo->prepare("
        SELECT f.*, c.nom AS client_nom, c.prenom AS client_prenom, c.adresse AS client_adresse,
               c.telephone AS client_telephone, c.email AS client_email, c.entreprise AS client_entreprise
        FROM factures f
        LEFT JOIN contacts c ON c.id = f.client_id
        WHERE f.id = ?
    ");
    $stmt->execute([$id]);
    $facture = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$facture) {
        die();
    }

    $stmt = $pdo->prepare("
        SELECT lf.*, p.nom AS article_nom, p.reference AS article_reference
        FROM ligne_facture lf
        JOIN articles a ON a.id = lf.article_id
        JOIN produits p ON p.id = a.produit_id
        WHERE lf.facture_id = ?
    ");
    $stmt->execute([$id]);
    $lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($lignes)) {
        die();
    }

    $entreprise = $pdo->query("SELECT * FROM entreprises LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if (!$entreprise) {
        $entreprise = [
            'nom' => "Nom de l'entreprise",
            'adresse' => "Adresse de l'entreprise",
            'telephone' => "Téléphone",
            'email' => "email@entreprise.com",
            'rccm' => "RCCM non renseigné",
            'registre_commerce' => "Registre non renseigné",
            'devise' => "FCFA"
        ];
    }

} catch (PDOException $e) {
    die();
}

// Fonction pour convertir un montant en lettres
function montantEnLettres($montant) {
    if ($montant == 0) return "zéro FCFA";
    $unites = ["", "un", "deux", "trois", "quatre", "cinq", "six", "sept", "huit", "neuf", "dix", "onze", "douze", "treize", "quatorze", "quinze", "seize", "dix-sept", "dix-huit", "dix-neuf"];
    $dizaines = ["", "dix", "vingt", "trente", "quarante", "cinquante", "soixante", "soixante-dix", "quatre-vingt", "quatre-vingt-dix"];
    $lettre = "";
    $milliards = (int)($montant / 1000000000);
    $rest = $montant % 1000000000;
    $millions = (int)($rest / 1000000);
    $rest = $rest % 1000000;
    $milles = (int)($rest / 1000);
    $rest = $rest % 1000;
    if ($milliards > 0) $lettre .= montantEnLettres($milliards) . " milliard" . ($milliards > 1 ? "s" : "") . " ";
    if ($millions > 0) $lettre .= montantEnLettres($millions) . " million" . ($millions > 1 ? "s" : "") . " ";
    if ($milles > 0) $lettre .= montantEnLettres($milles) . " mille ";
    if ($rest > 0) {
        $centaines = (int)($rest / 100);
        $dizaineUnite = $rest % 100;
        if ($centaines > 0) $lettre .= ($centaines == 1 ? "cent" : $unites[$centaines] . " cents") . " ";
        if ($dizaineUnite > 0) {
            if ($dizaineUnite < 20) {
                $lettre .= $unites[$dizaineUnite] . " ";
            } else {
                $dizaine = (int)($dizaineUnite / 10);
                $unite = $dizaineUnite % 10;
                if ($dizaine == 7 || $dizaine == 9) {
                    $lettre .= $dizaines[$dizaine - 1] . "-" . $unites[$unite + 10] . " ";
                } else {
                    $lettre .= $dizaines[$dizaine] . ($unite > 0 ? "-" . $unites[$unite] : "") . " ";
                }
            }
        }
    }
    return ucfirst(trim($lettre)) . " FCFA";
}

// Génère le PDF
$pdf = new FPDF();
$pdf->AddPage();

// En-tête
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetFillColor(0, 150, 200);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 10, $entreprise['nom'], 0, 1, 'L', true);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, "Adresse : " . $entreprise['adresse'], 0, 1, 'L');
$pdf->Cell(0, 5, "Tél. : " . ($entreprise['telephone'] ?? "Non renseigné"), 0, 1, 'L');
$pdf->Cell(0, 5, "Mail : " . ($entreprise['email'] ?? "Non renseigné"), 0, 1, 'L');

// Titre FACTURE
$pdf->SetXY(120, 10);
$pdf->SetFont('Arial', 'B', 20);
$pdf->SetTextColor(0, 100, 200);
$pdf->Cell(0, 10, "FACTURE", 0, 1, 'R');
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY(120, 20);
$pdf->Cell(0, 5, "N° : " . $facture['numero'], 0, 1, 'R');
$pdf->SetXY(120, 25);
$pdf->Cell(0, 5, "Date : " . date("d/m/Y", strtotime($facture['date_facture'])), 0, 1, 'R');

// Ligne de séparation
$pdf->SetDrawColor(0, 0, 0);
$pdf->Line(10, 45, 200, 45);
$pdf->Ln(10);

// Sticker timbre
$pdf->SetFillColor(255, 150, 0);
$pdf->SetXY(10, 50);
$pdf->Cell(40, 10, "Timbre 500 FCFA", 0, 0, 'C', true);

// Infos client
$pdf->SetXY(120, 50);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, "Doit :", 0, 1, 'L');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, "Nom : " . ($facture['client_prenom'] ? $facture['client_prenom'] . " " . $facture['client_nom'] : $facture['client_nom']), 0, 1, 'L');
$pdf->Cell(0, 5, "Entreprise : " . ($facture['client_entreprise'] ?? "Non renseignée"), 0, 1, 'L');
$pdf->Cell(0, 5, "Adresse : " . ($facture['client_adresse'] ?? "Non renseignée"), 0, 1, 'L');
$pdf->Cell(0, 5, "Tél. : " . ($facture['client_telephone'] ?? "Non renseigné"), 0, 1, 'L');

// Objet
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, "Objet : Facture N°" . $facture['numero'], 0, 1, 'L');
$pdf->Ln(5);

// Tableau des articles
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(0, 0, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(10, 10, "N°", 1, 0, 'C', true);
$pdf->Cell(80, 10, "DÉSIGNATION", 1, 0, 'C', true);
$pdf->Cell(20, 10, "QTE", 1, 0, 'C', true);
$pdf->Cell(40, 10, "PRIX UNITAIRE", 1, 0, 'C', true);
$pdf->Cell(40, 10, "MONTANT", 1, 0, 'C', true);
$pdf->Ln();

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 10);
$totalHT = 0;
$i = 1;

foreach ($lignes as $ligne) {
    $pdf->Cell(10, 8, $i++, 1, 0, 'C');
    $pdf->Cell(80, 8, $ligne['article_nom'] . " (" . $ligne['article_reference'] . ")", 1, 0, 'L');
    $pdf->Cell(20, 8, $ligne['quantite'], 1, 0, 'C');
    $pdf->Cell(40, 8, number_format($ligne['prix_unitaire'], 0, ',', ' ') . " FCFA", 1, 0, 'R');
    $pdf->Cell(40, 8, number_format($ligne['total'], 0, ',', ' ') . " FCFA", 1, 0, 'R');
    $pdf->Ln();
    $totalHT += $ligne['total'];
}

// Remplir les lignes vides
while ($i <= 10) {
    $pdf->Cell(10, 8, $i++, 1, 0, 'C');
    $pdf->Cell(80, 8, "", 1, 0, 'L');
    $pdf->Cell(20, 8, "", 1, 0, 'C');
    $pdf->Cell(40, 8, "", 1, 0, 'R');
    $pdf->Cell(40, 8, "", 1, 0, 'R');
    $pdf->Ln();
}

// Totaux
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(150, 8, "MONTANT HT", 1, 0, 'R');
$pdf->Cell(40, 8, number_format($totalHT, 0, ',', ' ') . " FCFA", 1, 0, 'R');
$pdf->Ln();

// TVA
$tva = $facture['total_taxe'] ?? ($totalHT * 0.18);
$pdf->Cell(150, 8, "TVA", 1, 0, 'R');
$pdf->Cell(20, 8, "18%", 1, 0, 'R');
$pdf->Cell(20, 8, number_format($tva, 0, ',', ' ') . " FCFA", 1, 0, 'R');
$pdf->Ln();

// Total TTC
$pdf->SetFillColor(0, 150, 200);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(150, 8, "TOTAL TTC", 1, 0, 'R', true);
$pdf->Cell(40, 8, number_format($facture['total_ttc'], 0, ',', ' ') . " FCFA", 1, 0, 'R', true);

// Mention légale
$pdf->Ln(10);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 10, "Arrêté la présente facture à la somme de " . montantEnLettres($facture['total_ttc']), 0, 0, 'L');

// Signature
$pdf->Ln(20);
$pdf->Cell(0, 10, "Signature", 0, 0, 'R');

// Pied de page
$pdf->Ln(20);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(0, 0, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 5, "RCCM : " . ($entreprise['rccm'] ?? "Non renseigné") . " | Registre Commerce : " . ($entreprise['registre_commerce'] ?? "Non renseigné"), 0, 0, 'L', true);
$pdf->Ln(5);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, "Devise : " . ($entreprise['devise'] ?? "FCFA"), 0, 0, 'L');

// Affiche le PDF
$pdf->Output();
?>