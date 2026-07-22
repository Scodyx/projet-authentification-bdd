-- Script SQL de préparation de la base de données pour le projet.
-- Il crée la base si nécessaire, puis la table users avec les colonnes attendues.

CREATE DATABASE IF NOT EXISTS ProjetAuthentificationBDD
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ProjetAuthentificationBDD;

CREATE TABLE IF NOT EXISTS users (
    idUser INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    surname VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Création de l'utilisateur applicatif s'il n'existe pas.
CREATE USER IF NOT EXISTS 'user_php'@'localhost' IDENTIFIED BY 'CHANGE_ME_STRONG_PASSWORD';

-- Attribution des droits limités sur la table users.
GRANT SELECT, INSERT, UPDATE, DELETE
    ON ProjetAuthentificationBDD.users
    TO 'user_php'@'localhost';

FLUSH PRIVILEGES;
