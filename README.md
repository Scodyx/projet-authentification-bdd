# Projet d'authentification PHP 8.2 avec MariaDB/MySQL

## Objectif

Ce projet scolaire a pour but de mettre en place un système simple d’authentification en PHP sans framework, avec une base de données MariaDB/MySQL et une architecture minimale adaptée à un environnement XAMPP.

## Fonctionnalités

- Inscription d’un utilisateur
- Connexion sécurisée
- Gestion de session utilisateur
- Tableau de bord protégé
- Déconnexion

## Technologies utilisées

- PHP 8.2
- MariaDB/MySQL
- PDO
- HTML
- CSS
- XAMPP

## Prérequis

Avant de démarrer, assurez-vous d’avoir installé :

- XAMPP avec Apache et MySQL
- PHP 8.2
- un navigateur web

## Installation locale

1. Placez le projet dans le dossier de votre installation XAMPP :
   - C:\xampp2\htdocs\projet-authentification-bdd

2. Démarrez Apache et MySQL depuis le panneau de contrôle XAMPP.

3. Copiez le fichier de configuration d'exemple :
   - `config/database.example.php` vers `config/database.php`

4. Remplacez `CHANGE_ME_STRONG_PASSWORD` par le même mot de passe dans
   `config/database.php` et `sql/database.sql`.

5. Importez le script SQL disponible dans :
   - sql/database.sql

6. Ouvrez le projet dans votre navigateur à l’adresse :
   - http://localhost/projet-authentification-bdd/

## Import du fichier SQL

Dans phpMyAdmin ou via l’outil MySQL de XAMPP :

1. Créez la base si nécessaire.
2. Importez le fichier :
   - sql/database.sql

Le script prépare la base et la table users avec les colonnes nécessaires.

## Structure principale des fichiers

```text
projet-authentification-bdd/
├── assets/
│   └── style.css
├── config/
│   ├── database.example.php
│   └── database.php (fichier local ignoré par Git)
├── sql/
│   └── database.sql
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── logout.php
└── test-database.php
```

## Mesures de sécurité principales

Le projet applique plusieurs protections de base :

- hachage des mots de passe avec password_hash() et PASSWORD_DEFAULT
- vérification des mots de passe avec password_verify()
- utilisation de requêtes préparées PDO pour les opérations SQL
- protection des valeurs affichées dans le HTML avec htmlspecialchars()
- gestion de session utilisateur avec session_start()
- utilisateur SQL avec droits limités pour l’application

## Tests manuels effectués

Les tests suivants peuvent être réalisés manuellement :

1. Inscription d’un compte valide
2. Connexion avec un compte existant
3. Connexion avec un mauvais mot de passe
4. Accès au tableau de bord sans session
5. Déconnexion et retour vers la page de connexion

## Remarques

Ce projet est volontairement simple et adapté à un usage scolaire, sans framework et sans architecture complexe.
