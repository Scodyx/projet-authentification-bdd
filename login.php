<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$message = '';

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $message = 'Votre compte a bien été créé. Vous pouvez maintenant vous connecter.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $errors[] = 'Veuillez remplir tous les champs.';
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Veuillez saisir une adresse e-mail valide.';
        }
    }

    if (empty($errors) && $pdo instanceof PDO) {
        try {
            $stmt = $pdo->prepare('SELECT idUser, pseudo, name, surname, email, password FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['idUser'];
                $_SESSION['user_pseudo'] = (string) $user['pseudo'];
                $_SESSION['user_name'] = (string) $user['name'];
                $_SESSION['user_surname'] = (string) $user['surname'];
                $_SESSION['user_email'] = (string) $user['email'];

                header('Location: dashboard.php');
                exit;
            }

            $errors[] = 'Adresse e-mail ou mot de passe incorrect.';
        } catch (PDOException $e) {
            error_log('Erreur de connexion : ' . $e->getMessage());
            $errors[] = 'Une erreur technique est survenue. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="page-container">
        <section class="form-card">
            <h1>Connexion</h1>

            <?php if ($message !== ''): ?>
                <div class="message success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="message error" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="login.php" novalidate>
                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars((string) ($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>

                <button type="submit">Se connecter</button>
            </form>

            <p class="links">
                <a href="register.php">Créer un compte</a>
                <a href="index.php">Retour à l'accueil</a>
            </p>
        </section>
    </main>
</body>
</html>
