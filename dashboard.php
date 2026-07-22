<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="page-container">
        <section class="dashboard-card">
            <nav class="top-nav">
                <a href="index.php">Accueil</a>
                <a href="logout.php">Déconnexion</a>
            </nav>

            <h1>Tableau de bord</h1>
            <p class="welcome">Bienvenue, <strong><?php echo htmlspecialchars((string) $_SESSION['user_pseudo'], ENT_QUOTES, 'UTF-8'); ?></strong>.</p>

            <div class="dashboard-info">
                <p><strong>Nom :</strong> <?php echo htmlspecialchars((string) $_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Prénom :</strong> <?php echo htmlspecialchars((string) $_SESSION['user_surname'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>E-mail :</strong> <?php echo htmlspecialchars((string) $_SESSION['user_email'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </section>
    </main>
</body>
</html>
