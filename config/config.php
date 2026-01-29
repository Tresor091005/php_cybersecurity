<?php
// Fichier: config.php
// Description: Fichier de configuration central pour les constantes et paramètres de l'application.

// --- Configuration de la Base de Données ---
// Choisissez votre driver: 'mysql' ou 'sqlite'
define('DB_DRIVER', 'sqlite'); // SQLite par défaut

// --- Identifiants pour MySQL (utilisés si DB_DRIVER est 'mysql') ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'commande_cli');
define('DB_USER', 'admin');
define('DB_PASS', 'PHPp@ss');

// --- Statuts possibles pour une commande ---
// Utilisé pour les menus déroulants et la validation.
define('COMMANDE_STATUSES', ['En attente', 'En cours', 'Livrée', 'Annulée']);

// --- Styles CSS associés aux statuts de commande (tailwind CSS) ---
define('COMMANDE_STATUS_STYLES', [
    'En attente' => 'bg-yellow-200 text-yellow-800',
    'En cours'   => 'bg-blue-200 text-blue-800',
    'Livrée'     => 'bg-green-200 text-green-800',
    'Annulée'    => 'bg-red-200 text-red-800',
    'default'    => 'bg-gray-200 text-gray-800'
]);

// --- Options pour le sexe de l'utilisateur ---
define('USER_SEXES', ['homme', 'femme', 'autre']);

?>
