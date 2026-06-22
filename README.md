# Gestionnaire de Tâches

Application web de gestion de tâches développée avec Laravel 12 et PostgreSQL.

## Fonctionnalités
- Créer, lire, modifier et supprimer des tâches
- Statuts : À faire, En cours, Terminé
- Date limite (deadline) par tâche
- Interface Bootstrap responsive

## Stack technique
- Laravel 12
- PostgreSQL
- Bootstrap 5
- PHP 8.2

## Installation

### Prérequis
- PHP 8.2+
- Composer
- PostgreSQL

### Étapes

1. Cloner le dépôt
git clone https://github.com/IreneMahougnon/gestionnaire-de-taches.git

2. Installer les dépendances
composer install

3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

4. Configurer la base de données dans .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=task_manager
DB_USERNAME=postgres
DB_PASSWORD=root

5. Lancer les migrations
php artisan migrate

6. Démarrer le serveur
php artisan serve

## Auteur
Irene Mahougnon