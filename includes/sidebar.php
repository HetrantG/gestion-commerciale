<?php

$role = $_SESSION['role_id'] ?? 0;

?>

<div class="bg-white border-end shadow-sm" style="width:260px; min-height:100vh;">

    <div class="p-3 border-bottom">

        <h5 class="mb-0">
            <i class="bi bi-building"></i>
            Gestion Commerciale
        </h5>

    </div>

    <div class="list-group list-group-flush">

        <!-- DASHBOARD -->

        <a href="../dashboard/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-speedometer2"></i>
            Dashboard

        </a>

        <!-- GESTION COMMERCIALE -->

        <div class="list-group-item bg-light fw-bold text-uppercase small">
            Gestion Commerciale
        </div>

        <a href="../contacts/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-people"></i>
            Contacts

        </a>

        <a href="../categories/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-tags"></i>
            Catégories

        </a>

        <a href="../produits/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-box"></i>
            Produits

        </a>

        <a href="../articles/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-boxes"></i>
            Articles (Stock)

        </a>

        <!-- VENTES -->

        <div class="list-group-item bg-light fw-bold text-uppercase small">
            Ventes
        </div>

        <a href="../devis/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-file-earmark-text"></i>
            Devis

        </a>

        <a href="../commandes/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-cart-check"></i>
            Commandes

        </a>

        <a href="../factures/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-receipt"></i>
            Factures

        </a>

        <a href="../paiements/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-credit-card"></i>
            Paiements

        </a>

        <!-- STOCK -->

        <div class="list-group-item bg-light fw-bold text-uppercase small">
            Stock
        </div>

        <a href="../stock/mouvements.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-arrow-left-right"></i>
            Mouvements Stock

        </a>

        <a href="../stock/transferts.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-truck"></i>
            Transferts Stock

        </a>

        <!-- FINANCES -->

        <div class="list-group-item bg-light fw-bold text-uppercase small">
            Finances
        </div>

        <a href="../caisses/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-cash-stack"></i>
            Caisses

        </a>

        <a href="../finances/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-wallet2"></i>
            Mouvements Financiers

        </a>

        <!-- ANALYSES -->

        <div class="list-group-item bg-light fw-bold text-uppercase small">
            Analyses
        </div>

        <a href="../rapports/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-graph-up"></i>
            Rapports

        </a>

        <!-- NOTIFICATIONS -->

        <div class="list-group-item bg-light fw-bold text-uppercase small">
            Communication
        </div>

        <a href="../notifications/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-bell"></i>
            Notifications

        </a>

        <!-- ADMINISTRATION -->

        <?php if($role == 1): ?>

        <div class="list-group-item bg-light fw-bold text-uppercase small">
            Administration
        </div>

        <a href="../utilisateurs/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-person-badge"></i>
            Utilisateurs

        </a>

        <a href="../roles/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-shield-lock"></i>
            Rôles & Permissions

        </a>

        <a href="../audit/index.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-shield-check"></i>
            Journal Audit

        </a>

        <a href="../audit/connexions.php"
           class="list-group-item list-group-item-action">

            <i class="bi bi-clock-history"></i>
            Journal Connexions

        </a>

        <?php endif; ?>

        <!-- DÉCONNEXION -->

        <div class="list-group-item bg-light fw-bold text-uppercase small">
            Compte
        </div>

        <a href="<?= BASE_URL ?>/auth/logout.php"
           class="list-group-item list-group-item-action text-danger">

            <i class="bi bi-box-arrow-right"></i>
            Déconnexion

        </a>

    </div>

</div>