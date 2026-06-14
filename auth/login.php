<?php

require_once "../config/config.php";
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM utilisateurs WHERE email = ? LIMIT 1";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user) {

        if (password_verify($password, $user["mot_de_passe"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nom"] = $user["nom"];
            $_SESSION["role_id"] = $user["role_id"];

            header(
                "Location: ../modules/dashboard/index.php"
            );

            exit();

        } else {

            $message = "Mot de passe incorrect.";

        }

    } else {

        $message = "Utilisateur introuvable.";

    }
}

include "../includes/header.php";
?>

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body">

                    <h3 class="text-center mb-4">

                        <i class="bi bi-shield-lock"></i>

                        Connexion

                    </h3>

                    <?php if($message): ?>

                        <div class="alert alert-danger">

                            <?= $message ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">

                                Adresse Email

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Mot de passe

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >

                            <i class="bi bi-box-arrow-in-right"></i>

                            Se connecter

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>