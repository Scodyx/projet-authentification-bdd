<?php

declare(strict_types=1);

// Copiez ce fichier vers database.php avant de configurer la connexion locale.
// Configuration centralisée de la connexion à la base de données.
$databaseConfig = [
    'host' => 'localhost',
    'dbname' => 'ProjetAuthentificationBDD',
    'charset' => 'utf8mb4',
    'username' => 'user_php',
    'password' => 'CHANGE_ME_STRONG_PASSWORD',
];

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    $databaseConfig['host'],
    $databaseConfig['dbname'],
    $databaseConfig['charset']
);

$pdo = null;

try {
    $pdo = new PDO($dsn, $databaseConfig['username'], $databaseConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException) {
    $pdo = null;
}
