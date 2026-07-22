<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$errors = [];
$formData = [
    'name' => '',
    'surname' => '',
    'pseudo' => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['name', 'surname', 'pseudo', 'email', 'password', 'password_confirmation'] as $field) {
        $formData[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    foreach (['name', 'surname', 'pseudo', 'email', 'password', 'password_confirmation'] as $field) {
        if ($formData[$field] === '') {
            $errors[] = 'Tous les champs sont obligatoires.';
            break;
        }
    }

    if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Veuillez saisir une adresse e-mail valide.';
    }

    if ($formData['password'] !== '' && strlen($formData['password']) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if ($formData['password'] !== '' && $formData['password_confirmation'] !== '' && $formData['password'] !== $formData['password_confirmation']) {
        $errors[] = 'La confirmation du mot de passe ne correspond pas.';
    }

    if (empty($errors) && $pdo instanceof PDO) {
        try {
            $stmt = $pdo->prepare('SELECT idUser FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $formData['email']]);
            if ($stmt->fetch()) {
                $errors[] = 'Cette adresse e-mail est déjà utilisée.';
            }

            $stmt = $pdo->prepare('SELECT idUser FROM users WHERE pseudo = :pseudo LIMIT 1');
            $stmt->execute([':pseudo' => $formData['pseudo']]);
            if ($stmt->fetch()) {
                $errors[] = 'Ce pseudo est déjà utilisé.';
            }
        } catch (PDOException $e) {
            error_log('Erreur lors de la vérification des doublons : ' . $e->getMessage());
            $errors[] = 'Une erreur est survenue lors de la vérification des informations.';
        }
    }

    if (empty($errors) && $pdo instanceof PDO) {
        try {
            $passwordHash = password_hash($formData['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (pseudo, name, surname, email, password) VALUES (:pseudo, :name, :surname, :email, :password)'
            );
            $stmt->execute([
                ':pseudo' => $formData['pseudo'],
                ':name' => $formData['name'],
                ':surname' => $formData['surname'],
                ':email' => $formData['email'],
                ':password' => $passwordHash,
            ]);

            header('Location: login.php?registered=1');
            exit;
        } catch (PDOException $e) {
            error_log('Erreur lors de l’inscription : ' . $e->getMessage());
            $errors[] = 'Une erreur est survenue lors de la création du compte.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="page-container">
        <section class="form-card">
            <h1>Créer un compte</h1>
            <p>Remplissez le formulaire pour créer votre compte.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="register.php" novalidate>
                <div class="form-grid">
                    <div>
                        <label for="name">Nom</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="family-name">
                    </div>
                    <div>
                        <label for="surname">Prénom</label>
                        <input type="text" id="surname" name="surname" value="<?php echo htmlspecialchars($formData['surname'], ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="given-name">
                    </div>
                </div>

                <div class="form-group">
                    <label for="pseudo">Pseudo</label>
                    <input type="text" id="pseudo" name="pseudo" value="<?php echo htmlspecialchars($formData['pseudo'], ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="email">
                </div>

                <div class="form-grid">
                    <div>
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password">
                    </div>
                    <div>
                        <label for="password_confirmation">Confirmation</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                    </div>
                </div>

                <button type="submit">S'inscrire</button>
            </form>

            <p class="links">
                <a href="login.php">Vous avez déjà un compte ?</a>
                <a href="index.php">Retour à l'accueil</a>
            </p>
        </section>
    </main>
</body>
</html>
