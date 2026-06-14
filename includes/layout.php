<?php
require_once __DIR__ . '/auth_check.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= APP_NAME ?></title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet"
      href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body class="bg-light">

<?php include __DIR__ . '/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="flex-grow-1 p-4">

        <!-- CONTENU PAGE -->
        <?php echo $content; ?>

    </div>

</div>
<?php include __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>