<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container-fluid">

        <a class="navbar-brand" href="#">

            <i class="bi bi-shop"></i>

            Gestion Commerciale

        </a>

        <div class="ms-auto">

            <span class="text-white me-3">

                <?= $_SESSION['nom'] ?>

            </span>

            <a
                href="../../auth/logout.php"
                class="btn btn-danger btn-sm"
            >

                <i class="bi bi-box-arrow-right"></i>

                Déconnexion

            </a>

        </div>

    </div>

</nav>