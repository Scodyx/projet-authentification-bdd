<?php

declare(strict_types=1);

session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projet d'authentification</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="page-container">
        <section class="form-card">
            <h1>Projet d'authentification</h1>
            <p>Bienvenue sur la page d'accueil du projet.</p>

            <nav class="top-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Tableau de bord</a>
                    <a href="logout.php">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php">Connexion</a>
                    <a href="register.php">Inscription</a>
                <?php endif; ?>
            </nav>
        </section>
    </main>
</body>
</html>
