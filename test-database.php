<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de la base de données</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <h1>Test de la base de données</h1>

    <?php if ($pdo instanceof PDO): ?>
        <?php
        try {
            $stmt = $pdo->query('SELECT COUNT(*) AS totalUsers FROM users');
            $result = $stmt->fetch();
            $totalUsers = (int) ($result['totalUsers'] ?? 0);
        } catch (PDOException) {
            $totalUsers = null;
        }
        ?>

        <?php if ($totalUsers !== null): ?>
            <p>Connexion à la base de données réussie.</p>
            <p>Nombre d'utilisateurs présents : <?php echo htmlspecialchars((string) $totalUsers, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php else: ?>
            <p>Une erreur est survenue lors de la lecture de la table users.</p>
        <?php endif; ?>
    <?php else: ?>
        <p>La connexion à la base de données n'a pas pu être établie.</p>
    <?php endif; ?>

    <p><a href="index.php">Retour à l'accueil</a></p>
</body>
</html>
